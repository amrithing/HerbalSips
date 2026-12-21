<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@herbalsips.test',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        $categories = collect([
            ['name' => 'Sleep & Unwind', 'tagline' => 'Soft floral infusions for calm evenings'],
            ['name' => 'Digest & Restore', 'tagline' => 'Warming spices and soothing roots'],
            ['name' => 'Focus & Energize', 'tagline' => 'Crisp botanicals for steady clarity'],
            ['name' => 'Daily Wellness', 'tagline' => 'Gentle everyday herbal staples'],
        ])->map(fn (array $data) => Category::create($data));

        $products = [
            [
                'name' => 'Moon Garden',
                'category_id' => $categories[0]->id,
                'blend_notes' => 'Chamomile · Lavender',
                'benefit' => 'Sleep & Unwind',
                'price' => 250,
                'stock' => 30,
                'is_new' => true,
                'card_tone' => '#e7e7e1',
                'image' => 'images/products/moon-garden.svg',
                'description' => 'A soft floral blend for settling into slower evenings.',
            ],
            [
                'name' => 'Clear Morning',
                'category_id' => $categories[2]->id,
                'blend_notes' => 'Peppermint · Nettle',
                'benefit' => 'Focus & Energize',
                'price' => 220,
                'stock' => 28,
                'is_new' => true,
                'card_tone' => '#e2e9e2',
                'image' => 'images/products/clear-morning.svg',
                'description' => 'A crisp, bright infusion for a clear and steady start.',
            ],
            [
                'name' => 'Golden Hour',
                'category_id' => $categories[1]->id,
                'blend_notes' => 'Turmeric · Ginger',
                'benefit' => 'Digest & Restore',
                'price' => 180,
                'stock' => 24,
                'is_new' => true,
                'card_tone' => '#ece8da',
                'image' => 'images/products/golden-hour.svg',
                'description' => 'A warming golden cup with a gently spiced finish.',
            ],
            [
                'name' => 'Quiet Meadow',
                'category_id' => $categories[3]->id,
                'blend_notes' => 'Lemon balm · Oat flower',
                'benefit' => 'Daily Wellness',
                'price' => 1200,
                'stock' => 18,
                'is_new' => true,
                'card_tone' => '#e2e7dd',
                'image' => 'images/products/quiet-meadow.svg',
                'description' => 'A mellow green blend for quiet pauses throughout the day.',
            ],
            [
                'name' => 'Himalayan Green Leaf',
                'category_id' => $categories[2]->id,
                'blend_notes' => 'Highland leaf · Spring bud',
                'benefit' => 'Focus & Energize',
                'price' => 450,
                'stock' => 32,
                'is_new' => false,
                'card_tone' => '#e2e9e2',
                'image' => 'images/products/himalayan-green-leaf.svg',
                'description' => 'Hand-picked single-origin leaves with a clean, grassy lift.',
            ],
            [
                'name' => 'Hibiscus Petals',
                'category_id' => $categories[3]->id,
                'blend_notes' => 'Hibiscus · Rosehip',
                'benefit' => 'Daily Wellness',
                'price' => 480,
                'stock' => 22,
                'is_new' => false,
                'card_tone' => '#ece8da',
                'image' => 'images/products/hibiscus-petals.svg',
                'description' => 'Tart ruby petals steeped hot or chilled for bright hydration.',
            ],
            [
                'name' => 'Tulsi Leaf Tea',
                'category_id' => $categories[1]->id,
                'blend_notes' => 'Holy basil · Cardamom',
                'benefit' => 'Digest & Restore',
                'price' => 410,
                'stock' => 26,
                'is_new' => false,
                'card_tone' => '#e2e7dd',
                'image' => 'images/products/tulsi-leaf-tea.svg',
                'description' => 'Aromatic sacred basil leaves balanced for daily grounding.',
            ],
            [
                'name' => 'Chamomile Blossoms',
                'category_id' => $categories[0]->id,
                'blend_notes' => 'Whole chamomile · Linden',
                'benefit' => 'Sleep & Unwind',
                'price' => 520,
                'stock' => 20,
                'is_new' => false,
                'card_tone' => '#e7e7e1',
                'image' => 'images/products/chamomile-blossoms.svg',
                'description' => 'Whole sun-dried blossoms with honeyed warmth before bed.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
