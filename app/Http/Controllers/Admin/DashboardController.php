<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_patients' => Patient::count(),
            'total_doctors' => Doctor::count(),
            'total_staff' => Staff::count(),
            'total_departments' => Department::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'total_revenue' => Billing::where('status', 'paid')->sum('total'),
            'pending_payments' => Billing::where('status', 'unpaid')->sum('total'),
        ];

        $recentAppointments = Appointment::with(['doctor', 'department'])
            ->orderBy('created_at', 'desc')->take(5)->get();

        $recentMessages = ContactMessage::orderBy('created_at', 'desc')->take(5)->get();

        $recentBillings = Billing::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')->take(5)->get();

        $monthlyAppointments = Appointment::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupByRaw('MONTH(created_at)')
            ->pluck('count', 'month')->toArray();

        return view('admin.dashboard', compact(
            'stats', 'recentAppointments', 'recentMessages', 'recentBillings', 'monthlyAppointments'
        ));
    }
}
