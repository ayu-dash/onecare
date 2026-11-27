<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $units = DB::table('units')->get();
        foreach ($units as $unit) {
            $lantai = $this->parseLantai($unit->lantai);
            $luas = preg_replace('/\D/', '', (string) $unit->luas);
            DB::table('units')->where('id', $unit->id)->update([
                'lantai' => (string) $lantai,
                'luas' => $luas === '' ? '0' : $luas,
            ]);
        }

        Schema::table('units', function (Blueprint $table) {
            $table->unsignedInteger('lantai')->default(0)->change();
            $table->unsignedInteger('luas')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('lantai', 50)->change();
            $table->string('luas', 50)->change();
        });

        $units = DB::table('units')->get();
        foreach ($units as $unit) {
            DB::table('units')->where('id', $unit->id)->update([
                'lantai' => ((int) $unit->lantai) === 0 ? 'Ground' : 'Lt. '.$unit->lantai,
                'luas' => $unit->luas.' m²',
            ]);
        }
    }

    private function parseLantai(mixed $value): int
    {
        $v = trim((string) $value);
        if ($v === '' || mb_strtolower($v) === 'ground') {
            return 0;
        }
        if (preg_match('/(\d+)/', $v, $m)) {
            return (int) $m[1];
        }

        return 0;
    }
};
