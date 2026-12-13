<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Product::factory()->create(['name' => 'Bouquet Tes', 'price' => 100000, 'is_active' => true]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_admin_guest_dialihkan_ke_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_customer_tidak_bisa_login_admin(): void
    {
        User::factory()->create(['username' => 'customer', 'role' => User::ROLE_CUSTOMER, 'password' => 'password123']);

        $response = $this->post(route('admin.login.store'), [
            'username' => 'customer',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_checkout_validasi_input(): void
    {
        $response = $this->postJson(route('checkout'), ['items' => []]);

        $response->assertStatus(422);
    }

    public function test_webhook_tolak_signature_salah(): void
    {
        $response = $this->postJson(route('midtrans.notification'), [
            'order_id' => 'BSM-xxx',
            'status_code' => '200',
            'gross_amount' => '1000',
            'signature_key' => 'salah',
            'transaction_status' => 'settlement',
        ]);

        $response->assertStatus(403);
    }
}
