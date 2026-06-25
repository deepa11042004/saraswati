<?php

namespace Modules\Doctor\Services;

use App\Models\Appointment;
use Illuminate\Pagination\LengthAwarePaginator;

class DoctorAppointmentService
{
    public function getMyAppointments(int $doctorId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Appointment::where('doctor_id', $doctorId)
            ->with('department');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date'])) {
            $query->whereDate('appointment_date', $filters['date']);
        }

        return $query->orderBy('appointment_date', 'desc')->paginate($perPage);
    }

    public function getAppointment(int $doctorId, int $appointmentId): Appointment
    {
        return Appointment::where('id', $appointmentId)
            ->where('doctor_id', $doctorId)
            ->with('department')
            ->firstOrFail();
    }

    public function updateStatus(int $doctorId, int $appointmentId, string $status): Appointment
    {
        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $doctorId)
            ->firstOrFail();

        $appointment->update(['status' => $status]);
        return $appointment;
    }

    public function getTodaysAppointments(int $doctorId): \Illuminate\Database\Eloquent\Collection
    {
        return Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', today())
            ->with('department')
            ->orderBy('appointment_date')
            ->get();
    }

    public function getStats(int $doctorId): array
    {
        return [
            'total'     => Appointment::where('doctor_id', $doctorId)->count(),
            'today'     => Appointment::where('doctor_id', $doctorId)->whereDate('appointment_date', today())->count(),
            'pending'   => Appointment::where('doctor_id', $doctorId)->where('status', 'pending')->count(),
            'confirmed' => Appointment::where('doctor_id', $doctorId)->where('status', 'confirmed')->count(),
            'completed' => Appointment::where('doctor_id', $doctorId)->where('status', 'completed')->count(),
        ];
    }
}
