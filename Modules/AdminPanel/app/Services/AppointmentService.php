<?php

namespace Modules\AdminPanel\Services;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AppointmentService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Appointment::with(['doctor', 'department']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                  ->orWhere('patient_email', 'like', "%{$search}%")
                  ->orWhere('patient_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($doctorId = $request->input('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('appointment_date', $date);
        }

        return $query->orderBy('appointment_date', 'desc')->paginate($perPage)->withQueryString();
    }

    public function create(array $data): Appointment
    {
        $data['status'] = $data['status'] ?? 'pending';
        return Appointment::create($data);
    }

    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);
        return $appointment;
    }

    public function updateStatus(Appointment $appointment, string $status): Appointment
    {
        $appointment->update(['status' => $status]);
        return $appointment;
    }

    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }

    public function getActiveDoctors(): Collection
    {
        return Doctor::where('is_active', true)->orderBy('name')->get();
    }

    public function getActiveDepartments(): Collection
    {
        return Department::where('is_active', true)->orderBy('name')->get();
    }
}
