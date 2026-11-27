<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active', 'no_hp', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class);
    }

    public function technician(): HasOne
    {
        return $this->hasOne(Technician::class);
    }

    public function roleDefinition(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'slug');
    }

    public function hasPermission(string $permissionSlug): bool
    {
        $role = $this->relationLoaded('roleDefinition')
            ? $this->roleDefinition
            : $this->roleDefinition()->with('permissions:id,slug')->first();

        return $role?->hasPermission($permissionSlug) ?? false;
    }

    public function getAvatarUrlAttribute(): string
    {
        $path = $this->foto
            ?? $this->tenant?->foto
            ?? $this->technician?->foto;

        if ($path) {
            return asset('storage/'.$path);
        }

        return 'https://api.dicebear.com/10.x/adventurer-neutral/svg?seed='.urlencode($this->name ?? 'User');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
