<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_id',
        'no_hp',
        'nama_usaha',
        'tipe_tenant',
        'tanggal_mulai_sewa',
        'tanggal_akhir_sewa',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai_sewa' => 'date',
            'tanggal_akhir_sewa' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('no_hp', 'like', "%{$term}%")
                ->orWhere('nama_usaha', 'like', "%{$term}%")
                ->orWhereHas('user', function (Builder $u) use ($term) {
                    $u->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                })
                ->orWhereHas('unit', function (Builder $u) use ($term) {
                    $u->where('kode', 'like', "%{$term}%")
                        ->orWhere('nama', 'like', "%{$term}%");
                });
        });
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        $status = mb_strtolower(trim((string) $status));
        if ($status === '') {
            return $query;
        }

        return $query->whereHas('user', function (Builder $u) use ($status) {
            if ($status === 'aktif') {
                $u->where('is_active', true);
            } elseif ($status === 'nonaktif') {
                $u->where('is_active', false);
            }
        });
    }

    public function scopeFilterLokasi(Builder $query, ?string $lokasi): Builder
    {
        $lokasi = mb_strtolower(trim((string) $lokasi));
        if ($lokasi === '') {
            return $query;
        }

        return $query->whereHas('unit', function (Builder $u) use ($lokasi) {
            $map = [
                'tower-a' => 'Tower A',
                'tower-b' => 'Tower B',
                'ruko' => 'Ruko',
            ];
            $needle = $map[$lokasi] ?? $lokasi;
            $u->where('nama', 'like', "%{$needle}%")
                ->orWhere('kode', 'like', "%{$needle}%");
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->user?->is_active ? 'Aktif' : 'Nonaktif';
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (! $this->tanggal_akhir_sewa || ! $this->user?->is_active) {
            return false;
        }

        $days = now()->startOfDay()->diffInDays($this->tanggal_akhir_sewa->startOfDay(), false);

        return $days >= 0 && $days <= 30;
    }
}
