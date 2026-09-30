<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User Permissions
            'user-view',
            'user-create',
            'user-edit',
            'user-toggle',
            'user-delete',
            'user-trashed',
            'user-restore',
            // Role Permissions
            'role-view',
            'role-create',
            'role-edit',
            'role-show-permissions',
            'role-assign-permissions',
            'role-delete',
            // Permission Permissions
            'permission-view',
            // User Impersonate
            'user-impersonate',
            // Maintenance Permissions
            'maintenance-on',
            'maintenance-off',
            // Setting Permissions
            'setting-view',
            'setting-edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
