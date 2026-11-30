<?php

namespace App\Services\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Enums\TechnicianStatus;
use App\Models\Complaint;
use App\Models\Technician;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\ComplaintNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ComplaintService
{
    public function create(array $data, array $photos = [], ?User $actor = null): Complaint
    {
        return DB::transaction(function () use ($data, $photos, $actor) {
            $tenant = Tenant::with('user')->findOrFail($data['tenant_id']);

            $complaint = Complaint::create([
                'kode' => $this->generateKode(),
                'tenant_id' => $tenant->id,
                'unit_id' => $tenant->unit_id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'kategori' => $data['kategori'],
                'prioritas' => $data['prioritas'],
                'status' => ComplaintStatus::Menunggu->value,
                'tanggal_lapor' => now(),
            ]);

            $this->storePhotos($complaint, $photos);

            $complaint->histories()->create([
                'actor_id' => $actor?->id,
                'status' => ComplaintStatus::Menunggu->value,
                'judul' => 'Keluhan Diajukan',
                'keterangan' => 'Keluhan dibuat oleh admin.',
            ]);

            if ($tenant->user) {
                $tenant->user->notify(new ComplaintNotification(
                    'Keluhan Baru Dibuat',
                    'Admin membuat keluhan untuk Anda: '.$complaint->judul,
                    route('keluhan.show', $complaint),
                    ComplaintStatus::Menunggu->value,
                ));
            }

            return $complaint;
        });
    }

    public function assign(Complaint $complaint, int $technicianId, string $prioritas, ?User $actor = null): Complaint
    {
        return DB::transaction(function () use ($complaint, $technicianId, $prioritas, $actor) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Diproses, ComplaintStatus::Ditolak, ComplaintStatus::Selesai, ComplaintStatus::Ditugaskan, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan yang sedang diproses atau sudah ditutup tidak dapat ditugaskan.');
            }

            $technician = Technician::query()->findOrFail($technicianId);
            if ($technician->status === TechnicianStatus::Nonaktif || ! $technician->user?->is_active) {
                abort(422, 'Teknisi nonaktif tidak dapat ditugaskan.');
            }

            if ($technician->keahlian !== $complaint->kategori) {
                abort(422, 'Teknisi tidak sesuai dengan kategori keluhan.');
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

    /**
     * @param  array<int, UploadedFile>  $photos
     */
    private function storePhotos(Complaint $complaint, array $photos): void
    {
        foreach ($photos as $photo) {
            if (! $photo instanceof UploadedFile) {
                continue;
            }

            $path = $photo->store('complaints', 'public');
            $complaint->photos()->create([
                'path' => $path,
                'nama_asli' => $photo->getClientOriginalName(),
            ]);
        }
    }

    private function generateKode(): string
    {
        do {
            $kode = 'KLH-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (Complaint::withTrashed()->where('kode', $kode)->exists());

        return $kode;
    }
}
