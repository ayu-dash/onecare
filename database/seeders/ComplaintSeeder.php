<?php

namespace Database\Seeders;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Technician;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $tenant1 = Tenant::query()->whereHas('user', fn ($q) => $q->where('email', 'tenant@onecare.test'))->first();
        $tenant2 = Tenant::query()->whereHas('user', fn ($q) => $q->where('email', 'rina.tenant@onecare.test'))->first();
        $tenant3 = Tenant::query()->whereHas('user', fn ($q) => $q->where('email', 'dimas.tenant@onecare.test'))->first();

        $tech1 = Technician::query()->whereHas('user', fn ($q) => $q->where('email', 'teknisi@onecare.test'))->first();
        $tech2 = Technician::query()->whereHas('user', fn ($q) => $q->where('email', 'budi.teknisi@onecare.test'))->first();

        $complaints = [
            [
                'kode' => 'KLH-00000001',
                'tenant' => $tenant1,
                'judul' => 'AC kamar tidak dingin',
                'deskripsi' => 'AC menyala tapi udara tidak dingin sejak kemarin malam.',
                'kategori' => 'AC & Sirkulasi',
                'prioritas' => ComplaintPriority::Tinggi->value,
                'status' => ComplaintStatus::Menunggu->value,
                'technician_id' => null,
                'tanggal_lapor' => now()->subDays(2),
            ],
            [
                'kode' => 'KLH-00000002',
                'tenant' => $tenant1,
                'judul' => 'Keran wastafel bocor',
                'deskripsi' => 'Keran wastafel menetes terus meskipun sudah ditutup rapat.',
                'kategori' => 'Plumbing',
                'prioritas' => ComplaintPriority::Sedang->value,
                'status' => ComplaintStatus::Ditugaskan->value,
                'technician_id' => $tech2?->id,
                'tanggal_lapor' => now()->subDays(3),
            ],
            [
                'kode' => 'KLH-00000003',
                'tenant' => $tenant2,
                'judul' => 'Lampu koridor mati',
                'deskripsi' => 'Lampu koridor depan unit mati, sudah coba ganti bohlam tetap tidak menyala.',
                'kategori' => 'Kelistrikan',
                'prioritas' => ComplaintPriority::Sedang->value,
                'status' => ComplaintStatus::Diproses->value,
                'technician_id' => $tech1?->id,
                'tanggal_lapor' => now()->subDays(4),
            ],
            [
                'kode' => 'KLH-00000004',
                'tenant' => $tenant3,
                'judul' => 'Pintu lemari rusak',
                'deskripsi' => 'Engsel pintu lemari lepas sehingga pintu tidak bisa ditutup.',
                'kategori' => 'Fasilitas',
                'prioritas' => ComplaintPriority::Rendah->value,
                'status' => ComplaintStatus::Selesai->value,
                'technician_id' => $tech2?->id,
                'tanggal_lapor' => now()->subDays(10),
            ],
            [
                'kode' => 'KLH-00000005',
                'tenant' => $tenant2,
                'judul' => 'Retakan dinding kecil',
                'deskripsi' => 'Ada retakan kecil di dinding dekat jendela.',
                'kategori' => 'Struktural',
                'prioritas' => ComplaintPriority::Rendah->value,
                'status' => ComplaintStatus::Ditolak->value,
                'technician_id' => null,
                'tanggal_lapor' => now()->subDays(7),
            ],
        ];

        foreach ($complaints as $data) {
            $tenant = $data['tenant'];
            if (! $tenant) {
                continue;
            }

            $complaint = Complaint::query()->updateOrCreate(
                ['kode' => $data['kode']],
                [
                    'tenant_id' => $tenant->id,
                    'unit_id' => $tenant->unit_id,
                    'technician_id' => $data['technician_id'],
                    'judul' => $data['judul'],
                    'deskripsi' => $data['deskripsi'],
                    'kategori' => $data['kategori'],
                    'prioritas' => $data['prioritas'],
                    'status' => $data['status'],
                    'tanggal_lapor' => $data['tanggal_lapor'],
                ]
            );

            if ($complaint->histories()->count() === 0) {
                $complaint->histories()->create([
                    'status' => ComplaintStatus::Menunggu->value,
                    'judul' => 'Keluhan dibuat',
                    'keterangan' => 'Keluhan berhasil dikirim oleh tenant.',
                ]);

                if (in_array($data['status'], [ComplaintStatus::Ditugaskan->value, ComplaintStatus::Diproses->value, ComplaintStatus::Selesai->value], true)) {
                    $complaint->histories()->create([
                        'status' => ComplaintStatus::Ditugaskan->value,
                        'judul' => 'Teknisi ditugaskan',
                        'keterangan' => 'Keluhan telah ditugaskan ke teknisi.',
                    ]);
                }
                if (in_array($data['status'], [ComplaintStatus::Diproses->value, ComplaintStatus::Selesai->value], true)) {
                    $complaint->histories()->create([
                        'status' => ComplaintStatus::Diproses->value,
                        'judul' => 'Keluhan diproses',
                        'keterangan' => 'Teknisi sedang menangani keluhan.',
                    ]);
                }
                if ($data['status'] === ComplaintStatus::Selesai->value) {
                    $complaint->histories()->create([
                        'status' => ComplaintStatus::Selesai->value,
                        'judul' => 'Keluhan selesai',
                        'keterangan' => 'Perbaikan telah selesai.',
                    ]);
                }
                if ($data['status'] === ComplaintStatus::Ditolak->value) {
                    $complaint->histories()->create([
                        'status' => ComplaintStatus::Ditolak->value,
                        'judul' => 'Keluhan ditolak',
                        'keterangan' => 'Keluhan ditolak setelah peninjauan.',
                    ]);
                }
            }
        }
    }
}
