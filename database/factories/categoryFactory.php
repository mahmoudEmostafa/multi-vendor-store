<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\category>
 */
class categoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2,true),
            'slug'=>Str::slug($this->faker->unique()->words(2,true)),
            'description' => $this->faker->sentence(10),
            'parent_id' => Category::query()->inRandomOrder()->value('id'),
            'image' => $this->faker->imageUrl,
        ];
    }
}
