<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class CheckpointListModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cl_name' => $this->faker->name(),
            'cl_lat' => $this->faker->latitude(),
            'cl_long' => $this->faker->longitude(),
            'cl_template_image' => 'assets/image/seed_images/checkpoint_seeder_image.png',
            'rg_id' => $this->faker->numberBetween($min = 1, $max = 77),
        ];
    }
}
