<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Billing::with(['patient', 'doctor']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $billings = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('admin.billings.index', compact('billings'));
    }

    public function create()
    {
        $patients = Patient::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $appointments = Appointment::orderBy('appointment_date', 'desc')->take(50)->get();
        return view('admin.billings.create', compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:Cash,Card,Insurance,Online,Other',
            'status' => 'required|in:unpaid,paid,partial,refunded',
            'billing_date' => 'required|date',
            'due_date' => 'nullable|date',
            'paid_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $amount = $validated['amount'];
        $discount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $validated['total'] = $amount - $discount + $tax;
        $validated['invoice_number'] = 'INV-' . date('Ymd') . '-' . str_pad(Billing::count() + 1, 4, '0', STR_PAD_LEFT);

        Billing::create($validated);

        return redirect()->route('admin.billings.index')->with('success', 'Billing record created successfully.');
    }

    public function show(Billing $billing)
    {
        $billing->load(['patient', 'doctor', 'appointment']);
        return view('admin.billings.show', compact('billing'));
    }

    public function edit(Billing $billing)
    {
        $patients = Patient::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        return view('admin.billings.edit', compact('billing', 'patients', 'doctors'));
    }

    public function update(Request $request, Billing $billing)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:Cash,Card,Insurance,Online,Other',
            'status' => 'required|in:unpaid,paid,partial,refunded',
            'billing_date' => 'required|date',
            'due_date' => 'nullable|date',
            'paid_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $amount = $validated['amount'];
        $discount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $validated['total'] = $amount - $discount + $tax;

        $billing->update($validated);

        return redirect()->route('admin.billings.index')->with('success', 'Billing record updated successfully.');
    }

    public function destroy(Billing $billing)
    {
        $billing->delete();
        return redirect()->route('admin.billings.index')->with('success', 'Billing record deleted successfully.');
    }
}
