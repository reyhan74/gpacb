<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DynamicRbacPermissionMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'auth', 'permission:members.view'])->get('/__test/rbac-members', fn () => 'ok');
    }

    public function test_permission_middleware_allows_assigned_permission(): void
    {
        $user = User::factory()->create(['role' => 'anggota']);
        $role = Role::create(['name' => 'Viewer', 'slug' => 'viewer', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/__test/rbac-members')->assertOk();
    }

    public function test_permission_middleware_denies_missing_permission(): void
    {
        $user = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($user)->get('/__test/rbac-members')->assertForbidden();
    }

    public function test_legacy_admin_without_dynamic_roles_keeps_compatible_permission(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/__test/rbac-members')->assertOk();
    }

    public function test_superadmin_bypasses_permission_middleware(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($user)->get('/__test/rbac-members')->assertOk();
    }
}
