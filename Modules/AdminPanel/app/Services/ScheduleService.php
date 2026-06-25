<?php

namespace Modules\AdminPanel\Services;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

use Modules\Core\Services\SlotGenerationService;

class ScheduleService
{
    public function __construct(private SlotGenerationService $slotService) {}

    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Schedule::with(['doctor', 'department']);

        if ($doctorId = $request->input('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($day = $request->input('day_of_week')) {
            $query->where('day_of_week', $day);
        }

        return $query->orderBy('day_of_week')->paginate($perPage)->withQueryString();
    }

    public function getActiveDoctors(): Collection
    {
        return Doctor::where('is_active', true)->orderBy('name')->get();
    }

    public function getActiveDepartments(): Collection
    {
        return Department::where('is_active', true)->orderBy('name')->get();
    }

    public function create(array $data): Schedule
    {
        $schedule = Schedule::create($data);
        $this->slotService->generateForSchedule($schedule);
        return $schedule;
    }

    public function update(Schedule $schedule, array $data): Schedule
    {
        $schedule->update($data);
        $this->slotService->generateForSchedule($schedule);
        return $schedule;
    }

    public function delete(Schedule $schedule): void
    {
        // Cleanup slots when schedule is deleted
        \App\Models\DoctorSlot::where('schedule_id', $schedule->id)->delete();
        $schedule->delete();
    }
}
