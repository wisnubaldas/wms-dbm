<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permission = Permission::findOrCreate('view dashboard');

        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        
        $roleAdminGudang = Role::create(['name' => 'Admin Gudang']);
        $roleAdminGudang->givePermissionTo($permission);

        $roleOperator = Role::create(['name' => 'Operator']);
        $roleOperator->givePermissionTo($permission);
    }
}
