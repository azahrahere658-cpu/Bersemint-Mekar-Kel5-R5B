<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Admin') — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #fffaf6; --card: #fff; --ink: #6d4046; --soft: #8a5a61; --muted: #b08d85;
      --rose: #c14e5c; --rose-d: #a53c4b; --green: #7d9b45; --blush: #fdf0f2;
      --edge: #f2ddd7; --ok: #5f8f3e; --err: #c0392b;
      --sidebar-w: 230px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font: 15px/1.55 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); min-height: 100dvh; }
    a { color: var(--rose); text-decoration: none; }
    .shell { display: grid; grid-template-columns: var(--sidebar-w) 1fr; min-height: 100dvh; }
    .sidebar { background: #fff; border-right: 1px solid var(--edge); padding: 18px 12px; position: sticky; top: 0; height: 100dvh; overflow-y: auto; }
    /* Layar sempit: menu jadi bar atas (aturan ini harus SETELAH aturan dasar
       .sidebar di atas supaya tidak tertimpa). */
    @media (max-width: 900px) {
      .shell { grid-template-columns: 1fr; }
      .sidebar { position: static; height: auto; border-right: 0; border-bottom: 1px solid var(--edge); padding: 12px 14px; }
      .sidebar .brand { padding-bottom: 10px; margin-bottom: 8px; }
      .sidebar nav { display: flex; flex-wrap: wrap; gap: 6px; }
      .sidebar .foot { display: flex; align-items: center; gap: 10px; margin-top: 10px; padding-top: 10px; }
      .sidebar .foot span { margin-bottom: 0; }
      .sidebar .foot button { width: auto; padding: 0 16px; }
      .main { padding: 20px 16px 50px; }
    }
    .sidebar .brand { display: flex; align-items: center; gap: 8px; padding: 4px 8px 16px; border-bottom: 1px solid var(--edge); margin-bottom: 12px; }
    .sidebar .brand img { height: 26px; }
    .sidebar nav { display: grid; gap: 2px; }
    .sidebar nav a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 10px; color: var(--soft); font-weight: 500; font-size: .9rem; }
    .sidebar nav a:hover { background: var(--blush); color: var(--rose); }
    .sidebar nav a.on { background: var(--rose); color: #fff; }
    .sidebar .foot { margin-top: 16px; padding-top: 12px; border-top: 1px solid var(--edge); }
    .sidebar .foot span { display: block; color: var(--muted); font-size: .82rem; margin-bottom: 8px; padding: 0 8px; }
    .sidebar .foot button { width: 100%; height: 36px; border-radius: 10px; border: 1px solid var(--edge); background: #fff; color: var(--soft); cursor: pointer; font: inherit; }
    .main { padding: 24px 28px 60px; max-width: 1180px; }
    h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.8rem; font-weight: 600; }
    .sub { color: var(--muted); margin: 4px 0 20px; }
    .flash { background: #eef6e6; border: 1px solid #cbe3b8; color: #4c7031; padding: 10px 16px; border-radius: 12px; margin-bottom: 16px; }
    .errs { background: #fdeceb; border: 1px solid #f3c1bc; color: var(--err); padding: 10px 16px; border-radius: 12px; margin-bottom: 16px; }
    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .stat { background: var(--card); border: 1px solid var(--edge); border-radius: 18px; padding: 18px; box-shadow: 0 8px 24px rgba(193,78,92,.06); }
    .stat small { color: var(--muted); } .stat b { display: block; font-size: 1.6rem; color: var(--ink); }
    .panel { background: var(--card); border: 1px solid var(--edge); border-radius: 18px; overflow: hidden; margin-bottom: 24px; }
    .panel .ph { padding: 16px 20px; border-bottom: 1px solid var(--edge); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .panel .ph h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.2rem; }
    .panel .ph .sp { flex: 1; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--edge); font-size: .9rem; vertical-align: middle; }
    th { color: var(--muted); font-weight: 600; font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; background: #fffdfb; }
    tr:last-child td { border-bottom: 0; }
    .st { display: inline-block; padding: 3px 12px; border-radius: 999px; background: #f3e8e4; color: var(--soft); font-size: .8rem; font-weight: 600; }
    .st.settlement { background: #e3f0d8; color: #4c7031; }
    .st.pending, .st.challenge { background: #fdf3d7; color: #8a6d1a; }
    .st.deny, .st.cancel, .st.expire, .st.failure { background: #fdeceb; color: var(--err); }
    .thumb { width: 52px; height: 62px; object-fit: cover; border-radius: 10px; border: 1px solid var(--edge); }
    .btn { display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 20px; border-radius: 999px; background: var(--rose); color: #fff; font: 600 .88rem "DM Sans", sans-serif; border: 0; cursor: pointer; text-decoration: none; }
    .btn:hover { background: var(--rose-d); }
    .btn.ghost { background: #fff; color: var(--rose); border: 1.5px solid var(--rose); }
    .btn.danger { background: #fff; color: var(--err); border: 1.5px solid var(--err); }
    .btn.sm { height: 34px; padding: 0 14px; font-size: .8rem; }
    .row-actions { display: flex; gap: 8px; }
    form.inline { display: inline; }
    .f { display: grid; gap: 14px; max-width: 560px; }
    .f label { display: grid; gap: 6px; font-weight: 600; font-size: .88rem; }
    .f input[type=text], .f input[type=number], .f input[type=email], .f input[type=password], .f select { height: 46px; padding: 0 14px; border-radius: 12px; border: 1px solid var(--edge); font: inherit; color: var(--ink); background: #fff; outline: none; width: 100%; }
    .f input:focus { border-color: var(--rose); }
    .f .check { display: flex; gap: 8px; align-items: center; font-weight: 500; }
    .search { height: 40px; padding: 0 14px; border-radius: 999px; border: 1px solid var(--edge); font: inherit; min-width: 200px; outline: none; }
    .pager { padding: 14px 20px; display: flex; justify-content: center; }
    .kv { display: grid; grid-template-columns: 160px 1fr; gap: 8px 16px; padding: 16px 20px; }
    .kv dt { color: var(--muted); } .kv dd { font-weight: 500; }
    @media (max-width: 720px) {
      .main { padding: 20px 12px 48px; }
      h1 { font-size: 1.45rem; }
      th, td { padding: 10px 12px; font-size: .85rem; }
      .cards { grid-template-columns: repeat(2, 1fr); }
      .row-actions { flex-wrap: wrap; }
    }
  </style>
</head>
<body>
  <div class="shell">
    <aside class="sidebar">
      <div class="brand">
        <a href="{{ route('admin.dashboard') }}"><img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint"></a>
      </div>
      <nav>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>
        <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'on' : '' }}">Kategori</a>
        <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'on' : '' }}">Produk</a>
        <a href="{{ route('admin.stock') }}" class="{{ request()->routeIs('admin.stock*') ? 'on' : '' }}">Stok</a>
        <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'on' : '' }}">Pesanan</a>
        <a href="{{ route('admin.payments') }}" class="{{ request()->routeIs('admin.payments*') ? 'on' : '' }}">Pembayaran</a>
        <a href="{{ route('admin.shipping') }}" class="{{ request()->routeIs('admin.shipping*') ? 'on' : '' }}">Pengiriman</a>
        <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers*') ? 'on' : '' }}">Pelanggan</a>
        <a href="{{ route('admin.reports.sales') }}" class="{{ request()->routeIs('admin.reports.sales') ? 'on' : '' }}">Lap. Penjualan</a>
        <a href="{{ route('admin.reports.finance') }}" class="{{ request()->routeIs('admin.reports.finance') ? 'on' : '' }}">Lap. Keuangan</a>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'on' : '' }}">Pengguna</a>
        <a href="{{ route('admin.promos') }}" class="{{ request()->routeIs('admin.promos*') ? 'on' : '' }}">Promo</a>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'on' : '' }}">Pengaturan</a>
        <a href="/" target="_blank" rel="noopener">Lihat Toko</a>
      </nav>
      <div class="foot">
        <span>{{ auth()->user()->name ?? '' }}</span>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Keluar</button></form>
      </div>
    </aside>
    <main class="main">
      @if (session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
      @if ($errors->any())<div class="errs"><ul style="margin-left:18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
      @if (session('err'))<div class="errs">{{ session('err') }}</div>@endif
      @yield('content')
    </main>
  </div>
  @yield('scripts')
</body>
</html>