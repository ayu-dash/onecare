<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tenant = $user->tenant()->with('unit')->first();

        $complaintsQuery = Complaint::query()->where('tenant_id', $tenant?->id ?? 0);

        $stats = [
            'total' => (clone $complaintsQuery)->count(),
            'menunggu' => (clone $complaintsQuery)->where('status', ComplaintStatus::Menunggu->value)->count(),
            'diproses' => (clone $complaintsQuery)->whereIn('status', [ComplaintStatus::Diproses->value, ComplaintStatus::Ditugaskan->value])->count(),
            'selesai' => (clone $complaintsQuery)->where('status', ComplaintStatus::Selesai->value)->count(),
        ];

        $recentComplaints = (clone $complaintsQuery)
            ->latest('tanggal_lapor')
            ->limit(4)
            ->get();

        return view('tenant.dashboard', [
            'title' => 'Dashboard',
            'tenant' => $tenant,
            'stats' => $stats,
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
