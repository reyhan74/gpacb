<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DynamicRbacSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_roles_and_roles_can_have_permissions(): void
    {
        $user = User::create([
            'name' => 'RBAC User',
            'email' => 'rbac@example.test',
            'password' => Hash::make('secret'),
            'role' => 'anggota',
        ]);
        $role = Role::create(['name' => 'Pelatih SAR', 'slug' => 'pelatih-sar', 'is_active' => true]);
        $permission = Permission::create([
            'name' => 'Kelola Latihan',
            'slug' => 'training.manage',
            'module' => 'training',
        ]);

        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->assertTrue($user->fresh()->roles->contains($role));
        $this->assertTrue($role->fresh()->permissions->contains($permission));
        $this->assertSame('training.manage', $role->fresh()->permissions->first()->slug);
    }

    public function test_built_in_roles_and_permissions_seed_idempotently_and_map_legacy_users(): void
    {
        $user = User::create([
            'name' => 'Pelatih Lama',
            'email' => 'pelatih-lama@example.test',
            'password' => Hash::make('secret'),
            'role' => 'pelatih',
        ]);

        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $role = Role::where('slug', 'pelatih')->firstOrFail();
        $this->assertSame(1, Role::where('slug', 'pelatih')->count());
        $this->assertTrue($role->permissions()->where('slug', 'training.manage')->exists());
        $this->assertTrue($user->fresh()->roles->contains($role));
    }

    public function test_superadmin_permission_catalog_covers_all_management_menu_items(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $required = [
            'dashboard.view', 'candidates.view', 'candidate_topics.manage', 'members.view', 'members.manage',
            'cms.manage', 'users.manage', 'roles.manage', 'documentation.manage', 'featured_activities.manage',
            'kta_customizer.manage', 'twibbon.manage', 'web_logs.view', 'settings.manage', 'backups.manage',
        ];

        $this->assertSame(count($required), Permission::whereIn('slug', $required)->count());
        $this->assertSame(count($required), Role::where('slug', 'superadmin')->firstOrFail()->permissions()->whereIn('slug', $required)->count());
    }

    public function test_role_and_permission_pivot_pairs_are_unique(): void
    {
        $role = Role::create(['name' => 'Role Unik', 'slug' => 'role-unik', 'is_active' => true]);
        $permission = Permission::create([
            'name' => 'Lihat Latihan',
            'slug' => 'training.view',
            'module' => 'training',
        ]);
        $user = User::create([
            'name' => 'User Unik',
            'email' => 'unique@example.test',
            'password' => Hash::make('secret'),
            'role' => 'anggota',
        ]);

        $role->permissions()->attach($permission);
        $user->roles()->attach($role);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        $role->permissions()->attach($permission);
    }
}
