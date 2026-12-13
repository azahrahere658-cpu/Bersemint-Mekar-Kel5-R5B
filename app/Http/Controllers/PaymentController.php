<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'        => 'required|string|max:120',
            'email'       => 'required|email|max:160',
            'phone'       => ['required', 'string', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'items'          => 'required|array|min:1|max:20',
            'items.*.id'     => 'required|integer',
            'items.*.qty'    => 'required|integer|min:1|max:50',
            'promo_code'     => 'nullable|string|max:40',
            'payment_method' => 'nullable|string|in:online,tunai',
        ], [
            'name.required'   => 'Nama wajib diisi.',
            'name.max'        => 'Nama maksimal 120 karakter.',
            'email.required'  => 'Email wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'phone.required'  => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'     => 'Nomor WhatsApp tidak valid.',
            'items.required'  => 'Keranjang masih kosong.',
            'items.min'       => 'Keranjang masih kosong.',
            'items.*.qty.min' => 'Jumlah minimal 1.',
            'items.*.qty.max' => 'Jumlah maksimal 50.',
        ]);

        $payByCash = ($data['payment_method'] ?? 'online') === 'tunai';

        $qtyById  = collect($data['items'])->pluck('qty', 'id');
        $products = Product::whereIn('id', $qtyById->keys())->where('price', '>', 0)->get();

        if ($products->isEmpty()) {
            return response()->json(['message' => 'Produk tidak valid atau berharga custom. Hubungi kami lewat Chat.'], 422);
        }

        $items = $products->map(fn ($p) => [
            'id'       => (string) $p->id,
            'name'     => Str::limit($p->name, 50, ''),
            'price'    => $p->price,
            'quantity' => (int) $qtyById[$p->id],
        ])->values();

        $gross = $items->sum(fn ($i) => $i['price'] * $i['quantity']);

        // Validasi & hitung diskon promo (jika ada)
        $promoCode = $data['promo_code'] ?? null;
        $discount = 0;
        $promo = null;
        if ($promoCode) {
            $promo = Promo::where('code', $promoCode)->where('is_active', true)->first();
            if ($promo && (! $promo->start_date || $promo->start_date <= now()) && (! $promo->end_date || $promo->end_date >= now())) {
                if ($gross >= $promo->min_order) {
                    $discount = $promo->type === 'percent'
                        ? (int) round($gross * $promo->value / 100)
                        : (int) $promo->value;
                    if ($discount > $gross) $discount = $gross;
                }
            }
        }
        $payAmount = $gross - $discount;

        $order = Order::create([
            'order_id'       => 'BSM-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
            'user_id'        => optional($request->user())->id,
            'customer_name'  => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'],
            'promo_code'     => $promo ? $promo->code : null,
            'discount'       => $discount,
            'items'          => $items->map(fn ($i) => [
                'id' => $i['id'], 'name' => $i['name'], 'price' => $i['price'], 'qty' => $i['quantity'],
            ])->all(),
            'gross_amount'   => $payAmount,
        ]);

        // ===== Bayar tunai (COD) =====
        // Tidak lewat Midtrans: pesanan langsung tersimpan dengan status "pending"
        // dan menunggu admin mengonfirmasi pembayaran tunai di halaman detail pesanan.
        if ($payByCash) {
            $order->update([
                'payment_type'       => 'tunai',
                'transaction_status' => 'pending',
            ]);

            return response()->json([
                'order_id'       => $order->order_id,
                'payment_method' => 'tunai',
                'redirect'       => route('orders.success', $order->order_id),
                'message'        => 'Pesanan diterima. Siapkan pembayaran tunai saat pesanan diterima.',
            ]);
        }

        try {
            $token = Snap::getSnapToken([
                'transaction_details' => ['order_id' => $order->order_id, 'gross_amount' => $payAmount],
                'item_details'        => $items->all(),
                'customer_details'    => [
                    'first_name' => $data['name'],
                    'email'      => $data['email'],
                    'phone'      => $data['phone'],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans snap token gagal', ['order' => $order->order_id, 'err' => $e->getMessage()]);
            $order->update(['transaction_status' => 'failure']);

            return response()->json(['message' => 'Gagal membuat pembayaran. Coba lagi sebentar.'], 502);
        }

        $order->update(['snap_token' => $token]);

        return response()->json([
            'snap_token'     => $token,
            'order_id'       => $order->order_id,
            'payment_method' => 'online',
            'redirect'       => route('orders.success', $order->order_id),
        ]);
    }

    /**
     * POST /midtrans/notification → webhook server-to-server dari Midtrans.
     * Isi URL ini di Dashboard Midtrans: Settings → Configuration → Payment Notification URL.
     */
    public function notification(Request $request): JsonResponse
    {
        $p = $request->all();

        $expected = hash(
            'sha512',
            ($p['order_id'] ?? '') . ($p['status_code'] ?? '') . ($p['gross_amount'] ?? '') . config('services.midtrans.server_key')
        );

        if (! hash_equals($expected, (string) ($p['signature_key'] ?? ''))) {
            Log::warning('Midtrans webhook: signature tidak valid', ['order_id' => $p['order_id'] ?? null]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        DB::transaction(function () use ($p) {
            $order = Order::where('order_id', $p['order_id'])->lockForUpdate()->first();
            if (! $order) {
                return;
            }

            $type  = $p['transaction_status'] ?? 'pending';
            $fraud = $p['fraud_status'] ?? null;

            $status = match (true) {
                $type === 'capture' && $fraud === 'challenge' => 'challenge',
                $type === 'capture'                           => 'settlement',
                default                                       => $type,
            };

            // Notifikasi bisa datang terlambat/berulang: jangan turunkan status yang sudah lunas.
            if ($order->transaction_status === 'settlement' && ! in_array($status, ['settlement', 'refund', 'partial_refund'], true)) {
                return;
            }

            $order->update([
                'transaction_status' => $status,
                'payment_type'       => $p['payment_type'] ?? $order->payment_type,
                'fraud_status'       => $fraud,
                'transaction_id'     => $p['transaction_id'] ?? $order->transaction_id,
                'paid_at'            => $status === 'settlement' ? ($order->paid_at ?? now()) : $order->paid_at,
            ]);
        });

        return response()->json(['message' => 'OK']);
    }
    public function validatePromo(Request $request): JsonResponse
    {
        $code = trim((string) $request->get('code', ''));
        $total = (int) $request->get('total', 0);
        $promo = Promo::where('code', $code)->where('is_active', true)->first();
        if (! $promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak valid.'], 422);
        }
        if ($promo->start_date && $promo->start_date > now()) {
            return response()->json(['valid' => false, 'message' => 'Promo belum aktif.'], 422);
        }
        if ($promo->end_date && $promo->end_date < now()) {
            return response()->json(['valid' => false, 'message' => 'Promo sudah kadaluarsa.'], 422);
        }
        if ($total < $promo->min_order) {
            return response()->json(['valid' => false, 'message' => 'Minimal belanja Rp ' . number_format($promo->min_order, 0, ',', '.')], 422);
        }
        $discount = $promo->type === 'percent'
            ? (int) round($total * $promo->value / 100)
            : (int) $promo->value;
        if ($discount > $total) $discount = $total;
        return response()->json(['valid' => true, 'code' => $promo->code, 'discount' => $discount, 'message' => 'Promo diterapkan.']);
    }
}
