<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\PatientService;

class PatientController extends Controller
{
    public function __construct(private PatientService $patientService) {}

    public function index(Request $request)
    {
        $patients = $this->patientService->list($request);
        return view('adminpanel::patients.index', compact('patients'));
    }

    public function create()
    {
        return view('adminpanel::patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'nullable|email|max:255',
            'phone'                   => 'required|string|max:50',
            'gender'                  => 'nullable|in:Male,Female,Other',
            'date_of_birth'           => 'nullable|date',
            'address'                 => 'nullable|string',
            'blood_group'             => 'nullable|string|max:10',
            'medical_history'         => 'nullable|string',
            'allergies'               => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->patientService->create($validated);
        return redirect()->route('admin.patients.index')->with('success', 'Patient created successfully.');
    }

    public function show(Patient $patient)
    {
        $patient = $this->patientService->findWithRelations($patient);
        return view('adminpanel::patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('adminpanel::patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'nullable|email|max:255',
            'phone'                   => 'required|string|max:50',
            'gender'                  => 'nullable|in:Male,Female,Other',
            'date_of_birth'           => 'nullable|date',
            'address'                 => 'nullable|string',
            'blood_group'             => 'nullable|string|max:10',
            'medical_history'         => 'nullable|string',
            'allergies'               => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->patientService->update($patient, $validated);
        return redirect()->route('admin.patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $this->patientService->delete($patient);
        return redirect()->route('admin.patients.index')->with('success', 'Patient deleted successfully.');
    }
}
