<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('tipe', 50);
            $table->string('lantai', 50);
            $table->string('luas', 50);
            $table->unsignedBigInteger('harga_sewa');
            $table->string('status', 30)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index('lantai');
            $table->index('tipe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
