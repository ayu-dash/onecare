<?php

namespace Database\Seeders;

use App\Models\ComplaintCategory;
use Illuminate\Database\Seeder;

class ComplaintCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['AC & Sirkulasi', 'Plumbing', 'Kelistrikan', 'Fasilitas', 'Struktural'] as $name) {
            ComplaintCategory::query()->updateOrCreate(['name' => $name], ['name' => $name]);
        }
    }
}
