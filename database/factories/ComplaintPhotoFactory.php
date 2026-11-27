<?php

namespace Database\Factories;

use App\Models\Complaint;
use App\Models\ComplaintPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComplaintPhoto>
 */
class ComplaintPhotoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'complaint_id' => Complaint::factory(),
            'path' => 'complaints/'.fake()->uuid().'.jpg',
            'nama_asli' => fake()->word().'.jpg',
        ];
    }
}
