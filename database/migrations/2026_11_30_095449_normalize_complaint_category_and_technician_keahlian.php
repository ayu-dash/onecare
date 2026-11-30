<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Samakan `technicians.keahlian` dengan kanonik `kategori` keluhan.
     */
    public function up(): void
    {
        DB::table('technicians')->where('keahlian', 'AC & Pendingin')->update(['keahlian' => 'AC & Sirkulasi']);
        DB::table('technicians')->where('keahlian', 'Plumbing & Sanitasi')->update(['keahlian' => 'Plumbing']);
        DB::table('technicians')->where('keahlian', 'Struktural & Fasilitas')->update(['keahlian' => 'Struktural']);
    }

    public function down(): void
    {
        DB::table('technicians')->where('keahlian', 'AC & Sirkulasi')->update(['keahlian' => 'AC & Pendingin']);
        DB::table('technicians')->where('keahlian', 'Plumbing')->update(['keahlian' => 'Plumbing & Sanitasi']);
        DB::table('technicians')->where('keahlian', 'Struktural')->update(['keahlian' => 'Struktural & Fasilitas']);
    }
};
