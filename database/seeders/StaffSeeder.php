<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();
        $deptId = fn () => $departments->isNotEmpty() ? $departments->random()->id : null;

        $staff = [
            ['name' => 'Pooja Nurse', 'email' => 'pooja.nurse@hospital.com', 'phone' => '9822000001', 'position' => 'Head Nurse', 'employment_type' => 'Full-time', 'hire_date' => '2020-06-01', 'salary' => 35000, 'address' => 'Yamuna Nagar'],
            ['name' => 'Ramesh Lab Tech', 'email' => 'ramesh.lab@hospital.com', 'phone' => '9822000002', 'position' => 'Lab Technician', 'employment_type' => 'Full-time', 'hire_date' => '2021-02-15', 'salary' => 28000, 'address' => 'Jagadhri'],
            ['name' => 'Sneha Receptionist', 'email' => 'sneha.reception@hospital.com', 'phone' => '9822000003', 'position' => 'Receptionist', 'employment_type' => 'Full-time', 'hire_date' => '2022-08-10', 'salary' => 22000, 'address' => 'Model Town'],
            ['name' => 'Manoj Pharmacist', 'email' => 'manoj.pharma@hospital.com', 'phone' => '9822000004', 'position' => 'Pharmacist', 'employment_type' => 'Part-time', 'hire_date' => '2023-01-20', 'salary' => 30000, 'address' => 'Sector 17'],
            ['name' => 'Anil Ward Boy', 'email' => 'anil.ward@hospital.com', 'phone' => '9822000005', 'position' => 'Ward Attendant', 'employment_type' => 'Contract', 'hire_date' => '2023-05-05', 'salary' => 18000, 'address' => 'Bypass Road'],
        ];

        foreach ($staff as $member) {
            $member['department_id'] = $deptId();
            $member['is_active'] = true;
            Staff::updateOrCreate(['email' => $member['email']], $member);
        }
    }
}
