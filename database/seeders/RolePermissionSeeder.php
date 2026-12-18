<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'Lihat Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],
            ['name' => 'Lihat Anggota', 'slug' => 'members.view', 'module' => 'members'],
            ['name' => 'Kelola Anggota', 'slug' => 'members.manage', 'module' => 'members'],
            ['name' => 'Export Anggota', 'slug' => 'members.export', 'module' => 'members'],
            ['name' => 'Lihat Calon', 'slug' => 'candidates.view', 'module' => 'candidates'],
            ['name' => 'Kelola Calon', 'slug' => 'candidates.manage', 'module' => 'candidates'],
            ['name' => 'Kelola Materi Calon', 'slug' => 'candidate_topics.manage', 'module' => 'candidate_topics'],
            ['name' => 'Setujui NIA', 'slug' => 'candidates.approve_nia', 'module' => 'candidates'],
            ['name' => 'Lihat Kegiatan', 'slug' => 'activities.view', 'module' => 'activities'],
            ['name' => 'Kelola Kegiatan', 'slug' => 'activities.manage', 'module' => 'activities'],
            ['name' => 'Lihat Pelatihan', 'slug' => 'training.view', 'module' => 'training'],
            ['name' => 'Kelola Pelatihan', 'slug' => 'training.manage', 'module' => 'training'],
            ['name' => 'Evaluasi Pelatihan', 'slug' => 'training.evaluate', 'module' => 'training'],
            ['name' => 'Lihat Inventaris', 'slug' => 'inventory.view', 'module' => 'inventory'],
            ['name' => 'Kelola Inventaris', 'slug' => 'inventory.manage', 'module' => 'inventory'],
            ['name' => 'Lihat Keuangan', 'slug' => 'finance.view', 'module' => 'finance'],
            ['name' => 'Kelola Keuangan', 'slug' => 'finance.manage', 'module' => 'finance'],
            ['name' => 'Kelola CMS', 'slug' => 'cms.manage', 'module' => 'cms'],
            ['name' => 'Kelola Dokumentasi', 'slug' => 'documentation.manage', 'module' => 'documentation'],
            ['name' => 'Kelola Kegiatan Unggulan', 'slug' => 'featured_activities.manage', 'module' => 'featured_activities'],
            ['name' => 'Kelola Editor KTA', 'slug' => 'kta_customizer.manage', 'module' => 'kta_customizer'],
            ['name' => 'Kelola Twibbon', 'slug' => 'twibbon.manage', 'module' => 'twibbon'],
            ['name' => 'Lihat Log Web', 'slug' => 'web_logs.view', 'module' => 'web_logs'],
            ['name' => 'Kelola Pengaturan Website', 'slug' => 'settings.manage', 'module' => 'settings'],
            ['name' => 'Kelola Pengguna', 'slug' => 'users.manage', 'module' => 'users'],
            ['name' => 'Kelola Role', 'slug' => 'roles.manage', 'module' => 'roles'],
            ['name' => 'Kelola Backup', 'slug' => 'backups.manage', 'module' => 'backups'],
            ['name' => 'Lihat Audit Log', 'slug' => 'audit_logs.view', 'module' => 'audit_logs'],
        ];

        $permissionModels = [];
        foreach ($permissions as $data) {
            $permissionModels[$data['slug']] = Permission::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $rolePermissions = [
            'superadmin' => array_keys($permissionModels),
            'bph-inti' => ['dashboard.view', 'members.view', 'candidates.view', 'activities.view', 'finance.view', 'cms.manage'],
            'sekum' => ['dashboard.view', 'members.view', 'members.manage', 'members.export', 'candidates.view', 'activities.view', 'users.manage'],
            'bendum' => ['dashboard.view', 'finance.view', 'finance.manage'],
            'koordinator-operasional' => ['dashboard.view', 'activities.view', 'activities.manage', 'inventory.view', 'inventory.manage'],
            'humas' => ['dashboard.view', 'members.view', 'activities.view'],
            'media' => ['dashboard.view', 'cms.manage', 'members.view'],
            'pembina' => ['dashboard.view', 'members.view', 'candidates.view', 'activities.view', 'training.view', 'training.evaluate', 'inventory.view'],
            'pelatih' => ['dashboard.view', 'members.view', 'activities.view', 'training.view', 'training.manage', 'training.evaluate', 'inventory.view'],
            'anggota' => ['dashboard.view', 'activities.view', 'training.view', 'inventory.view'],
            'anggota-muda' => ['dashboard.view', 'activities.view', 'training.view'],
        ];

        $roleNames = [
            'superadmin' => 'Super Admin', 'bph-inti' => 'BPH Inti', 'sekum' => 'Sekum',
            'bendum' => 'Bendum', 'koordinator-operasional' => 'Koordinator Operasional',
            'humas' => 'Humas', 'media' => 'Media', 'pembina' => 'Pembina',
            'pelatih' => 'Pelatih', 'anggota' => 'Anggota', 'anggota-muda' => 'Anggota Muda',
        ];

        foreach ($roleNames as $slug => $name) {
            $role = Role::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'is_system' => true,
                'is_active' => true,
            ]);
            $role->permissions()->sync(array_map(fn ($permission) => $permissionModels[$permission]->id, $rolePermissions[$slug]));
        }

        $legacyMap = [
            'superadmin' => 'superadmin', 'admin' => 'bph-inti', 'anggota' => 'anggota',
            'calon' => 'anggota-muda', 'pelatih' => 'pelatih', 'pembina' => 'pembina',
            'editor' => 'media', 'documentation' => 'media',
        ];
        foreach ($legacyMap as $legacy => $slug) {
            $role = Role::where('slug', $slug)->first();
            User::where('role', $legacy)->get()->each(fn (User $user) => $user->roles()->syncWithoutDetaching([$role->id]));
        }
    }
}
