<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use ZipArchive;
use Tests\TestCase;

class BackupImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmin_can_access_backup_import(): void
    {
        $admin = User::create([
            'name' => 'Superadmin',
            'email' => 'backup-superadmin@gpa.local',
            'password' => Hash::make('secret'),
            'role' => 'superadmin',
        ]);
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'backup-editor@gpa.local',
            'password' => Hash::make('secret'),
            'role' => 'editor',
        ]);

        $this->actingAs($admin)->get(route('manage.backups.index'))
            ->assertOk()
            ->assertSee('Import Backup');

        $this->actingAs($editor)->post(route('manage.backups.import'), [
            'backup' => UploadedFile::fake()->create('gpa-backup-invalid.zip', 1, 'application/zip'),
            'confirmation' => 'PULIHKAN DATA',
        ])->assertForbidden();
    }

    public function test_valid_backup_restores_database_after_creating_pre_restore_snapshot(): void
    {
        $admin = User::create([
            'name' => 'Superadmin',
            'email' => 'restore-superadmin@gpa.local',
            'password' => Hash::make('secret'),
            'role' => 'superadmin',
        ]);
        Member::create([
            'nia' => 'GPA.LIVE.001',
            'nama' => 'Data Aktif',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'angkatan' => 'LIVE',
        ]);

        $payload = json_encode([
            'format' => 'gpa-database-backup',
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => [
                'members' => [[
                    'id' => 99,
                    'nia' => 'GPA.RESTORE.001',
                    'nama' => 'Data Backup',
                    'jenis_kelamin' => 'Perempuan',
                    'agama' => 'Islam',
                    'angkatan' => 'BACKUP',
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                    'deleted_at' => null,
                    'user_id' => null,
                ]],
            ],
        ], JSON_THROW_ON_ERROR);
        $path = tempnam(sys_get_temp_dir(), 'gpa-backup-');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('database.json', $payload);
        $zip->addFromString('database.sha256', hash('sha256', $payload));
        $zip->close();

        $this->actingAs($admin)->post(route('manage.backups.import'), [
            'backup' => new UploadedFile($path, 'gpa-backup-restore.zip', 'application/zip', null, true),
            'confirmation' => 'PULIHKAN DATA',
        ])->assertRedirect(route('manage.backups.index'));

        $this->assertDatabaseMissing('members', ['nia' => 'GPA.LIVE.001']);
        $this->assertDatabaseHas('members', ['nia' => 'GPA.RESTORE.001', 'nama' => 'Data Backup']);
        $this->assertNotEmpty(glob(storage_path('framework/testing-backups/gpa-backup-*-pre-restore.zip')));
    }

    public function test_invalid_backup_is_rejected_without_changing_data(): void
    {
        $admin = User::create([
            'name' => 'Superadmin',
            'email' => 'backup-import@gpa.local',
            'password' => Hash::make('secret'),
            'role' => 'superadmin',
        ]);
        Member::create([
            'nia' => 'GPA.IMPORT.001',
            'nama' => 'Data Tetap Aman',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'angkatan' => 'IMPORT',
        ]);

        $this->actingAs($admin)->post(route('manage.backups.import'), [
            'backup' => UploadedFile::fake()->createWithContent('gpa-backup-invalid.zip', 'bukan zip'),
            'confirmation' => 'PULIHKAN DATA',
        ])->assertSessionHasErrors('backup');

        $this->assertDatabaseHas('members', [
            'nia' => 'GPA.IMPORT.001',
            'nama' => 'Data Tetap Aman',
        ]);
    }
}
