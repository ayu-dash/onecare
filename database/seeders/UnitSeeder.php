<?php

namespace Database\Seeders;

use App\Enums\UnitStatus;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['kode' => 'A-101', 'nama' => 'Tower A - 101', 'gedung' => 'Tower A', 'tipe' => '1BR', 'lantai' => 1, 'luas' => 36, 'harga_sewa' => 4500000, 'status' => UnitStatus::Tersewa->value],
            ['kode' => 'A-102', 'nama' => 'Tower A - 102', 'gedung' => 'Tower A', 'tipe' => '2BR', 'lantai' => 1, 'luas' => 48, 'harga_sewa' => 6000000, 'status' => UnitStatus::Tersewa->value],
            ['kode' => 'A-201', 'nama' => 'Tower A - 201', 'gedung' => 'Tower A', 'tipe' => 'Studio', 'lantai' => 2, 'luas' => 28, 'harga_sewa' => 3500000, 'status' => UnitStatus::Tersedia->value],
            ['kode' => 'B-101', 'nama' => 'Tower B - 101', 'gedung' => 'Tower B', 'tipe' => '1BR', 'lantai' => 1, 'luas' => 40, 'harga_sewa' => 5000000, 'status' => UnitStatus::Tersewa->value],
            ['kode' => 'B-202', 'nama' => 'Tower B - 202', 'gedung' => 'Tower B', 'tipe' => '2BR', 'lantai' => 2, 'luas' => 52, 'harga_sewa' => 6500000, 'status' => UnitStatus::Tersedia->value],
            ['kode' => 'B-301', 'nama' => 'Tower B - 301', 'gedung' => 'Tower B', 'tipe' => '3BR', 'lantai' => 3, 'luas' => 72, 'harga_sewa' => 9000000, 'status' => UnitStatus::DalamPerbaikan->value],
            ['kode' => 'C-101', 'nama' => 'Tower C - 101', 'gedung' => 'Tower C', 'tipe' => 'Ruko', 'lantai' => 1, 'luas' => 60, 'harga_sewa' => 8000000, 'status' => UnitStatus::Tersewa->value],
            ['kode' => 'C-102', 'nama' => 'Tower C - 102', 'gedung' => 'Tower C', 'tipe' => 'Ruko', 'lantai' => 1, 'luas' => 55, 'harga_sewa' => 7500000, 'status' => UnitStatus::Tersedia->value],
        ];

        foreach ($units as $data) {
            Unit::query()->updateOrCreate(['kode' => $data['kode']], $data);
        }
    }
}
