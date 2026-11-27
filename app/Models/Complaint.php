<?php

namespace App\Models;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use Database\Factories\ComplaintFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    /** @use HasFactory<ComplaintFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'tenant_id',
        'unit_id',
        'technician_id',
        'judul',
        'deskripsi',
        'kategori',
        'prioritas',
        'status',
        'tanggal_lapor',
    ];

    protected function casts(): array
    {
        return [
            'prioritas' => ComplaintPriority::class,
            'status' => ComplaintStatus::class,
            'tanggal_lapor' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ComplaintPhoto::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ComplaintHistory::class)->latest();
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('kode', 'like', "%{$term}%")
                ->orWhere('judul', 'like', "%{$term}%")
                ->orWhereHas('tenant.user', function (Builder $u) use ($term) {
                    $u->where('name', 'like', "%{$term}%");
                });
        });
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        $status = trim((string) $status);
        if ($status === '') {
            return $query;
        }

        $map = [
            'menunggu' => ComplaintStatus::Menunggu->value,
            'diproses' => ComplaintStatus::Diproses->value,
            'ditugaskan' => ComplaintStatus::Ditugaskan->value,
            'selesai' => ComplaintStatus::Selesai->value,
            'ditolak' => ComplaintStatus::Ditolak->value,
            'dibatalkan' => ComplaintStatus::Dibatalkan->value,
        ];

        return $query->where('status', $map[mb_strtolower($status)] ?? $status);
    }

    public function scopeFilterPrioritas(Builder $query, ?string $prioritas): Builder
    {
        $prioritas = trim((string) $prioritas);
        if ($prioritas === '') {
            return $query;
        }

        $map = [
            'tinggi' => ComplaintPriority::Tinggi->value,
            'sedang' => ComplaintPriority::Sedang->value,
            'rendah' => ComplaintPriority::Rendah->value,
        ];

        return $query->where('prioritas', $map[mb_strtolower($prioritas)] ?? $prioritas);
    }

    public function scopeFilterKategori(Builder $query, ?string $kategori): Builder
    {
        $kategori = trim((string) $kategori);
        if ($kategori === '') {
            return $query;
        }

        $map = [
            'listrik' => 'Kelistrikan',
            'air' => 'Plumbing',
            'kebersihan' => 'Fasilitas',
            'keamanan' => 'Keamanan',
        ];

        return $query->where('kategori', $map[mb_strtolower($kategori)] ?? $kategori);
    }
}
