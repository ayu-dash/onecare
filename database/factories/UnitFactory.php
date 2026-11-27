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
        $gedung = fake()->randomElement(['Tower A', 'Tower B', 'Tower C', 'Ruko']);

        return [
            'kode' => strtoupper(fake()->unique()->bothify('?-####')),
            'nama' => $gedung.' - '.fake()->numerify('####'),
            'gedung' => $gedung,
            'tipe' => fake()->randomElement(['Studio', '1BR', '2BR', '3BR', 'Ruko']),
            'lantai' => fake()->numberBetween(0, 20),
            'luas' => fake()->numberBetween(24, 80),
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
