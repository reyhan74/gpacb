<?php

namespace Tests\Feature;

use App\Models\CandidateRegistration;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CandidateDataNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_send_whatsapp_for_invalid_nis_and_missing_photo(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin-notify@gpa.test',
            'password' => Hash::make('secret'), 'role' => 'admin',
        ]);
        $candidate = CandidateRegistration::create([
            'registration_code' => 'REG-NOTIFY-001', 'nama' => 'Calon Notifikasi',
            'nis' => '123456', 'no_hp' => '08123456789', 'angkatan' => 'Belum Ditentukan', 'nama_lapangan' => 'Rimba',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'status' => 'registered',
        ]);
        $note = 'Alamat belum lengkap, tulis RT/RW dan desa.';

        $this->mock(NotificationService::class, function ($mock) use ($candidate, $note) {
            $mock->shouldReceive('candidateDataCorrectionRequired')
                ->once()
                ->withArgs(fn (CandidateRegistration $sent, string $sentNote) => $sent->is($candidate) && $sentNote === $note);
        });

        $this->actingAs($admin)
            ->post(route('manage.candidates.send-data-notification', $candidate), ['custom_note' => $note])
            ->assertRedirect(route('manage.candidates.show', $candidate))
            ->assertSessionHas('success');
    }

    public function test_candidate_management_allows_custom_rows_per_page(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin-pagination@gpa.test',
            'password' => Hash::make('secret'), 'role' => 'admin',
        ]);
        foreach (range(1, 26) as $number) {
            CandidateRegistration::create([
                'registration_code' => 'REG-PAGE-'.$number,
                'nama' => 'Calon Halaman '.$number,
                'nis' => str_pad((string) $number, 5, '0', STR_PAD_LEFT),
                'no_hp' => '0812300'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                'angkatan' => 'Belum Ditentukan',
                'status' => 'registered',
            ]);
        }

        $this->actingAs($admin)->get(route('manage.candidates.index', ['per_page' => 25]))
            ->assertOk()
            ->assertViewHas('perPage', 25)
            ->assertSee('value="25" selected', false);

        $this->actingAs($admin)->get(route('manage.candidates.index', ['per_page' => 999]))
            ->assertOk()
            ->assertViewHas('perPage', 15);
    }

    public function test_candidate_reports_invalid_nis_and_missing_photo_as_data_gaps(): void
    {
        $candidate = CandidateRegistration::create([
            'registration_code' => 'REG-GAPS-001', 'nama' => 'Calon Data',
            'nis' => '123456', 'no_hp' => '08123456789', 'angkatan' => 'Belum Ditentukan', 'nama_lapangan' => 'Rimba',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'status' => 'registered',
        ]);

        $this->assertSame(['NIS sekolah harus tepat 5 digit angka', 'Foto'], $candidate->niaDataGaps());
        $this->assertFalse($candidate->hasCompleteNiaData());
    }
}
