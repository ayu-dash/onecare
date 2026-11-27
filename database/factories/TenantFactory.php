<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    public function definition(): array
    {
        $mulai = fake()->dateTimeBetween('-1 year', 'now');
        $akhir = fake()->dateTimeBetween('+1 month', '+2 years');

        return [
            'user_id' => User::factory()->tenant(),
            'unit_id' => Unit::factory(),
            'no_hp' => fake()->numerify('08##########'),
            'nama_usaha' => fake()->optional()->company(),
            'tipe_tenant' => fake()->randomElement(['Residensial', 'Kantor', null]),
            'tanggal_mulai_sewa' => $mulai->format('Y-m-d'),
            'tanggal_akhir_sewa' => $akhir->format('Y-m-d'),
            'foto' => null,
        ];
    }
}
