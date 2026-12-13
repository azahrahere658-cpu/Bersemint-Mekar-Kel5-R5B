<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Pesanan Berhasil {{ $order->order_id }} — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#fffaf6; --ink:#6d4046; --muted:#b08d85; --rose:#c14e5c; --rose-d:#a53c4b; --blush:#fdf0f2; --edge:#f2ddd7; --ok:#5f8f3e; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { min-height: 100dvh; font: 16px/1.5 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); }
    a { color: inherit; text-decoration: none; }
    .top { position: sticky; top: 0; z-index: 40; background: rgba(255,250,246,.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--edge); }
    .top .in { max-width: 900px; margin: 0 auto; padding: 0 20px; height: 64px; display: flex; align-items: center; gap: 12px; }
    .top img { height: 28px; }
    .top .sp { flex: 1; }
    .wrap { max-width: 900px; margin: 0 auto; padding: 34px 20px 60px; }
    .card { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; box-shadow: 0 8px 24px rgba(193,78,92,.05); }
    .card h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.15rem; margin-bottom: 12px; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .badge.pending, .badge.challenge { background: #fff6e0; color: #8a6d1b; }
    .badge.settlement, .badge.processing, .badge.shipped { background: #e8f4e0; color: #3f6b1f; }
    .badge.done { background: #e2f0fb; color: #1f5f8a; }
    .badge.cancel, .badge.expire, .badge.deny, .badge.failure { background: #fde8e8; color: #a33; }
    .hint { background: var(--blush); border: 1px dashed var(--rose); border-radius: 14px; padding: 14px 16px; font-size: .9rem; margin-bottom: 14px; }
    .hint b { color: var(--rose); }
    .kv { display: grid; grid-template-columns: 150px 1fr; gap: 8px; font-size: .9rem; }
    .kv b { color: var(--ink); }
    .kv span { color: var(--muted); }
    .items { margin-top: 8px; font-size: .88rem; color: var(--muted); }
    .items li { margin-left: 18px; }
    .total { display: flex; justify-content: space-between; border-top: 1px solid var(--edge); margin-top: 12px; padding-top: 10px; font-weight: 600; color: var(--ink); }
    .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
    .btn { display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 22px; border-radius: 999px; border: 0; cursor: pointer; font: 600 .9rem "DM Sans", sans-serif; text-decoration: none; }
    .btn.solid { background: var(--rose); color: #fff; }
    .btn.solid:hover { background: var(--rose-d); }
    .btn.line { border: 1px solid var(--rose); color: var(--rose); background: #fff; }

    /* ---------- Hero sukses ---------- */
    .hero { text-align: center; padding: 34px 22px 26px; }
    .hero .check {
      width: 84px; height: 84px; margin: 0 auto 16px; border-radius: 50%;
      background: #e8f4e0; border: 3px solid #9ec97f; color: var(--ok);
      display: flex; align-items: center; justify-content: center;
      font-size: 2.4rem; animation: pop .45s cubic-bezier(.2,1.4,.4,1);
    }
    @keyframes pop { from { transform: scale(.4); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .hero h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.75rem; margin-bottom: 8px; }
    .hero p { color: var(--muted); font-size: .95rem; max-width: 560px; margin: 0 auto; }
    .hero .oid {
      display: inline-block; margin-top: 14px; background: var(--blush); border: 1px dashed var(--rose);
      color: var(--rose); font-weight: 600; letter-spacing: .04em; padding: 8px 18px; border-radius: 999px; font-size: .92rem;
    }
    @media (max-width: 640px) { .kv { grid-template-columns: 1fr; } .wrap { padding: 18px; } }
  </style>
</head>
<body>
  <header class="top">
    <div class="in">
      <a href="{{ route('home') }}"><img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint"></a>
      <span class="sp"></span>
      <a class="btn line" href="{{ route('orders.track') }}" style="height:36px;padding:0 14px;font-size:.82rem">Cek pesanan lain</a>
      <a class="btn line" href="{{ route('home') }}" style="height:36px;padding:0 14px;font-size:.82rem">← Beranda</a>
    </div>
  </header>

  <div class="wrap">
    {{-- ===== Hero: ucapan selamat sesuai kondisi pesanan ===== --}}
    <div class="card hero">
      <img src="/images/logo/berhasil.jpg" alt="Berhasil" style="width: 150px;">

      @if ($order->transaction_status === 'done')
        <h1>Pesanan Selesai! </h1>
        <p>Terima kasih, {{ $order->customer_name }}! Pesanan kamu sudah selesai diterima. Kalau berkenan, yuk bagikan pengalamanmu lewat ulasan.</p>
      @elseif ($order->isPaid())
        <h1>Pembayaran Berhasil! </h1>
        <p>Terima kasih, {{ $order->customer_name }}! Pembayaran pesanan kamu sudah kami terima dan akan segera kami proses.</p>
      @else
        <h1>Pesanan Berhasil Dibuat! </h1>
        <p>Terima kasih, {{ $order->customer_name }}! Pesanan kamu sudah kami terima{{ $order->isCash() ? ' — siapkan pembayaran tunai saat pesanan diterima' : '' }}.</p>
      @endif

      <span class="oid">Order ID: {{ $order->order_id }}</span>
    </div>

    {{-- ===== Langkah selanjutnya ===== --}}
    <div class="hint">
      <b>Langkah selanjutnya:</b><br>
      {{ $order->nextStepText() }}
    </div>

    {{-- ===== Ringkasan pesanan ===== --}}
    <div class="card">
      <h2>Ringkasan Pesanan</h2>
      <div class="kv">
        <b>Order ID</b><span>{{ $order->order_id }}</span>
        <b>Tanggal</b><span>{{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
        <b>Nama</b><span>{{ $order->customer_name }}</span>
        <b>WhatsApp</b><span>{{ $order->customer_phone }}</span>
        <b>Metode bayar</b><span>{{ $order->paymentMethodLabel() }}</span>
        <b>Status</b><span><span class="badge {{ $order->transaction_status }}">{{ $order->label() }}</span></span>
      </div>

      <ul class="items">
        @foreach ((array) $order->items as $it)
          <li>{{ $it['name'] ?? '' }} × {{ $it['qty'] ?? 0 }} — Rp {{ number_format((int) ($it['price'] ?? 0) * (int) ($it['qty'] ?? 0), 0, ',', '.') }}</li>
        @endforeach
      </ul>

      @if ((int) $order->discount > 0)
        <div class="total"><span>Diskon promo {{ $order->promo_code }}</span><span>− Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
      @endif
      <div class="total"><span>Total bayar</span><span>Rp {{ number_format($order->gross_amount, 0, ',', '.') }}</span></div>

      <div class="actions">
        <a class="btn solid" href="{{ route('orders.show', $order->order_id) }}">Lihat Status Pesanan →</a>
        @if ($order->transaction_status === 'pending' && ! $order->isCash())
          <a class="btn line" href="{{ route('orders.show', $order->order_id) }}">Selesaikan Pembayaran</a>
        @endif
        <a class="btn line" href="{{ route('home') }}#katalog">Belanja Lagi</a>
      </div>
    </div>

    {{-- ===== Catatan simpan Order ID ===== --}}
    <div class="card">
      <h2>Simpan Order ID kamu</h2>
      <p style="color:var(--muted);font-size:.9rem">
        Dengan Order ID <b style="color:var(--ink)">{{ $order->order_id }}</b> kamu bisa mengecek status pesanan kapan saja
        lewat menu <a href="{{ route('orders.track') }}" style="color:var(--rose);font-weight:600">Cek Pesanan</a>
        tanpa harus login. Kami juga akan mengabari lewat WhatsApp untuk konfirmasi jadwal.
      </p>
      <div class="actions">
        <a class="btn solid" href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Bersemint, saya sudah memesan dengan Order ID ' . $order->order_id) }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        @auth
          <a class="btn line" href="{{ route('profile.index') }}">Profil &amp; Riwayat Saya</a>
        @else
          <a class="btn line" href="{{ route('customer.login') }}">Masuk untuk lihat semua pesanan</a>
        @endauth
      </div>
    </div>
  </div>
</body>
</html>
