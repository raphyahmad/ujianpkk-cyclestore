<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $superAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin']);
        $staff = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'staff']);
        $customer = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'customer']);

        // Create super admin user
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@cyclestore.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        if (!$user->hasRole($superAdmin)) {
            $user->assignRole($superAdmin);
        }
    }
}
