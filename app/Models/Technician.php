<?php

namespace App\Models;

use App\Enums\TechnicianStatus;
use Database\Factories\TechnicianFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Technician extends Model
{
    /** @use HasFactory<TechnicianFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'no_hp',
        'keahlian',
        'status',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'status' => TechnicianStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
                ->orWhere('keahlian', 'like', "%{$term}%")
                ->orWhereHas('user', function (Builder $u) use ($term) {
                    $u->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
        });
    }

    public function scopeFilterKeahlian(Builder $query, ?string $keahlian): Builder
    {
        $keahlian = trim((string) $keahlian);
        if ($keahlian === '') {
            return $query;
        }

        $map = [
            'ac' => 'AC & Sirkulasi',
            'listrik' => 'Kelistrikan',
            'plumbing' => 'Plumbing',
            'fasilitas' => 'Fasilitas',
            'struktural' => 'Struktural',
        ];

        return $query->where('keahlian', $map[mb_strtolower($keahlian)] ?? $keahlian);
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        $status = trim((string) $status);
        if ($status === '') {
            return $query;
        }

        $map = [
            'tersedia' => TechnicianStatus::Tersedia->value,
            'bertugas' => TechnicianStatus::Bertugas->value,
            'nonaktif' => TechnicianStatus::Nonaktif->value,
        ];

        return $query->where('status', $map[mb_strtolower($status)] ?? $status);
    }
}
