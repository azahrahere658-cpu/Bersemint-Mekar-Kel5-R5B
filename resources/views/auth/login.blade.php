<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Masuk — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#fffaf6; --ink:#6d4046; --muted:#b08d85; --rose:#c14e5c; --rose-d:#a53c4b; --blush:#fdf0f2; --edge:#f2ddd7; --err:#c0392b; }
    * { box-sizing: border-box; margin: 0; }
    body { min-height: 100dvh; display: grid; place-items: center; padding: 24px 16px; font: 16px/1.5 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); }
    form { width: min(100%, 400px); display: grid; gap: 12px; padding: 30px 26px; border-radius: 24px; background: #fff; border: 1px solid var(--edge); box-shadow: 0 24px 60px rgba(193,78,92,.12); }
    img.logo { height: 30px; justify-self: center; }
    h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.45rem; text-align: center; }
    p.m { color: var(--muted); font-size: .88rem; text-align: center; margin-bottom: 4px; }
    label { display: grid; gap: 5px; font-size: .82rem; font-weight: 600; }
    input { height: 44px; padding: 0 14px; border-radius: 12px; border: 1px solid var(--edge); font: inherit; color: var(--ink); outline: none; background: #fff; }
    input:focus { border-color: var(--rose); }
    label.c { display: flex; gap: 8px; align-items: center; font-weight: 400; color: var(--muted); font-size: .88rem; }
    button { height: 46px; border: 0; border-radius: 999px; background: var(--rose); color: #fff; font: 600 1rem "DM Sans", sans-serif; cursor: pointer; }
    button:hover { background: var(--rose-d); }
    .err { color: var(--err); font-size: .82rem; text-align: center; }
    .foot { text-align: center; font-size: .88rem; color: var(--muted); }
    a { color: var(--rose); }
  </style>
</head>
<body>
  <form method="POST" action="{{ route('customer.login.store') }}">
    @csrf
    <img class="logo" src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint">
    <h1>Masuk</h1>
    <p class="m">Masuk untuk checkout lebih cepat dan menulis ulasan. Bisa pakai username atau email.</p>
    @if (session('ok'))
      <p style="color:var(--ok, #5f8f3e);font-size:.88rem;text-align:center;margin-bottom:4px">{{ session('ok') }}</p>
    @endif

    <label>Username
      <input type="text" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <label class="c"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

    @if ($errors->any())
      <p class="err" role="alert">{{ $errors->first() }}</p>
    @endif

    <button type="submit">Masuk</button>
    <p class="foot">Belum punya akun? <a href="{{ route('customer.register') }}">Daftar gratis</a></p>
    <p class="foot">Admin? <a href="{{ route('admin.login') }}">Masuk ke panel admin →</a></p>
    <p class="foot"><a href="{{ route('home') }}">← Kembali ke toko</a></p>
  </form>
</body>
</html>
