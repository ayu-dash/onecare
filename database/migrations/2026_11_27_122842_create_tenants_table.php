<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('no_hp', 30);
            $table->string('nama_usaha')->nullable();
            $table->string('tipe_tenant', 50)->nullable();
            $table->date('tanggal_mulai_sewa');
            $table->date('tanggal_akhir_sewa');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal_akhir_sewa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
