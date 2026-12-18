<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\WebLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_creation_and_user_assignment_are_audited(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $permission = Permission::create(['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members']);

        $this->actingAs($admin)->post('/manage/roles', [
            'name' => 'Auditor', 'permission_ids' => [$permission->id],
        ]);
        $role = Role::where('slug', 'auditor')->firstOrFail();
        $user = User::factory()->create(['role' => 'anggota']);
        $this->actingAs($admin)->put('/manage/users/'.$user->id.'/roles', ['role_ids' => [$role->id]]);

        $this->assertDatabaseHas('web_logs', ['user_id' => $admin->id, 'action' => 'rbac.role.created']);
        $this->assertDatabaseHas('web_logs', ['user_id' => $admin->id, 'action' => 'rbac.user.roles.updated']);
    }

    public function test_role_delete_and_toggle_are_audited(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $role = Role::create(['name' => 'Sementara', 'slug' => 'sementara', 'is_active' => true]);

        $this->actingAs($admin)->patch('/manage/roles/'.$role->id.'/toggle');
        $this->actingAs($admin)->delete('/manage/roles/'.$role->id);

        $this->assertDatabaseHas('web_logs', ['user_id' => $admin->id, 'action' => 'rbac.role.toggled']);
        $this->assertDatabaseHas('web_logs', ['user_id' => $admin->id, 'action' => 'rbac.role.deleted']);
    }
}
