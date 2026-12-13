<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pisahkan kategori produk dari tabel kategori.
 *
 * Kolom teks `products.category` sudah ada sejak awal dan tetap dipakai
 * (form produk, daftar produk, katalog toko). Kolom relasi `category_id`
 * dihapus karena field Kategori pada produk kini hanya input teks biasa —
 * tidak ada lagi foreign key maupun relasi ke tabel `categories`.
 *
 * Tabel `categories` dan seluruh datanya TIDAK disentuh: masih dipakai
 * halaman Kategori pada sidebar admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'category_id')) {
            return;
        }

        // Salin nama kategori ke kolom teks dulu (hanya bila kolom teks masih
        // kosong) supaya data kategori produk lama tidak hilang.
        $names = DB::table('categories')->pluck('name', 'id');
        DB::table('products')->whereNotNull('category_id')->orderBy('id')->chunkById(200, function ($products) use ($names) {
            foreach ($products as $p) {
                $name = $names[$p->category_id] ?? null;
                if ($name !== null && trim((string) $p->category) === '') {
                    DB::table('products')->where('id', $p->id)->update(['category' => $name]);
                }
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'category_id')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('category')->constrained('categories')->nullOnDelete();
        });
    }
};
