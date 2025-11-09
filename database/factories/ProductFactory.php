<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'manufacturer_id' => \App\Models\Manufacturer::factory(),
            'title' => fake()->words(3, true),
            'ean' => fake()->unique()->ean13(),
            'picture_url' => fake()->imageUrl(400, 400, 'products', true),
        ];
    }
}
