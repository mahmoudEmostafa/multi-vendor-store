<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'store_id' => Store::inRandomOrder()->first()->id ?? \App\Models\Store::factory(),
            'category_id' => Category::inRandomOrder()->first()->id ?? \App\Models\Category::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'compare_price' => $this->faker->randomFloat(2, 10, 1000),
            'options' => null,
            'status' => $this->faker->randomElement(['active', 'draft', 'archived']),
            'image' => $this->faker->imageUrl(400, 400, 'product', true),
            'rating' => $this->faker->numberBetween(1, 5),
            'featured' => $this->faker->boolean(),
        ];
    }
}
