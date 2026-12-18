<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_shows_only_permission_granted_dynamic_items(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $role = Role::create(['name' => 'Konten', 'slug' => 'konten', 'is_active' => true]);
        $permission = Permission::create(['name' => 'Kelola CMS', 'slug' => 'cms.manage', 'module' => 'cms']);
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $response = $this->actingAs($user)->get('/manage');

        $response->assertOk()->assertSee('Artikel &amp; Kegiatan', false)->assertDontSee('Role &amp; Hak Akses', false);
    }

    public function test_superadmin_sees_role_management_menu(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($user)->get('/manage')->assertOk()->assertSee('Role &amp; Hak Akses', false);
    }
}
