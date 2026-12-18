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
