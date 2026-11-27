<?php

namespace App\Services\Admin;

use App\Enums\UnitStatus;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TenantService
{
    public function create(array $data, ?UploadedFile $foto = null): Tenant
    {
        return DB::transaction(function () use ($data, $foto) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'tenant',
                'is_active' => true,
            ]);

            $fotoPath = $foto?->store('tenants', 'public');

            $tenant = Tenant::create([
                'user_id' => $user->id,
                'unit_id' => $data['unit_id'],
                'no_hp' => $data['hp'],
                'nama_usaha' => $data['usaha'] ?? null,
                'tipe_tenant' => $data['tipe_tenant'] ?? ($data['usaha'] ? 'Kantor' : 'Residensial'),
                'tanggal_mulai_sewa' => $data['mulai'],
                'tanggal_akhir_sewa' => $data['akhir'],
                'foto' => $fotoPath,
            ]);

            $isExpired = $tenant->tanggal_akhir_sewa?->isBefore(now()->startOfDay()) ?? false;
            $user->update(['is_active' => ! $isExpired]);

            $this->syncUnitStatus($tenant->unit_id);

            return $tenant;
        });
    }

    public function update(Tenant $tenant, array $data, ?UploadedFile $foto = null, bool $hapusFoto = false): Tenant
    {
        return DB::transaction(function () use ($tenant, $data, $foto, $hapusFoto) {
            $user = $tenant->user;
            $oldUnitId = $tenant->unit_id;

            $userData = [
                'name' => $data['nama'],
                'email' => $data['email'],
            ];
            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $user->update($userData);

            $fotoPath = $tenant->foto;
            if ($hapusFoto && $fotoPath) {
                Storage::disk('public')->delete($fotoPath);
                $fotoPath = null;
            }
            if ($foto) {
                if ($fotoPath) {
                    Storage::disk('public')->delete($fotoPath);
                }
                $fotoPath = $foto->store('tenants', 'public');
            }

            $tenant->update([
                'unit_id' => $data['unit_id'],
                'no_hp' => $data['hp'],
                'nama_usaha' => $data['usaha'] ?? null,
                'tipe_tenant' => $data['tipe_tenant'] ?? ($data['usaha'] ? 'Kantor' : 'Residensial'),
                'tanggal_mulai_sewa' => $data['mulai'],
                'tanggal_akhir_sewa' => $data['akhir'],
                'foto' => $fotoPath,
            ]);

            $isExpired = $tenant->tanggal_akhir_sewa?->isBefore(now()->startOfDay()) ?? false;
            $tenant->user->update(['is_active' => ! $isExpired]);

            $this->syncUnitStatus($oldUnitId);
            $this->syncUnitStatus($tenant->unit_id);

            return $tenant;
        });
    }

    public function delete(Tenant $tenant): void
    {
        DB::transaction(function () use ($tenant) {
            $unitId = $tenant->unit_id;
            $user = $tenant->user;

            $tenant->delete();

            if ($user) {
                $user->update(['is_active' => false]);
            }

            $this->syncUnitStatus($unitId);
        });
    }

    public function syncUnitStatus(?int $unitId): void
    {
        if (! $unitId) {
            return;
        }

        $unit = Unit::find($unitId);
        if (! $unit || $unit->status === UnitStatus::DalamPerbaikan) {
            return;
        }

        $hasActiveTenant = Tenant::query()
            ->where('unit_id', $unitId)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->whereDate('tanggal_akhir_sewa', '>=', now()->toDateString())
            ->exists();

        $unit->update([
            'status' => $hasActiveTenant ? UnitStatus::Tersewa : UnitStatus::Tersedia,
        ]);
    }

    public function deactivateExpired(): int
    {
        $expiredTenants = Tenant::query()
            ->with('user')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->whereDate('tanggal_akhir_sewa', '<', now()->toDateString())
            ->get();

        foreach ($expiredTenants as $tenant) {
            DB::transaction(function () use ($tenant) {
                $tenant->user?->update(['is_active' => false]);
                $this->syncUnitStatus($tenant->unit_id);
            });
        }

        return $expiredTenants->count();
    }
}
