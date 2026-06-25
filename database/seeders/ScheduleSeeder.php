<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::all();

        if ($doctors->isEmpty()) {
            return;
        }

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        foreach ($doctors as $doctor) {
            foreach ($days as $day) {
                Schedule::updateOrCreate(
                    [
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'department_id' => $doctor->department_id,
                        'start_time' => '09:00:00',
                        'end_time' => '17:00:00',
                        'service_name' => 'General Consultation',
                        'room_number' => 'Rm-' . rand(100, 199),
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
