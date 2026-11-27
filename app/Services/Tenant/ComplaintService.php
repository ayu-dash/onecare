<?php

namespace App\Services\Tenant;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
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

            return $complaint;
        });
    }

    public function update(Complaint $complaint, array $data, array $photos = []): Complaint
    {
        return DB::transaction(function () use ($complaint, $data, $photos) {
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

    public function delete(Complaint $complaint): void
    {
        $complaint->delete();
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
