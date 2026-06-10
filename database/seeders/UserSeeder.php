<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@crm.com',
            'password' => Hash::make('password'),
            'phone' => '1234567890',
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@crm.com',
            'password' => Hash::make('password'),
            'phone' => '1234567891',
            'role' => 'manager',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@crm.com',
            'password' => Hash::make('password'),
            'phone' => '1234567892',
            'role' => 'employee',
            'is_active' => true,
        ]);
    }
}
