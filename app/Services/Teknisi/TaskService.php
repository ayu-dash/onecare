<?php

namespace App\Services\Teknisi;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function updateStatus(Complaint $complaint, string $status, ?string $catatan, ?User $actor = null): Complaint
    {
        if (in_array($complaint->status, [ComplaintStatus::Ditolak, ComplaintStatus::Dibatalkan], true)) {
            abort(422, 'Keluhan yang sudah ditutup tidak dapat diperbarui.');
        }

        $statusEnum = ComplaintStatus::from($status);
        $allowed = match ($complaint->status) {
            ComplaintStatus::Ditugaskan, ComplaintStatus::Menunggu => [
                ComplaintStatus::Ditugaskan,
                ComplaintStatus::Diproses,
                ComplaintStatus::Selesai,
            ],
            ComplaintStatus::Diproses => [
                ComplaintStatus::Diproses,
                ComplaintStatus::Selesai,
            ],
            default => [$complaint->status],
        };

        if (! in_array($statusEnum, $allowed, true)) {
            abort(422, 'Transisi status tidak diizinkan.');
        }

        return DB::transaction(function () use ($complaint, $statusEnum, $catatan, $actor) {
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

            return $complaint->fresh(['histories']);
        });
    }
}
