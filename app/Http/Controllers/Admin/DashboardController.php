<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    public function index(): View
    {
        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'stats' => $this->dashboardService->stats(),
            'newComplaints' => $this->dashboardService->newComplaints(),
            'activities' => $this->dashboardService->recentActivities(),
            'resolution' => $this->dashboardService->resolution(),
            'complaintChart' => $this->dashboardService->monthlyComplaints(),
        ]);
    }
}
