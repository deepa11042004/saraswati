<?php

namespace Modules\Website\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Modules\Core\Services\GlobalAppointmentService;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Appointment;
use Carbon\Carbon;

class WebsiteController extends Controller
{
    private GlobalAppointmentService $appointmentService;

    public function __construct(GlobalAppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    public function index()
    {
        $departments = Department::all();
        $doctors = Doctor::where('is_active', true)->get();
        $sidebarSchedules = Schedule::where('is_active', true)
            ->orderBy('day_of_week')
            ->get()
            ->unique('day_of_week');

        return view('website::index', compact('departments', 'doctors', 'sidebarSchedules'));
    }

    public function getSlots(Doctor $doctor, Request $request)
    {
        $date = $request->get('date');
        if (!$date) {
            return response()->json(['status' => 'error', 'message' => 'Date is required']);
        }

        // Fetch slots from the doctor_slots table
        $query = \App\Models\DoctorSlot::where('doctor_id', $doctor->id)
            ->whereDate('slot_datetime', $date);

        // If today, only show future slots
        if ($date == date('Y-m-d')) {
            $query->where('slot_datetime', '>', now());
        }

        $slots = $query->orderBy('slot_datetime')->get();

        if ($slots->isEmpty()) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $formattedSlots = $slots->map(function ($slot) {
            return [
                'time' => $slot->slot_datetime->format('H:i'),
                'available' => $slot->status === 'free'
            ];
        });

        return response()->json(['status' => 'success', 'data' => $formattedSlots]);
    }

    public function about()
    {
        return view('website::about');
    }

    public function services()
    {
        return view('website::services');
    }

    public function doctors()
    {
        $doctors = Doctor::with('department')->where('is_active', true)->get();
        return view('website::doctors', compact('doctors'));
    }

    public function doctorProfile(Doctor $doctor)
    {
        $doctor->load('department', 'schedules'); // Ensure relationships are loaded if needed
        return view('website::doctor-profile', compact('doctor'));
    }

    public function schedule()
    {
        $schedules = Schedule::with(['doctor', 'department'])
            ->where('is_active', true)
            ->get()
            ->groupBy('day_of_week');

        return view('website::schedule', compact('schedules'));
    }

    public function appointment()
    {
        $departments = Department::all();
        $doctors = Doctor::where('is_active', true)->get();
        // Just for the sidebar, we can show a summary or first few schedules
        $sidebarSchedules = Schedule::where('is_active', true)
            ->orderBy('day_of_week')
            ->get()
            ->unique('day_of_week');

        return view('website::appointment', compact('departments', 'doctors', 'sidebarSchedules'));
    }

    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'doctor_id' => 'required|exists:doctors,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|string',
            'message' => 'nullable|string',
        ]);

        $validated['reason'] = $validated['message'] ?? 'General Consultation';

        try {
            $this->appointmentService->bookAppointment($validated);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        return redirect()->back()->with('success', 'Appointment Request Sent Successfully!');
    }

    public function faq()
    {
        return view('website::faq');
    }

    public function privacyPolicy()
    {
        return view('website::privacy-policy');
    }

    public function deleteAccount()
    {
        return view('website::delete-account');
    }

    public function gallery()
    {
        $images = \App\Models\Gallery::where('is_active', true)->orderBy('created_at', 'desc')->get();
        return view('website::gallery', compact('images'));
    }

    public function contact()
    {
        return view('website::contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'patient' => 'required|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'patient_type' => $validated['patient'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        return redirect()->back()->with('success', 'Your message has been successfully sent!');
    }

    public function lab()
    {
        // Avoid calling the app's own API endpoint via HTTP to prevent self-request timeout.
        $packages = \App\Models\LabPackage::orderBy('id')->get()->map(function ($package) {
            return [
                'id' => $package->id,
                'code' => $package->code,
                'label' => $package->label,
                'price' => $package->price,
                'tests' => $package->tests,
            ];
        })->toArray();

        $tests = collect($packages)->pluck('tests')->flatten()->unique()->values()->all();

        if (empty($packages)) {
            // provide default fallback for frontend safety
            $packages = [
                ['id' => '1.0', 'label' => 'Package 1.0', 'price' => 1500, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes']],
                ['id' => '1.1', 'label' => 'Package 1.1', 'price' => 1850, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes', 'Thyroid profile']],
                ['id' => '1.2', 'label' => 'Package 1.2', 'price' => 2150, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes', 'Thyroid profile', 'Hba1c']],
            ];
            $tests = collect($packages)->pluck('tests')->flatten()->unique()->values()->all();
        }

        return view('website::lab', compact('packages', 'tests'));
    }

    public function storeLab(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'package' => 'nullable|string|max:50',
            'tests' => 'nullable|array',
            'tests.*' => 'string|max:255',
            'notes' => 'nullable|string',
            'prescription' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'package' => $validated['package'] ?? null,
            'tests' => $validated['tests'] ?? [],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ];

        if ($request->hasFile('prescription')) {
            $payload['prescription_path'] = $request->file('prescription')->store('lab-prescriptions', 'public');
        }

        \App\Models\LabRequest::create($payload);

        return redirect()->back()->with('success', 'Lab request submitted successfully. We will contact you soon.');
    }

    public function pharmacy()
    {
        return view('website::pharmacy');
    }

    public function storePharmacy(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'items' => 'nullable|string',
            'notes' => 'nullable|string',
            'prescription' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'items' => $validated['items'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ];

        if ($request->hasFile('prescription')) {
            $payload['prescription_path'] = $request->file('prescription')->store('pharmacy-prescriptions', 'public');
        }

        \App\Models\PharmacyRequest::create($payload);

        return redirect()->back()->with('success', 'Pharmacy request submitted successfully. We will contact you soon.');
    }

    public function getAvailability(Doctor $doctor)
    {
        $schedules = $doctor->schedules()
            ->where('is_active', true)
            ->get(['day_of_week', 'start_time', 'end_time']);

        return response()->json([
            'status' => 'success',
            'data' => $schedules
        ]);
    }
}
