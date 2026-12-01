<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        $tones = ['#e7e7e1', '#e2e9e2', '#ece8da', '#e2e7dd'];

        return [
            'category_id' => \App\Models\Category::factory(),
            'name' => fake()->words(2, true),
            'blend_notes' => fake()->words(2, true),
            'benefit' => fake()->randomElement(['Sleep & Unwind', 'Digest & Restore', 'Focus & Energize', 'Daily Wellness']),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 100, 1500),
            'stock' => fake()->numberBetween(0, 50),
            'is_new' => fake()->boolean(50),
            'card_tone' => fake()->randomElement($tones),
            'image' => null,
        ];
    }

    /**
     * Mark the product as new.
     */
    public function new(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_new' => true,
        ]);
    }

    /**
     * Mark the product as out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }
}
