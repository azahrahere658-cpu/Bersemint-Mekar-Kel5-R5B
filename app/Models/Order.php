<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'items', 'gross_amount', 'transaction_status', 'payment_type',
        'fraud_status', 'transaction_id', 'snap_token', 'paid_at',
        'shipping_method', 'shipping_cost', 'shipping_status', 'shipping_address', 'tracking_number',
        'promo_code', 'discount',
    ];

    protected $casts = [
        'items'        => 'array',
        'gross_amount' => 'integer',
        'shipping_cost'=> 'integer',
        'discount'     => 'integer',
        'paid_at'      => 'datetime',
    ];

    public const FINAL_STATUSES = ['settlement', 'deny', 'cancel', 'expire', 'failure'];

    /**
     * Alur status pesanan: kunci = status sekarang, nilai = status yang boleh dituju.
     * Dipakai form admin (detail pesanan) supaya selalu ada "langkah selanjutnya".
     */
    public const STATUS_FLOW = [
        'pending'    => ['settlement', 'cancel', 'expire', 'failure'],
        'challenge'  => ['settlement', 'deny', 'cancel'],
        'settlement' => ['processing', 'shipped', 'done', 'cancel'],
        'processing' => ['shipped', 'done', 'cancel'],
        'shipped'    => ['done'],
        'done'       => [],
        'deny'       => ['pending'],
        'cancel'     => ['pending'],
        'expire'     => ['pending'],
        'failure'    => ['pending'],
    ];

    /** Label bahasa Indonesia untuk setiap status. */
    public const STATUS_LABELS = [
        'pending'    => 'Menunggu pembayaran',
        'challenge'  => 'Menunggu verifikasi',
        'settlement' => 'Pembayaran lunas',
        'processing' => 'Diproses florist',
        'shipped'    => 'Dalam pengiriman',
        'done'       => 'Selesai',
        'deny'       => 'Ditolak',
        'cancel'     => 'Dibatalkan',
        'expire'     => 'Kedaluwarsa',
        'failure'    => 'Gagal',
    ];

    /** Status yang dianggap sudah bayar (untuk statistik & laporan). */
    public const PAID_STATUSES = ['settlement', 'processing', 'shipped', 'done'];

    public function isFinal(): bool
    {
        return in_array($this->transaction_status, self::FINAL_STATUSES, true);
    }

    public function label(): string
    {
        return self::STATUS_LABELS[$this->transaction_status] ?? ($this->transaction_status ?: 'Menunggu pembayaran');
    }

    /** Status berikutnya yang boleh dipilih admin. */
    public function nextStatuses(): array
    {
        return self::STATUS_FLOW[$this->transaction_status] ?? [];
    }

    public function isPaid(): bool
    {
        return in_array($this->transaction_status, self::PAID_STATUSES, true);
    }

    /** Bayar tunai (COD): belum ada notifikasi Midtrans, admin yang konfirmasi. */
    public function isCash(): bool
    {
        return $this->payment_type === 'tunai';
    }

    /** Tampilan metode pembayaran yang ramah dibaca. */
    public function paymentMethodLabel(): string
    {
        if ($this->isCash()) {
            return 'Tunai (bayar saat pesanan diterima)';
        }

        return $this->payment_type ?: 'Online (Midtrans)';
    }

    /** 5 langkah alur pesanan untuk ditampilkan ke pelanggan. */
    public function timeline(): array
    {
        $s = $this->transaction_status;
        $failed = in_array($s, ['deny', 'cancel', 'expire', 'failure'], true);
        $paid   = $this->isPaid();

        return [
            ['t' => 'Pesanan diterima',        'done' => true,  'note' => $this->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i')],
            ['t' => 'Pembayaran',             'done' => $paid,  'note' => $paid ? ($this->paid_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? 'Lunas') : 'Menunggu pembayaran'],
            ['t' => 'Dirangkai florist',      'done' => in_array($s, ['processing', 'shipped', 'done'], true), 'note' => 'Buket dibuat fresh'],
            ['t' => 'Dikirim ke penerima',    'done' => in_array($s, ['shipped', 'done'], true), 'note' => $this->shipping_status === 'shipped' && $this->tracking_number ? 'Resi ' . $this->tracking_number : 'Menunggu jadwal kirim'],
            ['t' => 'Selesai',                'done' => $s === 'done', 'note' => $s === 'done' ? 'Terima kasih!' : ''],
        ];
    }

    /** Label singkat langkah berikutnya untuk admin (tabel "Perlu Tindakan" & export CSV). */
    public function nextActionLabel(): string
    {
        return match ($this->transaction_status) {
            'pending'    => $this->isCash() ? 'Terima pembayaran tunai' : 'Tunggu / konfirmasi pembayaran',
            'settlement' => 'Mulai dirangkai florist',
            'processing' => 'Kirim pesanan',
            'shipped'    => 'Selesaikan pesanan',
            default      => 'Buka detail',
        };
    }

    /** Penjelasan "langkah selanjutnya" untuk pelanggan. */
    public function nextStepText(): string
    {
        if ($this->isCash() && $this->transaction_status === 'pending') {
            return 'Pesanan kami terima. Siapkan pembayaran tunai sebesar Rp '
                . number_format($this->gross_amount, 0, ',', '.')
                . ' saat pesanan diterima/diambil. Toko akan menghubungi WhatsApp kamu untuk konfirmasi jadwal.';
        }

        return match ($this->transaction_status) {
            'pending'    => 'Selesaikan pembayaran agar pesanan segera kami proses. Klik tombol "Bayar sekarang" di bawah, lalu ikuti instruksinya (transfer/VA, e-wallet, QRIS, atau kartu).',
            'challenge'  => 'Pembayaran sedang diverifikasi. Tunggu konfirmasi dari kami, pesanan otomatis diproses setelah lunas.',
            'settlement' => 'Pembayaran lunas! Florist mulai merangkai pesanan kamu (produk ready 1–3 jam, custom 2–3 hari). Kami kabari lewat WhatsApp saat siap dikirim.',
            'processing' => 'Pesanan sedang dirangkai. Estimasi selesai hari ini, lalu dikirim sesuai jadwal yang disepakati.',
            'shipped'    => 'Pesanan dalam perjalanan. Pantau lewat WhatsApp kurir' . ($this->tracking_number ? ' atau resi ' . $this->tracking_number : '') . '.',
            'done'       => 'Pesanan selesai. Terima kasih sudah belanja di Bersemint — yuk beri ulasan di profil kamu!',
            'deny'       => 'Pembayaran ditolak oleh sistem. Silakan ulangi dengan metode lain atau hubungi kami.',
            'expire'     => 'Batas waktu pembayaran habis. Pesanan bisa dibuat ulang kapan saja, atau hubungi kami untuk bantuan.',
            'failure'    => 'Pembayaran gagal. Silakan coba lagi atau pilih metode lain, kami siap membantu.',
            'cancel'     => 'Pesanan dibatalkan. Kamu bisa pesan ulang kapan saja, atau hubungi kami jika butuh bantuan.',
            default      => 'Hubungi kami lewat WhatsApp jika ada pertanyaan mengenai pesanan ini.',
        };
    }
}
