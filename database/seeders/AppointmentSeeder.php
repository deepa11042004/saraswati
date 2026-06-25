<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = Doctor::with('department')->get();

        if ($doctors->isEmpty()) {
            return;
        }

        $samples = [
            ['patient_name' => 'Amit Khanna', 'patient_email' => 'amit.khanna@example.com', 'patient_phone' => '9811000001', 'patient_type' => 'New Patient', 'status' => 'pending', 'offset' => 1, 'time' => '10:00', 'message' => 'General check-up required.'],
            ['patient_name' => 'Sunita Rao', 'patient_email' => 'sunita.rao@example.com', 'patient_phone' => '9811000002', 'patient_type' => 'Returning Patient', 'status' => 'confirmed', 'offset' => 2, 'time' => '11:30', 'message' => 'Follow-up consultation.'],
            ['patient_name' => 'Deepak Yadav', 'patient_email' => 'deepak.yadav@example.com', 'patient_phone' => '9811000003', 'patient_type' => 'Returning Patient', 'status' => 'completed', 'offset' => -3, 'time' => '09:30', 'message' => 'BP monitoring.'],
            ['patient_name' => 'Meena Gupta', 'patient_email' => 'meena.gupta@example.com', 'patient_phone' => '9811000004', 'patient_type' => 'New Patient', 'status' => 'cancelled', 'offset' => -1, 'time' => '15:00', 'message' => 'Could not make it.'],
            ['patient_name' => 'Karan Malhotra', 'patient_email' => 'karan.malhotra@example.com', 'patient_phone' => '9811000005', 'patient_type' => 'Returning Patient', 'status' => 'confirmed', 'offset' => 3, 'time' => '12:00', 'message' => 'Diabetes review.'],
        ];

        foreach ($samples as $i => $s) {
            $doctor = $doctors[$i % $doctors->count()];
            $date = now()->addDays($s['offset'])->format('Y-m-d') . ' ' . $s['time'] . ':00';

            Appointment::updateOrCreate(
                [
                    'patient_email' => $s['patient_email'],
                    'appointment_date' => $date,
                ],
                [
                    'department_id' => $doctor->department_id,
                    'doctor_id' => $doctor->id,
                    'patient_name' => $s['patient_name'],
                    'patient_phone' => $s['patient_phone'],
                    'patient_type' => $s['patient_type'],
                    'message' => $s['message'],
                    'status' => $s['status'],
                ]
            );
        }
    }
}
