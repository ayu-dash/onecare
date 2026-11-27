<?php

namespace App\Services\Admin;

use App\Enums\TechnicianStatus;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TechnicianService
{
    public function create(array $data): Technician
    {
        return DB::transaction(function () use ($data) {
            $status = $data['status'];
            $isActive = $status !== TechnicianStatus::Nonaktif->value;

            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'teknisi',
                'is_active' => $isActive,
            ]);

            return Technician::create([
                'user_id' => $user->id,
                'no_hp' => $data['hp'],
                'keahlian' => $data['keahlian'],
                'status' => $status,
                'foto' => $data['foto'] ?? null,
            ]);
        });
    }

    public function update(Technician $technician, array $data): Technician
    {
        return DB::transaction(function () use ($technician, $data) {
            $status = $data['status'];
            $isActive = $status !== TechnicianStatus::Nonaktif->value;

            $userData = [
                'name' => $data['nama'],
                'email' => $data['email'],
                'is_active' => $isActive,
            ];
            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $technician->user->update($userData);

            $technician->update([
                'no_hp' => $data['hp'],
                'keahlian' => $data['keahlian'],
                'status' => $status,
            ]);

            return $technician;
        });
    }

    public function delete(Technician $technician): void
    {
        DB::transaction(function () use ($technician) {
            $technician->user?->update(['is_active' => false]);
            $technician->delete();
        });
    }
}
