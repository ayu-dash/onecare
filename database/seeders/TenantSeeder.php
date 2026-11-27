<?php

namespace Database\Seeders;

use App\Enums\UnitStatus;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'email' => 'tenant@onecare.test',
                'name' => 'Tenant OneCare',
                'no_hp' => '081234567901',
                'nama_usaha' => 'Kopi Satu',
                'tipe_tenant' => 'Kantor',
                'kode_unit' => 'A-101',
                'mulai' => '2026-01-01',
                'akhir' => '2027-01-01',
                'is_active' => true,
            ],
            [
                'email' => 'rina.tenant@onecare.test',
                'name' => 'Rina Maharani',
                'no_hp' => '081234567902',
                'nama_usaha' => null,
                'tipe_tenant' => 'Residensial',
                'kode_unit' => 'A-102',
                'mulai' => '2026-03-01',
                'akhir' => '2027-03-01',
                'is_active' => true,
            ],
            [
                'email' => 'dimas.tenant@onecare.test',
                'name' => 'Dimas Putra',
                'no_hp' => '081234567903',
                'nama_usaha' => 'Studio Dimas',
                'tipe_tenant' => 'Kantor',
                'kode_unit' => 'B-101',
                'mulai' => '2025-11-01',
                'akhir' => '2026-11-01',
                'is_active' => true,
            ],
            [
                'email' => 'maya.tenant@onecare.test',
                'name' => 'Maya Sari',
                'no_hp' => '081234567904',
                'nama_usaha' => 'Maya Bakery',
                'tipe_tenant' => 'Kantor',
                'kode_unit' => 'C-101',
                'mulai' => '2025-06-01',
                'akhir' => '2026-05-01',
                'is_active' => false,
            ],
        ];

        foreach ($tenants as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'tenant',
                    'is_active' => $data['is_active'],
                ]
            );

            $unit = Unit::query()->where('kode', $data['kode_unit'])->first();

            Tenant::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'unit_id' => $unit?->id,
                    'no_hp' => $data['no_hp'],
                    'nama_usaha' => $data['nama_usaha'],
                    'tipe_tenant' => $data['tipe_tenant'],
                    'tanggal_mulai_sewa' => $data['mulai'],
                    'tanggal_akhir_sewa' => $data['akhir'],
                ]
            );

            if ($unit) {
                $unit->status = $data['is_active'] && $data['akhir'] >= now()->toDateString()
                    ? UnitStatus::Tersewa->value
                    : UnitStatus::Tersedia->value;
                $unit->save();
            }
        }
    }
}
