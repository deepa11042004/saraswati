<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        if ($departments->isEmpty()) {
            return; // Needs departments first
        }

        $doctors = [
            ['name' => 'Rahul Verma', 'title' => 'Chief Medical Officer', 'email' => 'rahul.verma@hospital.com', 'specialization' => 'Cardiology', 'phone' => '9876543210', 'degrees' => json_encode(['MBBS', 'MD (Cardiology)']), 'bio' => '15 Years Experience'],
            ['name' => 'Anjali Sharma', 'title' => 'Senior Surgeon', 'email' => 'anjali.sharma@hospital.com', 'specialization' => 'General Surgery', 'phone' => '9876543211', 'degrees' => json_encode(['MBBS', 'MS (General Surgery)']), 'bio' => '12 Years Experience'],
            ['name' => 'Vikram Singh', 'title' => 'Pediatrician', 'email' => 'vikram.singh@hospital.com', 'specialization' => 'Pediatrics', 'phone' => '9876543212', 'degrees' => json_encode(['MBBS', 'MD (Pediatrics)']), 'bio' => '8 Years Experience'],
            ['name' => 'Priya Patel', 'title' => 'Neurologist', 'email' => 'priya.patel@hospital.com', 'specialization' => 'Neurology', 'phone' => '9876543213', 'degrees' => json_encode(['MBBS', 'DM (Neurology)']), 'bio' => '10 Years Experience'],
            ['name' => 'Rajesh Kumar', 'title' => 'Orthopedic Surgeon', 'email' => 'rajesh.kumar@hospital.com', 'specialization' => 'Orthopedics', 'phone' => '9876543214', 'degrees' => json_encode(['MBBS', 'MS (Orthopedics)']), 'bio' => '14 Years Experience'],
        ];

        foreach ($doctors as $index => $doctorData) {
            // Assign a random department to each doctor
            $department = $departments->random();

            Doctor::updateOrCreate(
                ['email' => $doctorData['email']],
                array_merge($doctorData, [
                    'department_id' => $department->id,
                    'is_active' => true,
                    'password' => Hash::make('password'),
                ])
            );
        }
    }
}
