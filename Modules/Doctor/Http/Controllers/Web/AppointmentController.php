<?php

namespace Modules\Doctor\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorAppointmentService;

class AppointmentController extends Controller
{
    public function __construct(private DoctorAppointmentService $appointmentService) {}

    public function index(Request $request)
    {
        $doctorId     = session('doctor_id');
        $appointments = $this->appointmentService->getMyAppointments($doctorId, $request->only(['status', 'date']));
        return view('doctor::appointments.index', compact('appointments'));
    }

    public function show(int $id)
    {
        $appointment = $this->appointmentService->getAppointment(session('doctor_id'), $id);
        return view('doctor::appointments.show', compact('appointment'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        $appointment = $this->appointmentService->updateStatus(session('doctor_id'), $id, $request->status);
        return redirect()->back()->with('success', 'Appointment status updated.');
    }
}
