<?php

namespace Modules\Patient\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Patient\Services\PatientAppointmentService;

class AppointmentController extends Controller
{
    public function __construct(private PatientAppointmentService $appointmentService) {}

    public function index(Request $request)
    {
        $patientId    = session('patient_id');
        $appointments = $this->appointmentService->getMyAppointments($patientId, $request->only('status'));
        return view('patient::appointments.index', compact('appointments'));
    }

    public function create()
    {
        $doctors     = $this->appointmentService->getAvailableDoctors();
        $departments = $this->appointmentService->getAvailableDepartments();
        return view('patient::appointments.create', compact('doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id'    => 'nullable|exists:departments,id',
            'doctor_id'        => 'nullable|exists:doctors,id',
            'appointment_date' => 'required|date|after:today',
            'message'          => 'nullable|string|max:500',
            'patient_type'     => 'nullable|in:New Patient,Returning Patient,Other',
        ]);

        $this->appointmentService->book(session('patient_id'), $validated);
        return redirect()->route('patient.appointments.index')->with('success', 'Appointment booked successfully!');
    }

    public function cancel(int $id)
    {
        $this->appointmentService->cancelAppointment(session('patient_id'), $id);
        return redirect()->back()->with('success', 'Appointment cancelled.');
    }
}
