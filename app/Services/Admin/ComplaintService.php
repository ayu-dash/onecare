<?php

namespace App\Services\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ComplaintService
{
    public function assign(Complaint $complaint, int $technicianId, string $prioritas, ?User $actor = null): Complaint
    {
        if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Ditugaskan, ComplaintStatus::Dibatalkan], true)) {
            abort(422, 'Keluhan ini sudah ditugaskan atau sudah ditutup.');
        }

        return DB::transaction(function () use ($complaint, $technicianId, $prioritas, $actor) {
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

            return $complaint->fresh(['technician.user', 'tenant.user', 'unit', 'histories']);
        });
    }

    public function reject(Complaint $complaint, ?string $alasan = null, ?User $actor = null): Complaint
    {
        if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Ditugaskan, ComplaintStatus::Dibatalkan], true)) {
            abort(422, 'Keluhan yang sudah ditugaskan, ditolak, dibatalkan, atau selesai tidak dapat ditolak.');
        }

        return DB::transaction(function () use ($complaint, $alasan, $actor) {
            $complaint->update([
                'status' => ComplaintStatus::Ditolak,
            ]);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Ditolak->value,
                'judul' => 'Laporan ditolak',
                'keterangan' => $alasan ?: 'Laporan ditolak oleh admin.',
            ]);

            return $complaint->fresh(['histories']);
        });
    }

    public function cancel(Complaint $complaint, ?string $alasan = null, ?User $actor = null): Complaint
    {
        if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Dibatalkan], true)) {
            abort(422, 'Keluhan ini sudah ditutup.');
        }

        return DB::transaction(function () use ($complaint, $alasan, $actor) {
            $complaint->update([
                'status' => ComplaintStatus::Dibatalkan,
            ]);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Dibatalkan->value,
                'judul' => 'Keluhan dibatalkan',
                'keterangan' => $alasan ?: 'Keluhan dibatalkan oleh admin.',
            ]);

            return $complaint->fresh(['histories']);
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
