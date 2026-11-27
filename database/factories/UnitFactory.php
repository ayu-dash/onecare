<?php

namespace Database\Factories;

use App\Enums\UnitStatus;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => strtoupper(fake()->unique()->bothify('?-####')),
            'nama' => 'Tower '.fake()->randomElement(['A', 'B', 'C']).' - '.fake()->numerify('####'),
            'tipe' => fake()->randomElement(['Studio', '1BR', '2BR', '3BR', 'Ruko']),
            'lantai' => 'Lt. '.fake()->numberBetween(1, 20),
            'luas' => fake()->numberBetween(24, 80).' m²',
            'harga_sewa' => fake()->numberBetween(3_000_000, 15_000_000),
            'status' => fake()->randomElement(UnitStatus::cases())->value,
        ];
    }

    public function tersedia(): static
    {
        return $this->state(fn () => ['status' => UnitStatus::Tersedia->value]);
    }

    public function tersewa(): static
    {
        return $this->state(fn () => ['status' => UnitStatus::Tersewa->value]);
    }
}
