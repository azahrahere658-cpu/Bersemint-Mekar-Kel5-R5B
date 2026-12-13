<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): User
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'role' => User::ROLE_ADMIN,
            'password' => 'password123',
        ]);
        $this->actingAs($admin);

        return $admin;
    }

    public function test_dashboard_menampilkan_statistik(): void
    {
        $this->loginAdmin();
        Product::factory()->count(2)->create();

        $this->get(route('admin.dashboard'))->assertStatus(200)->assertSee('Dashboard');
    }

    public function test_produk_crud(): void
    {
        $this->loginAdmin();

        // create
        $res = $this->post(route('admin.products.store'), [
            'name' => 'Bouquet Tes', 'category' => 'Roses', 'price' => 99000, 'is_active' => 1,
        ]);
        $res->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('products', ['name' => 'Bouquet Tes']);
        $this->get(route('admin.products'))->assertSee('Bouquet Tes');

        // update
        $p = Product::where('name', 'Bouquet Tes')->first();
        $this->put(route('admin.products.update', $p), [
            'name' => 'Bouquet Tes Ubah', 'category' => 'Roses', 'price' => 100000,
        ])->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('products', ['name' => 'Bouquet Tes Ubah']);

        // validasi harga negatif ditolak
        $this->post(route('admin.products.store'), ['name' => 'X', 'price' => -5])
            ->assertSessionHasErrors('price');

        // delete
        $this->delete(route('admin.products.destroy', $p))->assertRedirect(route('admin.products'));
        $this->assertDatabaseMissing('products', ['name' => 'Bouquet Tes Ubah']);
    }

    public function test_pesanan_list_dan_detail(): void
    {
        $this->loginAdmin();
        $order = Order::create([
            'order_id' => 'BSM-TEST-1', 'customer_name' => 'Ani',
            'customer_email' => 'ani@test.com', 'customer_phone' => '0812345678',
            'items' => [['id' => 1, 'name' => 'Rose Perfection', 'price' => 200000, 'qty' => 1]],
            'gross_amount' => 200000, 'transaction_status' => 'settlement',
        ]);

        $this->get(route('admin.orders'))->assertStatus(200)->assertSee('BSM-TEST-1');
        $this->get(route('admin.orders.show', $order))->assertStatus(200)->assertSee('Ani');
    }

    public function test_tamu_tidak_bisa_akses_produk(): void
    {
        $this->get(route('admin.products'))->assertRedirect(route('admin.login'));
    }
}
