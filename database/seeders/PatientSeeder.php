<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['name' => 'Amit Khanna', 'email' => 'amit.khanna@example.com', 'phone' => '9811000001', 'gender' => 'Male', 'date_of_birth' => '1988-04-12', 'blood_group' => 'B+', 'address' => 'Sector 17, Yamuna Nagar', 'emergency_contact_name' => 'Ritu Khanna', 'emergency_contact_phone' => '9811000010'],
            ['name' => 'Sunita Rao', 'email' => 'sunita.rao@example.com', 'phone' => '9811000002', 'gender' => 'Female', 'date_of_birth' => '1992-09-23', 'blood_group' => 'O+', 'address' => 'Model Town, Yamuna Nagar', 'allergies' => 'Penicillin', 'emergency_contact_name' => 'Mahesh Rao', 'emergency_contact_phone' => '9811000011'],
            ['name' => 'Deepak Yadav', 'email' => 'deepak.yadav@example.com', 'phone' => '9811000003', 'gender' => 'Male', 'date_of_birth' => '1975-01-05', 'blood_group' => 'A+', 'address' => 'Jagadhri, Yamuna Nagar', 'medical_history' => 'Hypertension', 'emergency_contact_name' => 'Pooja Yadav', 'emergency_contact_phone' => '9811000012'],
            ['name' => 'Meena Gupta', 'email' => 'meena.gupta@example.com', 'phone' => '9811000004', 'gender' => 'Female', 'date_of_birth' => '2000-12-30', 'blood_group' => 'AB+', 'address' => 'Bypass Road, Yamuna Nagar', 'emergency_contact_name' => 'Rohit Gupta', 'emergency_contact_phone' => '9811000013'],
            ['name' => 'Karan Malhotra', 'email' => 'karan.malhotra@example.com', 'phone' => '9811000005', 'gender' => 'Male', 'date_of_birth' => '1983-07-18', 'blood_group' => 'O-', 'address' => 'Kamani Chowk, Yamuna Nagar', 'medical_history' => 'Diabetes Type 2', 'emergency_contact_name' => 'Neha Malhotra', 'emergency_contact_phone' => '9811000014'],
        ];

        foreach ($patients as $patient) {
            $patient['is_active'] = true;
            Patient::updateOrCreate(['email' => $patient['email']], $patient);
        }
    }
}
