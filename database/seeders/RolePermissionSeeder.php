<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Organization & Employees
            'view organization',
            'manage organization',
            'view employees',
            'manage employees',
            'delete employees',

            // Attendance
            'view attendance',
            'manage attendance',
            'approve attendance',

            // Leaves
            'view leaves',
            'manage leaves',
            'approve leaves',
            'apply leave',

            // Payroll
            'view payroll',
            'manage payroll',
            'run payroll',
            'view own payslip',

            // Recruitment (ATS)
            'view recruitment',
            'manage recruitment',
            'conduct interview',

            // Performance
            'view performance',
            'manage performance',
            'conduct appraisal',

            // Notice Board & Documents
            'view announcements',
            'manage announcements',
            'view documents',
            'manage documents',

            // Assets
            'view assets',
            'manage assets',

            // Reports
            'view reports',
            'manage reports',

            // Administration
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 1. Super Admin Role
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // 2. HR Admin Role
        $hrAdmin = Role::firstOrCreate(['name' => 'HR Admin']);
        $hrAdminPermissions = array_diff($permissions, ['manage roles']);
        $hrAdmin->syncPermissions($hrAdminPermissions);

        // 3. Manager Role
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $managerPermissions = [
            'view employees',
            'view attendance',
            'approve attendance',
            'view leaves',
            'approve leaves',
            'apply leave',
            'view own payslip',
            'view recruitment',
            'conduct interview',
            'view performance',
            'conduct appraisal',
            'view announcements',
            'view documents',
            'view assets',
            'view reports',
        ];
        $manager->syncPermissions($managerPermissions);

        // 4. Employee Role
        $employee = Role::firstOrCreate(['name' => 'Employee']);
        $employeePermissions = [
            'view attendance',
            'apply leave',
            'view own payslip',
            'view performance',
            'view announcements',
            'view documents',
            'view assets',
        ];
        $employee->syncPermissions($employeePermissions);
    }
}
