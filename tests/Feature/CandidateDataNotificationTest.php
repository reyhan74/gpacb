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
