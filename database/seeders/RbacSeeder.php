<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'Lihat Dashboard', 'slug' => 'dashboard.view', 'group' => 'Dashboard', 'description' => 'Melihat halaman dashboard'],
            ['name' => 'Kelola Keluhan', 'slug' => 'complaints.manage', 'group' => 'Keluhan', 'description' => 'Melihat, menugaskan, menolak, membatalkan, dan menghapus keluhan'],
            ['name' => 'Buat Keluhan', 'slug' => 'complaints.create', 'group' => 'Keluhan', 'description' => 'Membuat keluhan baru'],
            ['name' => 'Lihat Keluhan Sendiri', 'slug' => 'complaints.view-own', 'group' => 'Keluhan', 'description' => 'Melihat keluhan milik sendiri'],
            ['name' => 'Lihat Tugas', 'slug' => 'tasks.view', 'group' => 'Tugas', 'description' => 'Melihat daftar dan detail tugas'],
            ['name' => 'Perbarui Status Tugas', 'slug' => 'tasks.update-status', 'group' => 'Tugas', 'description' => 'Memperbarui status tugas yang ditugaskan'],
            ['name' => 'Kelola Tenant', 'slug' => 'tenants.manage', 'group' => 'Tenant', 'description' => 'Mengelola data tenant'],
            ['name' => 'Kelola Unit', 'slug' => 'units.manage', 'group' => 'Unit', 'description' => 'Mengelola data unit'],
            ['name' => 'Kelola Teknisi', 'slug' => 'technicians.manage', 'group' => 'Teknisi', 'description' => 'Mengelola data teknisi'],
            ['name' => 'Kelola RBAC', 'slug' => 'rbac.manage', 'group' => 'Sistem', 'description' => 'Mengelola role dan permission'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['slug' => $p['slug']], $p);
        }

        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Akses penuh ke seluruh fitur administrasi.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view', 'complaints.manage', 'complaints.create', 'tenants.manage',
                    'units.manage', 'technicians.manage', 'rbac.manage',
                ],
            ],
            [
                'name' => 'Teknisi',
                'slug' => 'teknisi',
                'description' => 'Menangani tugas keluhan yang ditugaskan.',
                'is_system' => true,
                'permissions' => ['dashboard.view', 'tasks.view', 'tasks.update-status'],
            ],
            [
                'name' => 'Tenant',
                'slug' => 'tenant',
                'description' => 'Mengajukan dan memantau keluhan sendiri.',
                'is_system' => true,
                'permissions' => ['dashboard.view', 'complaints.view-own', 'complaints.create'],
            ],
        ];

        foreach ($roles as $r) {
            $permissionSlugs = $r['permissions'];
            unset($r['permissions']);
            $role = Role::updateOrCreate(['slug' => $r['slug']], $r);
            $permissionIds = Permission::whereIn('slug', $permissionSlugs)->pluck('id');

            if ($role->wasRecentlyCreated || $role->permissions()->count() === 0) {
                $role->permissions()->sync($permissionIds);
            }
        }
    }
}
