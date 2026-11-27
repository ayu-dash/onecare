<?php

namespace App\Services\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\ComplaintNotification;
use Illuminate\Support\Facades\DB;

class ComplaintService
{
    public function assign(Complaint $complaint, int $technicianId, string $prioritas, ?User $actor = null): Complaint
    {
        return DB::transaction(function () use ($complaint, $technicianId, $prioritas, $actor) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Diproses, ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Ditugaskan, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan yang sedang diproses atau sudah ditutup tidak dapat ditugaskan.');
            }

            $priority = $this->mapPriority($prioritas);

            $complaint->update([
                'technician_id' => $technicianId,
                'prioritas' => $priority,
                'status' => ComplaintStatus::Ditugaskan,
            ]);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Ditugaskan->value,
                'judul' => 'Teknisi ditugaskan',
                'keterangan' => 'Keluhan ditugaskan ke teknisi oleh admin.',
            ]);

            $fresh = $complaint->fresh(['technician.user', 'tenant.user', 'unit', 'histories']);
            $tenantUser = $fresh->tenant?->user;
            $techUser = $fresh->technician?->user;
            if ($tenantUser) {
                $tenantUser->notify(new ComplaintNotification(
                    'Keluhan Ditugaskan',
                    'Keluhan "'.$fresh->judul.'" sedang ditangani oleh teknisi.',
                    route('keluhan.show', $fresh),
                    ComplaintStatus::Ditugaskan->value,
                ));
            }
            if ($techUser) {
                $techUser->notify(new ComplaintNotification(
                    'Tugas Baru',
                    'Anda ditugaskan menangani keluhan: '.$fresh->judul,
                    route('teknisi.tugas.show', $fresh),
                    ComplaintStatus::Ditugaskan->value,
                ));
            }

            return $fresh;
        });
    }

    public function reject(Complaint $complaint, ?string $alasan = null, ?User $actor = null): Complaint
    {
        return DB::transaction(function () use ($complaint, $alasan, $actor) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Diproses, ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Ditugaskan, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan yang sedang diproses atau sudah ditutup tidak dapat ditolak.');
            }

            $complaint->update([
                'status' => ComplaintStatus::Ditolak,
            ]);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Ditolak->value,
                'judul' => 'Laporan ditolak',
                'keterangan' => $alasan ?: 'Laporan ditolak oleh admin.',
            ]);

            $fresh = $complaint->fresh(['histories', 'tenant.user']);
            $tenantUser = $fresh->tenant?->user;
            if ($tenantUser) {
                $tenantUser->notify(new ComplaintNotification(
                    'Keluhan Ditolak',
                    'Keluhan "'.$fresh->judul.'" ditolak. '.($alasan ? 'Alasan: '.$alasan : ''),
                    route('keluhan.show', $fresh),
                    ComplaintStatus::Ditolak->value,
                ));
            }

            return $fresh;
        });
    }

    public function cancel(Complaint $complaint, ?string $alasan = null, ?User $actor = null): Complaint
    {
        return DB::transaction(function () use ($complaint, $alasan, $actor) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan ini sudah ditutup.');
            }

            $complaint->update([
                'status' => ComplaintStatus::Dibatalkan,
            ]);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Dibatalkan->value,
                'judul' => 'Keluhan dibatalkan',
                'keterangan' => $alasan ?: 'Keluhan dibatalkan oleh admin.',
            ]);

            $fresh = $complaint->fresh(['histories', 'tenant.user']);
            $tenantUser = $fresh->tenant?->user;
            if ($tenantUser) {
                $tenantUser->notify(new ComplaintNotification(
                    'Keluhan Dibatalkan',
                    'Keluhan "'.$fresh->judul.'" dibatalkan oleh admin.',
                    route('keluhan.show', $fresh),
                    ComplaintStatus::Dibatalkan->value,
                ));
            }

            return $fresh;
        });
    }

    public function delete(Complaint $complaint): void
    {
        $complaint->delete();
    }

    private function mapPriority(string $prioritas): ComplaintPriority
    {
        return match (mb_strtolower(trim($prioritas))) {
            'tinggi' => ComplaintPriority::Tinggi,
            'sedang' => ComplaintPriority::Sedang,
            'rendah' => ComplaintPriority::Rendah,
            default => ComplaintPriority::from($prioritas),
        };
    }
}
