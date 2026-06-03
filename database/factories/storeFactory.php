<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\store>
 */
class storeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->paragraph(),
            'slug'=>Str::slug($this->faker->company()),
            'logo_image' => $this->faker->imageUrl(200, 200, 'business', true),
            'cover_image' => $this->faker->imageUrl(800, 400, 'business', true),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
