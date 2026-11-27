<?php

namespace Database\Factories;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'KLH-'.fake()->unique()->numerify('########'),
            'tenant_id' => Tenant::factory(),
            'unit_id' => Unit::factory(),
            'technician_id' => null,
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(),
            'kategori' => fake()->randomElement(['AC & Sirkulasi', 'Plumbing', 'Kelistrikan', 'Fasilitas', 'Struktural']),
            'prioritas' => fake()->randomElement(ComplaintPriority::cases())->value,
            'status' => ComplaintStatus::Menunggu->value,
            'tanggal_lapor' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Complaint $complaint) {
            if ($complaint->tenant && $complaint->tenant->unit_id && ! $complaint->unit_id) {
                $complaint->unit_id = $complaint->tenant->unit_id;
            }
        })->afterCreating(function (Complaint $complaint) {
            if ($complaint->tenant && $complaint->tenant->unit_id && $complaint->unit_id !== $complaint->tenant->unit_id) {
                $complaint->unit_id = $complaint->tenant->unit_id;
                $complaint->saveQuietly();
            }
        });
    }
}
