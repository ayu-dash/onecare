<?php

namespace App\Models;

use App\Enums\UnitStatus;
use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    /** @use HasFactory<UnitFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'gedung',
        'tipe',
        'lantai',
        'luas',
        'harga_sewa',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'lantai' => 'integer',
            'luas' => 'integer',
            'harga_sewa' => 'integer',
            'status' => UnitStatus::class,
        ];
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function activeTenant()
    {
        return $this->hasOne(Tenant::class)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->whereDate('tanggal_akhir_sewa', '>=', now()->toDateString())
            ->latestOfMany();
    }

    public function getLantaiLabelAttribute(): string
    {
        return $this->lantai === 0 ? 'Ground' : 'Lt. '.$this->lantai;
    }

    public function getLuasLabelAttribute(): string
    {
        return $this->luas.' m²';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('kode', 'like', "%{$term}%")
                ->orWhere('nama', 'like', "%{$term}%")
                ->orWhere('tipe', 'like', "%{$term}%");
        });
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        $status = trim((string) $status);
        if ($status === '') {
            return $query;
        }

        $map = [
            'tersedia' => UnitStatus::Tersedia->value,
            'tersewa' => UnitStatus::Tersewa->value,
            'perbaikan' => UnitStatus::DalamPerbaikan->value,
            'dalam perbaikan' => UnitStatus::DalamPerbaikan->value,
        ];

        $value = $map[mb_strtolower($status)] ?? $status;

        return $query->where('status', $value);
    }

    public function scopeFilterLantai(Builder $query, ?string $lantai): Builder
    {
        $lantai = trim((string) $lantai);
        if ($lantai === '') {
            return $query;
        }

        $map = [
            'ground' => 0,
            'lt-3' => 3,
            'lt-5' => 5,
            'lt-8' => 8,
            'lt-12' => 12,
            'lt-15' => 15,
        ];

        $key = mb_strtolower($lantai);
        $value = array_key_exists($key, $map) ? $map[$key] : (is_numeric($lantai) ? (int) $lantai : null);

        return $value === null ? $query : $query->where('lantai', $value);
    }
}
