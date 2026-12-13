<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>Bersemint — Toko Bouquet Online</title>
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  {{-- Midtrans Snap: sandbox/production dipilih di DashboardController --}}
  <script src="{{ $midtrans['snapUrl'] }}" data-client-key="{{ $midtrans['clientKey'] }}"></script>

  <style>
    :root {
      --bg: #fffaf6;
      --card: #ffffff;
      --ink: #6d4046;
      --ink-soft: #8a5a61;
      --muted: #b08d85;
      --rose: #c14e5c;
      --rose-d: #a53c4b;
      --green: #7d9b45;
      --blush: #f9dbe1;
      --blush-soft: #fdf0f2;
      --edge: #f2ddd7;
      --ok: #5f8f3e;
      --err: #c0392b;
      --ease: cubic-bezier(.2, .8, .2, 1);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
      color: var(--ink); background: var(--bg);
      -webkit-font-smoothing: antialiased; min-height: 100dvh;
      overflow-x: hidden;
    }
    img { display: block; max-width: 100%; }
    button, input, textarea, select { font: inherit; color: inherit; }
    button { cursor: pointer; border: 0; background: none; }
    a { color: inherit; }
    :focus-visible { outline: 2px solid var(--rose); outline-offset: 3px; }
    .wrap { max-width: 1180px; margin: 0 auto; padding: 0 clamp(16px, 4vw, 32px); }
    .serif { font-family: Fraunces, Georgia, serif; }

    /* ---------- Navbar ---------- */
    .nav { position: sticky; top: 0; z-index: 40; background: rgba(255,250,246,.88); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-bottom: 1px solid var(--edge); }
    .nav .wrap { display: flex; align-items: center; gap: 18px; height: 68px; }
    .brand { display: flex; align-items: center; gap: 8px; text-decoration: none; }
    .brand img { height: 30px; width: auto; }
    .links { display: flex; gap: 2px; margin: 0 auto; }
    .links a { text-decoration: none; color: var(--ink-soft); font-size: .92rem; font-weight: 500; padding: 8px 14px; border-radius: 999px; transition: color .2s, background .2s; position: relative; }
    .links a:hover { color: var(--rose); background: var(--blush-soft); }
    /* Garis bawah di bawah menu — muncul mengikuti bagian yang sedang dilihat (scroll). */
    .links a::after {
      content: ""; position: absolute; left: 14px; right: 14px; bottom: 3px; height: 2px;
      border-radius: 2px; background: var(--rose);
      transform: scaleX(0); transform-origin: center;
      transition: transform .25s var(--ease), opacity .25s;
    }
    .links a:hover::after { transform: scaleX(.45); }
    .links a.active { color: var(--rose); font-weight: 600; }
    .links a.active::after { transform: scaleX(1); }
    .links a.page::after { transform: scaleX(1); opacity: .3; }
    .links a.page:hover::after, .links a.page.active::after { opacity: 1; }
    .cart-btn {
      position: relative; display: inline-flex; align-items: center; gap: 8px;
      height: 42px; padding: 0 20px; border-radius: 999px;
      background: var(--rose); color: #fff; font-weight: 600; font-size: .9rem;
      transition: transform .2s var(--ease), background .2s;
    }
    .cart-btn:hover { background: var(--rose-d); transform: translateY(-1px); }
    .cart-btn svg { width: 17px; height: 17px; }
    .cart-btn .badge {
      min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px;
      background: #fff; color: var(--rose); font-size: .78rem; font-weight: 700;
      display: inline-flex; align-items: center; justify-content: center;
    }

    /* ---------- Hero ---------- */
    .hero { position: relative; overflow: hidden; text-align: center; background: url("/images/site/hero-bg.jpg") center / cover no-repeat; }
    .hero .wrap { position: relative; z-index: 1; padding: clamp(48px, 7vw, 96px) clamp(16px, 4vw, 32px) clamp(36px, 5vw, 64px); background: radial-gradient(ellipse at center, rgba(255,250,246,.6), transparent 70%); }
    .hero .kicker { font-size: .72rem; letter-spacing: .35em; text-transform: uppercase; color: var(--muted); font-weight: 600; }
    .hero h1 { font-family: Fraunces, Georgia, serif; font-weight: 500; line-height: 1.02; letter-spacing: -.01em; font-size: clamp(3rem, 9vw, 6rem); margin-top: 10px; }
    .hero h1 .r { color: var(--rose); }
    .hero h1 .g { color: var(--green); }
    .hero .tag { margin-top: 14px; color: var(--ink-soft); font-size: clamp(.95rem, 2vw, 1.1rem); }
    .hero .cta { display: flex; gap: 12px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      min-height: 44px; padding: 0 34px; border-radius: 999px; font-weight: 600; font-size: .85rem;
      letter-spacing: .12em; text-transform: uppercase; text-decoration: none;
      transition: transform .2s var(--ease), background .2s, box-shadow .2s;
    }
    .btn:hover { transform: translateY(-2px); }
    .btn:active { transform: scale(.97); }
    .btn.solid { background: var(--rose); color: #fff; box-shadow: 0 10px 24px rgba(193,78,92,.3); }
    .btn.solid:hover { background: var(--rose-d); }
    .btn.line { border: 1.5px solid var(--rose); color: var(--rose); background: transparent; }
    .btn.line:hover { background: var(--blush-soft); }
    .btn[disabled] { opacity: .55; pointer-events: none; }

    /* ---------- Section titles ---------- */
    .sec-title { text-align: center; margin-bottom: 8px; font-family: Fraunces, Georgia, serif; font-weight: 600; letter-spacing: .14em; color: var(--rose); font-size: clamp(1.4rem, 4vw, 2.2rem); }
    .sec-sub { text-align: center; color: #9aa07e; max-width: 62ch; margin: 0 auto 30px; font-size: .95rem; }
    section.block { padding: clamp(40px, 6vw, 72px) 0; position: relative; }

    /* ---------- Kategori ---------- */
    .cats { display: flex; gap: clamp(14px, 4vw, 44px); justify-content: center; flex-wrap: wrap; }
    .cat-item { display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .cat-circle {
      width: 104px; height: 104px; border-radius: 50%;
      background: var(--blush-soft); border: 1.5px solid var(--rose);
      display: grid; place-items: center; color: var(--rose);
      transition: transform .25s var(--ease), background .25s;
    }
    .cat-circle svg { width: 52px; height: 52px; }
    .cat-item small { font-size: .88rem; font-weight: 500; color: var(--ink); }
    .cat-item:hover .cat-circle { transform: translateY(-4px) scale(1.04); background: var(--blush); }
    .cat-item.active .cat-circle { background: var(--rose); color: #fff; border-color: var(--rose); }
    .cat-item.active small { color: var(--rose); font-weight: 700; }

    /* ---------- Toolbar ---------- */
    .toolbar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 26px; }
    .search {
      flex: 1; min-width: 200px; display: flex; align-items: center; gap: 8px;
      background: #fff; border: 1px solid var(--edge); border-radius: 999px; padding: 0 16px; height: 46px;
    }
    .search input { flex: 1; background: none; border: 0; outline: none; color: var(--ink); }
    .search input::placeholder { color: var(--muted); }
    .sort { height: 46px; border-radius: 999px; border: 1px solid var(--edge); background: #fff; padding: 0 14px; font-size: .88rem; color: var(--ink); outline: none; }

    /* ---------- Best sellers ---------- */
    .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(16px, 3vw, 34px); }
    .card-prod { text-align: center; display: flex; flex-direction: column; }
    .thumb {
      position: relative; border-radius: 22px; overflow: hidden; aspect-ratio: 3 / 4;
      box-shadow: 0 18px 44px rgba(193,78,92,.14);
      transition: transform .3s var(--ease), box-shadow .3s;
      background: var(--blush-soft);
    }
    .card-prod:hover .thumb { transform: translateY(-6px); box-shadow: 0 26px 60px rgba(193,78,92,.22); }
    .thumb img { width: 100%; height: 100%; object-fit: cover; }
    /* Keterangan "Fresh flower" di kartu produk */
    .fresh-badge {
      position: absolute; top: 10px; left: 10px; z-index: 2;
      background: rgba(255,255,255,.94); color: var(--rose);
      font-size: .66rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
      padding: 5px 11px; border-radius: 999px;
      box-shadow: 0 6px 16px rgba(193,78,92,.22); pointer-events: none;
    }
    .fresh-chip {
      display: inline-block; background: var(--blush-soft); color: var(--rose);
      border: 1px solid var(--blush); font-size: .68rem; font-weight: 700;
      letter-spacing: .1em; text-transform: uppercase; padding: 4px 10px; border-radius: 999px;
    }
    .p-cat { margin-top: 14px; font-size: .8rem; color: var(--ink); }
    .p-name { font-family: Fraunces, Georgia, serif; font-weight: 600; font-size: 1.25rem; color: var(--rose); margin-top: 2px; }
    .p-price { margin-top: 4px; font-weight: 700; font-size: 1.05rem; color: var(--ink); }
    .p-price small { font-weight: 400; color: var(--muted); }
    .p-foot { margin-top: 12px; display: flex; justify-content: center; }
    .add {
      height: 42px; padding: 0 30px; border-radius: 999px; background: var(--rose); color: #fff;
      font-weight: 600; font-size: .82rem; letter-spacing: .08em; text-transform: uppercase;
      transition: background .2s, transform .2s var(--ease);
    }
    .add:hover { background: var(--rose-d); }
    .add:active { transform: scale(.96); }
    .chat-mini {
      height: 42px; padding: 0 26px; border-radius: 999px; border: 1.5px solid var(--rose); color: var(--rose);
      display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: .82rem; font-weight: 600;
      letter-spacing: .06em; text-transform: uppercase;
    }
    .chat-mini:hover { background: var(--blush-soft); }
    .qty { display: inline-flex; align-items: center; gap: 10px; }
    .qty button {
      width: 38px; height: 38px; border-radius: 50%; background: var(--blush-soft); color: var(--rose);
      border: 1.5px solid var(--rose); font-size: 1.15rem; line-height: 1; transition: background .2s, transform .15s;
    }
    .qty button:hover { background: var(--blush); }
    .qty button:active { transform: scale(.88); }
    .qty span { font-weight: 700; font-variant-numeric: tabular-nums; font-size: .9rem; }
    .empty { text-align: center; padding: 60px 20px; color: var(--muted); grid-column: 1 / -1; }

    /* ---------- Cara order ---------- */
    .steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
    .step { background: #fff; border: 1px solid var(--edge); border-radius: 20px; padding: 26px 22px; text-align: center; box-shadow: 0 10px 30px rgba(193,78,92,.07); }
    .step .n { width: 40px; height: 40px; border-radius: 50%; background: var(--rose); color: #fff; display: grid; place-items: center; font-weight: 700; margin: 0 auto 12px; }
    .step h3 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.1rem; margin-bottom: 6px; }
    .step p { color: var(--ink-soft); font-size: .9rem; }

    /* ---------- Footer ---------- */
    footer { border-top: 1px solid var(--edge); padding: 36px 0 48px; color: var(--muted); font-size: .9rem; background: #fff; }
    footer .wrap { display: flex; gap: 20px; justify-content: space-between; flex-wrap: wrap; align-items: center; }
    footer a { color: var(--rose); text-decoration: none; }
    footer a:hover { text-decoration: underline; }

    /* ---------- Drawer keranjang ---------- */
    .overlay { position: fixed; inset: 0; z-index: 50; background: rgba(109,64,70,.4); opacity: 0; pointer-events: none; transition: opacity .3s; }
    .overlay.show { opacity: 1; pointer-events: auto; }
    .drawer {
      position: fixed; top: 0; right: 0; z-index: 51; height: 100dvh; width: min(420px, 100vw);
      background: #fffdfb; border-left: 1px solid var(--edge);
      transform: translateX(105%); transition: transform .4s var(--ease);
      display: flex; flex-direction: column;
    }
    .drawer.show { transform: none; }
    .d-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--edge); }
    .d-head h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.25rem; }
    .d-head small { color: var(--muted); display: block; font-size: .8rem; font-family: "DM Sans", sans-serif; font-weight: 400; }
    .x { width: 38px; height: 38px; border-radius: 50%; background: var(--blush-soft); color: var(--rose); font-size: 1.05rem; }
    .x:hover { background: var(--blush); }
    .d-body { flex: 1; overflow-y: auto; padding: 16px 20px; display: flex; flex-direction: column; gap: 12px; }
    .d-item { display: grid; grid-template-columns: 56px 1fr auto; gap: 12px; align-items: center; background: var(--blush-soft); border-radius: 14px; padding: 10px; }
    .d-item img { width: 56px; height: 68px; object-fit: cover; border-radius: 10px; }
    .d-item b { display: block; font-size: .88rem; color: var(--ink); }
    .d-item small { color: var(--muted); }
    .d-item .qty button { width: 30px; height: 30px; font-size: 1rem; }
    .d-item .qty span { font-size: .85rem; }
    .d-empty { text-align: center; color: var(--muted); padding: 40px 10px; }
    .d-empty a { color: var(--rose); }
    .field {
      width: 100%; height: 46px; padding: 0 16px; border-radius: 12px; outline: none;
      background: #fff; border: 1px solid var(--edge); color: var(--ink);
    }
    .field:focus { border-color: var(--rose); }
    .field::placeholder, textarea.field::placeholder { color: var(--muted); }
    textarea.field { height: auto; min-height: 64px; padding: 12px 16px; resize: vertical; }
    .d-foot { border-top: 1px solid var(--edge); padding: 16px 20px calc(20px + env(safe-area-inset-bottom)); display: grid; gap: 10px; background: #fff; }
    .total { display: flex; justify-content: space-between; align-items: baseline; }
    .total strong { font-size: 1.35rem; color: var(--rose); }
    .btn.ghost-light { border: 1.5px solid var(--edge); color: var(--ink-soft); width: 100%; }
    .btn.ghost-light:hover { border-color: var(--rose); color: var(--rose); }
    .hint { font-size: .78rem; color: var(--muted); text-align: center; }

    /* ---------- Pilihan metode bayar ---------- */
    .pay-opt {
      display: flex; align-items: flex-start; gap: 10px; cursor: pointer;
      border: 1.5px solid var(--edge); border-radius: 14px; padding: 10px 12px;
      background: #fff; transition: border-color .2s, background .2s;
    }
    .pay-opt:hover { border-color: var(--blush); background: var(--blush-soft); }
    .pay-opt[data-active="true"] { border-color: var(--rose); background: var(--blush-soft); }
    .pay-opt input { margin-top: 4px; accent-color: var(--rose); }
    .pay-opt b { display: block; font-size: .88rem; color: var(--ink); }
    .pay-opt small { color: var(--muted); font-size: .76rem; line-height: 1.35; display: block; }

    /* ---------- WA melayang + toast ---------- */
    .wa-float {
      position: fixed; right: 20px; bottom: 20px; z-index: 45;
      width: 56px; height: 56px; border-radius: 50%;
      background: #25d366; display: grid; place-items: center;
      box-shadow: 0 12px 32px rgba(0,0,0,.25); transition: transform .2s var(--ease);
    }
    .wa-float:hover { transform: scale(1.08); }
    .wa-float svg { width: 28px; height: 28px; stroke: #fff; }
    .toast {
      position: fixed; left: 50%; bottom: 24px; z-index: 60;
      transform: translate(-50%, 24px); opacity: 0; pointer-events: none;
      padding: 12px 22px; border-radius: 999px; max-width: calc(100vw - 32px); text-align: center;
      background: #fff; border: 1.5px solid var(--edge); color: var(--ink); font-size: .9rem;
      box-shadow: 0 14px 40px rgba(109,64,70,.18);
      transition: opacity .3s, transform .4s var(--ease);
    }
    .toast.show { opacity: 1; transform: translate(-50%, 0); }
    .toast.ok { border-color: var(--ok); }
    .toast.err { border-color: var(--err); }

    /* ---------- Interaktif: marquee, promo, testimoni, modal, reveal ---------- */
    #petals { position: absolute; inset: 0; z-index: 0; pointer-events: none; }
    .nav.scrolled { box-shadow: 0 8px 30px rgba(193,78,92,.12); }
    .marquee { background: var(--rose); color: #fff; overflow: hidden; white-space: nowrap; padding: 10px 0; font-size: .82rem; font-weight: 600; letter-spacing: .18em; }
    .marquee span { display: inline-block; padding-left: 100%; animation: slide 22s linear infinite; }
    @keyframes slide { to { transform: translateX(-100%); } }
    .promo {
      margin: 8px 0 8px; border-radius: 22px; padding: 22px 26px;
      background: linear-gradient(120deg, var(--rose-d), var(--rose) 60%, #d46976);
      color: #fff; display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
      box-shadow: 0 18px 44px rgba(193,78,92,.3);
    }
    .promo b.ttl { font-family: Fraunces, Georgia, serif; font-size: 1.3rem; letter-spacing: .04em; display: block; }
    .promo small.ds { opacity: .9; font-size: .88rem; }
    .promo .cd { display: flex; gap: 8px; margin-left: auto; }
    .promo .cd div { background: rgba(255,255,255,.18); border-radius: 12px; min-width: 58px; text-align: center; padding: 6px 4px; }
    .promo .cd b { font-size: 1.25rem; display: block; }
    .promo .cd small { font-size: .68rem; letter-spacing: .1em; text-transform: uppercase; opacity: .85; }
    .promo .btn { background: #fff; color: var(--rose); box-shadow: none; }
    .testi { max-width: 640px; margin: 0 auto; text-align: center; background: #fff; border: 1px solid var(--edge); border-radius: 22px; padding: 32px 28px; box-shadow: 0 14px 40px rgba(193,78,92,.08); min-height: 190px; }
    .testi p { font-family: Fraunces, Georgia, serif; font-size: 1.15rem; color: var(--ink); }
    .testi b { display: block; margin-top: 12px; color: var(--rose); font-size: .9rem; }
    .testi .dots { display: flex; gap: 8px; justify-content: center; margin-top: 14px; }
    .testi .dots button { width: 9px; height: 9px; border-radius: 50%; background: var(--edge); padding: 0; }
    .testi .dots button.on { background: var(--rose); }

    /* ---------- Rating, ulasan, FAQ, tentang, footer ---------- */
    .stars { color: #f0b429; letter-spacing: 1px; font-size: .85rem; }
    .stars .off { color: #ecdfd9; }
    .p-rating { display: flex; gap: 5px; align-items: center; justify-content: center; margin-top: 3px; font-size: .76rem; color: var(--muted); }
    .auth { display: flex; gap: 6px; align-items: center; }
    .auth a, .auth button { height: 38px; padding: 0 16px; border-radius: 999px; font-size: .84rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; }
    .auth .in { border: 1.5px solid var(--edge); color: var(--ink-soft); }
    .auth .in:hover { border-color: var(--rose); color: var(--rose); }
    .auth .up { background: var(--blush); color: var(--rose); }
    .auth .up:hover { background: var(--blush); filter: brightness(.97); }
    .auth .hi { color: var(--ink-soft); font-size: .84rem; max-width: 130px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .auth .out { border: 0; background: none; color: var(--muted); padding: 0 6px; }
    .auth .out:hover { color: var(--rose); }
    .reviews { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 14px; }
    .review { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 7px; box-shadow: 0 10px 28px rgba(193,78,92,.06); }
    .review p { color: var(--ink-soft); font-size: .92rem; }
    .review b { font-size: .85rem; color: var(--rose); }
    .review small { color: var(--muted); font-size: .76rem; }
    /* Foto ulasan */
    .review .rev-photo { width: 100%; max-height: 230px; object-fit: cover; border-radius: 12px; border: 1px solid var(--edge); margin-top: 2px; }
    .rev-item .qv-photo { width: 100%; max-height: 150px; object-fit: cover; border-radius: 10px; border: 1px solid var(--edge); margin-top: 6px; }
    .rev-form .photo-pick {
      display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
      border: 1.5px dashed var(--edge); border-radius: 12px; padding: 10px 12px;
      cursor: pointer; transition: border-color .2s, background .2s;
    }
    .rev-form .photo-pick:hover { border-color: var(--rose); }
    .rev-form .photo-pick.over { border-color: var(--rose); background: var(--blush-soft); }
    .rev-form .photo-pick input[type=file] { font-size: .8rem; padding: 7px 10px; }
    .rev-form .photo-pick small { color: var(--muted); font-size: .74rem; }
    .rev-form .photo-preview { width: 64px; height: 64px; object-fit: cover; border-radius: 10px; border: 1px solid var(--edge); }
    .rev-summary { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 22px; flex-wrap: wrap; }
    .rev-summary b { font-family: Fraunces, Georgia, serif; font-size: 2rem; color: var(--rose); line-height: 1; }
    .rev-summary small { color: var(--muted); }
    .faq { max-width: 780px; margin: 0 auto; display: grid; gap: 10px; }
    .faq details { background: #fff; border: 1px solid var(--edge); border-radius: 14px; padding: 15px 18px; transition: box-shadow .2s; }
    .faq details[open] { box-shadow: 0 12px 30px rgba(193,78,92,.08); }
    .faq summary { cursor: pointer; font-weight: 600; font-size: .95rem; display: flex; justify-content: space-between; gap: 14px; list-style: none; }
    .faq summary::-webkit-details-marker { display: none; }
    .faq summary::after { content: '+'; color: var(--rose); font-size: 1.25rem; line-height: 1; }
    .faq details[open] summary::after { content: '–'; }
    .faq details p { color: var(--ink-soft); font-size: .9rem; margin-top: 10px; }
    .about { display: grid; grid-template-columns: 1.05fr .95fr; gap: clamp(20px, 4vw, 40px); align-items: center; }
     #tentang .sec-title { margin-bottom: 6px; line-height: 1.05; }
     #tentang .sec-sub { margin-bottom: 14px; }
     #tentang .about .txt p:first-child { margin-top: 0; }
    .about .txt p { color: var(--ink-soft); font-size: .95rem; margin-top: 12px; }
    .about .facts { display: grid; gap: 10px; }
    .about .fact { background: #fff; border: 1px solid var(--edge); border-radius: 16px; padding: 14px 18px; display: flex; gap: 14px; align-items: center; }
    .about .fact .ico { width: 38px; height: 38px; border-radius: 50%; background: var(--blush); color: var(--rose); display: grid; place-items: center; flex: none; font-size: 1.05rem; }
    .about .fact b { display: block; font-size: .9rem; }
    .about .fact small { color: var(--muted); font-size: .8rem; }
     .contact-hero { text-align: center; margin-bottom: 18px; }
     .contact-main { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(20px, 4vw, 40px); align-items: start; }
     .contact-info, .contact-form { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 24px 22px; }
     .contact-info h3, .contact-form h3 { font-family: Fraunces, Georgia, serif; color: var(--rose); margin-bottom: 14px; font-size: 1.2rem; }
     .info-row { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 14px; }
     .info-row .ico { width: 40px; height: 40px; border-radius: 50%; background: var(--blush); color: var(--rose); display: grid; place-items: center; flex: none; font-size: 1.1rem; }
     .info-row b { display: block; font-size: .9rem; color: var(--ink); }
     .info-row p { color: var(--muted); font-size: .85rem; margin: 2px 0 0; }
     .contact-form .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; }
     .contact-form .field { width: 100%; margin-bottom: 10px; }
     .contact-form textarea.field { resize: vertical; }
     .contact-map { margin-top: clamp(20px, 4vw, 32px); }
     .map-placeholder { background: linear-gradient(135deg, var(--blush-soft), var(--blush)); border: 1px solid var(--edge); border-radius: 18px; min-height: 260px; display: grid; place-items: center; text-align: center; gap: 10px; padding: 24px; }
     .map-placeholder span { font-size: 2.6rem; }
     .map-placeholder p { color: var(--ink-soft); font-size: .9rem; max-width: 50ch; }
     @media (max-width: 760px) {
       .contact-main { grid-template-columns: 1fr; }
       .contact-form .form-grid { grid-template-columns: 1fr; }
     }
    .rev-form { border-top: 1px solid var(--edge); margin-top: 6px; padding-top: 12px; display: grid; gap: 8px; }
    .rev-form .hint { text-align: left; }
    .rev-form .pick { display: flex; gap: 3px; }
    .rev-form .pick button { font-size: 1.45rem; line-height: 1; color: #ecdfd9; transition: transform .15s; }
    .rev-form .pick button.on { color: #f0b429; }
    .rev-form .pick button:hover { transform: scale(1.12); }
    .rev-form input, .rev-form textarea { width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid var(--edge); font: inherit; font-size: .88rem; color: var(--ink); outline: none; background: #fff; }
    .rev-form textarea { min-height: 60px; resize: vertical; }
    .rev-form input:focus, .rev-form textarea:focus { border-color: var(--rose); }
    .rev-form button[type=submit] { height: 38px; border-radius: 999px; background: var(--rose); color: #fff; font-weight: 600; font-size: .84rem; }
    .rev-form button[type=submit]:hover { background: var(--rose-d); }
    .rev-list { display: grid; gap: 9px; max-height: 190px; overflow: auto; padding-right: 2px; }
    .rev-item { border-bottom: 1px solid var(--edge); padding-bottom: 8px; }
    .rev-item:last-child { border: 0; padding-bottom: 0; }
    .rev-item b { font-size: .82rem; color: var(--ink); }
    .rev-item p { font-size: .84rem; color: var(--ink-soft); margin-top: 2px; }
    .rev-item small { color: var(--muted); font-size: .72rem; }
    .rev-empty { color: var(--muted); font-size: .85rem; }
    footer { padding: 44px 0 26px; }
    footer .cols { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 28px; }
    footer h4 { color: var(--ink); font-size: .92rem; margin-bottom: 10px; letter-spacing: .04em; }
    footer p, footer li { font-size: .87rem; line-height: 1.75; color: var(--muted); }
    footer ul { list-style: none; display: grid; gap: 6px; }
    footer .bottom { border-top: 1px solid var(--edge); margin-top: 26px; padding-top: 16px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: .82rem; }
    .modal { position: fixed; inset: 0; z-index: 55; display: grid; place-items: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity .3s; }
    .modal.show { opacity: 1; pointer-events: auto; }
    .modal .box { background: #fff; border-radius: 24px; max-width: 720px; width: 100%; overflow: hidden; display: grid; grid-template-columns: 1fr 1fr; transform: translateY(16px) scale(.98); transition: transform .35s var(--ease); max-height: 90dvh; }
    .modal.show .box { transform: none; }
    .modal .box img { width: 100%; height: 100%; object-fit: cover; min-height: 320px; }
    .modal .info { padding: 28px; display: flex; flex-direction: column; gap: 10px; overflow-y: auto; }
    .modal .info h3 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.6rem; margin-top: 2px; }
    .modal .info .meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .modal .info .cat { font-size: .75rem; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); font-weight: 600; }
    .modal .info .fresh-chip { flex: 0 0 auto; }
    .modal .info .price { font-size: 1.4rem; font-weight: 700; }
    .modal .info p.ds { color: var(--ink-soft); font-size: .92rem; }
    /* Baris tombol beli/tutup: sejajar & proporsional (bukan menumpuk) */
    .modal .info .actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .modal .info .actions .btn { flex: 1 1 150px; padding: 0 18px; }
    .modal .info .actions .btn.ghost-light { width: auto; }
    /* Pemisah tipis sebelum bagian ulasan supaya info produk terbaca rapi */
    .modal .info .rev-form { border-top: 1px solid var(--edge); margin-top: 4px; padding-top: 14px; }
    .reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s var(--ease), transform .7s var(--ease); }
    .reveal.in { opacity: 1; transform: none; }
    .card-prod { animation: rise .55s var(--ease) both; }
    @keyframes rise { from { opacity: 0; transform: translateY(16px); } }
    #toTop {
      position: fixed; left: 20px; bottom: 20px; z-index: 45; width: 46px; height: 46px; border-radius: 50%;
      background: #fff; border: 1.5px solid var(--edge); color: var(--rose); font-size: 1.1rem;
      opacity: 0; pointer-events: none; transition: opacity .3s, transform .2s var(--ease);
    }
    #toTop.show { opacity: 1; pointer-events: auto; }
    #toTop:hover { transform: translateY(-3px); }
    @media (max-width: 1000px) {
      /* Menu teks disembunyikan lebih awal supaya navbar tidak meluber
         (logo + tombol akun + keranjang sudah memakan ruang). */
      .links { display: none; }
      .nav .wrap { gap: 12px; }
    }
    @media (max-width: 860px) { .grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 720px) {
      .links { display: none; }
      .nav .wrap { height: 58px; gap: 10px; }
      .brand img { height: 24px; }
      .cart-btn { height: 38px; padding: 0 14px; font-size: .8rem; }
      .hero .wrap { padding: 44px 16px 40px; }
      .hero h1 { font-size: clamp(2.4rem, 13vw, 3rem); }
      .cat-circle { width: 84px; height: 84px; }
      .cat-circle svg { width: 42px; height: 42px; }
      .p-name { font-size: 1.05rem; }
      .promo { flex-direction: column; align-items: stretch; }
      .promo .cd { margin-left: 0; }
      .promo .cd div { flex: 1; min-width: 0; }
      .sort { flex: 1; }
      .modal { padding: 12px; }
      .modal .box { grid-template-columns: 1fr; max-height: 92dvh; }
      .modal .box img { max-height: 240px; min-height: 0; }
      .modal .info { padding: 20px; }
      .testi { padding: 24px 18px; }
      .marquee { font-size: .72rem; }
      .about { grid-template-columns: 1fr; }
      footer .cols { grid-template-columns: 1fr 1fr; gap: 22px; }
      footer .cols > div:first-child { grid-column: 1 / -1; }
    }
    @media (max-width: 560px) {
      .auth a, .auth button { height: 34px; padding: 0 12px; font-size: .78rem; }
      .auth .hi { display: none; }
      .cart-btn .lbl { display: none; }
      .cart-btn { padding: 0 12px; }
    }
    @media (max-width: 480px) {
      footer .cols { grid-template-columns: 1fr; }
      footer { padding: 34px 0 22px; }
      .rev-list { max-height: 165px; }
      .rev-summary { gap: 8px; }
      .rev-summary b { font-size: 1.7rem; }
      .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .thumb { border-radius: 16px; }
      .p-cat { font-size: .7rem; }
      .p-name { font-size: .95rem; overflow-wrap: anywhere; }
      .p-price { font-size: .95rem; }
      .add, .chat-mini { height: 40px; padding: 0 10px; font-size: .72rem; }
      .qty button { width: 34px; height: 34px; }
      .sec-title { letter-spacing: .08em; }
      .cats { gap: 12px; }
      .cat-circle { width: 74px; height: 74px; }
      .cat-circle svg { width: 36px; height: 36px; }
      .cat-item small { font-size: .78rem; }
      .d-item { grid-template-columns: 48px 1fr; }
      .d-item .qty { grid-column: 2; justify-self: start; }
      .toast { font-size: .85rem; padding: 10px 16px; }
      .wa-float { width: 50px; height: 50px; right: 14px; bottom: 14px; }
      #toTop { left: 14px; bottom: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>

  {{-- ===== Navbar ===== --}}
  <header class="nav">
    <div class="wrap">
      <a class="brand" href="/">
        <img src="/images/logo/bersemint-wordmark-600-dark.png" alt="Bersemint">
      </a>
      <nav class="links" aria-label="Navigasi">
        <a href="#top">Beranda</a>
        <a href="#katalog">Terlaris</a>
        <a href="#ulasan">Ulasan</a>
        <a href="#tentang">Tentang</a>
        <a href="#faq">FAQ</a>
        <a href="#kontak">Kontak</a>
        <a href="{{ route('orders.track') }}" class="page">Cek Pesanan</a>
      </nav>
      <div class="auth">
        @auth
          <span class="hi" title="{{ auth()->user()->name }}">Halo, {{ Str::before(auth()->user()->name, ' ') }}</span>
          <a class="in" href="{{ route('profile.index') }}">Profil</a>
          <form method="POST" action="{{ route('customer.logout') }}" style="display:inline">
            @csrf
            <button class="out" type="submit">Keluar</button>
          </form>
        @else
          <a class="in" href="{{ route('customer.login') }}">Masuk</a>
          <a class="up" href="{{ route('customer.register') }}">Daftar</a>
        @endauth
      </div>
      <button class="cart-btn" id="openCart" aria-haspopup="dialog">
        <img src="/images/keranjang.jpg" alt="keranjang" width="20" height="20" style="mix-blend-mode: screen;">
        <span class="lbl">Keranjang</span> <span class="badge" id="cartBadge">0</span>
      </button>
    </div>
  </header>

  {{-- ===== Hero ===== --}}
  <div class="hero" id="top">
    <canvas id="petals" aria-hidden="true"></canvas>
    <div class="wrap">
      <div class="kicker">✿ &nbsp;Toko Bunga Bersemint&nbsp; ✿</div>
      <h1><span class="r">Bersemint</span><br><span class="g">Mekar</span></h1>
      <p class="tag" id="greet">{{ $salam }}, dibuat fresh dari bumi, dirancang khusus untukmu.</p>
      <div class="cta">
        <a class="btn solid" href="#kategori">Selengkapnya</a>
        <a class="btn line" href="#katalog">Belanja</a>
      </div>
    </div>
  </div>

  <div class="marquee" aria-hidden="true"><span>BUKET FRESH SETIAP HARI ✿ BISA CUSTOM SESUKAMU ✿ BAYAR AMAN VIA MIDTRANS ✿ GRATIS KARTU UCAPAN ✿&nbsp;</span></div>

  <main class="wrap">
    {{-- ===== Promo ===== --}}
    <section class="promo" id="promo" aria-label="Promo">
      <div><b class="ttl">Promo Akhir Pekan</b><small class="ds">Gratis kartu ucapan + pita premium untuk semua order.</small></div>
      <div class="cd" role="timer" aria-label="Hitung mundur promo">
        <div><b id="cdD">0</b><small>Hari</small></div>
        <div><b id="cdH">0</b><small>Jam</small></div>
        <div><b id="cdM">0</b><small>Menit</small></div>
        <div><b id="cdS">0</b><small>Detik</small></div>
      </div>
      <button class="btn" type="button" id="btnKlaimPromo">Klaim</button>
    </section>
    {{-- ===== Kategori ===== --}}
    <section class="block" id="kategori" aria-label="Kategori bunga">
      <h2 class="sec-title">KATEGORI BUNGA</h2>
      <p class="sec-sub">Jelajahi kategori bunga kami untuk menemukan rangkaian sempurna bagi setiap momen. Dari mawar yang memukau hingga lily yang lembut, selalu ada yang cocok untuk setiap selera dan perayaan.</p>
      <div class="cats" id="cats"></div>
    </section>

    {{-- ===== Best sellers / katalog ===== --}}
    <section class="block" id="katalog" aria-label="Best sellers" style="padding-top:0">
      <h2 class="sec-title">TERLARIS</h2>
      <p class="sec-sub">Semua rangkaian dibuat dari <b>fresh flower</b> yang dirangkai saat dipesan. Urutannya dari rating tertinggi (5 bintang) ke terendah — pilihan paling disukai pelanggan ada di urutan pertama.</p>
      <div class="toolbar">
        <label class="search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input id="q" type="search" placeholder="Cari bouquet…" autocomplete="off">
        </label>
        <select class="sort" id="sort" aria-label="Urutkan">
          <option value="rating" selected>Rating tertinggi (5 → 4)</option>
          <option value="pop">Paling populer</option>
          <option value="low">Harga termurah</option>
          <option value="high">Harga termahal</option>
          <option value="az">Nama A–Z</option>
        </select>
      </div>
      <div class="grid" id="grid"></div>
    </section>

    {{-- ===== Cara order ===== --}}
    <section class="block" id="cara-order" aria-label="Cara order" style="padding-top:0">
      <h2 class="sec-title">CARA ORDER</h2>
      <p class="sec-sub">Tiga langkah mudah sampai buket tiba.</p>
      <div class="steps">
        <div class="step"><div class="n">1</div><h3>Pilih buketmu</h3><p>Klik “Tambah” pada produk favoritmu, lalu atur jumlahnya.</p></div>
        <div class="step"><div class="n">2</div><h3>Isi data penerima</h3><p>Buka keranjang, lengkapi nama, email, dan nomor WhatsApp.</p></div>
        <div class="step"><div class="n">3</div><h3>Bayar sesuai pilihanmu</h3><p>Online via Midtrans (transfer, e-wallet, QRIS) atau tunai saat pesanan diterima.</p></div>
        <div class="step"><div class="n">4</div><h3>Pantau status pesanan</h3><p>Buka menu “Cek Pesanan”, masukkan Order ID untuk melihat progres sampai selesai.</p></div>
      </div>
    </section>

    {{-- ===== Ulasan pelanggan ===== --}}
    <section class="block" id="ulasan" aria-label="Ulasan pelanggan" style="padding-top:0">
      <h2 class="sec-title">ULASAN PELANGGAN</h2>
      <p class="sec-sub">Penilaian jujur dari mereka yang sudah menerima buket kami.</p>
      <div class="rev-summary">
        <b>{{ $ratingStats['avg'] > 0 ? number_format($ratingStats['avg'], 1, ',', '.') : '—' }}</b>
        <div>
          <div class="stars">@for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= round($ratingStats['avg']) ? '' : 'off' }}">★</span>@endfor</div>
          <small>{{ $ratingStats['count'] }} ulasan</small>
        </div>
      </div>
      <div class="reviews" id="reviewsGrid">
        @forelse ($reviews as $r)
          <article class="review">
            <div class="stars">@for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= $r['rating'] ? '' : 'off' }}">★</span>@endfor</div>
            @if (! empty($r['photo']))<img class="rev-photo" src="{{ $r['photo'] }}" alt="Foto ulasan {{ $r['name'] }}" loading="lazy">@endif
            @if ($r['comment'])<p>“{{ $r['comment'] }}”</p>@endif
            <b>{{ $r['name'] }}</b>
            <small>{{ $r['product'] ?? 'Bersemint' }} • {{ $r['date'] }}</small>
          </article>
        @empty
          <div class="review" style="grid-column:1/-1;text-align:center">
            <p>Belum ada ulasan. Jadi yang pertama — klik produk lalu beri bintang!</p>
          </div>
        @endforelse
      </div>
    </section>

    {{-- ===== Tentang ===== --}}
    <section class="block" id="tentang" aria-label="Tentang Bersemint" style="padding-top:0">
      <div class="contact-hero" id="tentang-head">
        <p class="kicker" style="font-size:.72rem;letter-spacing:.35em;text-transform:uppercase;color:var(--muted);font-weight:600">TENTANG KAMI</p>
      </div>
      <h2 class="sec-title">Little gifts,<br>big feelings.</h2>
      <p class="sec-sub">{{ $store['tagline'] }}</p>
      <div class="about">
        <div class="txt">
          <p>Bersemint hadir untuk membantu kamu mengubah "aku sayang kamu", "selamat ya", atau "maaf ya" menjadi sesuatu yang bisa benar-benar diberikan.</p>
          <p>Dari bouquet sederhana sampai custom gift, setiap pesanan dibuat dengan perhatian terhadap warna, detail, dan momen yang ingin kamu rayakan.</p>
          <p>Kami menyediakan pilihan lengkap mulai dari buket harian, standing flower, meja, hingga wedding & custom — dilengkapi kartu ucapan gratis, pembayaran aman via Midtrans, dan pengiriman yang bisa menjangkau luar kota.</p>
          <p><a href="#katalog" style="color:var(--rose);font-weight:600">Lihat koleksi kami →</a></p>
        </div>
        <img src="{{ asset('images/FLWR.png') }}" alt="Tentang Bersemint" >
      </div>
    </section>

    {{-- ===== FAQ ===== --}}
    <section class="block" id="faq" aria-label="Pertanyaan umum" style="padding-top:0">
      <h2 class="sec-title">PERTANYAAN UMUM</h2>
      <p class="sec-sub">Hal yang paling sering ditanyakan pelanggan.</p>
      <div class="faq">
        @foreach ($faq as $f)
          <details>
            <summary>{{ $f['q'] }}</summary>
            <p>{{ $f['a'] }}</p>
          </details>
        @endforeach
      </div>
    </section>
    {{-- ===== Kontak ===== --}}
    <section class="block" id="kontak" aria-label="Kontak Bersemint" style="padding-top:0">
      <div class="contact-hero">
        <h2 class="sec-title">KONTAK</h2>
        <p class="sec-sub">Hubungi kami untuk pesan, custom, atau pertanyaan.</p>
      </div>

      <div class="contact-main">
        {{-- Kolom kiri: informasi kontak perusahaan --}}
        <div class="contact-info">
          <h3>Informasi Kontak</h3>
          <div class="info-row">
           <img src="/images/locate.jpeg" alt="Bersemint" style="width:30px;margin-bottom:6px">
            <div>
              <b>Alamat</b>
              <p>{{ $store['address'] }}</p>
            </div>
          </div>
          <div class="info-row">
            <img src="/images/call.jpeg" alt="Bersemint" style="width:30px;margin-bottom:6px">
            <div>
              <b>Telepon / WhatsApp</b>
              <p>{{ $whatsapp }}</p>
            </div>
          </div>
          <div class="info-row">
            <img src="/images/insta.jpeg" alt="Bersemint" style="width:30px;margin-bottom:6px">
            <div>
              <b>Instagram</b>
              <p>{{ $store['instagram'] }}</p>
            </div>
          </div>
          <div class="info-row">
           <img src="/images/jam.jpeg" alt="Bersemint" style="width:30px;margin-bottom:6px">
            <div>
              <b>Jam Buka</b>
              <p>{{ $store['hours']['senin_jumat'] }}<br>{{ $store['hours']['sabtu'] }}<br>{{ $store['hours']['minggu'] }}</p>
            </div>
          </div>
          <a class="btn solid" href="https://www.instagram.com/bersemint?mdxt=aTJvcDlyN2VndWQ3" target="_blank" rel="noopener" style="text-decoration:none;margin-top:6px">Buka Instagram</a>
        </div>

        {{-- Kolom kanan: formulir kontak --}}
        <div class="contact-form">
          <h3>Kirim Pesan</h3>
          <form id="contactForm">
            <div class="form-grid">
              <input class="field" type="text" name="name" placeholder="Nama" required>
              <input class="field" type="tel" name="phone" placeholder="Telepon" required>
              <input class="field" type="email" name="email" placeholder="Email" required>
              <input class="field" type="text" name="subject" placeholder="Subjek" required>
            </div>
            <textarea class="field" name="message" rows="5" placeholder="Pesan" required></textarea>
            <button type="submit" class="btn solid" style="width:100%;margin-top:6px">Kirim</button>
          </form>
        </div>
      </div>

      {{-- Bagian peta (simulasi Google Maps) --}}
      <div class="contact-map">
        <div class="map-placeholder">
          <img src="/images/locate.jpeg" alt="Bersemint" style="width:70px;margin-bottom:6px;mix-blend-mode: multiply;">
          <p>Bersemint — {{ $store['address'] }}</p>
          <a class="btn line" href="{{ $store['maps_url'] }}" target="_blank" rel="noopener" style="text-decoration:none">Buka di Google Maps</a>
        </div>
      </div>
    </section>
  </main>

  <footer id="footer">
    <div class="wrap">
      <div class="cols">
        <div>
          <h4>Bersemint</h4>
          <p>{{ $store['tagline'] }}<br>Buket fresh & custom untuk setiap momen.</p>
          <p style="margin-top:10px">Instagram {{ $store['instagram'] }}</p>
        </div>
        <div>
          <h4>Lokasi Toko</h4>
          <p>{{ $store['address'] }}</p>
          <p style="margin-top:8px">
            <a href="{{ $store['maps_url'] }}" target="_blank" rel="noopener">Buka di Google Maps →</a>
          </p>
        </div>
        <div>
          <h4>Jam Buka</h4>
          <ul>
            <li>{{ $store['hours']['senin_jumat'] }}</li>
            <li>{{ $store['hours']['sabtu'] }}</li>
            <li>{{ $store['hours']['minggu'] }}</li>
          </ul>
          <p style="margin-top:8px"><a href="#" id="footChat">WhatsApp kami →</a></p>
        </div>
      </div>
      <div class="bottom">
        <span>© {{ date('Y') }} Bersemint. Semua hak dilindungi.</span>
        <span style="display:flex;gap:16px;flex-wrap:wrap">
          <a href="#tentang">Tentang</a>
          <a href="#faq">FAQ</a>
          <a href="{{ route('orders.track') }}">Cek Pesanan</a>
          <a href="{{ route('admin.login') }}">Login Admin</a>
        </span>
      </div>
    </div>
  </footer>

  {{-- ===== Drawer keranjang ===== --}}
  <div class="overlay" id="overlay"></div>
  <aside class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Keranjang belanja">
    <div class="d-head">
      <h2>Keranjang <small id="dSub">0 item</small></h2>
      <button class="x" id="closeCart" aria-label="Tutup keranjang">✕</button>
    </div>
    <div class="d-body">
      <div id="dItems" style="display:contents"></div>
      <input class="field" id="cName" placeholder="Nama penerima pesanan" autocomplete="name">
      <input class="field" id="cEmail" type="email" placeholder="Email" autocomplete="email">
      <input class="field" id="cPhone" type="tel" placeholder="Nomor WhatsApp" autocomplete="tel">
      <textarea class="field" id="note" rows="2" placeholder="Ucapan kartu / permintaan khusus…"></textarea>
    </div>
    <div class="d-foot">
      <div style="display:flex;gap:8px">
        <input class="field" id="promoCode" placeholder="Kode promo" style="flex:1;margin:0">
        <button class="btn solid" id="btnPromo" type="button" style="height:42px;padding:0 14px">Klaim</button>
      </div>
      <div id="promoInfo" style="font-size:.8rem;color:var(--muted)"></div>
      <div class="total"><span style="color:var(--muted)">Total</span><strong id="total">Rp 0</strong></div>
      <div id="payMethods" role="radiogroup" aria-label="Metode pembayaran" style="display:grid;gap:8px">
        <label class="pay-opt" data-active="true">
          <input type="radio" name="payMethod" value="online" checked>
          <span><b>Bayar Online</b><small>Midtrans — transfer/VA, e-wallet, QRIS, kartu</small></span>
        </label>
        <label class="pay-opt">
          <input type="radio" name="payMethod" value="tunai">
          <span><b>Bayar Tunai</b><small>Bayar saat pesanan diterima (COD)</small></span>
        </label>
      </div>
      <button class="btn solid" id="btnCheckout" style="width:100%">Bayar Sekarang</button>
      <button class="btn ghost-light" id="btnChatCart" style="width:100%">Tanya via WhatsApp</button>
      <p class="hint" id="payHint">Pembayaran aman via Midtrans (transfer, e-wallet, kartu).</p>
    </div>
  </aside>

  <a class="wa-float" id="waFloat" href="#" aria-label="Chat WhatsApp">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
  </a>

  {{-- ===== Quick view ===== --}}
  <div class="modal" id="qv" role="dialog" aria-modal="true" aria-label="Detail produk">
    <div class="box">
      <img id="qvImg" src="" alt="">
      <div class="info">
        <div class="meta">
          <span class="cat" id="qvCat"></span>
          <span class="fresh-chip">Fresh Flower</span>
        </div>
        <h3 id="qvName"></h3>
        <div class="p-rating" id="qvRating" style="justify-content:flex-start"></div>
        <div class="price" id="qvPrice"></div>
        <p class="ds">Dibuat fresh saat dipesan. Gratis kartu ucapan — tulis pesannya di keranjang.</p>
        <div class="qty" id="qvQty" style="max-width:220px"></div>
        <div class="actions">
          <button class="btn solid" id="qvAdd">Tambah ke Keranjang</button>
          <button class="btn ghost-light" id="qvClose">Tutup</button>
        </div>

        <div class="rev-form">
          <div style="font-weight:600;font-size:.88rem">Ulasan pembeli</div>
          <div class="rev-list" id="qvReviews"></div>
          <div style="font-weight:600;font-size:.85rem;margin-top:4px">Beri rating</div>
          <div class="pick" id="qvPick" role="group" aria-label="Pilih bintang">
            @for ($i = 1; $i <= 5; $i++)
              <button type="button" data-star="{{ $i }}" aria-label="{{ $i }} bintang">★</button>
            @endfor
          </div>
          @guest
            <input id="revName" maxlength="80" placeholder="Nama kamu" autocomplete="name">
          @endguest
          <textarea id="revComment" maxlength="500" placeholder="Ceritakan pengalamanmu (opsional)…"></textarea>
          <div class="photo-pick" id="revDrop" role="button" tabindex="0" aria-label="Tambah foto ulasan">
            <input type="file" id="revPhoto" accept="image/jpeg,image/png,image/webp,image/heic,image/heif">
            <img class="photo-preview" id="revPhotoPrev" alt="" hidden>
            <small>Seret foto ke sini atau klik untuk pilih · JPG/PNG/WEBP/HEIC · foto besar otomatis dikompres (maks 2 MB)</small>
          </div>
          <button type="button" id="revSubmit">Kirim ulasan</button>
          <p class="hint">Ulasan + foto tampil setelah dikirim.</p>
        </div>
      </div>
    </div>
  </div>

  <button id="toTop" aria-label="Kembali ke atas">↑</button>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

@include('partials.compress-photo')
<script>
(() => {
  const PRODUCTS = @json($products);
  const REVIEWS = @json($productReviews);
  const WA = @json($whatsapp);
  const CSRF = document.querySelector('meta[name="csrf-token"]').content;
  const AUTH = @json(auth()->check());
  const WISHLIST_IDS = new Set(@json(auth()->check() ? auth()->user()->wishlistProducts()->pluck('products.id')->all() : []));
  const WISHLIST_TOGGLE_URL = (id) => @json(url('/profil/wishlist')) + '/' + id;
  const CHECKOUT_URL = @json(route('checkout'));
  const REVIEW_URL = @json(url('/produk')) + '/';
  const $ = (id) => document.getElementById(id);
  const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
  // Bintang: penuh untuk i <= bulat, sisanya abu-abu.
  const starsHTML = (v) => {
    const n = Math.round(v || 0);
    return Array.from({ length: 5 }, (_, i) => `<span class="${i < n ? '' : 'off'}">★</span>`).join('');
  };
  const ratingHTML = (p) => p.reviews
    ? `<div class="p-rating"><span class="stars">${starsHTML(p.rating)}</span><span>${String(p.rating).replace('.', ',')} (${p.reviews})</span></div>`
    : `<div class="p-rating"><span class="stars">${starsHTML(0)}</span><span>Belum ada ulasan</span></div>`;
  const byId = Object.fromEntries(PRODUCTS.map(p => [p.id, p]));
  const cart = JSON.parse(localStorage.getItem('bsm_cart') || '{}');
  let cat = 'semua';
  let appliedPromo = null;
  let discount = 0;

  const ICONS = {
    mawar: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="24" cy="13" r="8"/><path d="M24 21v18M24 32c-5 0-9-3-10-8 5 0 9 3 10 8zM24 28c5 0 9-3 10-8-5 0-9 3-10 8z"/></svg>',
    pernikahan: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"><circle cx="19" cy="27" r="9"/><circle cx="30" cy="27" r="9"/><path d="M24 8c-2-2-6-1-6 2 0 2 3 4 6 6 3-2 6-4 6-6 0-3-4-4-6-2z" stroke-linejoin="round"/></svg>',
    'ulang tahun': '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><ellipse cx="18" cy="16" rx="8" ry="10"/><ellipse cx="31" cy="20" rx="6" ry="8"/><path d="M18 26v12M31 28v8M14 42h20"/></svg>',
    'hari jadian': '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 20h20l-10 22z"/><path d="M18 20c-2-5 1-9 6-9 4 0 7 3 6 9M24 11V6M20 8l-4-2M28 8l4-2"/></svg>',
    def: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"><circle cx="24" cy="24" r="4"/><ellipse cx="24" cy="13" rx="5" ry="7"/><ellipse cx="24" cy="35" rx="5" ry="7"/><ellipse cx="13" cy="24" rx="7" ry="5"/><ellipse cx="35" cy="24" rx="7" ry="5"/></svg>',
  };
  const iconFor = (c) => ICONS[(c || '').toLowerCase()] || ICONS.def;

  /* ---------- util ---------- */
  let toastTimer;
  function toast(msg, type = '') {
    const t = $('toast');
    t.textContent = msg; t.className = 'toast show ' + type;
    clearTimeout(toastTimer); toastTimer = setTimeout(() => t.classList.remove('show'), 3600);
  }
  const save = () => localStorage.setItem('bsm_cart', JSON.stringify(cart));
  const total = () => Object.entries(cart).reduce((s, [id, q]) => s + (byId[id] ? byId[id].price * q : 0), 0);
  const count = () => Object.values(cart).reduce((s, q) => s + q, 0);
  const waLink = (extra = []) => {
    const lines = ['Halo Bersemint, saya mau tanya/order.'];
    Object.entries(cart).forEach(([id, q]) => { if (byId[id]) lines.push(`- ${byId[id].name} x${q}`); });
    extra.forEach(l => lines.push(l));
    const note = $('note').value.trim(); if (note) lines.push('Catatan: ' + note);
    return `https://wa.me/${WA}?text=${encodeURIComponent(lines.join('\n'))}`;
  };

  /* ---------- drawer ---------- */
  const openDrawer = () => { $('drawer').classList.add('show'); $('overlay').classList.add('show'); };
  const closeDrawer = () => { $('drawer').classList.remove('show'); $('overlay').classList.remove('show'); };
  $('openCart').addEventListener('click', () => { sessionStorage.removeItem('bsm_retried'); openDrawer(); });
  $('closeCart').addEventListener('click', closeDrawer);
  $('overlay').addEventListener('click', closeDrawer);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawer(); });

  /* ---------- lingkaran kategori (sekaligus filter) ---------- */
  function renderCats() {
    const cats = ['semua', ...new Set(PRODUCTS.map(p => p.cat || 'Lainnya'))];
    $('cats').innerHTML = cats.map(c =>
      `<button class="cat-item${c === cat ? ' active' : ''}" data-cat="${c}">
        <span class="cat-circle">${c === 'semua' ? ICONS.def : iconFor(c)}</span>
        <small>${c === 'semua' ? 'Semua' : c}</small>
      </button>`
    ).join('');
  }
  $('cats').addEventListener('click', (e) => {
    const b = e.target.closest('[data-cat]'); if (!b) return;
    cat = b.dataset.cat; renderCats(); renderGrid();
    document.getElementById('katalog').scrollIntoView({ behavior: 'smooth' });
  });

  /* ---------- grid best sellers ---------- */
  function visible() {
    const q = $('q').value.trim().toLowerCase();
    let list = PRODUCTS.filter(p =>
      (cat === 'semua' || (p.cat || 'Lainnya') === cat) &&
      (!q || p.name.toLowerCase().includes(q))
    );
    const s = $('sort').value;
    // Rating 5 → 4 (produk tanpa ulasan diletakkan paling bawah)
    if (s === 'rating') list = [...list].sort((a, b) =>
      ((b.rating || 0) - (a.rating || 0)) || (b.reviews - a.reviews) || a.name.localeCompare(b.name));
    if (s === 'pop') list = [...list].sort((a, b) =>
      (b.reviews - a.reviews) || ((b.rating || 0) - (a.rating || 0)));
    if (s === 'low') list = [...list].sort((a, b) => a.price - b.price);
    if (s === 'high') list = [...list].sort((a, b) => b.price - a.price);
    if (s === 'az') list = [...list].sort((a, b) => a.name.localeCompare(b.name));
    return list;
  }
  function renderGrid() {
    const list = visible();
    if (!list.length) {
      $('grid').innerHTML = `<div class="empty">Tidak ada buket yang cocok.<br>Coba kata kunci atau kategori lain.</div>`;
      return;
    }
    $('grid').innerHTML = list.map((p, i) => {
      const q = cart[p.id] || 0;
      const foot = p.price > 0
        ? (q > 0
          ? `<div class="qty"><button data-act="dec" data-id="${p.id}" aria-label="Kurangi">−</button><span>${q} di keranjang</span><button data-act="inc" data-id="${p.id}" aria-label="Tambah">+</button></div>`
          : `<button class="add" data-act="inc" data-id="${p.id}">Tambah • ${rupiah(p.price)}</button>`)
        : `<a class="chat-mini" href="${waLink([`- Tanya harga: ${p.name}`])}" target="_blank" rel="noopener">Tanya via Chat</a>`;
      return `<article class="card-prod" style="animation-delay:${Math.min(i * 45, 360)}ms">
        <div class="thumb" data-qv="${p.id}" style="cursor:pointer;position:relative"><img src="${p.image}" alt="${p.name}" loading="lazy">
          <span class="fresh-badge">Fresh Flower</span>
          ${AUTH ? `<button class="wish-btn" data-wish="${p.id}" aria-label="Wishlist" style="position:absolute;top:8px;right:8px;width:34px;height:34px;border-radius:50%;border:0;background:rgba(255,255,255,.9);color:${WISHLIST_IDS.has(p.id) ? 'var(--rose)' : 'var(--muted)'};font-size:1.1rem;cursor:pointer">${WISHLIST_IDS.has(p.id) ? '♥' : '♡'}</button>` : ''}
        </div>
        <div class="p-cat">${p.cat || 'Bouquet'}</div>
        <h3 class="p-name" data-qv="${p.id}" style="cursor:pointer">${p.name}</h3>
        ${ratingHTML(p)}
        <div class="p-price">${p.price > 0 ? rupiah(p.price) : '<small>Harga custom</small>'}</div>
        <div class="p-foot">${foot}</div>
      </article>`;
    }).join('');
  }
  $('grid').addEventListener('click', (e) => {
    const b = e.target.closest('button[data-act]'); if (!b) return;
    const id = b.dataset.id, q = cart[id] || 0;
    const next = b.dataset.act === 'inc' ? Math.min(q + 1, 50) : q - 1;
    next > 0 ? cart[id] = next : delete cart[id];
    save(); refresh();
    if (b.dataset.act === 'inc' && q === 0) toast(`${byId[id].name} masuk keranjang`, 'ok');
  });
  $('grid').addEventListener('click', async (e) => {
    const b = e.target.closest('button[data-wish]'); if (!b) return;
    e.stopPropagation();
    const id = b.dataset.wish;
    try {
      const res = await fetch(WISHLIST_TOGGLE_URL(id), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      });
      const data = await res.json();
      if (data.status === 'added') { WISHLIST_IDS.add(+id); toast('Ditambahkan ke wishlist', 'ok'); }
      else { WISHLIST_IDS.delete(+id); toast('Dihapus dari wishlist'); }
      renderGrid();
    } catch (err) { toast('Gagal memperbarui wishlist', 'err'); }
  });
  ['q', 'sort'].forEach(id => $(id).addEventListener('input', renderGrid));

  /* ---------- ringkasan keranjang ---------- */
  function renderCart() {
    const n = count();
    $('cartBadge').textContent = n;
    $('dSub').textContent = n ? `${n} item` : '0 item';
    const grand = Math.max(0, total() - discount);
    $('total').textContent = rupiah(grand);
    const ids = Object.keys(cart).filter(id => byId[id]);
    $('dItems').innerHTML = ids.length ? ids.map(id => {
      const p = byId[id], q = cart[id];
      return `<div class="d-item">
        <img src="${p.image}" alt="">
        <div><b>${p.name}</b><small>${rupiah(p.price)} • ${rupiah(p.price * q)}</small></div>
        <div class="qty"><button data-act="dec" data-id="${id}" aria-label="Kurangi">−</button><span>${q}</span><button data-act="inc" data-id="${id}" aria-label="Tambah">+</button></div>
      </div>`;
    }).join('') : `<div class="d-empty">Keranjang masih kosong.<br><a href="#katalog" id="emptyShop">Lihat produk terlaris →</a></div>`;
    const es = $('emptyShop');
    if (es) es.addEventListener('click', closeDrawer);
  }
  $('dItems').addEventListener('click', (e) => {
    const b = e.target.closest('button[data-act]'); if (!b) return;
    const id = b.dataset.id, q = cart[id] || 0;
    const next = b.dataset.act === 'inc' ? Math.min(q + 1, 50) : q - 1;
    next > 0 ? cart[id] = next : delete cart[id];
    save(); refresh();
  });
  const refresh = () => { renderGrid(); renderCart(); };
  $('btnKlaimPromo').addEventListener('click', () => { openDrawer(); setTimeout(() => $('promoCode').focus(), 100); });
  $('btnPromo').addEventListener('click', async () => {
    const code = $('promoCode').value.trim();
    if (!code) { toast('Masukkan kode promo.', 'err'); return; }
    try {
      const res = await fetch(@json(route('promo.validate')), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ code, total: total() }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.valid) { throw new Error(data.message || 'Promo tidak valid'); }
      appliedPromo = data.code; discount = data.discount;
      $('promoInfo').textContent = `Promo ${data.code} diterapkan: -${rupiah(data.discount)}`;
      toast(data.message, 'ok');
      renderCart();
    } catch (err) {
      appliedPromo = null; discount = 0;
      $('promoInfo').textContent = '';
      toast(err.message || 'Promo tidak valid', 'err');
      renderCart();
    }
  });

  /* ---------- chat ---------- */
  const goChat = () => window.open(waLink(), '_blank', 'noopener');
  $('btnChatCart').addEventListener('click', goChat);
  $('footChat').addEventListener('click', (e) => { e.preventDefault(); goChat(); });
  if ($('contactWa')) $('contactWa').addEventListener('click', (e) => { e.preventDefault(); goChat(); });
  if ($('contactForm')) $('contactForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const f = e.target;
    toast('Pesan terkirim! Kami akan segera menghubungi Anda.', 'ok');
    f.reset();
  });
  $('waFloat').addEventListener('click', (e) => { e.preventDefault(); goChat(); });

  /* ---------- metode bayar ---------- */
  const payMethod = () => document.querySelector('input[name="payMethod"]:checked')?.value || 'online';
  const syncPayUI = () => {
    const m = payMethod();
    document.querySelectorAll('.pay-opt').forEach(l => {
      l.dataset.active = String(l.querySelector('input').checked);
    });
    $('btnCheckout').textContent = m === 'tunai' ? 'Pesan Sekarang (Tunai)' : 'Bayar Sekarang';
    $('payHint').textContent = m === 'tunai'
      ? 'Bayar tunai saat pesanan diterima. Kami hubungi WhatsApp kamu untuk konfirmasi.'
      : 'Pembayaran aman via Midtrans (transfer, e-wallet, QRIS, kartu).';
  };
  document.querySelectorAll('input[name="payMethod"]').forEach(r => r.addEventListener('change', syncPayUI));
  syncPayUI();

  /* ---------- checkout → Midtrans Snap / pesanan tunai ---------- */
  $('btnCheckout').addEventListener('click', async () => {
    if (!count()) { toast('Keranjang masih kosong. Tambahkan buket dulu.'); closeDrawer(); document.getElementById('katalog').scrollIntoView({ behavior: 'smooth' }); return; }
    const method = payMethod();
    const payload = {
      name: $('cName').value.trim(), email: $('cEmail').value.trim(), phone: $('cPhone').value.trim(),
      items: Object.entries(cart).map(([id, qty]) => ({ id: +id, qty })),
      promo_code: appliedPromo,
      payment_method: method,
    };
    if (!payload.name || !/^\S+@\S+\.\S+$/.test(payload.email) || payload.phone.replace(/\D/g, '').length < 8) {
      toast('Lengkapi nama, email, dan nomor WhatsApp yang valid', 'err'); return;
    }
    const btn = $('btnCheckout');
    const btnLabel = btn.textContent;
    btn.disabled = true; btn.textContent = 'Memproses…';
    try {
      const res = await fetch(CHECKOUT_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify(payload),
      });
      const data = await res.json().catch(() => ({}));
      if (res.status === 419) {           // token CSRF basi → muat ulang sekali, lalu ulangi
        if (!sessionStorage.getItem('bsm_retried')) {
          sessionStorage.setItem('bsm_retried', '1');
          location.reload();
          return;
        }
        throw new Error('Sesi halaman sudah kedaluwarsa. Tutup tab ini lalu buka ulang.');
      }
      if (!res.ok) throw new Error(Object.values(data.errors || {})[0]?.[0] || data.message || 'Checkout gagal');

      // ===== Pesanan tunai: langsung ke halaman status pesanan =====
      if (data.payment_method === 'tunai') {
        toast(data.message || 'Pesanan diterima. Sampai jumpa!', 'ok');
        resetAll();
        setTimeout(() => { location.href = data.redirect; }, 700);
        return;
      }

      // ===== Bayar online → Midtrans Snap =====
      if (typeof window.snap === 'undefined') throw new Error('Pustaka pembayaran belum termuat. Periksa Client Key Midtrans.');
      window.snap.pay(data.snap_token, {
        onSuccess: () => { toast('Pembayaran berhasil. Terima kasih!', 'ok'); resetAll(); goStatus(data.redirect); },
        onPending: () => { toast('Menunggu pembayaran. Selesaikan sesuai instruksi.'); resetAll(); goStatus(data.redirect); },
        onError:   () => toast('Pembayaran gagal. Coba metode lain.', 'err'),
        onClose:   () => toast('Pembayaran ditutup sebelum selesai. Status pesanan bisa dicek di menu Cek Pesanan.'),
      });
    } catch (err) {
      toast(err.message, 'err');
    } finally {
      btn.disabled = false; btn.textContent = btnLabel;
    }
  });

  // Buka halaman status pesanan (bisa dari tab baru supaya riwayat belanja tidak hilang).
  function goStatus(url) {
    if (!url) return;
    setTimeout(() => { window.open(url, '_blank', 'noopener'); }, 600);
  }

  function resetAll() {
    Object.keys(cart).forEach(k => delete cart[k]);
    appliedPromo = null; discount = 0; $('promoCode').value = ''; $('promoInfo').textContent = '';
    save(); $('note').value = ''; closeDrawer(); refresh();
  }

  /* ---------- quick view ---------- */
  let qvId = null, qvN = 1;
  function openQV(id) {
    const p = byId[id]; if (!p || p.price <= 0) return;
    qvId = id; qvN = 1;
    $('qvImg').src = p.image; $('qvImg').alt = p.name;
    $('qvCat').textContent = p.cat || 'Bouquet';
    $('qvName').textContent = p.name;
    $('qvPrice').textContent = rupiah(p.price);
    $('qvRating').innerHTML = `<span class="stars">${starsHTML(p.rating)}</span><span>${p.reviews ? `${String(p.rating).replace('.', ',')} dari ${p.reviews} ulasan` : 'Belum ada ulasan'}</span>`;
    drawQVReviews();
    revStar = 0;
    $('qvPick').querySelectorAll('button').forEach(b => b.classList.remove('on'));
    $('revComment').value = '';
    const nameInput = $('revName'); if (nameInput) nameInput.value = '';
    const photoInput = $('revPhoto'); if (photoInput) photoInput.value = '';
    const photoPrev = $('revPhotoPrev'); if (photoPrev) { photoPrev.hidden = true; photoPrev.removeAttribute('src'); }
    drawQvQty();
    $('qv').classList.add('show');
  }
  function drawQVReviews() {
    const list = REVIEWS[qvId] || [];
    $('qvReviews').innerHTML = list.length
      ? list.map(r => `<div class="rev-item">
          <div class="stars">${starsHTML(r.rating)}</div>
          ${r.photo ? `<img class="qv-photo" src="${escapeHTML(r.photo)}" alt="Foto ulasan" loading="lazy">` : ''}
          ${r.comment ? `<p>${escapeHTML(r.comment)}</p>` : ''}
          <small>${escapeHTML(r.name)} • ${r.date}</small>
        </div>`).join('')
      : `<p class="rev-empty">Belum ada ulasan untuk buket ini. Beri bintang pertamamu!</p>`;
  }
  const escapeHTML = (s) => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  function drawQvQty() {
    $('qvQty').innerHTML = `<button data-q="dec" aria-label="Kurangi">−</button><span>${qvN}</span><button data-q="inc" aria-label="Tambah">+</button>`;
  }
  const closeQV = () => $('qv').classList.remove('show');
  $('grid').addEventListener('click', (e) => {
    const t = e.target.closest('[data-qv]'); if (!t || e.target.closest('button')) return;
    openQV(t.dataset.qv);
  });
  $('qvQty').addEventListener('click', (e) => {
    const b = e.target.closest('[data-q]'); if (!b) return;
    qvN = b.dataset.q === 'inc' ? Math.min(qvN + 1, 50) : Math.max(1, qvN - 1);
    drawQvQty();
  });
  $('qvAdd').addEventListener('click', () => {
    if (!qvId) return;
    cart[qvId] = Math.min((cart[qvId] || 0) + qvN, 50);
    save(); refresh(); closeQV();
    toast(`${byId[qvId].name} x${qvN} masuk keranjang`, 'ok');
    openDrawer();
  });
  $('qvClose').addEventListener('click', closeQV);
  $('qv').addEventListener('click', (e) => { if (e.target === $('qv')) closeQV(); });

  /* ---------- rating & ulasan ---------- */
  let revStar = 0, revBusy = false;
  $('qvPick').addEventListener('click', (e) => {
    const b = e.target.closest('[data-star]'); if (!b) return;
    revStar = +b.dataset.star;
    $('qvPick').querySelectorAll('button').forEach(x => x.classList.toggle('on', +x.dataset.star <= revStar));
  });
  // ===== Foto ulasan: pilih file ATAU seret & jatuhkan (drag-and-drop) =====
  const revPhotoInput = $('revPhoto');
  const revDrop = $('revDrop');
  const REV_MAX = 1900 * 1024; // di bawah limit upload PHP 2 MB
  const mbSize = n => (n / 1048576).toFixed(1).replace('.', ',') + ' MB';
  const isHeic = t => /^image\/(heic|heif)$/.test(t);
  let revPhotoBusy = false;
  // HEIC tidak bisa didekode Chrome — pratinjau disembunyikan (file tetap terkirim).
  const revPrevEl = $('revPhotoPrev');
  if (revPrevEl) revPrevEl.addEventListener('error', function () { this.hidden = true; });
  const validateRevPhoto = (f) => {
    if (!/^image\/(jpeg|png|webp|heic|heif)$/.test(f.type)) { toast('Foto harus JPG, PNG, WEBP, atau HEIC.', 'err'); return false; }
    return true; // ukuran besar → dikompres otomatis di handler 'change'
  };
  const setRevPhoto = (f) => {
    if (!f || !validateRevPhoto(f)) return false;
    const dt = new DataTransfer();
    dt.items.add(f);
    revPhotoInput.files = dt.files;
    revPhotoInput.dispatchEvent(new Event('change'));
    return true;
  };
  // Pratinjau foto sebelum dikirim (baik lewat tombol browse maupun drag-and-drop).
  // Foto > 2 MB (foto HP) dikompres dulu supaya lolos limit upload server.
  revPhotoInput.addEventListener('change', async () => {
    const prev = $('revPhotoPrev');
    let f = revPhotoInput.files[0];
    if (!f) { prev.hidden = true; prev.removeAttribute('src'); return; }
    if (!validateRevPhoto(f)) { revPhotoInput.value = ''; prev.hidden = true; return; }
    if (f.size > REV_MAX) {
      revPhotoBusy = true;
      const out = await window.bersemintCompress(f, REV_MAX);
      revPhotoBusy = false;
      // HEIC tidak bisa dikompres di browser — loloskan, server yang konversi & kompres.
      if (out.size > REV_MAX && !isHeic(f.type)) { toast('Foto maksimal 2 MB.', 'err'); revPhotoInput.value = ''; prev.hidden = true; return; }
      if (out !== f) {
        const dt = new DataTransfer();
        dt.items.add(out);
        revPhotoInput.files = dt.files; // tanpa dispatch change → tidak rekursif
        toast('Foto dikompres otomatis: ' + mbSize(f.size) + ' → ' + mbSize(out.size) + '.', 'ok');
        f = out;
      } else if (isHeic(f.type)) {
        toast('Foto HEIC akan dikonversi otomatis saat dikirim.', 'ok');
      }
    }
    if (isHeic(f.type) && f.size <= REV_MAX) toast('Foto HEIC terpilih — otomatis dikonversi ke JPG saat dikirim.', 'ok');
    prev.src = URL.createObjectURL(f); prev.hidden = false;
  });
  if (revDrop) {
    ['dragenter', 'dragover'].forEach(ev => revDrop.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); revDrop.classList.add('over'); }));
    ['dragleave', 'dragend'].forEach(ev => revDrop.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); revDrop.classList.remove('over'); }));
    revDrop.addEventListener('drop', e => {
      e.preventDefault(); e.stopPropagation();
      revDrop.classList.remove('over');
      const f = e.dataTransfer.files[0];
      if (f && setRevPhoto(f)) toast('Foto siap dikirim — jangan lupa kirim ulasannya.', 'ok');
    });
    revDrop.addEventListener('click', e => { if (e.target !== revPhotoInput) revPhotoInput.click(); });
    revDrop.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); revPhotoInput.click(); } });
  }
  // File yang dijatuhkan di luar area foto (mis. di modal) → tetap masuk ke area foto,
  // jangan sampai browser membuka file di tab baru.
  $('qv').addEventListener('dragover', e => e.preventDefault());
  $('qv').addEventListener('drop', e => {
    e.preventDefault();
    const f = e.dataTransfer.files[0];
    if (f && setRevPhoto(f)) toast('Foto siap dikirim — jangan lupa kirim ulasannya.', 'ok');
  });
  $('revSubmit').addEventListener('click', async () => {
    if (!qvId || revBusy) return;
    if (revPhotoBusy) { toast('Foto sedang diproses — tunggu sebentar ya.', 'warn'); return; }
    if (!revStar) { toast('Pilih jumlah bintang dulu ya.', 'warn'); return; }
    const nameEl = $('revName');
    if (nameEl && !nameEl.value.trim()) { toast('Isi namamu dulu ya.', 'warn'); nameEl.focus(); return; }

    revBusy = true;
    const label = $('revSubmit'); label.disabled = true; label.textContent = 'Mengirim…';
    try {
      // FormData supaya foto ikut terkirim (bukan JSON biasa).
      const fd = new FormData();
      fd.append('rating', revStar);
      fd.append('comment', $('revComment').value.trim());
      if (nameEl) fd.append('name', nameEl.value.trim());
      const photoInput = $('revPhoto');
      if (photoInput && photoInput.files[0]) fd.append('photo', photoInput.files[0]);

      const res = await fetch(REVIEW_URL + qvId + '/ulasan', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: fd,
      });
      const data = await res.json();
      if (!res.ok) {
        const first = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal mengirim ulasan.');
        throw new Error(first);
      }

      // Tampilkan langsung tanpa reload halaman.
      REVIEWS[qvId] = REVIEWS[qvId] || [];
      REVIEWS[qvId].unshift(data.review);
      const p = byId[qvId];
      p.rating = data.avg; p.reviews = data.count;
      $('qvRating').innerHTML = `<span class="stars">${starsHTML(p.rating)}</span><span>${String(p.rating).replace('.', ',')} dari ${p.reviews} ulasan</span>`;
      drawQVReviews();
      renderGrid();

      revStar = 0;
      $('qvPick').querySelectorAll('button').forEach(b => b.classList.remove('on'));
      $('revComment').value = '';
      if (nameEl) nameEl.value = '';
      const pi = $('revPhoto'); if (pi) pi.value = '';
      const pp = $('revPhotoPrev'); if (pp) { pp.hidden = true; pp.removeAttribute('src'); }
      toast(data.message, 'ok');
    } catch (err) {
      toast(err.message || 'Gagal mengirim ulasan.', 'warn');
    } finally {
      revBusy = false; label.disabled = false; label.textContent = 'Kirim ulasan';
    }
  });

  /* ---------- reveal saat scroll ---------- */
  document.querySelectorAll('.sec-title,.sec-sub,.cats,.toolbar,.promo,.steps,.reviews,.about,.faq,.contact').forEach(el => el.classList.add('reveal'));
  const io = new IntersectionObserver((es) => es.forEach(x => { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } }), { threshold: .12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  /* ---------- nav + ke atas ---------- */
  // Garis bawah menu mengikuti bagian yang sedang dilihat saat scroll.
  const spyLinks = [...document.querySelectorAll('.links a[href^="#"]')];
  const spySections = spyLinks
    .map(a => ({ link: a, el: document.getElementById(a.getAttribute('href').slice(1)) }))
    .filter(x => x.el);
  const spy = () => {
    const y = scrollY + 150;
    let current = null;
    spySections.forEach(x => { if (x.el.offsetTop <= y) current = x; });
    spySections.forEach(x => x.link.classList.toggle('active', x === current));
  };
  const onScroll = () => {
    document.querySelector('.nav').classList.toggle('scrolled', scrollY > 10);
    $('toTop').classList.toggle('show', scrollY > 600);
    spy();
  };
  addEventListener('scroll', onScroll, { passive: true }); onScroll();
  addEventListener('resize', spy);
  $('toTop').addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- hitung mundur promo (s/d Minggu 23:59) ---------- */
  function promoEnd() {
    const n = new Date(), d = new Date(n);
    d.setDate(n.getDate() + ((7 - n.getDay()) % 7)); d.setHours(23, 59, 59, 999);
    if (d <= n) d.setDate(d.getDate() + 7);
    return d;
  }
  const target = promoEnd();
  setInterval(() => {
    let s = Math.max(0, Math.floor((target - Date.now()) / 1000));
    $('cdD').textContent = Math.floor(s / 86400); $('cdH').textContent = String(Math.floor(s % 86400 / 3600)).padStart(2, '0');
    $('cdM').textContent = String(Math.floor(s % 3600 / 60)).padStart(2, '0'); $('cdS').textContent = String(s % 60).padStart(2, '0');
  }, 1000);

  /* ---------- kelopak berjatuhan di hero ---------- */
  (() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const cv = $('petals'), ctx = cv.getContext('2d');
    const P = Array.from({ length: 26 }, () => ({
      x: Math.random(), y: Math.random(), r: 3 + Math.random() * 6,
      vy: .0006 + Math.random() * .0012, ph: Math.random() * 6.28,
      c: ['244,169,188', '250,205,215', '232,145,160'][Math.floor(Math.random() * 3)],
    }));
    function size() {
      const r = cv.parentElement.getBoundingClientRect(), dpr = Math.min(devicePixelRatio || 1, 2);
      cv.width = r.width * dpr; cv.height = r.height * dpr;
    }
    size(); addEventListener('resize', size);
    (function tick(t) {
      requestAnimationFrame(tick);
      if (document.hidden) return;
      const dpr = Math.min(devicePixelRatio || 1, 2);
      ctx.clearRect(0, 0, cv.width, cv.height);
      P.forEach(p => {
        p.y += p.vy; if (p.y > 1.02) { p.y = -0.02; p.x = Math.random(); }
        const x = (p.x + Math.sin(t / 1600 + p.ph) * .02) * cv.width, y = p.y * cv.height;
        ctx.beginPath(); ctx.fillStyle = `rgba(${p.c},.75)`;
        ctx.ellipse(x, y, p.r * dpr, p.r * .7 * dpr, Math.sin(t / 900 + p.ph), 0, 6.29);
        ctx.fill();
      });
    })(0);
  })();

  /* salam mengikuti jam perangkat pengunjung */
  const h = new Date().getHours();
  const salam = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam';
  $('greet').textContent = `${salam}, dibuat fresh dari bumi, dirancang khusus untukmu.`;

  renderCats(); refresh();
})();
</script>
</body>
</html>
