<?php

namespace Modules\Core\Services;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\DoctorSlot;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class GlobalAppointmentService
{
    /**
     * Handles the creation of an appointment from public facing forms (Web / App).
     * Auto-creates a patient profile if the phone number doesn't exist.
     * 
     * @param array $data
     * @return Appointment
     */
    public function bookAppointment(array $data): Appointment
    {
        // 1. Sanitize Phone Number
        $phone = $this->sanitizePhone($data['phone'] ?? '');

        // 1.5 Check Doctor Schedule
        $requestedDate = Carbon::parse($data['appointment_date']);
        $requestedTime = isset($data['appointment_time']) ? $data['appointment_time'] : '00:00:00';
        $dayOfWeek = $requestedDate->format('l'); // e.g., "Monday"

        $schedule = Schedule::where('doctor_id', $data['doctor_id'])
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            throw new Exception("The selected doctor is not available on " . $dayOfWeek . "s.");
        }

        // Validate time if provided
        if (isset($data['appointment_time'])) {
            $requestedTimeObj = Carbon::createFromFormat('H:i', $data['appointment_time']);
            $startTime = Carbon::createFromFormat('H:i:s', $schedule->start_time);
            $endTime = Carbon::createFromFormat('H:i:s', $schedule->end_time);

            if (!$requestedTimeObj->between($startTime, $endTime)) {
                throw new Exception("The selected doctor is only available between " . $startTime->format('h:i A') . " and " . $endTime->format('h:i A') . " on " . $dayOfWeek . "s.");
            }
        }

        // Combine date and time for storage
        $fullAppointmentDateTime = Carbon::parse($data['appointment_date'] . ' ' . $requestedTime);

        // 2. Find or Create Patient account
        $patient = Patient::where('phone', $phone)->first();

        if (!$patient) {
            $patient = Patient::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $phone,
                // Assign a dummy password for auto-created accounts that they can reset later
                'password' => bcrypt(Str::random(12)), 
                'blood_group' => $data['blood_group'] ?? null,
            ]);
        }

        // 3. Create Appointment
        $appointment = Appointment::create([
            'department_id' => $data['department_id'] ?? null,
            'doctor_id' => $data['doctor_id'],
            'patient_name' => $data['name'],
            'patient_email' => $data['email'] ?? '',
            'patient_phone' => $phone,
            'patient_type' => $data['patient'] ?? 'New Patient',
            'appointment_date' => $fullAppointmentDateTime,
            'message' => $data['message'] ?? null,
            'status' => 'pending',
        ]);

        // 4. Mark the physical slot as booked
        \App\Models\DoctorSlot::where('doctor_id', $data['doctor_id'])
            ->where('slot_datetime', $fullAppointmentDateTime)
            ->update([
                'status' => 'booked',
                'patient_id' => $patient->id
            ]);

        return $appointment;
    }

    /**
     * Cancel an appointment and release its physical slot back to "free".
     *
     * @param Appointment $appointment
     * @return Appointment
     * @throws Exception
     */
    public function cancelAppointment(Appointment $appointment): Appointment
    {
        if (in_array($appointment->status, ['cancelled', 'completed'], true)) {
            throw new Exception("This appointment cannot be cancelled (current status: {$appointment->status}).");
        }

        return DB::transaction(function () use ($appointment) {
            // Release the linked slot so it can be booked again.
            DoctorSlot::where('doctor_id', $appointment->doctor_id)
                ->where('slot_datetime', $appointment->appointment_date)
                ->where('status', 'booked')
                ->update(['status' => 'free', 'patient_id' => null]);

            $appointment->update(['status' => 'cancelled']);

            return $appointment->fresh(['doctor', 'department']);
        });
    }

    /**
     * Reschedule an appointment to a different (free) doctor slot.
     * Frees the old slot, books the new one, and updates the appointment.
     *
     * @param Appointment $appointment
     * @param int $newSlotId
     * @return Appointment
     * @throws Exception
     */
    public function rescheduleAppointment(Appointment $appointment, int $newSlotId): Appointment
    {
        if (in_array($appointment->status, ['cancelled', 'completed'], true)) {
            throw new Exception("This appointment cannot be rescheduled (current status: {$appointment->status}).");
        }

        $newSlot = DoctorSlot::with('doctor')->findOrFail($newSlotId);

        if ($newSlot->status !== 'free') {
            throw new Exception("The selected slot is no longer available.");
        }

        if ($newSlot->slot_datetime->isPast()) {
            throw new Exception("Cannot reschedule to a slot in the past.");
        }

        return DB::transaction(function () use ($appointment, $newSlot) {
            $phone   = $this->sanitizePhone($appointment->patient_phone ?? '');
            $patient = Patient::where('phone', $phone)->first();

            // Free the old slot.
            DoctorSlot::where('doctor_id', $appointment->doctor_id)
                ->where('slot_datetime', $appointment->appointment_date)
                ->where('status', 'booked')
                ->update(['status' => 'free', 'patient_id' => null]);

            // Book the new slot.
            $newSlot->update([
                'status'     => 'booked',
                'patient_id' => $patient?->id,
            ]);

            // Point the appointment at the new slot.
            $appointment->update([
                'doctor_id'        => $newSlot->doctor_id,
                'department_id'    => $newSlot->doctor->department_id ?? $appointment->department_id,
                'appointment_date' => $newSlot->slot_datetime,
                'status'           => 'pending',
            ]);

            return $appointment->fresh(['doctor', 'department']);
        });
    }

    /**
     * Sanitizes a phone number by removing +91, spaces, dashes, and brackets.
     *
     * @param string $phone
     * @return string
     */
    public function sanitizePhone(string $phone): string
    {
        // Remove spaces, dashes, and brackets
        $clean = str_replace([' ', '-', '(', ')'], '', $phone);
        
        // Remove +91 or 91 country code if it exists at the start
        if (str_starts_with($clean, '+91')) {
            $clean = substr($clean, 3);
        } elseif (str_starts_with($clean, '91') && strlen($clean) == 12) {
            $clean = substr($clean, 2);
        }
        
        return $clean;
    }
}
