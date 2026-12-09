<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class BackupController extends Controller
{
    private const BACKUP_PATTERN = '/\Agpa-backup-[A-Za-z0-9_-]+\.zip\z/';
    private const CONFIRMATION = 'PULIHKAN DATA';
    private const MAX_ARCHIVE_BYTES = 536870912;
    private const MAX_ARCHIVE_FILES = 10000;

    public function index(): View
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);

        return view('manage.backups.index', ['backups' => $this->storedBackups()]);
    }

    public function export(): BinaryFileResponse
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);
        $path = $this->createBackup();

        return response()->download($path, basename($path))->deleteFileAfterSend(false);
    }

    public function download(string $filename): BinaryFileResponse
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);
        abort_unless((bool) preg_match(self::BACKUP_PATTERN, $filename), 404);
        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $filename;
        abort_unless(File::exists($path), 404);

        return response()->download($path, $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);
        $data = $request->validate([
            'backup' => ['required', 'file', 'mimetypes:application/zip,application/x-zip-compressed,application/octet-stream', 'max:524288'],
            'confirmation' => ['required', 'in:' . self::CONFIRMATION],
        ], ['confirmation.in' => 'Ketik PULIHKAN DATA untuk melanjutkan pemulihan.']);

        $uploaded = $data['backup'];
        if (! str_ends_with(strtolower($uploaded->getClientOriginalName()), '.zip')) {
            throw ValidationException::withMessages(['backup' => 'File backup harus berformat ZIP.']);
        }

        $zip = new ZipArchive();
        if ($zip->open($uploaded->getRealPath()) !== true) {
            throw ValidationException::withMessages(['backup' => 'Arsip ZIP tidak valid atau rusak.']);
        }

        $staging = $this->restoreDirectory('staging') . DIRECTORY_SEPARATOR . bin2hex(random_bytes(16));
        $previousMedia = null;
        $backupBeforeRestore = null;

        try {
            $payload = $this->validateArchive($zip);
            $this->extractMediaToStaging($zip, $staging);
            $zip->close();

            // Snapshot dibuat setelah file tervalidasi, sebelum DB/media aktif berubah.
            $backupBeforeRestore = $this->createBackup('pre-restore');
            $previousMedia = $this->swapMedia($staging);
            $this->restoreDatabase($payload['tables']);

            Log::info('GPA backup restored', [
                'user_id' => $request->user()->id,
                'uploaded_filename' => $uploaded->getClientOriginalName(),
                'backup_before_restore' => basename($backupBeforeRestore),
                'table_count' => count($payload['tables']),
            ]);
            File::deleteDirectory($previousMedia);

            return redirect()->route('manage.backups.index')->with(
                'success',
                'Backup dipulihkan. Backup sebelum restore: ' . basename($backupBeforeRestore)
            );
        } catch (\Throwable $exception) {
            if ($zip->status !== ZipArchive::ER_OK) {
                $zip->close();
            }
            if ($previousMedia !== null) {
                $this->restorePreviousMedia($previousMedia);
            }
            Log::warning('GPA backup restore rejected or failed', [
                'user_id' => $request->user()?->id,
                'uploaded_filename' => $uploaded->getClientOriginalName(),
                'message' => $exception->getMessage(),
            ]);

            if ($exception instanceof ValidationException) {
                throw $exception;
            }

            report($exception);
            return back()->withInput()->withErrors(['backup' => 'Restore gagal. Data saat ini dipertahankan; gunakan backup pra-restore untuk pemulihan manual.']);
        } finally {
            File::deleteDirectory($staging);
        }
    }

    public function createBackup(?string $suffix = null): string
    {
        $directory = $this->backupDirectory();
        File::ensureDirectoryExists($directory);
        $filename = 'gpa-backup-' . now()->format('Ymd-His') . ($suffix ? '-' . $suffix : '') . '.zip';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        $zip = new ZipArchive();
        abort_unless($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500, 'Backup tidak dapat dibuat.');

        $tables = [];
        $database = DB::getDatabaseName();
        foreach (Schema::getTables() as $table) {
            $name = $table['name'] ?? null;
            $schema = $table['schema'] ?? $database;
            if ($name && $this->belongsToCurrentDatabase($schema, $database) && ! $this->isRuntimeTable($name)) {
                $tables[$name] = DB::table($name)->get()->map(fn ($row) => (array) $row)->all();
            }
        }
        $databaseJson = json_encode([
            'format' => 'gpa-database-backup',
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => $tables,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $zip->addFromString('database.json', $databaseJson);
        $zip->addFromString('database.sha256', hash('sha256', $databaseJson));

        $public = $this->mediaDirectory();
        if (File::isDirectory($public)) {
            foreach (File::allFiles($public) as $file) {
                $zip->addFile($file->getPathname(), 'storage/' . ltrim(str_replace($public, '', $file->getPathname()), DIRECTORY_SEPARATOR));
            }
        }
        $zip->addFromString('README.txt', "Backup GPA\nDibuat: " . now()->toIso8601String() . "\nJangan bagikan karena memuat data pribadi.\n");
        $zip->close();

        foreach ($this->storedBackups()->slice(14) as $old) {
            File::delete($directory . DIRECTORY_SEPARATOR . $old['filename']);
        }

        return $path;
    }

    private function validateArchive(ZipArchive $zip): array
    {
        if ($zip->numFiles < 1 || $zip->numFiles > self::MAX_ARCHIVE_FILES || $zip->statName('database.json') === false) {
            throw ValidationException::withMessages(['backup' => 'Struktur backup tidak valid.']);
        }

        $databaseJson = $zip->getFromName('database.json');
        if ($databaseJson === false || strlen($databaseJson) > self::MAX_ARCHIVE_BYTES) {
            throw ValidationException::withMessages(['backup' => 'Data database backup tidak dapat dibaca.']);
        }
        $checksum = trim((string) $zip->getFromName('database.sha256'));
        if ($checksum !== '' && ! hash_equals($checksum, hash('sha256', $databaseJson))) {
            throw ValidationException::withMessages(['backup' => 'Checksum backup tidak cocok.']);
        }

        try {
            $payload = json_decode($databaseJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ValidationException::withMessages(['backup' => 'Format database.json tidak valid.']);
        }
        if (($payload['format'] ?? null) !== 'gpa-database-backup' || ($payload['version'] ?? null) !== 1 || ! is_array($payload['tables'] ?? null)) {
            throw ValidationException::withMessages(['backup' => 'Versi backup tidak didukung.']);
        }

        $allowed = $this->restorableTables();
        foreach ($payload['tables'] as $table => $rows) {
            if (! is_string($table) || ! array_key_exists($table, $allowed) || ! is_array($rows)) {
                throw ValidationException::withMessages(['backup' => 'Backup berisi tabel atau struktur yang tidak diizinkan.']);
            }
        }
        if ($payload['tables'] === []) {
            throw ValidationException::withMessages(['backup' => 'Backup tidak memuat tabel yang dapat dipulihkan.']);
        }

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if (! is_string($name) || str_contains($name, '..') || str_starts_with($name, '/') || (! str_starts_with($name, 'storage/') && ! in_array($name, ['database.json', 'database.sha256', 'README.txt'], true))) {
                throw ValidationException::withMessages(['backup' => 'Backup berisi path file tidak aman.']);
            }
        }

        return $payload;
    }

    private function restoreDatabase(array $tables): void
    {
        DB::beginTransaction();
        try {
            $usesMysql = DB::getDriverName() === 'mysql';
            if ($usesMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
            }
            foreach (array_reverse(array_keys($tables)) as $table) {
                DB::table($table)->delete();
            }
            foreach ($tables as $table => $rows) {
                foreach (array_chunk($rows, 200) as $chunk) {
                    if ($chunk !== []) {
                        DB::table($table)->insert($chunk);
                    }
                }
            }
            if ($usesMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
            DB::commit();
        } catch (\Throwable $exception) {
            if (isset($usesMysql) && $usesMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
            DB::rollBack();
            throw $exception;
        }
    }

    private function extractMediaToStaging(ZipArchive $zip, string $staging): void
    {
        File::ensureDirectoryExists($staging);
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if (! str_starts_with((string) $name, 'storage/') || str_ends_with($name, '/')) {
                continue;
            }
            $relative = substr($name, strlen('storage/'));
            $target = $staging . DIRECTORY_SEPARATOR . $relative;
            File::ensureDirectoryExists(dirname($target));
            $contents = $zip->getFromIndex($index);
            if ($contents === false) {
                throw ValidationException::withMessages(['backup' => 'Berkas asset backup tidak dapat dibaca.']);
            }
            File::put($target, $contents);
        }
    }

    private function swapMedia(string $staging): ?string
    {
        $public = $this->mediaDirectory();
        $previous = $this->restoreDirectory('rollback') . DIRECTORY_SEPARATOR . bin2hex(random_bytes(16));
        File::ensureDirectoryExists(dirname($previous));
        if (File::isDirectory($public)) {
            File::move($public, $previous);
        }
        File::move($staging, $public);

        return $previous;
    }

    private function restorePreviousMedia(string $previous): void
    {
        $public = $this->mediaDirectory();
        File::deleteDirectory($public);
        if (File::isDirectory($previous)) {
            File::move($previous, $public);
        }
    }

    private function restorableTables(): array
    {
        $database = DB::getDatabaseName();
        return collect(Schema::getTables())
            ->filter(fn ($table) => $this->belongsToCurrentDatabase($table['schema'] ?? $database, $database))
            ->mapWithKeys(fn ($table) => [$table['name'] => true])
            ->reject(fn ($_, $table) => $this->isRuntimeTable($table))
            ->all();
    }

    private function belongsToCurrentDatabase(?string $schema, ?string $database): bool
    {
        return DB::getDriverName() === 'sqlite' || $schema === $database;
    }

    private function isRuntimeTable(string $table): bool
    {
        return in_array($table, ['cache', 'cache_locks', 'failed_jobs', 'jobs', 'job_batches', 'sessions'], true);
    }

    private function mediaDirectory(): string
    {
        return app()->environment('testing')
            ? storage_path('framework/testing-public')
            : storage_path('app/public');
    }

    private function backupDirectory(): string
    {
        return app()->environment('testing')
            ? storage_path('framework/testing-backups')
            : storage_path('app/backups');
    }

    private function restoreDirectory(string $name): string
    {
        $base = app()->environment('testing')
            ? storage_path('framework/testing-restore')
            : storage_path('app/restore');

        return $base . DIRECTORY_SEPARATOR . $name;
    }

    private function storedBackups(): \Illuminate\Support\Collection
    {
        $directory = $this->backupDirectory();
        File::ensureDirectoryExists($directory);

        return collect(File::files($directory))
            ->filter(fn ($file) => preg_match(self::BACKUP_PATTERN, $file->getFilename()) && $file->getExtension() === 'zip')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(fn ($file) => ['filename' => $file->getFilename(), 'updated_at' => $file->getMTime(), 'size' => $file->getSize()])
            ->values();
    }
}
