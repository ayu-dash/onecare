<?php

namespace App\Services\Teknisi;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\ComplaintNotification;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function updateStatus(Complaint $complaint, string $status, ?string $catatan, ?User $actor = null): Complaint
    {
        $statusEnum = ComplaintStatus::from($status);

        return DB::transaction(function () use ($complaint, $statusEnum, $catatan, $actor) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan yang sudah ditutup tidak dapat diperbarui.');
            }

            $allowed = match ($complaint->status) {
                ComplaintStatus::Ditugaskan, ComplaintStatus::Menunggu => [
                    ComplaintStatus::Diproses,
                ],
                ComplaintStatus::Diproses => [
                    ComplaintStatus::Selesai,
                ],
                default => [],
            };

            if (! in_array($statusEnum, $allowed, true)) {
                abort(422, 'Transisi status tidak diizinkan.');
            }

            $complaint->update(['status' => $statusEnum]);

            $judul = match ($statusEnum) {
                ComplaintStatus::Diproses => 'Sedang Dikerjakan',
                ComplaintStatus::Selesai => 'Selesai Dikerjakan',
                default => 'Status diperbarui',
            };

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => $statusEnum->value,
                'judul' => $judul,
                'keterangan' => $catatan ?: 'Status keluhan diperbarui oleh teknisi.',
            ]);

            $fresh = $complaint->fresh(['histories', 'tenant.user']);
            $tenantUser = $fresh->tenant?->user;
            if ($tenantUser) {
                $tenantUser->notify(new ComplaintNotification(
                    'Status Keluhan Diperbarui',
                    'Keluhan "'.$fresh->judul.'" sekarang berstatus '.$statusEnum->value.'.',
                    route('keluhan.show', $fresh),
                    $statusEnum->value,
                ));
            }

            return $fresh;
        });
    }
}
