<?php

namespace Database\Factories;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComplaintHistory>
 */
class ComplaintHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'complaint_id' => Complaint::factory(),
            'actor_id' => User::factory(),
            'status' => fake()->randomElement(ComplaintStatus::cases())->value,
            'judul' => fake()->sentence(3),
            'keterangan' => fake()->sentence(),
            'lampiran_path' => null,
            'lampiran_nama' => null,
            'lampiran_info' => null,
        ];
    }
}
