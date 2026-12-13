<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Cek Status Pesanan — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#fffaf6; --ink:#6d4046; --muted:#b08d85; --rose:#c14e5c; --rose-d:#a53c4b; --blush:#fdf0f2; --edge:#f2ddd7; --ok:#5f8f3e; --err:#c0392b; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { min-height: 100dvh; font: 16px/1.5 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); }
    a { color: inherit; text-decoration: none; }
    .top { position: sticky; top: 0; z-index: 40; background: rgba(255,250,246,.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--edge); }
    .top .in { max-width: 900px; margin: 0 auto; padding: 0 20px; height: 64px; display: flex; align-items: center; gap: 12px; }
    .top img { height: 28px; }
    .top .sp { flex: 1; }
    .wrap { max-width: 900px; margin: 0 auto; padding: 28px 20px 60px; }
    h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.7rem; margin-bottom: 6px; }
    .sub { color: var(--muted); font-size: .92rem; margin-bottom: 20px; }
    .card { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; box-shadow: 0 8px 24px rgba(193,78,92,.05); }
    .card h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.2rem; margin-bottom: 12px; }
    form.find { display: flex; gap: 8px; flex-wrap: wrap; }
    form.find input { flex: 1; min-width: 220px; height: 46px; padding: 0 16px; border-radius: 12px; border: 1px solid var(--edge); font: inherit; color: var(--ink); outline: none; background: #fff; }
    form.find input:focus { border-color: var(--rose); }
    .btn { display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 22px; border-radius: 999px; border: 0; cursor: pointer; font: 600 .9rem "DM Sans", sans-serif; text-decoration: none; }
    .btn.solid { background: var(--rose); color: #fff; }
    .btn.solid:hover { background: var(--rose-d); }
    .btn.line { border: 1px solid var(--rose); color: var(--rose); background: #fff; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .badge.pending, .badge.challenge { background: #fff6e0; color: #8a6d1b; }
    .badge.settlement, .badge.processing, .badge.shipped { background: #e8f4e0; color: #3f6b1f; }
    .badge.done { background: #e2f0fb; color: #1f5f8a; }
    .badge.cancel, .badge.expire, .badge.deny, .badge.failure { background: #fde8e8; color: #a33; }
    .hint { background: var(--blush); border: 1px dashed var(--rose); border-radius: 14px; padding: 14px 16px; font-size: .9rem; margin-bottom: 14px; }
    .hint b { color: var(--rose); }
    .steps { display: grid; gap: 10px; margin-top: 6px; }
    .step { display: grid; grid-template-columns: 22px 1fr; gap: 12px; align-items: start; padding: 10px 12px; border-radius: 12px; background: #fffdfb; border: 1px solid var(--edge); }
    .step .dot { width: 14px; height: 14px; border-radius: 50%; background: var(--edge); margin-top: 5px; }
    .step.done .dot { background: var(--rose); box-shadow: 0 0 0 4px rgba(193,78,92,.15); }
    .step b { font-size: .92rem; }
    .step small { display: block; color: var(--muted); font-size: .8rem; }
    .step.now { background: var(--blush); border-color: var(--rose); }
    .kv { display: grid; grid-template-columns: 150px 1fr; gap: 8px; font-size: .9rem; }
    .kv b { color: var(--ink); }
    .kv span { color: var(--muted); }
    .items { margin-top: 8px; font-size: .88rem; color: var(--muted); }
    .items li { margin-left: 18px; }
    .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
    .order-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding: 12px 14px; border: 1px solid var(--edge); border-radius: 14px; margin-bottom: 10px; }
    .order-row .id { font-weight: 700; }
    .order-row small { color: var(--muted); display: block; font-size: .8rem; }
    .err { background: #fde8e8; border: 1px solid #f3c1bc; color: var(--err); padding: 12px 16px; border-radius: 12px; margin-bottom: 14px; font-size: .9rem; }
    .empty { color: var(--muted); font-size: .9rem; }
    @media (max-width: 640px) { .kv { grid-template-columns: 1fr; } .wrap { padding: 18px; } }
  </style>
</head>
<body>
  <header class="top">
    <div class="in">
      <a href="{{ route('home') }}"><img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint"></a>
      <span class="sp"></span>
      <a class="btn line" href="{{ route('home') }}" style="height:36px;padding:0 14px;font-size:.82rem">← Beranda</a>
    </div>
  </header>

  <div class="wrap">
    <h1>Cek Status Pesanan</h1>
    <p class="sub">Masukkan ID pesanan (contoh: <b>BSM-261203123456-AB12</b>) yang kami kirim via WhatsApp/email setelah checkout.</p>

    @if ($errors->any())
      <div class="err">{{ $errors->first() }}</div>
    @endif
    @if ($error)
      <div class="err">{{ $error }}</div>
    @endif

    <div class="card">
      <h2>Lacak Pesanan</h2>
      <form class="find" method="GET" action="{{ route('orders.track') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Masukkan Order ID…" autocomplete="off" required>
        <button class="btn solid" type="submit">Cek Status</button>
      </form>
    </div>

    @if ($order)
      <div class="hint">
        <b>Pesanan ditemukan.</b> Status terakhir: <b>{{ $order->label() }}</b>. Scroll ke bawah untuk melihat langkah selanjutnya.
      </div>
      @include('orders._card', ['order' => $order, 'full' => true])
    @endif

    @auth
      @if ($myOrders->isNotEmpty())
        <div class="card">
          <h2>Pesanan Saya</h2>
          @foreach ($myOrders as $o)
            <div class="order-row">
              <div>
                <span class="id">{{ $o->order_id }}</span>
                <small>{{ $o->created_at?->format('d M Y H:i') }} · Rp {{ number_format($o->gross_amount, 0, ',', '.') }}</small>
              </div>
              <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <span class="badge {{ $o->transaction_status }}">{{ $o->label() }}</span>
                <a class="btn line" href="{{ route('orders.show', $o->order_id) }}" style="height:34px;padding:0 14px;font-size:.8rem">Lihat</a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    @else
      <div class="card">
        <h2>Punya akun?</h2>
        <p class="empty" style="margin-bottom:12px">Masuk untuk melihat semua pesananmu otomatis tanpa perlu mengingat ID.</p>
        <div class="actions" style="margin-top:0">
          <a class="btn solid" href="{{ route('customer.login') }}">Masuk</a>
          <a class="btn line" href="{{ route('customer.register') }}">Daftar</a>
        </div>
      </div>
    @endauth
  </div>
</body>
</html>
