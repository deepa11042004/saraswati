<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\BillingService;

class BillingController extends Controller
{
    public function __construct(private BillingService $billingService) {}

    public function index(Request $request)
    {
        $billings = $this->billingService->list($request);
        return view('adminpanel::billings.index', compact('billings'));
    }

    public function create()
    {
        $patients     = $this->billingService->getActivePatients();
        $doctors      = $this->billingService->getActiveDoctors();
        $appointments = $this->billingService->getRecentAppointments();
        return view('adminpanel::billings.create', compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'     => 'nullable|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'doctor_id'      => 'nullable|exists:doctors,id',
            'description'    => 'nullable|string',
            'amount'         => 'required|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
            'tax'            => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:Cash,Card,Insurance,Online,Other',
            'status'         => 'required|in:unpaid,paid,partial,refunded',
            'billing_date'   => 'required|date',
            'due_date'       => 'nullable|date',
            'paid_date'      => 'nullable|date',
            'notes'          => 'nullable|string',
        ]);

        $this->billingService->create($validated);
        return redirect()->route('admin.billings.index')->with('success', 'Billing record created successfully.');
    }

    public function show(Billing $billing)
    {
        $billing->load(['patient', 'doctor', 'appointment']);
        return view('adminpanel::billings.show', compact('billing'));
    }

    public function edit(Billing $billing)
    {
        $patients = $this->billingService->getActivePatients();
        $doctors  = $this->billingService->getActiveDoctors();
        return view('adminpanel::billings.edit', compact('billing', 'patients', 'doctors'));
    }

    public function update(Request $request, Billing $billing)
    {
        $validated = $request->validate([
            'patient_id'     => 'nullable|exists:patients,id',
            'doctor_id'      => 'nullable|exists:doctors,id',
            'description'    => 'nullable|string',
            'amount'         => 'required|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
            'tax'            => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:Cash,Card,Insurance,Online,Other',
            'status'         => 'required|in:unpaid,paid,partial,refunded',
            'billing_date'   => 'required|date',
            'due_date'       => 'nullable|date',
            'paid_date'      => 'nullable|date',
            'notes'          => 'nullable|string',
        ]);

        $this->billingService->update($billing, $validated);
        return redirect()->route('admin.billings.index')->with('success', 'Billing record updated successfully.');
    }

    public function destroy(Billing $billing)
    {
        $this->billingService->delete($billing);
        return redirect()->route('admin.billings.index')->with('success', 'Billing record deleted successfully.');
    }
}
