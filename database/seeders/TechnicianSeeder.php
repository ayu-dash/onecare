<?php

namespace Database\Seeders;

use App\Enums\TechnicianStatus;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::query()->where('email', 'teknisi@onecare.test')->first();

        $technicians = [
            [
                'email' => 'teknisi@onecare.test',
                'name' => $demo?->name ?? 'Teknisi OneCare',
                'no_hp' => '081234567801',
                'keahlian' => 'AC & Pendingin',
                'status' => TechnicianStatus::Tersedia->value,
            ],
            [
                'email' => 'budi.teknisi@onecare.test',
                'name' => 'Budi Santoso',
                'no_hp' => '081234567802',
                'keahlian' => 'Plumbing & Sanitasi',
                'status' => TechnicianStatus::Tersedia->value,
            ],
            [
                'email' => 'sari.teknisi@onecare.test',
                'name' => 'Sari Wulandari',
                'no_hp' => '081234567803',
                'keahlian' => 'Kelistrikan',
                'status' => TechnicianStatus::Bertugas->value,
            ],
            [
                'email' => 'andi.teknisi@onecare.test',
                'name' => 'Andi Pratama',
                'no_hp' => '081234567804',
                'keahlian' => 'Struktural & Fasilitas',
                'status' => TechnicianStatus::Nonaktif->value,
            ],
        ];

        foreach ($technicians as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'teknisi',
                    'is_active' => $data['status'] !== TechnicianStatus::Nonaktif->value,
                ]
            );

            Technician::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'no_hp' => $data['no_hp'],
                    'keahlian' => $data['keahlian'],
                    'status' => $data['status'],
                ]
            );
        }
    }
}
