<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Pemisahan fitur Kategori & Produk:
 * - sidebar Kategori tetap ada dan berfungsi mengelola kategori,
 * - field Kategori pada produk hanya input teks biasa (tanpa relasi/FK).
 */
class CategoryProductTest extends TestCase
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

    /* ---------- 1. Sidebar ---------- */

    public function test_urutan_sidebar_kategori_sebelum_produk(): void
    {
        $this->loginAdmin();
        $html = $this->get(route('admin.dashboard'))->assertOk()->getContent();

        $nav = substr($html, strpos($html, '<nav>'), strpos($html, '</nav>') - strpos($html, '<nav>'));

        $kategori = strpos($nav, '>Kategori</a>');
        $produk = strpos($nav, '>Produk</a>');

        $this->assertNotFalse($kategori, 'Link Kategori harus tetap ada di sidebar');
        $this->assertNotFalse($produk, 'Link Produk harus tetap ada di sidebar');
        $this->assertLessThan($produk, $kategori, 'Kategori harus berada di atas Produk');

        // Menu lain tetap utuh sesuai urutan yang diminta.
        foreach (['Dashboard', 'Stok', 'Pesanan', 'Pembayaran', 'Pengiriman', 'Pelanggan', 'Pengguna', 'Promo', 'Pengaturan', 'Lihat Toko'] as $menu) {
            $this->assertStringContainsString(">$menu</a>", $nav, "Menu $menu harus ada di sidebar");
        }
    }

    /* ---------- 5. Struktur database ---------- */

    public function test_kolom_relati_sudah_dihapus_tabel_kategori_tetap_ada(): void
    {
        $this->loginAdmin();

        $this->assertFalse(
            Schema::hasColumn('products', 'category_id'),
            'Kolom relasi category_id harus dihapus dari tabel products'
        );
        $this->assertTrue(Schema::hasColumn('products', 'category'), 'Kolom teks category harus tetap ada');
        $this->assertTrue(Schema::hasTable('categories'), 'Tabel kategori harus tetap ada');
        $this->assertFalse(method_exists(new Product, 'categoryRel'), 'Relasi produk ke kategori harus dihapus');
        $this->assertFalse(method_exists(new Category, 'products'), 'Relasi kategori ke produk harus dihapus');
    }

    /* ---------- 3. Form tambah/edit produk ---------- */

    public function test_form_produk_hanya_punya_satu_field_kategori_teks(): void
    {
        $this->loginAdmin();

        foreach ([
            'create' => route('admin.products.create'),
            'edit'   => route('admin.products.edit', Product::factory()->create(['category' => 'Mawar'])),
        ] as $label => $url) {
            $res = $this->get($url)->assertOk();

            $res->assertSee('<label>Kategori', false);
            $res->assertSee('name="category"', false);
            $res->assertDontSee('name="category_id"', false);
            $res->assertDontSee('Kategori (relasi)', false);
            $res->assertDontSee('Kategori (teks)', false);
            $res->assertDontSee('-- pilih --', false);
        }
    }

    public function test_produk_baru_menyimpan_kategori_sebagai_teks(): void
    {
        $this->loginAdmin();

        $this->post(route('admin.products.store'), [
            'name' => 'Buket Mawar', 'category' => 'Mawar, Pernikahan',
            'price' => 250000, 'is_active' => 1,
        ])->assertRedirect(route('admin.products'));

        $product = Product::where('name', 'Buket Mawar')->first();
        $this->assertNotNull($product);
        $this->assertSame('Mawar, Pernikahan', $product->category);

        // Daftar produk menampilkan kategori teks apa adanya.
        $this->get(route('admin.products'))->assertOk()->assertSee('Mawar, Pernikahan');
    }

    public function test_produk_bisa_diedit_kategori_teks_dan_dihapus(): void
    {
        $this->loginAdmin();
        $product = Product::factory()->create(['category' => 'Mawar']);

        $this->put(route('admin.products.update', $product), [
            'name' => 'Buket Ubah', 'category' => 'Pernikahan', 'price' => 300000, 'is_active' => 1,
        ])->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertSame('Buket Ubah', $product->name);
        $this->assertSame('Pernikahan', $product->category);

        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Pernikahan');

        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /* ---------- 2 & 4. Fitur halaman Kategori ---------- */

    public function test_kategori_bisa_ditambah_dan_muncul_di_daftar(): void
    {
        $this->loginAdmin();

        $this->post(route('admin.categories.store'), [
            'name' => 'Anniversary', 'description' => 'Ulang tahun pernikahan',
        ])->assertRedirect();

        $category = Category::where('name', 'Anniversary')->first();
        $this->assertNotNull($category, 'Kategori harus tersimpan di database');
        $this->assertNotEmpty($category->slug, 'Slug wajib terisi otomatis');
        $this->assertSame('Ulang tahun pernikahan', $category->description);

        $this->get(route('admin.categories'))
            ->assertOk()
            ->assertSee('Anniversary')
            ->assertSee('Ulang tahun pernikahan');
    }

    public function test_kategori_bisa_diedit(): void
    {
        $this->loginAdmin();
        $category = Category::create(['name' => 'Lama', 'slug' => 'lama', 'is_active' => true]);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Baru', 'description' => 'Deskripsi baru', 'is_active' => 1,
        ])->assertRedirect();

        $category->refresh();
        $this->assertSame('Baru', $category->name);
        $this->assertSame('Deskripsi baru', $category->description);
        $this->get(route('admin.categories'))->assertOk()->assertSee('Baru');
    }

    public function test_kategori_bisa_dinonaktifkan_lalu_diaktifkan(): void
    {
        $this->loginAdmin();
        $category = Category::create(['name' => 'Mawar', 'slug' => 'mawar', 'is_active' => true]);

        // Tombol "Nonaktifkan" di daftar mengirim is_active = 0
        $this->put(route('admin.categories.update', $category), [
            'name' => $category->name, 'description' => '', 'is_active' => 0,
        ])->assertRedirect();
        $this->assertSame(0, (int) $category->refresh()->is_active);
        $this->get(route('admin.categories'))->assertOk()->assertSee('Nonaktif');

        // Tombol "Aktifkan" mengirim is_active = 1
        $this->put(route('admin.categories.update', $category), [
            'name' => $category->name, 'description' => '', 'is_active' => 1,
        ])->assertRedirect();
        $this->assertSame(1, (int) $category->refresh()->is_active);
        $this->get(route('admin.categories'))->assertOk()->assertSee('Aktif');
    }

    public function test_kategori_bisa_dihapus(): void
    {
        $this->loginAdmin();
        $category = Category::create(['name' => 'Hapus Saya', 'slug' => 'hapus-saya']);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_halaman_kategori_menghitung_produk_dari_kolom_teks(): void
    {
        $this->loginAdmin();
        Category::create(['name' => 'Mawar', 'slug' => 'mawar']);
        Product::factory()->create(['category' => 'Mawar, Pernikahan']);

        // Tanpa relasi: jumlah produk tetap tampil, dihitung dari kolom teks.
        $this->get(route('admin.categories'))
            ->assertOk()
            ->assertSee('<td>Mawar</td><td>mawar</td><td>1</td>', false);
    }

    public function test_menghapus_kategori_tidak_mempengaruhi_produk(): void
    {
        $this->loginAdmin();
        $category = Category::create(['name' => 'Mawar', 'slug' => 'mawar']);
        $product = Product::factory()->create(['category' => 'Mawar']);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();

        $this->assertSame('Mawar', $product->refresh()->category, 'Kategori teks produk tidak boleh ikut terhapus');
    }

    /* ---------- Katalog toko ---------- */

    public function test_produk_tampil_di_halaman_toko_dengan_kategori_teks(): void
    {
        Product::factory()->create([
            'name' => 'Buket Mawar Premium', 'category' => 'Mawar',
            'price' => 150000, 'is_active' => true,
        ]);

        $res = $this->get(route('home'))->assertOk();
        $res->assertSee('Buket Mawar Premium');
        $res->assertSee('Mawar');
    }
}
