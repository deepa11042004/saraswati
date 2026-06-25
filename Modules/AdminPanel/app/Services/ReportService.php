<?php

namespace Modules\AdminPanel\Services;

use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Support\Collection;

class ReportService
{
    public function getAppointmentStats(int $year = null): array
    {
        $year = $year ?? date('Y');

        $monthly = Appointment::selectRaw('MONTH(appointment_date) as month, COUNT(*) as count')
            ->whereYear('appointment_date', $year)
            ->groupByRaw('MONTH(appointment_date)')
            ->pluck('count', 'month')
            ->toArray();

        $byStatus = Appointment::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $byDepartment = Appointment::with('department')
            ->selectRaw('department_id, COUNT(*) as count')
            ->groupBy('department_id')
            ->orderByDesc('count')
            ->take(10)
            ->get();

        return compact('monthly', 'byStatus', 'byDepartment');
    }

    public function getRevenueStats(int $year = null): array
    {
        $year = $year ?? date('Y');

        $monthly = Billing::selectRaw('MONTH(billing_date) as month, SUM(total) as total')
            ->whereYear('billing_date', $year)
            ->groupByRaw('MONTH(billing_date)')
            ->pluck('total', 'month')
            ->toArray();

        $totalRevenue  = Billing::where('status', 'paid')->sum('total');
        $pendingAmount = Billing::where('status', 'unpaid')->sum('total');

        $byMethod = Billing::selectRaw('payment_method, SUM(total) as total')
            ->where('status', 'paid')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        return compact('monthly', 'totalRevenue', 'pendingAmount', 'byMethod');
    }

    public function getDoctorStats(): Collection
    {
        return Doctor::with('department')
            ->withCount('appointments')
            ->orderByDesc('appointments_count')
            ->get();
    }

    public function getDepartmentStats(): Collection
    {
        return Department::withCount(['appointments', 'doctors'])
            ->orderByDesc('appointments_count')
            ->get();
    }
}
