<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => \App\Models\Product::factory(),
            'distributor_id' => \App\Models\Distributor::factory(),
            'price' => fake()->randomFloat(2, 10, 1000),
            'availability' => fake()->numberBetween(0, 100),
            'url' => fake()->url(),
        ];
    }
}
