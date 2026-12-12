<?php

namespace Tests\Feature;

use App\Models\CandidateRegistration;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_next_step_redirects_to_profile_and_persists_progress(): void
    {
        $user = $this->candidateUser();

        $this->actingAs($user)
            ->post(route('onboarding.next'))
            ->assertRedirect(route('candidate.profile'));

        $this->assertSame(1, $user->fresh()->onboarding_step);
    }

    public function test_member_next_step_redirects_to_kta_and_persists_progress(): void
    {
        $user = $this->memberUser();

        $this->actingAs($user)
            ->post(route('onboarding.next'))
            ->assertRedirect(route('member.kta.preview'));

        $this->assertSame(1, $user->fresh()->onboarding_step);
    }

    public function test_candidate_third_step_redirects_to_nia_data(): void
    {
        $user = $this->candidateUser(['onboarding_step' => 1]);

        $this->actingAs($user)
            ->post(route('onboarding.next'))
            ->assertRedirect(route('candidate.nia-form'));

        $this->assertSame(2, $user->fresh()->onboarding_step);
    }

    public function test_candidate_final_step_marks_onboarding_complete_and_logs_out(): void
    {
        $user = $this->candidateUser(['onboarding_step' => 6]);

        $this->actingAs($user)
            ->post(route('onboarding.next'))
            ->assertRedirect(route('login'));

        $user->refresh();
        $this->assertNotNull($user->onboarding_completed_at);
        $this->assertNull($user->onboarding_step);
        $this->assertGuest();
    }

    public function test_admin_cannot_advance_member_onboarding(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => Hash::make('secret'), 'role' => 'admin',
        ]);

        $this->actingAs($admin)->post(route('onboarding.next'))->assertForbidden();
    }

    private function candidateUser(array $overrides = []): User
    {
        $user = User::create(array_merge([
            'name' => 'Calon Baru', 'email' => 'calon@example.test', 'password' => Hash::make('secret'), 'role' => 'calon',
        ], $overrides));
        CandidateRegistration::create([
            'user_id' => $user->id, 'nama' => 'Calon Baru', 'registration_code' => 'GPA-CALON-TEST', 'nis' => '12345',
            'no_hp' => '081234567890', 'jenis_kelamin' => 'Laki-Laki', 'agama' => 'Islam', 'angkatan' => 'Belum Ditentukan',
        ]);
        return $user;
    }

    private function memberUser(array $overrides = []): User
    {
        $user = User::create(array_merge([
            'name' => 'Anggota Baru', 'email' => 'anggota@example.test', 'nia' => 'GPA.TEST.001',
            'password' => Hash::make('secret'), 'role' => 'anggota',
        ], $overrides));
        Member::create([
            'user_id' => $user->id, 'nia' => 'GPA.TEST.001', 'nama' => 'Anggota Baru', 'nis' => '12346',
            'jenis_kelamin' => 'Laki-Laki', 'agama' => 'Islam', 'angkatan' => 'TEST',
        ]);
        return $user;
    }
}
