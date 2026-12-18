<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulePermissionRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_role_with_members_view_can_open_members_module(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $role = Role::create(['name' => 'Anggota Viewer', 'slug' => 'anggota-viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/manage/members')->assertOk();
    }

    public function test_custom_role_with_candidates_view_can_open_candidates_module(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $role = Role::create(['name' => 'Calon Viewer', 'slug' => 'calon-viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Lihat Calon', 'slug' => 'candidates.view', 'module' => 'candidates']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/manage/candidates')->assertOk();
    }

    public function test_custom_role_without_members_view_cannot_open_members_module(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $role = Role::create(['name' => 'Calon Viewer', 'slug' => 'calon-viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Lihat Calon', 'slug' => 'candidates.view', 'module' => 'candidates']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/manage/members')->assertForbidden();
    }
}
