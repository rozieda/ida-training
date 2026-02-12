<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::where('user_type', 1)->first();
        $hr = \App\Models\User::where('user_type', 2)->first();

        \App\Models\Department::create([
            'name' => 'IT Department',
            'location' => 'Block A, Level 2',
            'manager_id' => $admin->id,
        ]);

        \App\Models\Department::create([
            'name' => 'HR Department',
            'location' => 'Block B, Level 1',
            'manager_id' => $hr->id,
        ]);
    }
}
