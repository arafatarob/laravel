<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage medicines', 'manage suppliers', 'view reports', 'manage shifts',
            'process sales', 'manage users', 'manage branches', 'apply discounts',
        ];
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'Super Admin' => $permissions,
            'Branch Manager' => ['manage medicines', 'manage suppliers', 'manage users', 'view reports', 'manage shifts', 'process sales', 'apply discounts'],
            'Pharmacist' => ['manage shifts', 'process sales'],
            'Cashier' => ['manage shifts', 'process sales'],
        ];

        foreach ($roles as $name => $rolePermissions) {
            Role::findOrCreate($name, 'web')->syncPermissions($rolePermissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
