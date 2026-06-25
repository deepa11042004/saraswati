<?php

namespace Modules\Doctor\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorAppointmentService;
use Modules\Doctor\Services\DoctorProfileService;
use Modules\Doctor\Services\DoctorScheduleService;

class DashboardController extends Controller
{
    public function __construct(
        private DoctorAppointmentService $appointmentService,
        private DoctorProfileService $profileService,
        private DoctorScheduleService $scheduleService,
    ) {}

    public function index()
    {
        $doctorId = session('doctor_id');
        $doctor   = $this->profileService->getProfile($doctorId);
        $stats    = $this->appointmentService->getStats($doctorId);
        $today    = $this->appointmentService->getTodaysAppointments($doctorId);
        $schedules = $this->scheduleService->getMySchedulesList($doctorId);

        return view('doctor::dashboard', compact('doctor', 'stats', 'today', 'schedules'));
    }
}
