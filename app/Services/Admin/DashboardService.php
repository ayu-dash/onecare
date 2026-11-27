<?php

namespace App\Services\Admin;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\ComplaintHistory;

class DashboardService
{
    public function stats(): array
    {
        $total = Complaint::count();
        $menunggu = Complaint::where('status', ComplaintStatus::Menunggu->value)->count();
        $diproses = Complaint::whereIn('status', [ComplaintStatus::Diproses->value, ComplaintStatus::Ditugaskan->value])->count();
        $selesai = Complaint::where('status', ComplaintStatus::Selesai->value)->count();

        return compact('total', 'menunggu', 'diproses', 'selesai');
    }

    public function newComplaints(int $limit = 3): array
    {
        return Complaint::with(['tenant.user', 'unit'])
            ->where('status', ComplaintStatus::Menunggu->value)
            ->latest('tanggal_lapor')
            ->limit($limit)
            ->get()
            ->map(fn (Complaint $c) => [
                'id' => $c->id,
                'title' => $c->judul,
                'priority' => mb_strtolower($c->prioritas->value),
                'unit' => $c->unit?->nama ?? '-',
                'tenant' => $c->tenant?->user?->name ?? '-',
                'time' => $c->tanggal_lapor?->diffForHumans() ?? '-',
            ])->all();
    }

    public function recentActivities(int $limit = 3): array
    {
        return ComplaintHistory::with(['complaint.tenant.user', 'complaint.unit'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function (ComplaintHistory $h) {
                $status = match ($h->status) {
                    ComplaintStatus::Selesai->value => 'selesai',
                    ComplaintStatus::Menunggu->value => 'menunggu',
                    default => 'proses',
                };

                $icon = match ($h->status) {
                    ComplaintStatus::Selesai->value => 'task_alt',
                    ComplaintStatus::Menunggu->value, ComplaintStatus::Ditolak->value => 'mark_email_unread',
                    default => 'build',
                };

                return [
                    'icon' => $icon,
                    'text' => $h->keterangan ?: $h->judul,
                    'time' => $h->created_at?->diffForHumans() ?? '-',
                    'status' => $status,
                ];
            })->all();
    }

    public function resolution(): array
    {
        $totalSelesai = Complaint::where('status', ComplaintStatus::Selesai->value)->count();
        $total = Complaint::count();
        $percent = $total > 0 ? (int) round(($totalSelesai / $total) * 100) : 0;

        return [
            'percent' => $percent,
            'target' => 85,
            'onTime' => $totalSelesai,
            'total' => $totalSelesai,
        ];
    }
}
