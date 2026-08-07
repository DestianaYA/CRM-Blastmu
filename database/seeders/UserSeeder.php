<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userData = [
            [
                'name' => 'Superadmin',
                'email' => 'Superadmin@gmail.com',
                'role' => 'superadmin',
                'password' => bcrypt('superadmin123'),
                'address' => 'Default Address',
            ],
            [
                'name' => 'Admin',
                'email' => 'Admin@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('admin123'),
                'address' => 'Default Address',
            ],
            [
                'name' => 'Agent',
                'email' => 'Agent@gmail.com',
                'role' => 'agent',
                'password' => bcrypt('agent123'),
                'address' => 'Default Address',
            ],
            [
                'name' => 'Client',
                'email' => 'Client@gmail.com',
                'role' => 'client',
                'password' => bcrypt('client123'),
                'address' => 'Default Address',
            ],
        ];

        foreach ($userData as $val) {

            $user = User::create([
                'name' => $val['name'],
                'email' => $val['email'],
                'password' => $val['password'],
                'role' => $val['role'],
                'address' => $val['address'],
            ]);

            // assign role spatie
            $user->assignRole($val['role']);
        }
    }
}