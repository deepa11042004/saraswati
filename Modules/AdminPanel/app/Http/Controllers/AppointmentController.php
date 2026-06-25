<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\AppointmentService;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentService $appointmentService) {}

    public function index(Request $request)
    {
        $appointments = $this->appointmentService->list($request);
        $doctors      = $this->appointmentService->getActiveDoctors();
        $departments  = $this->appointmentService->getActiveDepartments();
        return view('adminpanel::appointments.index', compact('appointments', 'doctors', 'departments'));
    }

    public function create()
    {
        $doctors     = $this->appointmentService->getActiveDoctors();
        $departments = $this->appointmentService->getActiveDepartments();
        return view('adminpanel::appointments.create', compact('doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id'  => 'nullable|exists:departments,id',
            'doctor_id'      => 'nullable|exists:doctors,id',
            'patient_name'   => 'required|string|max:255',
            'patient_email'  => 'required|email|max:255',
            'patient_phone'  => 'required|string|max:50',
            'patient_type'   => 'required|in:New Patient,Returning Patient,Other',
            'appointment_date' => 'required|date',
            'message'        => 'nullable|string',
            'status'         => 'nullable|in:pending,confirmed,cancelled,completed',
        ]);

        $this->appointmentService->create($validated);
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['doctor', 'department']);
        return view('adminpanel::appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $doctors     = $this->appointmentService->getActiveDoctors();
        $departments = $this->appointmentService->getActiveDepartments();
        return view('adminpanel::appointments.edit', compact('appointment', 'doctors', 'departments'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'department_id'    => 'nullable|exists:departments,id',
            'doctor_id'        => 'nullable|exists:doctors,id',
            'patient_name'     => 'required|string|max:255',
            'patient_email'    => 'required|email|max:255',
            'patient_phone'    => 'required|string|max:50',
            'patient_type'     => 'required|in:New Patient,Returning Patient,Other',
            'appointment_date' => 'required|date',
            'message'          => 'nullable|string',
            'status'           => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $this->appointmentService->update($appointment, $validated);
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->appointmentService->delete($appointment);
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment deleted successfully.');
    }
}
