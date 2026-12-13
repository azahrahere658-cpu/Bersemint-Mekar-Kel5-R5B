<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Masuk Admin — Bersemint</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#fffaf6; --ink:#6d4046; --muted:#b08d85; --rose:#c14e5c; --rose-d:#a53c4b; --blush:#fdf0f2; --edge:#f2ddd7; --err:#c0392b; }
    * { box-sizing: border-box; margin: 0; }
    body { min-height: 100dvh; display: grid; place-items: center; padding: 20px; font: 16px/1.5 "DM Sans", system-ui, sans-serif; color: var(--ink); background: var(--bg); }
    form { width: min(100%, 380px); display: grid; gap: 12px; padding: 32px 28px; border-radius: 24px; background: #fff; border: 1px solid var(--edge); box-shadow: 0 24px 60px rgba(193,78,92,.12); }
    img { height: 34px; justify-self: center; }
    h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.5rem; text-align: center; }
    p.m { color: var(--muted); font-size: .9rem; text-align: center; }
    input[type=text], input[type=password] { width: 100%; height: 46px; padding: 0 14px; border-radius: 12px; border: 1px solid var(--edge); font: inherit; color: var(--ink); outline: none; }
    input:focus { border-color: var(--rose); }
    label.c { display: flex; gap: 8px; align-items: center; color: var(--muted); font-size: .9rem; }
    button { height: 46px; border: 0; border-radius: 999px; background: var(--rose); color: #fff; font: 600 1rem "DM Sans", sans-serif; cursor: pointer; }
    button:hover { background: var(--rose-d); }
    .err { color: var(--err); font-size: .9rem; text-align: center; }
  </style>
</head>
<body>
  <form method="POST" action="{{ route('admin.login.store') }}">
    @csrf
    <img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint">
    <h1>Panel Admin</h1>
    <p class="m">Hanya untuk akun dengan role admin.</p>
    <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" autocomplete="username" required autofocus>
    <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
    <label class="c"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    @error('username') <p class="err" role="alert">{{ $message }}</p> @enderror
    <button type="submit">Masuk</button>
  </form>
</body>
</html>
