<?php

namespace App\Http\Controllers\Teknisi;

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
        $technician = $user->technician()->first();

        $base = Complaint::query()->where('technician_id', $technician?->id ?? 0);

        $stats = [
            'total' => (clone $base)->count(),
            'menunggu' => (clone $base)->whereIn('status', [ComplaintStatus::Menunggu->value, ComplaintStatus::Ditugaskan->value])->count(),
            'diproses' => (clone $base)->where('status', ComplaintStatus::Diproses->value)->count(),
            'selesai' => (clone $base)->where('status', ComplaintStatus::Selesai->value)->count(),
        ];

        $tugas = (clone $base)
            ->with(['tenant.user', 'unit'])
            ->latest('tanggal_lapor')
            ->limit(5)
            ->get();

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthBase = (clone $base)->whereBetween('tanggal_lapor', [$monthStart, $monthEnd]);
        $totalBulan = (clone $monthBase)->count();
        $selesaiBulan = (clone $monthBase)->where('status', ComplaintStatus::Selesai->value)->get();
        $tepat = $selesaiBulan->filter(function ($c) {
            $selesaiAt = $c->histories()->where('status', ComplaintStatus::Selesai->value)->latest()->value('created_at');
            $start = $c->tanggal_lapor ?? $c->created_at;
            if (! $selesaiAt || ! $start) {
                return false;
            }

            return $start->diffInMinutes($selesaiAt) <= 240;
        })->count();
        $durasiMenit = $selesaiBulan->map(function ($c) {
            $selesaiAt = $c->histories()->where('status', ComplaintStatus::Selesai->value)->latest()->value('created_at');
            $start = $c->tanggal_lapor ?? $c->created_at;
            if (! $selesaiAt || ! $start) {
                return null;
            }

            return $start->diffInMinutes($selesaiAt);
        })->filter()->avg();

        $kinerja = [
            'total' => $totalBulan,
            'tepat' => $tepat,
            'ketepatan' => $totalBulan > 0 ? (int) round(($tepat / max(1, $selesaiBulan->count())) * 100) : 0,
            'durasi' => $durasiMenit ? round($durasiMenit / 60, 1).' Jam' : '-',
        ];

        return view('teknisi.dashboard', [
            'title' => 'Dashboard',
            'technician' => $technician,
            'stats' => $stats,
            'tugas' => $tugas,
            'kinerja' => $kinerja,
        ]);
    }
}
