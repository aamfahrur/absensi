<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $teacherRole = Role::create(['name' => 'guru']);

        // Create permissions
        $permissions = [
            // User management
            'manage-users',
            'view-users',
            'create-users',
            'update-users',
            'delete-users',
            
            // Student management
            'manage-students',
            'view-students',
            'create-students',
            'update-students',
            'delete-students',
            'generate-barcode',
            'print-barcode',
            
            // Class management
            'manage-classes',
            'view-classes',
            'create-classes',
            'update-classes',
            'delete-classes',
            
            // Absence management
            'manage-absences',
            'view-absences',
            'view-all-absences',
            'view-class-absences',
            'add-absence-notes',
            'export-absences',
            
            // Reports
            'view-reports',
            'export-reports',
            
            // Dashboard
            'view-admin-dashboard',
            'view-teacher-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Assign specific permissions to teacher
        $teacherRole->givePermissionTo([
            'view-students',
            'view-classes',
            'view-class-absences',
            'add-absence-notes',
            'view-teacher-dashboard',
        ]);
    }
}
