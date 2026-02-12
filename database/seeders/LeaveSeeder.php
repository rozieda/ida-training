<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::where('user_type', 1)->first();
        $employee = \App\Models\User::where('user_type', 3)->first();

        \App\Models\Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'Annual Leave',
            'begin_date' => '2024-03-01',
            'end_date' => '2024-03-03',
            'number_leave' => 3,
            'is_approved' => true,
            'approved_by' => $admin->id,
        ]);

        \App\Models\Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'Sick Leave',
            'begin_date' => '2024-01-10',
            'end_date' => '2024-01-10',
            'number_leave' => 1,
            'is_approved' => false,
            'approved_by' => $admin->id,
        ]);
    }
}
