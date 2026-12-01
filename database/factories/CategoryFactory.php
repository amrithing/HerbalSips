<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['Sleep & Unwind', 'Digest & Restore', 'Focus & Energize', 'Daily Wellness'];
        $taglines = [
            'Soft floral infusions for calm evenings',
            'Warming spices and soothing roots',
            'Crisp botanicals for steady clarity',
            'Gentle everyday herbal staples',
        ];

        $index = fake()->numberBetween(0, 3);

        return [
            'name' => $names[$index],
            'tagline' => $taglines[$index],
        ];
    }
}
