<?php

namespace Modules\AdminPanel\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        $stats               = $this->dashboardService->getStats();
        $recentAppointments  = $this->dashboardService->getRecentAppointments();
        $recentMessages      = $this->dashboardService->getRecentMessages();
        $recentBillings      = $this->dashboardService->getRecentBillings();
        $monthlyAppointments = $this->dashboardService->getMonthlyAppointments();

        return view('adminpanel::dashboard', compact(
            'stats', 'recentAppointments', 'recentMessages', 'recentBillings', 'monthlyAppointments'
        ));
    }
}
