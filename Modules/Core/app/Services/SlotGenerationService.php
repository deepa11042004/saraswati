<?php

namespace Modules\Core\Services;

use App\Models\DoctorSlot;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SlotGenerationService
{
    /**
     * Generate slots for a specific schedule shift for the next X days.
     */
    public function generateForSchedule(Schedule $schedule, int $days = 14)
    {
        // 1. Cleanup future 'free' slots for this doctor/schedule to avoid duplicates or outdated slots
        DoctorSlot::where('schedule_id', $schedule->id)
            ->where('status', 'free')
            ->where('slot_datetime', '>=', now())
            ->delete();

        $slotsToCreate = [];
        $startDate = now()->startOfDay();
        $endDate = now()->addDays($days)->endOfDay();

        $slotDuration = (int) ($schedule->slot_duration ?? 15);
        if ($slotDuration < 1) {
            $slotDuration = 15;
        }
        $dayOfWeek = $schedule->day_of_week;

        // Iterate through each day in the range
        $currentDate = clone $startDate;
        while ($currentDate->lessThanOrEqualTo($endDate)) {
            // If the day matches the schedule's day_of_week
            if ($currentDate->format('l') === $dayOfWeek) {
                $startTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $schedule->start_time);
                $endTime = Carbon::parse($currentDate->format('Y-m-d') . ' ' . $schedule->end_time);

                $currentSlotTime = clone $startTime;
                while ($currentSlotTime->lessThan($endTime)) {
                    // Check if a slot already exists (e.g. booked) to avoid overwriting
                    $exists = DoctorSlot::where('doctor_id', $schedule->doctor_id)
                        ->where('slot_datetime', $currentSlotTime)
                        ->exists();

                    if (!$exists) {
                        $slotsToCreate[] = [
                            'doctor_id' => $schedule->doctor_id,
                            'schedule_id' => $schedule->id,
                            'slot_datetime' => $currentSlotTime->format('Y-m-d H:i:s'),
                            'status' => 'free',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                    $currentSlotTime->addMinutes($slotDuration);
                }
            }
            $currentDate->addDay();
        }

        if (!empty($slotsToCreate)) {
            // Bulk insert for performance
            DoctorSlot::insert($slotsToCreate);
        }
    }

    /**
     * Refresh all slots for all active schedules.
     */
    public function refreshAll()
    {
        $schedules = Schedule::where('is_active', true)->get();
        foreach ($schedules as $schedule) {
            $this->generateForSchedule($schedule);
        }
    }
}
