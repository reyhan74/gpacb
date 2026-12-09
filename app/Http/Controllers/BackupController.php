<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use ZipArchive;

class BackupController extends Controller
{
    public function index(): Response|\Illuminate\Contracts\View\View
    {
        abort_unless(auth()->user()?->isSuperadmin(), 403);
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);
        $backups = collect(File::files($directory))
            ->filter(fn ($file) => str_starts_with($file->getFilename(), 'gpa-backup-') && $file->getExtension() === 'zip')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(fn ($file) => [
                'filename' => $file->getFilename(),
                'updated_at' => $file->getMTime(),
                'size' => $file->getSize(),
            ])->values();

        return view('manage.backups.index', compact('backups'));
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
        abort_unless((bool) preg_match('/\Agpa-backup-[A-Za-z0-9_-]+\.zip\z/', $filename), 404);
        $path = storage_path('app/backups/' . $filename);
        abort_unless(File::exists($path), 404);
        return response()->download($path, $filename);
    }

    public function createBackup(): string
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);
        $filename = 'gpa-backup-' . now()->format('Ymd-His') . '.zip';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        $zip = new ZipArchive();
        abort_unless($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500, 'Backup tidak dapat dibuat.');

        $tables = [];
        $database = DB::getDatabaseName();
        foreach (Schema::getTables() as $table) {
            $name = $table['name'] ?? null;
            $schema = $table['schema'] ?? $database;
            if ($name && $schema === $database && ! str_contains($name, 'sqlite_')) {
                $tables[$name] = DB::table($name)->get()->map(fn ($row) => (array) $row)->all();
            }
        }
        $zip->addFromString('database.json', json_encode([
            'format' => 'gpa-database-backup',
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => $tables,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $public = storage_path('app/public');
        if (File::isDirectory($public)) {
            foreach (File::allFiles($public) as $file) {
                $zip->addFile($file->getPathname(), 'storage/' . ltrim(str_replace($public, '', $file->getPathname()), DIRECTORY_SEPARATOR));
            }
        }
        $zip->addFromString('README.txt', "Backup GPA\nDibuat: " . now()->toIso8601String() . "\nJangan bagikan karena memuat data pribadi.\n");
        $zip->close();

        $files = collect(File::files($directory))
            ->filter(fn ($file) => str_starts_with($file->getFilename(), 'gpa-backup-') && $file->getExtension() === 'zip')
            ->sortByDesc(fn ($file) => $file->getMTime());
        foreach ($files->slice(14) as $old) {
            File::delete($old->getPathname());
        }
        return $path;
    }
}
