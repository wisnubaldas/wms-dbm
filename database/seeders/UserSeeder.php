<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@wms.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('Super Admin');

        $adminGudang = User::factory()->create([
            'name' => 'Admin Gudang',
            'email' => 'admin@wms.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $adminGudang->assignRole('Admin Gudang');

        $operator = User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator@wms.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $operator->assignRole('Operator');
    }
}
