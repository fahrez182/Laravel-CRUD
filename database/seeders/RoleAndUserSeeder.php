<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Permission (Izin)
        Permission::firstOrCreate(['name' => 'view products']);
        Permission::firstOrCreate(['name' => 'edit products']);
        Permission::firstOrCreate(['name' => 'create products']);
        Permission::firstOrCreate(['name' => 'delete products']);

        // 2. Buat Role dan Berikan Permission

        // Manager: Bisa semua (CRUD)
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo(Permission::all());

        // Staff: Hanya bisa View
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $staffRole->givePermissionTo(['view products']);

        // 3. Buat User dan Hubungkan dengan Role

        // User Manager
        $manager = User::firstOrCreate([
            'name' => 'Manager User',
            'email' => 'manager@wastukancana.com',
            'password' => Hash::make('12345678'),
        ]);
        $manager->assignRole($managerRole);

        // User Staff
        $staff = User::firstOrCreate([
            'name' => 'Staff User',
            'email' => 'staff@wastukancana.com',
            'password' => Hash::make('12345678'),
        ]);
        $staff->assignRole($staffRole);
    }
}
