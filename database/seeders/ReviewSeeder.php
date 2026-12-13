<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (Review::exists()) {
            return;
        }

        $samples = [
            ['Anisa P.', 5, 'Mawarnya mekar sempurna, wanginya sempat bikin satu ruangan jadi harum. Pacar saya senang banget!'],
            ['Budi S.', 5, 'Order pagi, sore sudah sampai. Kartu ucapannya ditulis rapi sesuai pesan saya.'],
            ['Sinta M.', 4, 'Sudah tiga kali order untuk wisuda dan wedding, tidak pernah kecewa. Bunganya selalu fresh.'],
            ['Rani A.', 5, 'Minta custom warna dusty pink dan hasilnya persis seperti yang saya bayangkan.'],
            ['Dimas K.', 4, 'Packing aman, bunga tidak ada yang penyok. Pengiriman sedikit lebih lama dari perkiraan tapi tetap oke.'],
            ['Nadia F.', 5, 'Beli untuk anniversary, istri saya sampai foto-foto buketnya. Terima kasih Bersemint!'],
        ];

        $products = Product::orderBy('id')->get();
        if ($products->isEmpty()) {
            return;
        }

        foreach ($samples as $i => [$name, $rating, $comment]) {
            Review::create([
                'product_id' => $products[$i % $products->count()]->id,
                'name'       => $name,
                'rating'     => $rating,
                'comment'    => $comment,
                'is_visible' => true,
            ]);
        }
    }
}
