<?php

namespace App\Services\Tenant;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\ComplaintNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ComplaintService
{
    public function create(Tenant $tenant, array $data, array $photos = []): Complaint
    {
        return DB::transaction(function () use ($tenant, $data, $photos) {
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
                'actor_id' => $tenant->user_id,
                'status' => ComplaintStatus::Menunggu->value,
                'judul' => 'Keluhan Diajukan',
                'keterangan' => 'Keluhan berhasil dikirim dan menunggu penanganan.',
            ]);

            $admins = User::where('role', 'admin')->where('is_active', true)->get();
            Notification::send($admins, new ComplaintNotification(
                'Keluhan Baru',
                ($tenant->user?->name ?? 'Tenant').' mengajukan keluhan: '.$complaint->judul,
                route('keluhan.show', $complaint),
                ComplaintStatus::Menunggu->value,
            ));

            return $complaint;
        });
    }

    public function update(Complaint $complaint, array $data, array $photos = []): Complaint
    {
        return DB::transaction(function () use ($complaint, $data, $photos) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if ($complaint->status !== ComplaintStatus::Menunggu) {
                abort(422, 'Hanya keluhan berstatus Menunggu yang dapat diubah.');
            }

            $complaint->update([
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'kategori' => $data['kategori'],
                'prioritas' => $data['prioritas'],
            ]);

            $this->storePhotos($complaint, $photos);

            return $complaint->fresh();
        });
    }

    public function cancel(Complaint $complaint): Complaint
    {
        return DB::transaction(function () use ($complaint) {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (in_array($complaint->status, [ComplaintStatus::Selesai, ComplaintStatus::Ditolak, ComplaintStatus::Dibatalkan], true)) {
                abort(422, 'Keluhan ini sudah ditutup.');
            }

            $complaint->update(['status' => ComplaintStatus::Dibatalkan]);

            $complaint->histories()->create([
                'actor_id' => $complaint->tenant?->user_id,
                'status' => ComplaintStatus::Dibatalkan->value,
                'judul' => 'Keluhan dibatalkan',
                'keterangan' => 'Keluhan dibatalkan oleh tenant.',
            ]);

            $admins = User::where('role', 'admin')->where('is_active', true)->get();
            Notification::send($admins, new ComplaintNotification(
                'Keluhan Dibatalkan',
                'Tenant membatalkan keluhan: '.$complaint->judul,
                route('keluhan.show', $complaint),
                ComplaintStatus::Dibatalkan->value,
            ));

            return $complaint->fresh(['histories']);
        });
    }

    public function delete(Complaint $complaint): void
    {
        DB::transaction(function () use ($complaint): void {
            $complaint = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if ($complaint->status !== ComplaintStatus::Menunggu) {
                abort(422, 'Hanya keluhan berstatus Menunggu yang dapat dihapus.');
            }

            $complaint->delete();
        });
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
