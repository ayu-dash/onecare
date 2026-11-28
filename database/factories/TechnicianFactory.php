<?php

namespace Database\Factories;

use App\Enums\TechnicianStatus;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Technician>
 */
class TechnicianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->technician(),
            'no_hp' => fake()->numerify('08##########'),
            'keahlian' => fake()->randomElement([
                'AC & Pendingin',
                'Kelistrikan',
                'Plumbing & Sanitasi',
                'Struktural & Fasilitas',
            ]),
            'status' => fake()->randomElement(TechnicianStatus::cases())->value,
            'foto' => null,
        ];
    }

    public function tersedia(): static
    {
        return $this->state(fn () => ['status' => TechnicianStatus::Tersedia->value]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['status' => TechnicianStatus::Nonaktif->value]);
    }
}
