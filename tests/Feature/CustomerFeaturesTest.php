<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_menampilkan_ulasan_faq_dan_footer(): void
    {
        $product = Product::factory()->create(['name' => 'Rose Perfection', 'price' => 200000]);
        Review::factory()->create([
            'product_id' => $product->id,
            'name' => 'Anisa',
            'rating' => 5,
            'comment' => 'Wanginya tahan lama.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ULASAN PELANGGAN')
            ->assertSee('PERTANYAAN UMUM')
            ->assertSee('TENTANG KAMI')
            ->assertSee('Jam Buka')
            ->assertSee('Anisa')
            ->assertSee('Lokasi Toko');
    }

    public function test_tamu_bisa_mendaftar_dan_langsung_login(): void
    {
        $res = $this->post(route('customer.register.store'), [
            'name' => 'Sari Baru',
            'username' => 'sari',
            'email' => 'sari@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $res->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'sari',
            'email' => 'sari@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_registrasi_menolak_username_dan_email_duplikat(): void
    {
        User::factory()->create(['username' => 'sari', 'email' => 'sari@example.com']);

        $this->post(route('customer.register.store'), [
            'name' => 'Sari Lain',
            'username' => 'sari',
            'email' => 'sari@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors(['username', 'email']);
    }

    public function test_pelanggan_bisa_login_dengan_username(): void
    {
        User::factory()->create([
            'username' => 'sari',
            'password' => 'rahasia123',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->post(route('customer.login.store'), [
            'username' => 'sari',
            'password' => 'rahasia123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_admin_bisa_login_dari_halaman_masuk(): void
    {
        // Form "Masuk" di landing page dipakai semua peran: admin diarahkan ke panel.
        User::factory()->create([
            'username' => 'admin',
            'password' => 'rahasia123',
            'role'     => User::ROLE_ADMIN,
        ]);

        $this->post(route('customer.login.store'), [
            'username' => 'admin',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
    }

    public function test_login_pelanggan_bisa_dengan_email(): void
    {
        User::factory()->create([
            'username' => 'sari',
            'email'    => 'sari@example.com',
            'password' => 'rahasia123',
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $this->post(route('customer.login.store'), [
            'username' => 'sari@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_login_dengan_password_salah_tetap_ditolak(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'rahasia123',
            'role'     => User::ROLE_ADMIN,
        ]);

        $this->post(route('customer.login.store'), [
            'username' => 'admin',
            'password' => 'salah-banget',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_tamu_bisa_kirim_ulasan_dengan_nama(): void
    {
        $product = Product::factory()->create();

        $res = $this->postJson(route('reviews.store', $product), [
            'name' => 'Tamu Satu',
            'rating' => 5,
            'comment' => 'Cantik sekali buketnya.',
        ]);

        $res->assertCreated()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('review.name', 'Tamu Satu');

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'name' => 'Tamu Satu',
            'rating' => 5,
        ]);
    }

    public function test_ulasan_pelanggan_login_memakai_nama_akun(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create(['name' => 'Sari Anggraini']);

        $this->actingAs($user)->postJson(route('reviews.store', $product), [
            'rating' => 4,
            'comment' => 'Packing rapi.',
        ])->assertCreated();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'name' => 'Sari Anggraini',
            'rating' => 4,
        ]);
    }

    public function test_ulasan_wajib_punya_rating_valid(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('reviews.store', $product), [
            'name' => 'Tamu',
            'rating' => 9,
        ])->assertStatus(422)->assertJsonValidationErrors('rating');
    }
}
