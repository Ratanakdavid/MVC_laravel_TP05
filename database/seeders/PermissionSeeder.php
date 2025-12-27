<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'users.manage',
            'products.create',
            'products.update',
            'products.delete',
            'category.create',
            'category.update',
            'category.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attach permissions to roles
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $staff = Role::where('name', 'staff')->first();

        // Admin → all permissions
        $admin->permissions()->sync(Permission::all()->pluck('id'));

        // Manager → product & category only
        $manager->permissions()->sync(
            Permission::where('name', '!=', 'users.manage')->pluck('id')
        );

        // Staff → create only
        $staff->permissions()->sync(
            Permission::whereIn('name', [
                'products.create',
                'category.create',
            ])->pluck('id')
        );
    }
}
