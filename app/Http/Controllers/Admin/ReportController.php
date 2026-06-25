<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function appointments(Request $request)
    {
        $query = Appointment::with(['doctor', 'department']);

        if ($from = $request->input('from_date')) {
            $query->whereDate('appointment_date', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('appointment_date', '<=', $to);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(20)->withQueryString();

        $summary = [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'confirmed' => (clone $query)->where('status', 'confirmed')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
        ];

        return view('admin.reports.appointments', compact('appointments', 'summary'));
    }

    public function revenue(Request $request)
    {
        $query = Billing::with(['patient', 'doctor']);

        if ($from = $request->input('from_date')) {
            $query->whereDate('billing_date', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('billing_date', '<=', $to);
        }

        $billings = $query->orderBy('billing_date', 'desc')->paginate(20)->withQueryString();

        $summary = [
            'total_billed' => (clone $query)->sum('total'),
            'total_paid' => (clone $query)->where('status', 'paid')->sum('total'),
            'total_unpaid' => (clone $query)->where('status', 'unpaid')->sum('total'),
            'total_partial' => (clone $query)->where('status', 'partial')->sum('total'),
        ];

        return view('admin.reports.revenue', compact('billings', 'summary'));
    }

    public function doctors()
    {
        $doctors = Doctor::withCount('appointments')
            ->with('department')
            ->orderBy('appointments_count', 'desc')
            ->get();

        return view('admin.reports.doctors', compact('doctors'));
    }

    public function departments()
    {
        $departments = Department::withCount(['doctors', 'appointments'])
            ->orderBy('appointments_count', 'desc')
            ->get();

        return view('admin.reports.departments', compact('departments'));
    }
}
