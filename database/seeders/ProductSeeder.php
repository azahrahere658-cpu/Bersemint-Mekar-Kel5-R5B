<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Rose Perfection', 'category' => 'Mawar', 'price' => 200000, 'image' => '/images/products/perfection.jpg'],
            ['name' => 'Spring Serenade', 'category' => 'Ulang Tahun', 'price' => 150000, 'image' => '/images/products/serenade.jpg'],
            ['name' => 'Summer Symphony', 'category' => 'Pernikahan', 'price' => 195000, 'image' => '/images/products/symphony.jpg'],
            ['name' => 'Garden Charm', 'category' => 'Ulang Tahun', 'price' => 165000, 'image' => '/images/products/charm.jpg'],
            ['name' => 'Winter Whispers', 'category' => 'Hari Jadi', 'price' => 180000, 'image' => '/images/products/whispers.jpg'],
            ['name' => 'Floral Fantasy', 'category' => 'Pernikahan', 'price' => 225000, 'image' => '/images/products/fantasy.jpg'],
        ];

        foreach ($items as $row) {
            Product::updateOrCreate(['name' => $row['name']], $row + ['is_active' => true]);
        }
    }
}
