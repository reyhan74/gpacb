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

    public function test_candidate_can_complete_onboarding_once(): void
    {
        $user = User::create([
            'name' => 'Calon Baru',
            'email' => 'calon@example.test',
            'password' => Hash::make('secret'),
            'role' => 'calon',
        ]);
        CandidateRegistration::create([
            'user_id' => $user->id,
            'nama' => 'Calon Baru',
            'registration_code' => 'GPA-CALON-TEST',
            'nis' => '12345',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'angkatan' => 'Belum Ditentukan',
        ]);

        $this->actingAs($user)
            ->post(route('onboarding.complete'))
            ->assertRedirect(route('candidate.dashboard'));

        $this->assertNotNull($user->fresh()->onboarding_completed_at);
    }

    public function test_member_can_complete_onboarding_once(): void
    {
        $user = User::create([
            'name' => 'Anggota Baru',
            'email' => 'anggota@example.test',
            'nia' => 'GPA.TEST.001',
            'password' => Hash::make('secret'),
            'role' => 'anggota',
        ]);
        Member::create([
            'user_id' => $user->id,
            'nia' => 'GPA.TEST.001',
            'nama' => 'Anggota Baru',
            'nis' => '12346',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'angkatan' => 'TEST',
        ]);

        $this->actingAs($user)
            ->post(route('onboarding.complete'))
            ->assertRedirect(route('member.dashboard'));

        $this->assertNotNull($user->fresh()->onboarding_completed_at);
    }

    public function test_admin_cannot_complete_member_onboarding(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('secret'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('onboarding.complete'))
            ->assertForbidden();
    }
}
