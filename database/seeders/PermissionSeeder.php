<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'Buat RPS', 'slug' => 'create_rps'],
            ['name' => 'Edit RPS', 'slug' => 'edit_rps'],
            ['name' => 'Hapus RPS', 'slug' => 'delete_rps'],
            ['name' => 'Approve RPS', 'slug' => 'approve_rps'],
            ['name' => 'Export RPS', 'slug' => 'export_rps'],
            ['name' => 'Kelola User', 'slug' => 'manage_users'],
            ['name' => 'Kelola Prodi', 'slug' => 'manage_prodi'],
            ['name' => 'Kelola Kurikulum', 'slug' => 'manage_kurikulum'],
            ['name' => 'Kelola MK', 'slug' => 'manage_mk'],
            ['name' => 'Backup DB', 'slug' => 'backup_db'],
            ['name' => 'Import Data', 'slug' => 'import_data'],
        ];

        foreach ($permissions as $permission) {
            Permission::query()->updateOrCreate(
                ['slug' => $permission['slug']],
                ['name' => $permission['name']]
            );
        }

        $permissionIds = Permission::query()->pluck('id', 'slug');
        $roleMap = [
            'super_admin' => array_keys($permissionIds->all()),
            'admin_prodi' => ['approve_rps', 'export_rps', 'manage_kurikulum', 'manage_mk', 'import_data'],
            'dosen' => ['create_rps', 'edit_rps', 'export_rps'],
            'mahasiswa' => ['export_rps'],
        ];

        foreach ($roleMap as $role => $slugs) {
            foreach ($slugs as $slug) {
                if (!$permissionIds->has($slug)) {
                    continue;
                }

                RolePermission::query()->firstOrCreate(
                    ['role' => $role, 'permission_id' => $permissionIds[$slug]],
                    []
                );
            }
        }
    }
}
