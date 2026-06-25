<?php

namespace Modules\AdminPanel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\ReportService;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index()
    {
        return view('adminpanel::reports.index');
    }

    public function appointments(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $stats = $this->reportService->getAppointmentStats($year);
        return view('adminpanel::reports.appointments', compact('stats', 'year'));
    }

    public function revenue(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $stats = $this->reportService->getRevenueStats($year);
        return view('adminpanel::reports.revenue', compact('stats', 'year'));
    }

    public function doctors()
    {
        $doctors = $this->reportService->getDoctorStats();
        return view('adminpanel::reports.doctors', compact('doctors'));
    }

    public function departments()
    {
        $departments = $this->reportService->getDepartmentStats();
        return view('adminpanel::reports.departments', compact('departments'));
    }
}
