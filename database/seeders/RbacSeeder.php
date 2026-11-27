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

            ['name' => 'Lihat Keluhan', 'slug' => 'complaints.view', 'group' => 'Keluhan', 'description' => 'Melihat daftar dan detail keluhan'],
            ['name' => 'Buat Keluhan', 'slug' => 'complaints.create', 'group' => 'Keluhan', 'description' => 'Membuat keluhan baru'],
            ['name' => 'Perbarui Keluhan', 'slug' => 'complaints.update', 'group' => 'Keluhan', 'description' => 'Menugaskan, menolak, membatalkan, dan memperbarui keluhan'],
            ['name' => 'Hapus Keluhan', 'slug' => 'complaints.delete', 'group' => 'Keluhan', 'description' => 'Menghapus keluhan'],
            ['name' => 'Lihat Keluhan Sendiri', 'slug' => 'complaints.view-own', 'group' => 'Keluhan', 'description' => 'Melihat keluhan milik sendiri'],

            ['name' => 'Lihat Tugas', 'slug' => 'tasks.view', 'group' => 'Tugas', 'description' => 'Melihat daftar dan detail tugas'],
            ['name' => 'Perbarui Status Tugas', 'slug' => 'tasks.update-status', 'group' => 'Tugas', 'description' => 'Memperbarui status tugas yang ditugaskan'],

            ['name' => 'Lihat Tenant', 'slug' => 'tenants.view', 'group' => 'Tenant', 'description' => 'Melihat daftar dan detail tenant'],
            ['name' => 'Buat Tenant', 'slug' => 'tenants.create', 'group' => 'Tenant', 'description' => 'Menambah tenant baru'],
            ['name' => 'Perbarui Tenant', 'slug' => 'tenants.update', 'group' => 'Tenant', 'description' => 'Memperbarui data tenant'],
            ['name' => 'Hapus Tenant', 'slug' => 'tenants.delete', 'group' => 'Tenant', 'description' => 'Menghapus tenant'],

            ['name' => 'Lihat Unit', 'slug' => 'units.view', 'group' => 'Unit', 'description' => 'Melihat daftar unit'],
            ['name' => 'Buat Unit', 'slug' => 'units.create', 'group' => 'Unit', 'description' => 'Menambah unit baru'],
            ['name' => 'Perbarui Unit', 'slug' => 'units.update', 'group' => 'Unit', 'description' => 'Memperbarui data unit'],
            ['name' => 'Hapus Unit', 'slug' => 'units.delete', 'group' => 'Unit', 'description' => 'Menghapus unit'],

            ['name' => 'Lihat Teknisi', 'slug' => 'technicians.view', 'group' => 'Teknisi', 'description' => 'Melihat daftar teknisi'],
            ['name' => 'Buat Teknisi', 'slug' => 'technicians.create', 'group' => 'Teknisi', 'description' => 'Menambah teknisi baru'],
            ['name' => 'Perbarui Teknisi', 'slug' => 'technicians.update', 'group' => 'Teknisi', 'description' => 'Memperbarui data teknisi'],
            ['name' => 'Hapus Teknisi', 'slug' => 'technicians.delete', 'group' => 'Teknisi', 'description' => 'Menghapus teknisi'],

            ['name' => 'Lihat RBAC', 'slug' => 'rbac.view', 'group' => 'Sistem', 'description' => 'Melihat pengaturan role dan permission'],
            ['name' => 'Perbarui RBAC', 'slug' => 'rbac.update', 'group' => 'Sistem', 'description' => 'Memperbarui permission role'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['slug' => $p['slug']], $p);
        }

        $this->migrateLegacyPermissions();

        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Akses penuh ke seluruh fitur administrasi.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'complaints.view', 'complaints.create', 'complaints.update', 'complaints.delete',
                    'tenants.view', 'tenants.create', 'tenants.update', 'tenants.delete',
                    'units.view', 'units.create', 'units.update', 'units.delete',
                    'technicians.view', 'technicians.create', 'technicians.update', 'technicians.delete',
                    'rbac.view', 'rbac.update',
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

    private function migrateLegacyPermissions(): void
    {
        $map = [
            'complaints.manage' => ['complaints.view', 'complaints.update', 'complaints.delete'],
            'tenants.manage' => ['tenants.view', 'tenants.create', 'tenants.update', 'tenants.delete'],
            'units.manage' => ['units.view', 'units.create', 'units.update', 'units.delete'],
            'technicians.manage' => ['technicians.view', 'technicians.create', 'technicians.update', 'technicians.delete'],
            'rbac.manage' => ['rbac.view', 'rbac.update'],
        ];

        foreach ($map as $old => $newSlugs) {
            $oldPermission = Permission::where('slug', $old)->first();
            if (! $oldPermission) {
                continue;
            }

            $newIds = Permission::whereIn('slug', $newSlugs)->pluck('id');
            $roleIds = $oldPermission->roles()->pluck('roles.id');

            foreach ($roleIds as $roleId) {
                $role = Role::find($roleId);
                $role?->permissions()->syncWithoutDetaching($newIds);
            }

            $oldPermission->roles()->detach();
            $oldPermission->delete();
        }
    }
}
