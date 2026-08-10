<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class GranularPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Sites
            'view_sites',
            'manage_sites',
            'delete_sites',
            
            // Consultants
            'view_consultants',
            'manage_consultants',
            'delete_consultants',
            
            // Schedules
            'view_schedules',
            'manage_schedules',
            
            // Tasks
            'view_tasks',
            'manage_tasks',
            
            // Reports
            'view_reports',
            
            // Backups
            'manage_backups',

            // HR User Management (super_admin only)
            'manage_users',

        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Ensure super_admin role exists and gets all permissions
        $superAdmin = Role::findOrCreate('super_admin', 'web');
        $superAdmin->syncPermissions(Permission::all());
    }
}
