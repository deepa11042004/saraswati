<?php

namespace Modules\Doctor\Services;

use App\Models\Schedule;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DoctorScheduleService
{
    public function getMySchedules(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return Schedule::where('doctor_id', $doctorId)
            ->with('department')
            ->orderBy('day_of_week')
            ->paginate($perPage);
    }

    public function getMySchedulesList(int $doctorId): Collection
    {
        return Schedule::where('doctor_id', $doctorId)
            ->with('department')
            ->orderBy('day_of_week')
            ->get();
    }

    public function create(int $doctorId, array $data): Schedule
    {
        $data['doctor_id'] = $doctorId;
        return Schedule::create($data);
    }

    public function update(int $doctorId, int $scheduleId, array $data): Schedule
    {
        $schedule = Schedule::where('id', $scheduleId)
            ->where('doctor_id', $doctorId)
            ->firstOrFail();
        $schedule->update($data);
        return $schedule;
    }

    public function delete(int $doctorId, int $scheduleId): void
    {
        $schedule = Schedule::where('id', $scheduleId)
            ->where('doctor_id', $doctorId)
            ->firstOrFail();
        $schedule->delete();
    }
}
