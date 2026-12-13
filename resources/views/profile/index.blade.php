<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Profil — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#fffaf6; --ink:#6d4046; --muted:#b08d85; --rose:#c14e5c; --rose-d:#a53c4b; --blush:#fdf0f2; --edge:#f2ddd7; --ok:#5f8f3e; --err:#c0392b; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { min-height: 100dvh; font: 16px/1.5 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); }
    a { color: inherit; text-decoration: none; }
    .top { position: sticky; top: 0; z-index: 40; background: rgba(255,250,246,.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--edge); }
    .top .in { max-width: 1100px; margin: 0 auto; padding: 0 20px; height: 64px; display: flex; align-items: center; gap: 12px; }
    .top img { height: 28px; }
    .top .sp { flex: 1; }
    .top .user { color: var(--muted); font-size: .85rem; }
    .top button.out { height: 36px; padding: 0 14px; border-radius: 999px; border: 1px solid var(--edge); background: #fff; color: var(--muted); cursor: pointer; font: inherit; }
    .wrap { max-width: 1100px; margin: 0 auto; padding: 28px 20px 60px; }
    .hero { display: flex; align-items: center; gap: 16px; margin-bottom: 22px; }
    .avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--blush); color: var(--rose); display: grid; place-items: center; font-family: Fraunces, Georgia, serif; font-size: 1.6rem; font-weight: 600; }
    .hero h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.6rem; }
    .hero p { color: var(--muted); font-size: .9rem; }
    .tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 18px; border-bottom: 1px solid var(--edge); padding-bottom: 8px; }
    .tab { padding: 8px 16px; border-radius: 999px; cursor: pointer; font-weight: 600; font-size: .9rem; color: var(--muted); border: 0; background: transparent; }
    .tab.active { background: var(--rose); color: #fff; }
    .panel { display: none; }
    .panel.active { display: block; }
    .card { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; box-shadow: 0 8px 24px rgba(193,78,92,.05); }
    .card h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.2rem; margin-bottom: 10px; }
    .kv { display: grid; grid-template-columns: 150px 1fr; gap: 8px; font-size: .9rem; }
    .kv b { color: var(--ink); }
    .kv span { color: var(--muted); }
    .order { border: 1px solid var(--edge); border-radius: 14px; padding: 14px 16px; margin-bottom: 10px; background: #fff; }
    .order .head { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
    .order .id { font-weight: 700; color: var(--ink); }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
    .badge.pending, .badge.challenge { background: #fff6e0; color: #8a6d1b; }
    .badge.settlement, .badge.processing, .badge.shipped { background: #e8f4e0; color: #3f6b1f; }
    .badge.done { background: #e2f0fb; color: #1f5f8a; }
    .badge.cancel, .badge.expire, .badge.deny, .badge.failure { background: #fde8e8; color: #a33; }
    .items { margin-top: 8px; font-size: .85rem; color: var(--muted); }
    .items li { margin-left: 18px; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 14px; }
    .prod { background: #fff; border: 1px solid var(--edge); border-radius: 14px; padding: 10px; text-align: center; }
    .prod img { width: 100%; height: 120px; object-fit: cover; border-radius: 10px; }
    .prod .name { font-weight: 600; font-size: .9rem; margin-top: 6px; color: var(--ink); }
    .prod .price { color: var(--rose); font-size: .85rem; }
    .empty { color: var(--muted); font-size: .9rem; padding: 12px 0; }
    .timeline { display: grid; gap: 8px; margin-top: 8px; }
    .step { display: flex; gap: 10px; align-items: center; font-size: .88rem; }
    .dot { width: 12px; height: 12px; border-radius: 50%; background: var(--edge); }
    .dot.done { background: var(--rose); }
    table { width: 100%; border-collapse: collapse; font-size: .88rem; }
    th, td { padding: 8px 6px; text-align: left; border-bottom: 1px solid var(--edge); }
    th { color: var(--muted); font-weight: 600; }
    .review { border: 1px solid var(--edge); border-radius: 14px; padding: 12px 14px; margin-bottom: 10px; }
    .review .head { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
    .stars { color: var(--rose); letter-spacing: 2px; }
    .btn { display: inline-flex; align-items: center; justify-content: center; height: 38px; padding: 0 16px; border-radius: 999px; border: 0; cursor: pointer; font: 600 .85rem "DM Sans", sans-serif; text-decoration: none; }
    .btn.solid { background: var(--rose); color: #fff; }
    .btn.solid:hover { background: var(--rose-d); }
    .btn.line { border: 1px solid var(--rose); color: var(--rose); background: #fff; }
    .btn.danger { background: #fff; color: var(--err); border: 1px solid var(--err); }
    @media (max-width: 640px) { .kv { grid-template-columns: 1fr; } .wrap { padding: 18px; } .tabs { overflow-x: auto; flex-wrap: nowrap; } }
  </style>
</head>
<body>
  <header class="top">
    <div class="in">
      <a href="{{ route('home') }}"><img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint"></a>
      <span class="sp"></span>
      <span class="user">Halo, {{ Str::before($user->name, ' ') }}</span>
      <form method="POST" action="{{ route('customer.logout') }}" style="display:inline">@csrf<button class="out" type="submit">Keluar</button></form>
    </div>
  </header>

  <div class="wrap">
    <div style="margin-bottom:16px;display:flex;gap:8px;flex-wrap:wrap">
      <a class="btn line" href="{{ route('home') }}" style="padding:0 14px">← Kembali ke Beranda</a>
      <a class="btn solid" href="{{ route('orders.track') }}" style="padding:0 14px">Cek Status Pesanan</a>
    </div>
    <div class="hero">
      <div class="avatar">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</div>
      <div>
        <h1>Profil Saya</h1>
        <p>{{ $user->email }} · bergabung {{ $user->created_at?->format('d M Y') }}</p>
      </div>
    </div>

    @if (session('ok'))
      <div class="card" style="background:#e8f4e0;color:#3f6b1f;padding:10px 16px">{{ session('ok') }}</div>
    @endif

    <div class="tabs">
      <button class="tab active" data-tab="profil">Profil</button>
      <button class="tab" data-tab="riwayat">Riwayat Pesanan</button>
      <button class="tab" data-tab="tracking">Tracking Order</button>
      <button class="tab" data-tab="wishlist">Wishlist</button>
      <button class="tab" data-tab="transaksi">Transaksi</button>
      <button class="tab" data-tab="pembayaran">Pembayaran</button>
      <button class="tab" data-tab="ulasan">Ulasan Saya</button>
    </div>

    {{-- Profil --}}
    <div class="panel active" id="profil">
      <div class="card">
        <h2>Informasi Akun</h2>
        <div class="kv">
          <b>Nama</b><span>{{ $user->name }}</span>
          <b>Username</b><span>{{ $user->username }}</span>
          <b>Email</b><span>{{ $user->email }}</span>
          <b>Role</b><span>{{ $user->role }}</span>
        </div>
      </div>
      <div class="card">
        <h2>Edit Profil</h2>
        <form method="POST" action="{{ route('profile.update') }}" style="display:grid;gap:12px;max-width:480px">
          @csrf
          <label style="display:grid;gap:5px;font-weight:600;font-size:.85rem">Nama
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="height:42px;padding:0 12px;border-radius:12px;border:1px solid var(--edge)">
          </label>
          <label style="display:grid;gap:5px;font-weight:600;font-size:.85rem">Username
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required style="height:42px;padding:0 12px;border-radius:12px;border:1px solid var(--edge)">
          </label>
          <label style="display:grid;gap:5px;font-weight:600;font-size:.85rem">Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="height:42px;padding:0 12px;border-radius:12px;border:1px solid var(--edge)">
          </label>
          <label style="display:grid;gap:5px;font-weight:600;font-size:.85rem">Password baru (opsional)
            <input type="password" name="password" style="height:42px;padding:0 12px;border-radius:12px;border:1px solid var(--edge)">
          </label>
          <label style="display:grid;gap:5px;font-weight:600;font-size:.85rem">Konfirmasi password
            <input type="password" name="password_confirmation" style="height:42px;padding:0 12px;border-radius:12px;border:1px solid var(--edge)">
          </label>
          @if ($errors->any())
            <div style="color:var(--err);font-size:.85rem">
              @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
          @endif
          <button class="btn solid" type="submit" style="width:fit-content">Simpan Perubahan</button>
        </form>
      </div>
    </div>

    {{-- Riwayat Pesanan --}}
    <div class="panel" id="riwayat">
      <div class="card">
        <h2>Riwayat Pesanan</h2>
        @forelse ($orders as $o)
          <div class="order" data-order-oid="{{ $o->order_id }}">
            <div class="head">
              <span class="id">{{ $o->order_id }}</span>
              <span class="badge {{ $o->transaction_status ?? 'pending' }}" data-oid="{{ $o->order_id }}">{{ $o->label() }}</span>
            </div>
            <div style="font-size:.85rem;color:var(--muted);margin-top:4px">{{ $o->created_at?->format('d M Y H:i') }} · Rp {{ number_format($o->gross_amount, 0, ',', '.') }} · {{ $o->paymentMethodLabel() }}</div>
            <ul class="items">
              @foreach ($o->items ?? [] as $it)
                <li>{{ $it['name'] ?? '' }} × {{ $it['qty'] ?? 0 }}</li>
              @endforeach
            </ul>
            <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap">
              <a class="btn solid" href="{{ route('orders.show', $o->order_id) }}" style="height:34px;padding:0 14px;font-size:.8rem">Lihat Status &amp; Alur</a>
              <a class="btn solid" data-review-oid="{{ $o->order_id }}" href="{{ route('orders.show', $o->order_id) }}#ulasan-pesanan"
                 style="height:34px;padding:0 14px;font-size:.8rem;background:#7d9b45;{{ $o->transaction_status === 'done' ? '' : 'display:none' }}">Beri Ulasan ★</a>
            </div>
          </div>
        @empty
          <p class="empty">Belum ada pesanan. <a href="{{ route('home') }}#katalog" style="color:var(--rose)">Belanja sekarang →</a></p>
        @endforelse
      </div>
    </div>

    {{-- Tracking Order --}}
    <div class="panel" id="tracking">
      <div class="card">
        <h2>Tracking Order</h2>
        <p class="empty" style="padding-top:0">Status diperbarui otomatis oleh toko. Klik pesanan untuk melihat langkah selanjutnya.</p>
        @forelse ($orders as $o)
          <div class="order" data-order-oid="{{ $o->order_id }}">
            <div class="head">
              <span class="id">{{ $o->order_id }}</span>
              <span class="badge {{ $o->transaction_status ?? 'pending' }}" data-oid="{{ $o->order_id }}">{{ $o->label() }}</span>
            </div>
            <div class="timeline">
              <div class="step"><span class="dot {{ in_array($o->transaction_status, ['pending','settlement','processing','shipped','done']) ? 'done' : '' }}"></span> Pesanan dibuat</div>
              <div class="step"><span class="dot {{ in_array($o->transaction_status, ['settlement','processing','shipped','done']) ? 'done' : '' }}"></span> Pembayaran lunas</div>
              <div class="step"><span class="dot {{ in_array($o->transaction_status, ['processing','shipped','done']) ? 'done' : '' }}"></span> Diproses florist</div>
              <div class="step"><span class="dot {{ in_array($o->transaction_status, ['shipped','done']) ? 'done' : '' }}"></span> Dikirim</div>
              <div class="step"><span class="dot {{ $o->transaction_status === 'done' ? 'done' : '' }}"></span> Selesai</div>
            </div>
            <div style="margin-top:10px;font-size:.85rem;color:var(--ink-soft);background:var(--blush);border-radius:10px;padding:8px 12px" data-next-oid="{{ $o->order_id }}">
              <b style="color:var(--rose)">Langkah selanjutnya:</b> <span class="next-txt">{{ $o->nextStepText() }}</span>
            </div>
            <div style="margin-top:10px">
              <a class="btn line" href="{{ route('orders.show', $o->order_id) }}" style="height:34px;padding:0 14px;font-size:.8rem">Buka halaman status →</a>
            </div>
          </div>
        @empty
          <p class="empty">Belum ada order untuk dilacak. <a href="{{ route('home') }}#katalog" style="color:var(--rose)">Mulai belanja →</a></p>
        @endforelse
      </div>
    </div>

    {{-- Wishlist --}}
    <div class="panel" id="wishlist">
      <div class="card">
        <h2>Wishlist</h2>
        @if ($wishlist->isEmpty())
          <p class="empty">Wishlist kosong.</p>
        @else
          <div class="grid">
            @foreach ($wishlist as $p)
              <div class="prod">
                <img src="{{ $p->image ?: '/images/site/hero-default.jpg' }}" alt="{{ $p->name }}">
                <div class="name">{{ $p->name }}</div>
                <div class="price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                <form method="POST" action="{{ route('profile.wishlist.toggle', $p) }}" style="margin-top:6px">
                  @csrf
                  <button class="btn line" type="submit" style="height:32px;padding:0 12px;font-size:.8rem">Hapus</button>
                </form>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    {{-- Transaksi --}}
    <div class="panel" id="transaksi">
      <div class="card">
        <h2>Transaksi</h2>
        @if ($orders->isEmpty())
          <p class="empty">Belum ada transaksi.</p>
        @else
          <table>
            <thead><tr><th>Order ID</th><th>Tanggal</th><th>Jumlah</th><th>Status</th><th>Pembayaran</th></tr></thead>
            <tbody>
              @foreach ($orders as $o)
                <tr>
                  <td>{{ $o->order_id }}</td>
                  <td>{{ $o->created_at?->format('d M Y') }}</td>
                  <td>Rp {{ number_format($o->gross_amount, 0, ',', '.') }}</td>
                  <td><span class="badge {{ $o->transaction_status ?? 'pending' }}" data-oid="{{ $o->order_id }}">{{ $o->label() }}</span></td>
                  <td>{{ $o->paymentMethodLabel() }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    {{-- Pembayaran --}}
    <div class="panel" id="pembayaran">
      <div class="card">
        <h2>Pembayaran</h2>
        @php
          $paid = $orders->whereIn('transaction_status', \App\Models\Order::PAID_STATUSES);
          $unpaid = $orders->whereNotIn('transaction_status', \App\Models\Order::PAID_STATUSES);
        @endphp
        <div class="kv">
          <b>Total transaksi</b><span>{{ $orders->count() }}</span>
          <b>Lunas</b><span>{{ $paid->count() }} · Rp {{ number_format($paid->sum('gross_amount'), 0, ',', '.') }}</span>
          <b>Belum lunas</b><span>{{ $unpaid->count() }} · Rp {{ number_format($unpaid->sum('gross_amount'), 0, ',', '.') }}</span>
        </div>
        <h2 style="margin-top:16px">Riwayat Pembayaran</h2>
        @forelse ($orders as $o)
          <div class="order">
            <div class="head">
              <span class="id">{{ $o->order_id }}</span>
              <span class="badge {{ $o->transaction_status ?? 'pending' }}" data-oid="{{ $o->order_id }}">{{ $o->label() }}</span>
            </div>
            <div style="font-size:.85rem;color:var(--muted);margin-top:4px">
              {{ $o->paymentMethodLabel() }} · {{ $o->paid_at?->format('d M Y H:i') ?? 'Belum dibayar' }} · Rp {{ number_format($o->gross_amount, 0, ',', '.') }}
            </div>
          </div>
        @empty
          <p class="empty">Belum ada pembayaran.</p>
        @endforelse
      </div>
    </div>

    {{-- Ulasan Saya --}}
    <div class="panel" id="ulasan">
      <div class="card">
        <h2>Ulasan Saya</h2>
        @forelse ($reviews as $r)
          <div class="review">
            <div class="head">
              <span class="id">{{ $r->product?->name ?? 'Produk' }}</span>
              <span class="stars">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</span>
            </div>
            <div style="font-size:.85rem;color:var(--muted);margin-top:4px">{{ $r->created_at?->format('d M Y') }}</div>
            @if ($r->photoUrl())
              <img src="{{ $r->photoUrl() }}" alt="Foto ulasan" loading="lazy"
                   style="width:100%;max-height:220px;object-fit:cover;border-radius:12px;border:1px solid var(--edge);margin-top:8px">
            @endif
            @if ($r->comment)
              <p style="margin-top:6px;font-size:.9rem;color:var(--ink-soft)">{{ $r->comment }}</p>
            @endif
          </div>
        @empty
          <p class="empty">Belum ada ulasan.</p>
        @endforelse
      </div>
    </div>
  </div>

  <script>
    const tabs = document.querySelectorAll('.tab');
    const panels = document.querySelectorAll('.panel');
    const titles = { profil:'Profil', riwayat:'Riwayat Pesanan', tracking:'Tracking Order', wishlist:'Wishlist', transaksi:'Transaksi', pembayaran:'Pembayaran', ulasan:'Ulasan Saya' };
    tabs.forEach(t => t.addEventListener('click', () => {
      tabs.forEach(x => x.classList.remove('active'));
      panels.forEach(p => p.classList.remove('active'));
      t.classList.add('active');
      document.getElementById(t.dataset.tab).classList.add('active');
    }));

    /* ===== Real-time: status pesanan diperbarui otomatis dari server ===== */
    const STATUS_URL = @json(route('profile.statuses'));
    // Titik timeline tiap langkah: status yang dianggap "sudah lewat".
    const DOT_SETS = [
      ['pending','settlement','processing','shipped','done'],
      ['settlement','processing','shipped','done'],
      ['processing','shipped','done'],
      ['shipped','done'],
      ['done'],
    ];
    const esc = (s) => String(s).replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));

    async function pollStatuses() {
      if (document.hidden) return;
      try {
        const res = await fetch(STATUS_URL, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
        if (!res.ok) return;
        const rows = await res.json();
        rows.forEach(r => {
          // Badge status (riwayat, tracking, transaksi, pembayaran)
          document.querySelectorAll(`[data-oid="${r.order_id}"]`).forEach(el => {
            if (el.classList.contains('badge')) {
              const changed = el.textContent.trim() !== r.label;
              el.className = 'badge ' + r.status;
              el.textContent = r.label;
              if (changed && r.status === 'done') el.style.boxShadow = '0 0 0 3px rgba(125,155,69,.35)';
            }
          });
          // Titik timeline pada tab Tracking
          document.querySelectorAll(`[data-order-oid="${r.order_id}"] .timeline .dot`).forEach((dot, i) => {
            if (DOT_SETS[i]) dot.classList.toggle('done', DOT_SETS[i].includes(r.status));
          });
          // Teks langkah selanjutnya
          document.querySelectorAll(`[data-next-oid="${r.order_id}"] .next-txt`).forEach(el => {
            if (el.textContent.trim() !== r.next_step) el.textContent = r.next_step;
          });
          // Pesanan selesai → tombol ulasan muncul
          document.querySelectorAll(`[data-review-oid="${r.order_id}"]`).forEach(el => {
            if (r.status === 'done') el.style.display = '';
          });
        });
      } catch (e) { /* offline → coba lagi nanti */ }
    }
    setInterval(pollStatuses, 7000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) pollStatuses(); });
  </script>
</body>
</html>