<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('gedung', 100)->nullable()->after('nama')->index();
        });

        DB::table('units')->get()->each(function ($unit) {
            $nama = mb_strtolower((string) $unit->nama);
            $gedung = match (true) {
                str_contains($nama, 'tower a') => 'Tower A',
                str_contains($nama, 'tower b') => 'Tower B',
                str_contains($nama, 'tower c') => 'Tower C',
                str_contains($nama, 'ruko') => 'Ruko',
                default => null,
            };

            DB::table('units')->where('id', $unit->id)->update(['gedung' => $gedung]);
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('gedung');
        });
    }
};
