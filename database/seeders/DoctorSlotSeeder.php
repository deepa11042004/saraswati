<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Modules\Core\Services\SlotGenerationService;

class DoctorSlotSeeder extends Seeder
{
    public function __construct(private SlotGenerationService $slotService) {}

    public function run(): void
    {
        $schedules = Schedule::where('is_active', true)->get();

        foreach ($schedules as $schedule) {
            $this->slotService->generateForSchedule($schedule);
        }
    }
}
