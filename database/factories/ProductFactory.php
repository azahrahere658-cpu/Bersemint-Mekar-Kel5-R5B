<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => 'fresh',
            'price' => fake()->randomElement([99000, 149000, 185000, 210000]),
            'image' => '/images/site/hero-default.jpg',
            'is_active' => true,
        ];
    }
}
