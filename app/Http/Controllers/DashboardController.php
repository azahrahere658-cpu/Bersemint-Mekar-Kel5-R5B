<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $hour = (int) now('Asia/Jakarta')->format('G');
        $salam = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default    => 'Selamat malam',
        };

// price = 0 artinya harga custom → tidak bisa dibayar online, diarahkan ke Chat.
// Hanya tampilkan produk aktif agar admin bisa menyembunyikan tanpa hapus.
// Urutan default: rating tertinggi (5 bintang) → terendah, lalu jumlah ulasan.
        $products = Product::where('is_active', true)
            ->withCount(['visibleReviews as rating_count'])
            ->withAvg(['visibleReviews as rating_avg'], 'rating')
            ->orderBy('created_at')->get()
            ->sortBy([
                ['rating_avg', 'desc'],
                ['rating_count', 'desc'],
            ])->values()->map(fn ($p) => [
                'id'      => $p->id,
                'name'    => $p->name,
                'cat'     => $p->category,
                'price'   => $p->price,
                'image'   => $p->image,
                'rating'  => $p->rating_count ? round((float) $p->rating_avg, 1) : null,
                'reviews' => (int) $p->rating_count,
            ])->values();

// Ulasan untuk bagian "Ulasan Pelanggan" + rotasi testimoni di beranda.
        $reviews = Review::visible()->with('product:id,name')
            ->latest()->limit(9)->get()->map(fn ($r) => [
                'name'    => $r->name,
                'rating'  => $r->rating,
                'comment' => $r->comment,
                'photo'   => $r->photoUrl(),
                'product' => $r->product?->name,
                'date'    => $r->created_at->timezone('Asia/Jakarta')->format('d M Y'),
            ])->values();

        $ratingStats = [
            'count' => Review::visible()->count(),
            'avg'   => round((float) Review::visible()->avg('rating'), 1) ?: 0,
        ];

// Ulasan per produk untuk popup quick view.
        $productReviews = Review::visible()
            ->whereIn('product_id', $products->pluck('id'))
            ->latest()->limit(200)->get()
            ->groupBy('product_id')
            ->map(fn ($rows) => $rows->map(fn ($r) => [
                'name'    => $r->name,
                'rating'  => $r->rating,
                'comment' => $r->comment,
                'photo'   => $r->photoUrl(),
                'date'    => $r->created_at->timezone('Asia/Jakarta')->format('d M Y'),
            ])->values());

        $faq = [
            ['q' => 'Berapa lama proses pembuatan buket?', 'a' => 'Untuk produk ready, kami rangkai di hari yang sama (1–3 jam). Untuk custom dan wedding, sebaiknya pesan 2–3 hari sebelumnya.'],
            ['q' => 'Apakah bisa kirim ke luar kota?', 'a' => 'Bisa. Pengiriman luar kota memakai kurir bunga khusus dengan biaya menyesuaikan tujuan. Hubungi kami lewat WhatsApp untuk cek ongkir.'],
            ['q' => 'Bagaimana cara pembayarannya?', 'a' => 'Pembayaran online aman melalui Midtrans: transfer bank/VA, e-wallet (GoPay, ShopeePay), QRIS, dan kartu kredit.'],
            ['q' => 'Apakah mendapat kartu ucapan?', 'a' => 'Ya, gratis. Tulis pesanmu di kolom "Ucapan kartu / permintaan khusus" di keranjang sebelum checkout.'],
            ['q' => 'Bisa custom warna dan bunga?', 'a' => 'Bisa. Pilih produk dengan label "Harga custom" lalu klik Tanya via Chat, kami kirim penawaran sesuai permintaanmu.'],
            ['q' => 'Apakah bisa pesan di hari yang sama?', 'a' => 'Bisa, selama stok tersedia dan order masuk sebelum jam 15.00 WIB.'],
            ['q' => 'Bagaimana kalau bunga rusak saat pengiriman?', 'a' => 'Kirim foto kondisi bunga maksimal 2 jam setelah diterima via WhatsApp, kami ganti atau kembalikan dana sesuai kebijakan.'],
        ];

        $whatsapp = config('services.whatsapp.number');
        $store = [
            'tagline'   => config('store.tagline'),
            'address'   => config('store.address'),
            'maps_url'  => config('store.maps_url'),
            'hours'     => config('store.hours'),
            'instagram' => config('store.instagram'),
        ];
        $midtrans = [
            'clientKey' => config('services.midtrans.client_key'),
            'snapUrl'   => config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js',
        ];

        return response()
            ->view('dashboard', compact(
                'salam', 'products', 'whatsapp', 'midtrans',
                'reviews', 'ratingStats', 'productReviews', 'faq', 'store'
            ))
 // Halaman toko selalu dinamis: jangan sampai browser (terutama HP)
// menyimpan HTML lama yang token CSRF-nya sudah tidak berlaku.
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
