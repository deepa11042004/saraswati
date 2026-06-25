<?php

namespace Modules\Patient\Http\Controllers\Web;

use Illuminate\Routing\Controller;
use Modules\Patient\Services\PatientBillingService;

class BillingController extends Controller
{
    public function __construct(private PatientBillingService $billingService) {}

    public function index()
    {
        $patientId = session('patient_id');
        $billings  = $this->billingService->getMyBillings($patientId);
        $summary   = $this->billingService->getSummary($patientId);
        return view('patient::billings.index', compact('billings', 'summary'));
    }

    public function show(int $id)
    {
        $billing = $this->billingService->getBilling(session('patient_id'), $id);
        return view('patient::billings.show', compact('billing'));
    }
}
