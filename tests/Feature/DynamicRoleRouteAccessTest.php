<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DynamicRoleRouteAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'auth', 'role:superadmin,admin,editor'])->get('/manage/__test-members', fn () => 'ok');
        Route::middleware(['web', 'auth', 'role:superadmin'])->get('/manage/__test-superadmin', fn () => 'ok');
    }

    public function test_custom_role_permission_can_pass_legacy_module_guard(): void
    {
        $user = User::factory()->create(['role' => 'custom']);
        $role = Role::create(['name' => 'Viewer', 'slug' => 'viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/manage/__test-members')->assertOk();
    }

    public function test_custom_role_cannot_pass_superadmin_only_guard(): void
    {
        $user = User::factory()->create(['role' => 'custom']);
        $role = Role::create(['name' => 'Viewer', 'slug' => 'viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Kelola Role', 'slug' => 'roles.manage', 'module' => 'roles']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/manage/__test-superadmin')->assertForbidden();
    }
}
