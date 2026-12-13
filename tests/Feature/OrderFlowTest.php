<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(array $attrs = []): Order
    {
        static $seq = 0;
        $seq++;

        return Order::create(array_merge([
            'order_id'       => 'BSM-TEST-FLOW-' . $seq,
            'customer_name'  => 'Ani',
            'customer_email' => 'ani@test.com',
            'customer_phone' => '0812345678',
            'items'          => [['id' => 1, 'name' => 'Rose Perfection', 'price' => 200000, 'qty' => 1]],
            'gross_amount'   => 200000,
            'transaction_status' => 'pending',
        ], $attrs));
    }

    /* ---------- Sisi pelanggan ---------- */

    public function test_halaman_cek_pesanan_bisa_dibuka_tamu(): void
    {
        $this->get(route('orders.track'))->assertOk()->assertSee('Cek Status Pesanan');
    }

    public function test_pelanggan_bisa_lacak_pesanan_dengan_order_id(): void
    {
        $order = $this->makeOrder();

        $this->get(route('orders.track') . '?q=' . $order->order_id)
            ->assertOk()
            ->assertSee($order->order_id)
            ->assertSee('Langkah selanjutnya');
    }

    public function test_lacak_pesanan_tidak_ditemukan_memberi_error(): void
    {
        $this->get(route('orders.track') . '?q=BSM-HILANG')
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_halaman_detail_status_pesanan_tampil_dengan_alur(): void
    {
        $order = $this->makeOrder();

        $this->get(route('orders.show', $order->order_id))
            ->assertOk()
            ->assertSee('Alur Pesanan')
            ->assertSee('Pesanan diterima')
            ->assertSee('Selesaikan pembayaran');
    }

    public function test_order_id_ngawur_dialihkan_ke_halaman_cek(): void
    {
        $this->get(route('orders.show', 'BSM-TIDAK-ADA'))->assertRedirect(route('orders.track'));
    }

    public function test_checkout_tunai_membuat_pesanan_tanpa_snap_token(): void
    {
        Product::factory()->create(['price' => 150000, 'is_active' => true]);
        $product = Product::first();

        $res = $this->postJson(route('checkout'), [
            'name' => 'Budi', 'email' => 'budi@test.com', 'phone' => '081234567890',
            'items' => [['id' => $product->id, 'qty' => 1]],
            'payment_method' => 'tunai',
        ]);

        $res->assertOk()
            ->assertJsonPath('payment_method', 'tunai')
            ->assertJsonStructure(['order_id', 'redirect']);

        $this->assertDatabaseHas('orders', [
            'order_id'          => $res->json('order_id'),
            'payment_type'      => 'tunai',
            'transaction_status'=> 'pending',
        ]);

        // Halaman status pesanan bisa langsung dibuka pelanggan.
        $this->get($res->json('redirect'))->assertOk()->assertSee('pembayaran tunai');
    }

    public function test_checkout_tunai_dengan_metode_ngawur_ditolak(): void
    {
        $this->postJson(route('checkout'), [
            'name' => 'Budi', 'email' => 'budi@test.com', 'phone' => '081234567890',
            'items' => [['id' => 1, 'qty' => 1]],
            'payment_method' => 'bitcoin',
        ])->assertStatus(422)->assertJsonValidationErrors('payment_method');
    }

    /* ---------- Sisi admin ---------- */

    private function loginAdmin(): User
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN, 'password' => 'password123']);
        $this->actingAs($admin);

        return $admin;
    }

    public function test_detail_pesanan_admin_punya_tombol_alur(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder();

        $this->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Alur Pesanan')
            ->assertSee('Langkah berikutnya')
            ->assertSee('pembayaran online', false);
    }

    public function test_detail_pesanan_selesai_cukup_satu_baris_ringkas(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(['transaction_status' => 'done']);

        $res = $this->get(route('admin.orders.show', $order))->assertOk();

        // Status final: hanya satu kalimat pendek — tanpa kotak langkah,
        // tanpa baris "Status final", dan tanpa pilihan status.
        $res->assertSee('Status sekarang');
        $res->assertSee('Pesanan selesai — tidak ada aksi lagi.');
        $res->assertDontSee('Langkah berikutnya');
        $res->assertDontSee('Status final — pesanan tidak bisa diubah lagi.');
        $res->assertDontSee('Simpan Status');
    }

    public function test_admin_bisa_majukan_status_pending_ke_settlement(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(['payment_type' => 'tunai']);

        $this->put(route('admin.orders.status', $order), ['transaction_status' => 'settlement'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('settlement', $order->transaction_status);
        $this->assertNotNull($order->paid_at, 'Waktu bayar harus tercatat saat lunas');
    }

    public function test_admin_tidak_boleh_lompat_status(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(); // pending

        $this->put(route('admin.orders.status', $order), ['transaction_status' => 'done'])
            ->assertSessionHas('err');

        $this->assertSame('pending', $order->refresh()->transaction_status);
    }

    public function test_admin_tidak_bisa_ubah_status_final(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(['transaction_status' => 'done']);

        $this->put(route('admin.orders.status', $order), ['transaction_status' => 'pending'])
            ->assertSessionHas('err');

        $this->assertSame('done', $order->refresh()->transaction_status);
    }

    public function test_status_ngawur_ditolak(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder();

        $this->put(route('admin.orders.status', $order), ['transaction_status' => 'wakwaw'])
            ->assertSessionHasErrors('transaction_status');
    }

    public function test_admin_konfirmasi_pembayaran_tunai(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(['payment_type' => 'tunai']);

        $this->post(route('admin.orders.confirm-cash', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame('settlement', $order->transaction_status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_konfirmasi_tunai_hanya_untuk_pesanan_tunai_pending(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder(['transaction_status' => 'settlement']); // bukan pending

        $this->post(route('admin.orders.confirm-cash', $order))->assertSessionHas('err');
        $this->assertSame('settlement', $order->refresh()->transaction_status);
    }

    public function test_dashboard_admin_menampilkan_panel_perlu_tindakan(): void
    {
        $this->loginAdmin();
        $order = $this->makeOrder();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Perlu Tindakan')
            ->assertSee($order->order_id);
    }

    public function test_alur_status_lengkap_untuk_semua_status(): void
    {
        // Setiap status final tidak punya langkah berikutnya.
        foreach (['done'] as $final) {
            $order = $this->makeOrder(['transaction_status' => $final]);
            $this->assertSame([], $order->nextStatuses());
        }

        // Settlement harus bisa maju ke processing.
        $order = $this->makeOrder(['transaction_status' => 'settlement']);
        $this->assertContains('processing', $order->nextStatuses());

        // Label Indonesia tersedia untuk semua status yang ada di alur.
        foreach (array_keys(Order::STATUS_FLOW) as $status) {
            $this->assertArrayHasKey($status, Order::STATUS_LABELS, "Label untuk status {$status} belum ada");
        }
    }
}
