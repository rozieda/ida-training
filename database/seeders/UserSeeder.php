<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'user_type' => 1,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'gender' => 'male',
            'dob' => '1990-01-01',
            'race' => 'Undefined',
            'religion' => 'Undefined',
            'address' => 'Admin Street',
            'phone' => '123456789',
        ]);

        \App\Models\User::create([
            'user_type' => 2,
            'first_name' => 'HR',
            'last_name' => 'Manager',
            'email' => 'hr@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'gender' => 'female',
            'dob' => '1992-05-15',
            'race' => 'Undefined',
            'religion' => 'Undefined',
            'address' => 'HR Avenue',
            'phone' => '987654321',
        ]);

        \App\Models\User::create([
            'user_type' => 3,
            'first_name' => 'Employee',
            'last_name' => 'One',
            'email' => 'employee@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'gender' => 'male',
            'dob' => '1995-10-20',
            'race' => 'Undefined',
            'religion' => 'Undefined',
            'address' => 'Employee Lane',
            'phone' => '456789123',
        ]);
    }
}
