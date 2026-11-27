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

    public function monthlyComplaints(int $months = 12): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $rows = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $count = Complaint::whereBetween('tanggal_lapor', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth(),
            ])->count();

            $rows[] = [
                'label' => $labels[$month->month - 1],
                'count' => $count,
            ];
        }

        $max = max(1, collect($rows)->max('count'));
        $avg = (int) round(collect($rows)->avg('count'));
        $peakIndex = collect($rows)->search(fn ($r) => $r['count'] === collect($rows)->max('count'));
        $peakIndex = $peakIndex === false ? 0 : $peakIndex;

        $xs = [25, 75, 125, 175, 225, 275];
        $points = [];
        foreach ($rows as $i => $row) {
            $x = $xs[$i] ?? (25 + ($i * 50));
            $y = 92 - (($row['count'] / $max) * 64); // 92 bottom, 28 top range
            $points[] = ['x' => $x, 'y' => round($y, 2), 'count' => $row['count'], 'label' => $row['label']];
        }

        $line = $this->smoothPath($points);
        $area = $line.' L'.end($points)['x'].',120 L'.$points[0]['x'].',120 Z';

        return [
            'points' => $points,
            'linePath' => $line,
            'areaPath' => $area,
            'average' => $avg,
            'peak' => $rows[$peakIndex],
        ];
    }

    private function smoothPath(array $points): string
    {
        if (count($points) === 0) {
            return '';
        }

        $d = 'M'.$points[0]['x'].','.$points[0]['y'];
        for ($i = 1; $i < count($points); $i++) {
            $prev = $points[$i - 1];
            $curr = $points[$i];
            $cx = ($prev['x'] + $curr['x']) / 2;
            $d .= ' C'.$cx.','.$prev['y'].' '.$cx.','.$curr['y'].' '.$curr['x'].','.$curr['y'];
        }

        return $d;
    }
}
