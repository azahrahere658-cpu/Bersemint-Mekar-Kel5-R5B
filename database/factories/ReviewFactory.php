<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id'    => null,
            'name'       => fake()->name(),
            'rating'     => fake()->numberBetween(4, 5),
            'comment'    => fake()->randomElement([
                'Buketnya fresh dan wanginya tahan lama. Suka banget!',
                'Dikirim tepat waktu, packing rapi, kartu ucapannya cantik.',
                'Bunganya sesuai foto, warnanya lembut. Recommended.',
                'Pelayanannya ramah, mau custom warna juga bisa.',
            ]),
            'is_visible' => true,
        ];
    }
}
