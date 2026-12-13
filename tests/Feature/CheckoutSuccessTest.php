<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test revisi:
 *  - Halaman sukses "Pesanan Berhasil" sesudah checkout (tunai & online)
 *  - Area seret-&-jatuhkan (drag-and-drop) foto ulasan di form ulasan
 */
class CheckoutSuccessTest extends TestCase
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
            'order_id'       => 'BSM-SUKSES-' . $seq,
            'customer_name'  => 'Ani',
            'customer_email' => 'ani@test.com',
            'customer_phone' => '0812345678',
            'items'          => [['id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'qty' => 2]],
            'gross_amount'   => $product->price * 2,
            'transaction_status' => 'pending',
            'payment_type'   => 'tunai',
        ], $attrs));
    }

    /* ---------- Checkout → halaman sukses ---------- */

    public function test_checkout_tunai_mengarahkan_ke_halaman_berhasil(): void
    {
        $this->makeProduct();

        $res = $this->postJson(route('checkout'), [
            'name' => 'Budi', 'email' => 'budi@test.com', 'phone' => '081234567890',
            'items' => [['id' => Product::first()->id, 'qty' => 1]],
            'payment_method' => 'tunai',
        ]);

        $res->assertOk()->assertJsonPath('payment_method', 'tunai');

        // Redirect checkout kini menuju halaman "Pesanan Berhasil", bukan langsung halaman status.
        $redirect = $res->json('redirect');
        $this->assertStringContainsString('/berhasil', $redirect);
        $this->assertStringNotContainsString('/status', $redirect);

        $this->get($redirect)
            ->assertOk()
            ->assertSee('Pesanan Berhasil Dibuat')
            ->assertSee($res->json('order_id'))
            ->assertSee('pembayaran tunai')   // langkah selanjutnya untuk COD
            ->assertSee(route('orders.show', $res->json('order_id')), false);
    }

    public function test_halaman_berhasil_menampilkan_ringkasan_pesanan(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product);

        $this->get(route('orders.success', $order->order_id))
            ->assertOk()
            ->assertSee('Ringkasan Pesanan')
            ->assertSee($product->name)
            ->assertSee('Tunai (bayar saat pesanan diterima)')
            ->assertSee('Rp ' . number_format($order->gross_amount, 0, ',', '.'))
            ->assertSee('Simpan Order ID kamu');
    }

    public function test_halaman_berhasil_dengan_promo_menampilkan_diskon(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, [
            'promo_code' => 'HEMAT10',
            'discount'   => 30000,
            'gross_amount' => $product->price * 2 - 30000,
        ]);

        $this->get(route('orders.success', $order->order_id))
            ->assertOk()
            ->assertSee('Diskon promo HEMAT10')
            ->assertSee('− Rp 30.000');
    }

    public function test_halaman_berhasil_pembayaran_online_pending_minta_selesaikan_bayar(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['payment_type' => 'gopay', 'transaction_status' => 'pending']);

        $this->get(route('orders.success', $order->order_id))
            ->assertOk()
            ->assertSee('Pesanan Berhasil Dibuat')
            ->assertSee('Selesaikan Pembayaran')
            ->assertSee('Selesaikan pembayaran agar pesanan segera kami proses');
    }

    public function test_halaman_berhasil_pembayaran_lunas(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['payment_type' => 'gopay', 'transaction_status' => 'settlement']);

        $this->get(route('orders.success', $order->order_id))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil')
            ->assertSee('Pembayaran lunas');
    }

    public function test_halaman_berhasil_pesanan_selesai(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done']);

        $this->get(route('orders.success', $order->order_id))
            ->assertOk()
            ->assertSee('Pesanan Selesai')
            ->assertDontSee('Beri Ulasan'); // form ulasan tetap ada di halaman status, bukan di sini
    }

    public function test_halaman_berhasil_pesanan_tidak_ditemukan_redirect_ke_track(): void
    {
        $this->get(route('orders.success', 'BSM-TIDAK-ADA'))
            ->assertRedirect(route('orders.track'));
    }

    /* ---------- Area drag-and-drop foto ulasan ---------- */

    public function test_dashboard_punya_area_drop_foto_ulasan(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="revDrop"', false)
            ->assertSee('Seret foto ke sini atau klik untuk pilih')
            ->assertSee("setRevPhoto", false);
    }

    public function test_halaman_pesanan_punya_area_drop_foto_ulasan(): void
    {
        $product = $this->makeProduct();
        $order = $this->makeOrder($product, ['transaction_status' => 'done']);

        $this->get(route('orders.show', $order->order_id))
            ->assertOk()
            ->assertSee('class="rev-file rev-drop"', false)
            ->assertSee('Seret foto ke sini atau klik untuk pilih')
            ->assertSee("setFile", false);
    }

    public function test_upload_foto_lewat_form_tetap_bekerja(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $product = $this->makeProduct();

        $this->postJson(route('reviews.store', $product), [
            'rating' => 5,
            'name'   => 'Sari',
            'photo'  => \Illuminate\Http\UploadedFile::fake()->image('ulasan.jpg', 100, 100),
        ])->assertStatus(201)
            ->assertJsonPath('review.photo', fn ($v) => str_starts_with((string) $v, '/storage/reviews/'));

        $this->assertNotNull(\App\Models\Review::first()->photo);
    }
}
