<?php

namespace Modules\Patient\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Patient\Services\PatientAppointmentService;
use Modules\Patient\Services\PatientBillingService;
use Modules\Patient\Services\PatientProfileService;

class DashboardController extends Controller
{
    public function __construct(
        private PatientProfileService $profileService,
        private PatientAppointmentService $appointmentService,
        private PatientBillingService $billingService,
    ) {}

    public function index()
    {
        $patientId   = session('patient_id');
        $patient     = $this->profileService->getProfile($patientId);
        $appointments = $this->appointmentService->getMyAppointments($patientId, [], 5);
        $billingSummary = $this->billingService->getSummary($patientId);

        return view('patient::dashboard', compact('patient', 'appointments', 'billingSummary'));
    }
}
