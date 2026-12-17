<?php

namespace Tests\Feature;

use App\Models\CandidateRegistration;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateProgressionAndNiaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role), 'email' => $role.'@gpa.test',
            'password' => Hash::make('secret'), 'role' => $role,
        ]);
    }

    private function candidate(array $overrides = []): CandidateRegistration
    {
        return CandidateRegistration::create(array_merge([
            'registration_code' => 'REG-TEST-001', 'nama' => 'Calon GPA', 'no_hp' => '08123456789',
            'angkatan' => 'XXVII', 'status' => 'registered', 'materi_status' => 'not_started', 'diklat_ruang_date' => now()->toDateString(), 'diklat_sar_date' => now()->toDateString(),
            'diklat_ruang_status' => 'not_started', 'diklat_sar_status' => 'not_started',
        ], $overrides));
    }

    public function test_public_direct_nia_form_is_available_without_login(): void
    {
        $response = $this->get(route('public.candidates.nia-form'));

        $response->assertOk()->assertSee('Form NIA Langsung');
        $this->assertGuest();
    }

    public function test_public_direct_nia_submission_creates_only_eligible_candidate_without_account(): void
    {
        Storage::fake('public');

        $response = $this->post(route('public.candidates.nia-store'), [
            'nama' => 'Pendaftar Langsung', 'nama_lapangan' => 'Rimba', 'nis' => '12345',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ]);
        $response->assertRedirect(route('public.candidates.nia-form'))
            ->assertSessionHas('initial_login_code')
            ->assertSessionHas('initial_login_password');

        $candidate = CandidateRegistration::query()->where('nis', '12345')->first();
        $this->assertNotNull($candidate);
        $this->assertSame('nia_eligible', $candidate->status);
        $this->assertNotNull($candidate->user_id);
        $this->assertNotNull($candidate->fresh()->user);
        $this->assertSame('calon', $candidate->fresh()->user->role);
        $this->assertTrue((bool) $candidate->fresh()->user->must_change_password);
        $this->assertSame(1, CandidateRegistration::count());
        $this->assertSame(1, User::count());
    }

    public function test_public_direct_nia_submission_validates_required_fields(): void
    {
        $this->from(route('public.candidates.nia-form'))
            ->post(route('public.candidates.nia-store'), [])
            ->assertRedirect(route('public.candidates.nia-form'))
            ->assertSessionHasErrors(['nama', 'nis']);

        $this->assertSame(0, CandidateRegistration::count());
    }

    public function test_eligible_candidate_can_open_direct_nia_form_with_existing_data_without_registration(): void
    {
        $user = $this->user('calon');
        $candidate = $this->candidate([
            'user_id' => $user->id,
            'status' => 'nia_eligible',
            'nama' => 'Data Tersimpan',
            'nis' => 'NIS-001',
        ]);

        $this->actingAs($user)->get(route('candidate.nia-form'))
            ->assertOk()
            ->assertSee('Data Tersimpan')
            ->assertSee('NIS-001');

        $this->assertSame(1, CandidateRegistration::count());
        $this->assertDatabaseHas('candidate_registrations', ['id' => $candidate->id, 'nama' => 'Data Tersimpan']);
    }

    public function test_candidate_can_edit_username_and_profile_while_waiting_verification(): void
    {
        $user = $this->user('calon');
        $candidate = $this->candidate([
            'user_id' => $user->id,
            'status' => 'nia_eligible',
            'registration_code' => 'GPA-CALON-OLD',
            'nama' => 'Nama Lama',
        ]);

        $this->actingAs($user)->put(route('candidate.profile.update'), [
            'registration_code' => 'GPA-CALON-NEW',
            'nama' => 'Nama Baru',
            'nama_lapangan' => 'Rimba Baru',
            'nis' => '12346',
            'tempat_lahir' => 'Kediri',
            'tanggal_lahir' => '2005-02-03',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'alamat' => 'Alamat baru',
            'no_hp' => '08123456789',
        ])->assertRedirect();

        $candidate->refresh();
        $user->refresh();
        $this->assertSame('GPA-CALON-NEW', $candidate->registration_code);
        $this->assertSame('Nama Baru', $candidate->nama);
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('gpa-calon-new@calon.gpa.local', $user->email);
        $this->assertSame('nia_eligible', $candidate->status);

        $this->post(route('member.password.update'), [
            'current_password' => 'secret',
            'password' => 'new-secret',
            'password_confirmation' => 'new-secret',
        ])->assertRedirect(route('candidate.dashboard'));
        $this->assertTrue(Hash::check('new-secret', $user->fresh()->password));
    }

    public function test_eligible_candidate_updates_same_candidate_without_angkatan_or_duplicate(): void
    {
        Storage::fake('public');
        $user = $this->user('calon');
        $candidate = $this->candidate(['user_id' => $user->id, 'status' => 'nia_eligible']);

        $this->actingAs($user)->patch(route('candidate.nia-data'), [
            'nama' => 'Nama NIA', 'nama_lapangan' => 'Rimba', 'nis' => '12347',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect(route('candidate.dashboard'));

        $candidate->refresh();
        $this->assertSame(1, CandidateRegistration::count());
        $this->assertSame('Nama NIA', $candidate->nama);
        $this->assertSame('12347', $candidate->nis);
        $this->assertNotNull($candidate->nia_data_completed_at);
    }

    public function test_nia_form_blocks_duplicate_name_or_phone_without_saving(): void
    {
        Storage::fake('public');
        $user = $this->user('calon');
        $candidate = $this->candidate(['user_id' => $user->id, 'status' => 'nia_eligible', 'nama' => 'Nama Awal', 'no_hp' => '081111111111']);
        $this->candidate(['registration_code' => 'REG-EXISTING-001', 'nama' => 'Nama Sudah Ada', 'no_hp' => '082222222222']);

        $this->actingAs($user)->patch(route('candidate.nia-data'), [
            'nama' => 'Nama Sudah Ada', 'nama_lapangan' => 'Rimba', 'nis' => '12347',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '081111111111',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertSessionHasErrors('nama');

        $this->actingAs($user)->patch(route('candidate.nia-data'), [
            'nama' => 'Nama Berbeda', 'nama_lapangan' => 'Rimba', 'nis' => '12347',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '6282222222222',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertSessionHasErrors('no_hp');

        $candidate->refresh();
        $this->assertSame('Nama Awal', $candidate->nama);
        $this->assertSame('081111111111', $candidate->no_hp);
        $this->assertNull($candidate->nia_data_completed_at);
    }

    public function test_ineligible_candidate_cannot_open_direct_nia_form(): void
    {
        $user = $this->user('calon');
        $this->candidate(['user_id' => $user->id, 'status' => 'registered']);

        $this->actingAs($user)->get(route('candidate.nia-form'))->assertNotFound();
    }

    public function test_direct_nia_submit_without_photo_when_missing_fails_and_does_not_complete_data(): void
    {
        $user = $this->user('calon');
        $candidate = $this->candidate(['user_id' => $user->id, 'status' => 'nia_eligible', 'foto' => null]);

        $this->actingAs($user)->patch(route('candidate.nia-data'), [
            'nama' => 'Nama NIA', 'nama_lapangan' => 'Rimba', 'nis' => '12348',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789',
        ])->assertSessionHasErrors('foto');

        $this->assertNull($candidate->fresh()->nia_data_completed_at);
    }

    public function test_candidate_with_existing_photo_can_submit_direct_nia_data_without_reupload(): void
    {
        Storage::fake('public');
        $user = $this->user('calon');
        $candidate = $this->candidate(['user_id' => $user->id, 'status' => 'nia_eligible', 'foto' => 'candidates/existing.jpg']);

        $this->actingAs($user)->patch(route('candidate.nia-data'), [
            'nama' => 'Nama NIA', 'nama_lapangan' => 'Rimba', 'nis' => '12349',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789',
        ])->assertRedirect(route('candidate.dashboard'));

        $this->assertNotNull($candidate->fresh()->nia_data_completed_at);
    }

    public function test_superadmin_can_toggle_materi_bypass_and_non_superadmin_cannot(): void
    {
        $admin = $this->user('admin');
        $response = $this->actingAs($admin)->put(route('manage.settings.update'), [
            'site_name' => 'GPA', 'bypass_materi_stage' => '1',
        ]);
        $response->assertForbidden();

        $superadmin = $this->user('superadmin');
        $this->actingAs($superadmin)->put(route('manage.settings.update'), [
            'site_name' => 'GPA', 'bypass_materi_stage' => '1',
        ])->assertRedirect();

        $this->assertTrue((bool) SiteSetting::current()->bypass_materi_stage);
    }

    public function test_enabling_bypass_completes_all_candidate_stages_and_prompts_nia_form(): void
    {
        $superadmin = $this->user('superadmin');
        $candidate = $this->candidate();

        $this->actingAs($superadmin)->put(route('manage.settings.update'), [
            'site_name' => 'GPA', 'bypass_materi_stage' => '1',
        ])->assertRedirect();

        $candidate->refresh();
        $this->assertSame('passed', $candidate->materi_status);
        $this->assertSame('passed', $candidate->diklat_ruang_status);
        $this->assertSame('passed', $candidate->diklat_sar_status);
        $this->assertSame('nia_eligible', $candidate->status);
        $this->assertNotNull($candidate->materi_date);
        $this->assertNotNull($candidate->diklat_ruang_date);
        $this->assertNotNull($candidate->diklat_sar_date);
        $this->assertNull($candidate->nia_data_completed_at);
        $this->assertNull($candidate->nia_issued_at);

        $this->actingAs($superadmin)->patch(route('manage.candidates.nia-selection', $candidate), ['selected' => true]);
        $this->actingAs($superadmin)->get(route('manage.candidates.nia-form', $candidate))
            ->assertOk()->assertSee('Lengkapi Data NIA');
    }

    public function test_materi_is_required_for_diklat_ruang_until_superadmin_enables_bypass(): void
    {
        $superadmin = $this->user('superadmin');
        $candidate = $this->candidate();
        $payload = ['stage' => 'diklat_ruang', 'result' => 'attended', 'date' => now()->toDateString()];

        $this->actingAs($superadmin)->patch(route('manage.candidates.stage', $candidate), $payload)
            ->assertSessionHasErrors('stage');

        SiteSetting::current()->update(['bypass_materi_stage' => true, 'diklat_ruang_schedule' => now()->toDateString()]);
        $this->actingAs($superadmin)->patch(route('manage.candidates.stage', $candidate), $payload)
            ->assertSessionHasNoErrors();
        $this->assertSame('attended', $candidate->fresh()->diklat_ruang_status);
    }

    public function test_admin_can_select_only_eligible_candidates_for_nia_and_unselected_cannot_open_form(): void
    {
        $admin = $this->user('admin');
        $eligible = $this->candidate(['status' => 'nia_eligible']);
        $ineligible = $this->candidate(['registration_code' => 'REG-TEST-002', 'status' => 'diklat_sar']);

        $this->actingAs($admin)->post(route('manage.candidates.nia-selection.bulk'), [
            'candidate_ids' => [$eligible->id],
        ])->assertRedirect();

        $this->assertNotNull($eligible->fresh()->nia_selected_at);
        $this->assertSame($admin->id, $eligible->fresh()->nia_selected_by);
        $this->assertNull($ineligible->fresh()->nia_selected_at);
        $this->actingAs($admin)->get(route('manage.candidates.nia-form', $ineligible))->assertStatus(422);
    }

    public function test_documentation_admin_can_select_candidate_but_regular_member_cannot(): void
    {
        $documentation = $this->user('anggota');
        $documentation->update(['is_documentation_admin' => true]);
        $candidate = $this->candidate(['status' => 'nia_eligible']);

        $this->actingAs($documentation)->patch(route('manage.candidates.nia-selection', $candidate), [
            'selected' => true,
        ])->assertRedirect();
        $this->assertNotNull($candidate->fresh()->nia_selected_at);

        $regular = $this->user('anggota2');
        $regular->update(['role' => 'anggota', 'is_documentation_admin' => false]);
        $this->actingAs($regular)->patch(route('manage.candidates.nia-selection', $candidate), [
            'selected' => false,
        ])->assertForbidden();
    }

    public function test_selected_candidate_can_continue_existing_nia_approval_flow(): void
    {
        Storage::fake('public');
        $admin = $this->user('admin');
        $superadmin = $this->user('superadmin');
        $candidate = $this->candidate(['status' => 'nia_eligible']);

        $this->actingAs($admin)->patch(route('manage.candidates.nia-selection', $candidate), ['selected' => true]);
        $this->actingAs($admin)->patch(route('manage.candidates.nia-data', $candidate), [
            'nama' => 'Nama Lengkap', 'nama_lapangan' => 'Nama Lapangan', 'nis' => '12350',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789', 'angkatan' => 'XXVII',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect();
        $this->actingAs($superadmin)->patch(route('manage.candidates.approve-nia', $candidate))->assertRedirect();
        $candidate->refresh();
        $member = $candidate->approvedMember()->firstOrFail();
        $this->assertSame('member', $candidate->status);
        $this->assertSame($candidate->foto, $member->foto);
        $this->assertSame('Kediri, 03 Februari 2005', $member->ttl_raw);
    }

    public function test_reissued_highest_cancelled_nia_reuses_soft_deleted_member_account(): void
    {
        Storage::fake('public');
        $superadmin = $this->user('superadmin');
        $first = $this->candidate(['registration_code' => 'REG-REISSUE-001', 'status' => 'nia_eligible']);
        $second = $this->candidate(['registration_code' => 'REG-REISSUE-002', 'status' => 'nia_eligible']);

        foreach ([$first, $second] as $index => $candidate) {
            $this->actingAs($superadmin)->patch(route('manage.candidates.nia-selection', $candidate), ['selected' => true]);
            $this->actingAs($superadmin)->patch(route('manage.candidates.nia-data', $candidate), [
                'nama' => $index === 0 ? 'Anggota Lama' : 'Anggota Baru', 'nama_lapangan' => 'Rimba', 'nis' => $index === 0 ? '12361' : '12362',
                'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
                'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => $index === 0 ? '08123456781' : '08123456782', 'angkatan' => 'XXVII',
                'foto' => UploadedFile::fake()->image('foto.jpg'),
            ])->assertRedirect();
        }

        $this->actingAs($superadmin)->patch(route('manage.candidates.approve-nia', $first))->assertRedirect();
        $oldNia = $first->fresh()->approvedMember->nia;
        $this->actingAs($superadmin)->patch(route('manage.candidates.cancel-nia', $first))->assertRedirect();
        $this->actingAs($superadmin)->patch(route('manage.candidates.approve-nia', $second))->assertRedirect();

        $this->assertSame($oldNia, $second->fresh()->approvedMember->nia);
        $this->assertDatabaseHas('members', ['nia' => $oldNia, 'nama' => 'ANGGOTA BARU', 'deleted_at' => null]);
        $this->assertDatabaseHas('users', ['nia' => $oldNia, 'name' => 'ANGGOTA BARU', 'deleted_at' => null]);
    }

    public function test_sar_completion_shows_nia_form_and_issue_requires_complete_data(): void
    {
        Storage::fake('public');
        $superadmin = $this->user('superadmin');
        $candidate = $this->candidate(['diklat_ruang_status' => 'passed', 'diklat_sar_status' => 'passed', 'status' => 'nia_eligible']);

        $this->actingAs($superadmin)->patch(route('manage.candidates.nia-selection', $candidate), ['selected' => true]);
        $this->actingAs($superadmin)->get(route('manage.candidates.nia-form', $candidate))
            ->assertOk()->assertSee('Lengkapi Data NIA');
        $this->actingAs($superadmin)->patch(route('manage.candidates.issue-nia', $candidate), [])
            ->assertForbidden();

        $this->actingAs($superadmin)->patch(route('manage.candidates.nia-data', $candidate), [
            'nama' => 'Nama Lengkap', 'nama_lapangan' => 'Nama Lapangan', 'nis' => '12351',
            'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-02-03', 'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam', 'alamat' => 'Alamat lengkap', 'no_hp' => '08123456789', 'angkatan' => 'XXVII',
            'foto' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect();
        $this->actingAs($superadmin)->patch(route('manage.candidates.issue-nia', $candidate))->assertForbidden();
        $this->actingAs($superadmin)->patch(route('manage.candidates.approve-nia', $candidate))->assertRedirect();

        $this->assertSame('member', $candidate->fresh()->status);
        $this->assertDatabaseHas('members', ['nama' => 'NAMA LENGKAP', 'nis' => '12351']);
    }
}
