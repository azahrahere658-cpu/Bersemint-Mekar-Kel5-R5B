<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Test revisi tampilan pelanggan & admin:
 *  - keterangan Fresh Flower, urutan terlaris 5→4, foto ulasan, garis bawah nav
 *  - status pesanan real-time (endpoint JSON), ulasan setelah pesanan selesai
 */
class RevisionTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attrs = []): Product
    {
        return Product::factory()->create(array_merge([
            'name' => 'Buket Mawar Segar',
            'price' => 150000,
            'is_active' => true,
        ], $attrs));
    }

    private function makeOrder(Product $product, array $attrs = []): Order
    {
        static $seq = 0;
        $seq++;

        return Order::create(array_merge([
            'order_id'       => 'BSM-REV-' . $seq,
            'customer_name'  => 'Ani',
            'customer_email' => 'ani@test.com',
            'customer_phone' => '0812345678',
            'items'          => [['id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'qty' => 1]],
            'gross_amount'   => $product->price,
            'transaction_status' => 'pending',
        ], $attrs));
    }

    private function addReview(Product $product, int $rating): Review
    {
        return Review::create([
            'product_id' => $product->id,
            'name'       => 'Penilai',
            'rating'     => $rating,
            'comment'    => 'Mantap',
            'is_visible' => true,
        ]);
    }

    /* ---------- Pelanggan: Fresh flower, urutan rating, garis bawah nav ---------- */

    public function test_halaman_toko_menampilkan_keterangan_fresh_flower(): void
    {
        $this->makeProduct();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Fresh Flower')
            ->assertSee('fresh flower');
    }

    public function test_urutan_terlaris_dari_bintang_5_ke_4(): void
    {
        // Produk tanpa ulasan dibuat paling awal; rating 4 dan 5 menyusul.
        $tanpaUlasan = $this->makeProduct(['name' => 'Tanpa Ulasan', 'created_at' => now()->subDays(3)]);
        $bintang4    = $this->makeProduct(['name' => 'Bintang Empat', 'created_at' => now()->subDays(2)]);
        $bintang5    = $this->makeProduct(['name' => 'Bintang Lima', 'created_at' => now()->subDay()]);

        $this->addReview($bintang4, 4);
        $this->addReview($bintang5, 5);

        $res = $this->get(route('home'));
        $res->assertOk();

        // Data produk di halaman (dipakai grid) harus berurutan 5 → 4 → tanpa ulasan.
        $products = $res->original->getData()['products'];
        $this->assertSame(
            [$bintang5->id, $bintang4->id, $tanpaUlasan->id],
            $products->pluck('id')->all()
        );
        $this->assertSame(5.0, (float) $products[0]['rating']);
        $this->assertSame(4.0, (float) $products[1]['rating']);
    }

    public function test_pilihan_urutan_rating_jadi_default_di_navbar(): void
    {
        $res = $this->get(route('home'));

        $res->assertOk()
            ->assertSee('<option value="rating" selected>', false)
            // Garis bawah menu navigasi (scroll-spy) sudah dipasang
            ->assertSee('.links a::after', false)
            ->assertSee('class="page"', false);
    }

    /* ---------- Foto ulasan ---------- */

    public function test_ulasan_produk_bisa_dengan_foto(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();

        $this->postJson(route('reviews.store', $product), [
            'rating'  => 5,
            'comment' => 'Buketnya cantik',
            'name'    => 'Sari',
            'photo'   => UploadedFile::fake()->image('ulasan.jpg', 200, 200),
        ])->assertStatus(201)
            ->assertJsonPath('review.photo', fn ($v) => str_starts_with((string) $v, '/storage/reviews/'));

        $review = Review::first();
        $this->assertNotNull($review->photo);
        Storage::disk('public')->assertExists($review->photo);
        $this->assertSame('/storage/' . $review->photo, $review->photoUrl());
    }

    public function test_foto_ulasan_yang_bukan_gambar_ditolak(): void
    {
        $product = $this->makeProduct();

        $this->postJson(route('reviews.store', $product), [
            'rating' => 5,
            'name'   => 'Sari',
            'photo'  => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertStatus(422)->assertJsonValidationErrors('photo');
    }

    public function test_tampilan_ulasan_menampilkan_foto(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();
        $photo = UploadedFile::fake()->image('foto.jpg', 100, 100)->store('reviews', 'public');
        Review::create([
            'product_id' => $product->id, 'name' => 'Sari', 'rating' => 5,
            'comment' => 'Cakep', 'photo' => $photo, 'is_visible' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('/storage/' . $photo, false);
    }

    /* ---------- Status real-time ---------- */

    public function test_endpoint_status_pesanan_mengembalikan_json(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'processing']);

        $this->get(route('orders.status', $order->order_id))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('status', 'processing')
            ->assertJsonPath('label', 'Diproses florist')
            ->assertJsonStructure(['timeline', 'next_step', 'paid_at', 'updated_at']);
    }

    public function test_endpoint_status_pesanan_tidak_ada_jadi_404(): void
    {
        $this->get(route('orders.status', 'BSM-TIDAK-ADA'))->assertNotFound();
    }

    public function test_halaman_status_menampilkan_skrip_pemantauan(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product);

        $this->get(route('orders.show', $order->order_id))
            ->assertOk()
            ->assertSee('stBadge', false)
            ->assertSee('setInterval(poll, 5000)', false);
    }

    public function test_profil_menyediakan_json_status_pesanan(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $mine = $this->makeOrder($product, ['user_id' => $user->id, 'transaction_status' => 'done']);
        $this->makeOrder($product); // milik orang lain — tidak boleh ikut muncul

        $this->actingAs($user)->get(route('profile.statuses'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.order_id', $mine->order_id)
            ->assertJsonPath('0.status', 'done')
            ->assertJsonPath('0.label', 'Selesai');
    }

    public function test_profil_tamu_tidak_bisa_akses_status_json(): void
    {
        $this->get(route('profile.statuses'))->assertRedirect(route('customer.login'));
    }

    /* ---------- Ulasan setelah pesanan selesai ---------- */

    public function test_halaman_pesanan_selesai_menampilkan_form_ulasan(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done']);

        $this->get(route('orders.show', $order->order_id))
            ->assertOk()
            ->assertSee('Beri Ulasan')
            ->assertSee(route('orders.review', $order->order_id), false);
    }

    public function test_halaman_pesanan_belum_selesai_tidak_ada_form_ulasan(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'shipped']);

        $this->get(route('orders.show', $order->order_id))
            ->assertOk()
            ->assertDontSee('id="ulasan-pesanan"', false);
    }

    public function test_ulasan_dari_pesanan_selesai_berhasil_disimpan(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done']);

        $this->post(route('orders.review', $order->order_id), [
            'product_id' => $product->id,
            'rating'     => 5,
            'comment'    => 'Sampai dengan selamat',
            'photo'      => UploadedFile::fake()->image('bukti.jpg', 120, 120),
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'rating'     => 5,
            'comment'    => 'Sampai dengan selamat',
        ]);
        $this->assertNotNull(Review::first()->photo);
    }

    public function test_ulasan_pesanan_belum_selesai_ditolak(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'settlement']);

        $this->post(route('orders.review', $order->order_id), [
            'product_id' => $product->id,
            'rating'     => 5,
        ])->assertSessionHas('err');

        $this->assertSame(0, Review::count());
    }

    public function test_ulasan_pesanan_tidak_boleh_produk_di_luar_pesanan(): void
    {
        $inOrder = $this->makeProduct();
        $other   = $this->makeProduct(['name' => 'Produk Lain']);
        $order = $this->makeOrder($inOrder, ['transaction_status' => 'done']);

        $this->post(route('orders.review', $order->order_id), [
            'product_id' => $other->id,
            'rating'     => 5,
        ])->assertSessionHas('err');

        $this->assertSame(0, Review::count());
    }

    public function test_ulasan_pesanan_milik_akun_hanya_pemiliknya(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done', 'user_id' => $owner->id]);

        $this->actingAs($intruder)->post(route('orders.review', $order->order_id), [
            'product_id' => $product->id,
            'rating'     => 1,
        ])->assertSessionHas('err');

        $this->assertSame(0, Review::count());

        // Pemiliknya sendiri boleh.
        $this->actingAs($owner)->post(route('orders.review', $order->order_id), [
            'product_id' => $product->id,
            'rating'     => 5,
        ])->assertRedirect();

        $this->assertSame(1, Review::count());
    }

    public function test_ulasan_rating_ngawur_ditolak(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done']);

        $this->post(route('orders.review', $order->order_id), [
            'product_id' => $product->id,
            'rating'     => 9,
        ])->assertSessionHasErrors('rating');
    }

    public function test_profil_menampilkan_tombol_ulasan_untuk_pesanan_selesai(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $this->makeOrder($product, ['user_id' => $user->id, 'transaction_status' => 'done']);
        $this->makeOrder($product, ['user_id' => $user->id, 'transaction_status' => 'pending']);

        $res = $this->actingAs($user)->get(route('profile.index'));
        $res->assertOk()->assertSee('Beri Ulasan');
        // Tombol untuk pesanan yang belum selesai disembunyikan lewat CSS inline
        $this->assertSame(1, substr_count($res->getContent(), 'background:#7d9b45;display:none'));
        // Dua tombol ter-render (satu pesanan disembunyikan lewat display:none)
        $this->assertSame(2, substr_count($res->getContent(), '#ulasan-pesanan'));
    }
}
