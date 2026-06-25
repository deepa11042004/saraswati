<?php

namespace Modules\Patient\Services;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PatientAppointmentService
{
    public function getMyAppointments(int $patientId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Appointments may link by patient_name/email or patient_id in future
        // For now we search by patient session-linked appointments
        $patient = \App\Models\Patient::findOrFail($patientId);

        $query = Appointment::where('patient_email', $patient->email)
            ->with(['doctor', 'department']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('appointment_date', 'desc')->paginate($perPage);
    }

    public function book(int $patientId, array $data): Appointment
    {
        $patient = \App\Models\Patient::findOrFail($patientId);

        $data['patient_name']  = $patient->name;
        $data['patient_email'] = $patient->email;
        $data['patient_phone'] = $patient->phone;
        $data['patient_type']  = $data['patient_type'] ?? 'Returning Patient';
        $data['status']        = 'pending';

        return Appointment::create($data);
    }

    public function getAvailableDoctors(): Collection
    {
        return Doctor::with('department')->where('is_active', true)->orderBy('name')->get();
    }

    public function getAvailableDepartments(): Collection
    {
        return Department::where('is_active', true)->orderBy('name')->get();
    }

    public function cancelAppointment(int $patientId, int $appointmentId): Appointment
    {
        $patient     = \App\Models\Patient::findOrFail($patientId);
        $appointment = Appointment::where('id', $appointmentId)
            ->where('patient_email', $patient->email)
            ->firstOrFail();

        $appointment->update(['status' => 'cancelled']);
        return $appointment;
    }
}
