<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmploymentDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::where('user_type', 1)->first();
        $hr = \App\Models\User::where('user_type', 2)->first();
        $employee = \App\Models\User::where('user_type', 3)->first();

        $itDept = \App\Models\Department::where('name', 'IT Department')->first();
        $hrDept = \App\Models\Department::where('name', 'HR Department')->first();

        \App\Models\EmploymentDetail::create([
            'user_id' => $admin->id,
            'department_id' => $itDept->id,
            'salary' => 8000.00,
            'epf_no' => 'EPF1234567890',
            'socso_nu' => 'SOC1234567890',
            'taxid' => 'TAX12345678',
            'number_holiday_leave' => 20,
            'number_sick_leave' => 14,
        ]);

        \App\Models\EmploymentDetail::create([
            'user_id' => $hr->id,
            'department_id' => $hrDept->id,
            'salary' => 6000.00,
            'epf_no' => 'EPF9876543210',
            'socso_nu' => 'SOC9876543210',
            'taxid' => 'TAX98765432',
            'number_holiday_leave' => 18,
            'number_sick_leave' => 14,
        ]);

        \App\Models\EmploymentDetail::create([
            'user_id' => $employee->id,
            'department_id' => $itDept->id,
            'salary' => 4500.00,
            'epf_no' => 'EPF4567890123',
            'socso_nu' => 'SOC4567890123',
            'taxid' => 'TAX45678901',
            'number_holiday_leave' => 15,
            'number_sick_leave' => 14,
        ]);
    }
}
