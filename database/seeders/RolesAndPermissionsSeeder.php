<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'user.view',
            'user.create',
            'user.update',
            'user.delete',
            'department.manage',
            'budget.view',
            'budget.create',
            'budget.update',
            'budget.delete',
            'permission.create',
            'permission.update',
            'permission.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $roles = [
            'admin' => $permissions,
            'manager' => [
                'user.view',
                'budget.view',
                'budget.create',
                'budget.update',
                'department.manage',
            ],
            'user' => [
                'budget.view',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($rolePermissions);
        }

        $departments = [
            'Administration',
            'Finance',
            'Information Technology',
            'Operations',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $adminDepartmentId = Department::where('slug', 'administration')->value('id');

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'department_id' => $adminDepartmentId,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if ($admin->exists) {
            $admin->assignRole('admin');
        }
    }
}
