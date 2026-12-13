<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Halaman status pesanan untuk pelanggan (bisa dibuka tamu pakai Order ID).
 *  - GET /cek-pesanan              → form lacak pesanan
 *  - GET /pesanan/{orderId}        → detail status + langkah selanjutnya
 *  - GET /pesanan/{orderId}/berhasil → halaman konfirmasi "Pesanan Berhasil" sesudah checkout
 *  - GET /pesanan/{orderId}/status → JSON status terbaru (dipolling halaman pelanggan)
 */
class OrderStatusController extends Controller
{
    public function track(Request $request): \Illuminate\Http\Response
    {
        $q = trim((string) $request->get('q', ''));
        $order = null;
        $error = null;

        if ($q !== '') {
            $order = Order::where('order_id', $q)->first();
            if (! $order) {
                $error = 'Pesanan dengan ID "' . $q . '" tidak ditemukan. Periksa kembali ID pesanan di email/notifikasi kamu.';
            }
        }

        // Kalau sudah login, tampilkan juga daftar pesanan miliknya supaya tidak perlu hapal ID.
        $myOrders = $request->user()
            ? Order::where('user_id', $request->user()->id)->latest()->limit(10)->get()
            : collect();

        return response()
            ->view('orders.track', compact('order', 'error', 'q', 'myOrders'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function show(string $orderId): \Illuminate\Http\Response|RedirectResponse
    {
        $order = Order::where('order_id', $orderId)->first();

        if (! $order) {
            return redirect()->route('orders.track')
                ->withErrors(['q' => 'Pesanan tidak ditemukan. Pastikan ID pesanan sudah benar.']);
        }

        return response()
            ->view('orders.show', ['order' => $order])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * GET /pesanan/{orderId}/berhasil
     * Halaman konfirmasi "Pesanan Berhasil" yang dituju pelanggan sesudah checkout
     * (tunai maupun online) — ringkasan pesanan + langkah selanjutnya, sebelum
     * masuk ke halaman status pesanan.
     */
    public function success(string $orderId): \Illuminate\Http\Response|RedirectResponse
    {
        $order = Order::where('order_id', $orderId)->first();

        if (! $order) {
            return redirect()->route('orders.track')
                ->withErrors(['q' => 'Pesanan tidak ditemukan. Pastikan ID pesanan sudah benar.']);
        }

        return response()
            ->view('orders.success', ['order' => $order])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Status terkini dalam JSON — dipanggil otomatis oleh halaman pelanggan
     * tiap beberapa detik supaya perubahan admin langsung terlihat tanpa reload.
     */
    public function status(string $orderId): JsonResponse
    {
        $order = Order::where('order_id', $orderId)->first();

        if (! $order) {
            return response()->json(['found' => false], 404);
        }

        return response()
            ->json([
                'found'           => true,
                'status'          => $order->transaction_status,
                'label'           => $order->label(),
                'next_step'       => $order->nextStepText(),
                'timeline'        => $order->timeline(),
                'is_cash'         => $order->isCash(),
                'paid_at'         => $order->paid_at?->timezone('Asia/Jakarta')->format('d M Y H:i'),
                'tracking_number' => $order->tracking_number,
                'shipping_status' => $order->shipping_status,
                'updated_at'      => $order->updated_at?->timezone('Asia/Jakarta')->format('d M Y H:i:s'),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
