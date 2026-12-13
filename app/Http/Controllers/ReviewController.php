<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Support\PhotoUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /** Aturan validasi foto ulasan (dipakai form produk & form pesanan). */
    private function photoRules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }

    private function photoMessages(): array
    {
        return [
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG, PNG, atau WEBP.',
            'photo.max'   => 'Foto maksimal 2 MB.',
        ];
    }

    /**
     * Normalisasi foto SEBELUM validasi: HEIC (foto iPhone) dikonversi ke JPG
     * dan foto kebesaran dikompres, supaya lolos aturan `image` & limit upload PHP.
     */
    private function normalizePhoto(Request $request): void
    {
        PhotoUpload::normalizeField($request, 'photo');
    }

    /**
     * POST /produk/{product}/ulasan
     * Tamu boleh mengulas dengan mengisi nama; pelanggan login otomatis memakai nama akun.
     * Boleh menyertakan satu foto (opsional).
     */
    public function store(Request $request, Product $product): JsonResponse
    {
        $user = $request->user();
        $this->normalizePhoto($request);

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
            'name'    => [$user ? 'nullable' : 'required', 'string', 'max:80'],
            'photo'   => $this->photoRules(),
        ], [
            'rating.required' => 'Pilih jumlah bintang dulu.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'comment.max'     => 'Ulasan maksimal 500 karakter.',
            'name.required'   => 'Nama wajib diisi.',
        ] + $this->photoMessages());

        $photo = $request->file('photo')?->store('reviews', 'public');

        $review = Review::create([
            'product_id' => $product->id,
            'user_id'    => $user?->id,
            'name'       => $user?->name ?: $data['name'],
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
            'photo'      => $photo,
            'is_visible' => true,
        ]);

        $stats = Review::visible()->where('product_id', $product->id)
            ->selectRaw('COUNT(*) as c, AVG(rating) as a')->first();

        return response()->json([
            'message' => 'Terima kasih! Ulasanmu sudah tersimpan.',
            'review'  => [
                'name'    => $review->name,
                'rating'  => $review->rating,
                'comment' => $review->comment,
                'photo'   => $review->photoUrl(),
                'date'    => $review->created_at->timezone('Asia/Jakarta')->format('d M Y'),
            ],
            'avg'   => round((float) ($stats->a ?? $review->rating), 1),
            'count' => (int) ($stats->c ?? 1),
        ], 201);
    }

    /**
     * POST /pesanan/{orderId}/ulasan
     * Ulasan untuk item dalam pesanan — hanya bisa setelah pesanan berstatus "done"
     * (sudah selesai & diterima pembeli). Pesanan milik akun tertentu hanya boleh
     * diulas oleh pemiliknya; pesanan tamu cukup punya Order ID.
     */
    public function storeForOrder(Request $request, string $orderId): RedirectResponse
    {
        $order = Order::where('order_id', $orderId)->first();

        if (! $order) {
            return redirect()->route('orders.track')
                ->withErrors(['q' => 'Pesanan tidak ditemukan.']);
        }

        if ($order->transaction_status !== 'done') {
            return back()->with('err', 'Ulasan baru bisa diberikan setelah pesanan selesai diterima.');
        }

        if ($order->user_id && Auth::id() !== $order->user_id) {
            return back()->with('err', 'Masuk dengan akun yang memesan untuk memberi ulasan pesanan ini.');
        }

        $this->normalizePhoto($request);

        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'rating'     => ['required', 'integer', 'min:1', 'max:5'],
            'comment'    => ['nullable', 'string', 'max:500'],
            'photo'      => $this->photoRules(),
        ], [
            'rating.required' => 'Pilih jumlah bintang dulu.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'comment.max'     => 'Ulasan maksimal 500 karakter.',
            'product_id.required' => 'Pilih produk yang mau diulas.',
        ] + $this->photoMessages());

        // Produk harus benar-benar ada di pesanan ini.
        $itemIds = array_values(array_filter(array_map(fn ($i) => (int) ($i['id'] ?? 0), (array) $order->items)));
        if (! in_array((int) $data['product_id'], $itemIds, true)) {
            return back()->with('err', 'Produk tersebut tidak ada di pesanan ini.');
        }

        $product = Product::find($data['product_id']);
        if (! $product) {
            return back()->with('err', 'Produk sudah tidak tersedia untuk diulas.');
        }

        $photo = $request->file('photo')?->store('reviews', 'public');

        Review::create([
            'product_id' => $product->id,
            'user_id'    => Auth::id(),
            'name'       => Auth::user()?->name ?: $order->customer_name,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
            'photo'      => $photo,
            'is_visible' => true,
        ]);

        return back()->with('ok', 'Terima kasih! Ulasanmu untuk "' . $product->name . '" sudah tersimpan.');
    }
}
