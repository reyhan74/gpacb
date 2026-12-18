<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_assign_multiple_roles_without_changing_legacy_role_or_nia(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $user = User::factory()->create(['role' => 'anggota', 'nia' => 'GPA.XXVI.001']);
        $roles = collect([
            Role::create(['name' => 'Role Satu', 'slug' => 'role-satu', 'is_active' => true]),
            Role::create(['name' => 'Role Dua', 'slug' => 'role-dua', 'is_active' => true]),
        ]);

        $this->actingAs($admin)->put('/manage/users/'.$user->id.'/roles', [
            'role_ids' => $roles->pluck('id')->all(),
        ])->assertRedirect('/manage/users');

        $this->assertSame('anggota', $user->fresh()->role);
        $this->assertSame('GPA.XXVI.001', $user->fresh()->nia);
        $this->assertCount(2, $user->fresh()->roles);
    }

    public function test_non_superadmin_cannot_assign_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'anggota']);
        $role = Role::create(['name' => 'Role Tunggal', 'slug' => 'role-tunggal', 'is_active' => true]);

        $this->actingAs($admin)->put('/manage/users/'.$user->id.'/roles', [
            'role_ids' => [$role->id],
        ])->assertForbidden();
    }
}
