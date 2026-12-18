<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_role_with_permissions(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $permission = Permission::create(['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members']);

        $response = $this->actingAs($admin)->post('/manage/roles', [
            'name' => 'Koordinator Lapangan', 'description' => 'Operasional lapangan',
            'permission_ids' => [$permission->id],
        ]);

        $response->assertRedirect('/manage/roles');
        $role = Role::where('slug', 'koordinator-lapangan')->firstOrFail();
        $this->assertTrue($role->permissions->contains($permission));
    }

    public function test_superadmin_can_update_role_permissions(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $role = Role::create(['name' => 'Lama', 'slug' => 'lama', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Kelola Kegiatan', 'slug' => 'activities.manage', 'module' => 'activities']);

        $this->actingAs($admin)->put('/manage/roles/'.$role->id, [
            'name' => 'Baru', 'description' => 'Diperbarui', 'permission_ids' => [$permission->id],
        ])->assertRedirect('/manage/roles');

        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'Baru', 'slug' => 'lama']);
        $this->assertDatabaseHas('permission_role', ['role_id' => $role->id, 'permission_id' => $permission->id]);
    }

    public function test_non_superadmin_cannot_manage_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/manage/roles')->assertForbidden();
    }

    public function test_system_role_cannot_be_deleted_and_assigned_role_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $system = Role::create(['name' => 'Sistem', 'slug' => 'sistem', 'is_system' => true, 'is_active' => true]);
        $this->actingAs($admin)->delete('/manage/roles/'.$system->id)->assertSessionHasErrors('role');

        $role = Role::create(['name' => 'Terpakai', 'slug' => 'terpakai', 'is_active' => true]);
        $role->users()->attach(User::factory()->create(['role' => 'anggota']));
        $this->actingAs($admin)->delete('/manage/roles/'.$role->id)->assertSessionHasErrors('role');
        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }
}
