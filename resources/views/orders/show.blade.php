<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Status Pesanan {{ $order->order_id }} — Bersemint</title>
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
    h1 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.6rem; margin-bottom: 6px; }
    .sub { color: var(--muted); font-size: .9rem; margin-bottom: 18px; }
    .card { background: #fff; border: 1px solid var(--edge); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; box-shadow: 0 8px 24px rgba(193,78,92,.05); }
    .card h2 { font-family: Fraunces, Georgia, serif; color: var(--rose); font-size: 1.2rem; margin-bottom: 12px; }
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
    .btn { display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 22px; border-radius: 999px; border: 0; cursor: pointer; font: 600 .9rem "DM Sans", sans-serif; text-decoration: none; }
    .btn.solid { background: var(--rose); color: #fff; }
    .btn.solid:hover { background: var(--rose-d); }
    .btn.line { border: 1px solid var(--rose); color: var(--rose); background: #fff; }
    .flash { background:#e8f4e0; border:1px solid #cbe3b8; color:#3f6b1f; padding:10px 16px; border-radius:12px; margin-bottom:14px; font-size:.9rem; }
    .flash.err { background:#fde8e8; border-color:#f3c1bc; color:#a33; }

    /* ---------- Form ulasan pesanan ---------- */
    .rev-box { border:1px solid var(--edge); border-radius:14px; padding:14px 16px; margin-bottom:12px; background:#fffdfb; }
    .rev-box > b { display:block; color:var(--rose); font-family:Fraunces, Georgia, serif; font-size:1.02rem; margin-bottom:8px; }
    .rev-box form { display:grid; gap:9px; }
    .rev-stars { display:flex; gap:4px; }
    .rev-star { cursor:pointer; }
    .rev-star input { position:absolute; opacity:0; pointer-events:none; }
    .rev-star span { font-size:1.6rem; line-height:1; color:#ecdfd9; transition:transform .15s, color .15s; }
    .rev-star.on span, .rev-star:hover span { color:#f0b429; }
    .rev-star:hover span { transform:scale(1.1); }
    .rev-box textarea { width:100%; min-height:64px; padding:10px 12px; border-radius:10px; border:1px solid var(--edge); font:inherit; font-size:.9rem; color:var(--ink); outline:none; resize:vertical; }
    .rev-box textarea:focus { border-color:var(--rose); }
    .rev-file {
      display:flex; align-items:center; gap:10px; flex-wrap:wrap; font-size:.8rem; color:var(--muted);
      border:1.5px dashed var(--edge); border-radius:12px; padding:10px 12px; cursor:pointer;
      transition:border-color .2s, background .2s;
    }
    .rev-file:hover { border-color:var(--rose); }
    .rev-file.over { border-color:var(--rose); background:var(--blush); }
    .rev-file input[type=file] { font-size:.8rem; max-width:100%; }
    .rev-prev { width:56px; height:56px; object-fit:cover; border-radius:10px; border:1px solid var(--edge); }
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
    @if (session('ok'))
      <div class="flash">{{ session('ok') }}</div>
    @endif
    @if (session('err'))
      <div class="flash err">{{ session('err') }}</div>
    @endif
    @if ($errors->any())
      <div class="flash err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <h1>Status Pesanan</h1>
    <p class="sub">Simpan halaman ini — kamu bisa membukanya kapan saja memakai Order ID untuk melihat progres pesanan. Status diperbarui otomatis tanpa perlu muat ulang.</p>

    @include('orders._card', ['order' => $order, 'full' => true])

    {{-- ===== Ulasan: aktif setelah pesanan selesai & diterima ===== --}}
    @if ($order->transaction_status === 'done')
      <div class="card" id="ulasan-pesanan">
        <h2>Beri Ulasan</h2>
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:12px">Pesanan sudah selesai — ceritakan pengalamanmu. Bintang & foto kamu sangat membantu pembeli lain.</p>

        @php
          $seenProducts = [];
          $reviewable = [];
          foreach ((array) $order->items as $it) {
            $pid = (int) ($it['id'] ?? 0);
            if ($pid && ! isset($seenProducts[$pid])) {
              $seenProducts[$pid] = true;
              $p = \App\Models\Product::find($pid);
              if ($p) { $reviewable[] = $p; }
            }
          }
        @endphp

        @forelse ($reviewable as $p)
          <div class="rev-box">
            <b>{{ $p->name }}</b>
            <form method="POST" action="{{ route('orders.review', $order->order_id) }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="product_id" value="{{ $p->id }}">
              <div class="rev-stars" role="radiogroup" aria-label="Beri rating untuk {{ $p->name }}">
                @for ($i = 1; $i <= 5; $i++)
                  <label class="rev-star" title="{{ $i }} bintang">
                    <input type="radio" name="rating" value="{{ $i }}" {{ $i === 1 ? 'required' : '' }}>
                    <span>★</span>
                  </label>
                @endfor
              </div>
              <textarea name="comment" maxlength="500" placeholder="Ceritakan pengalamanmu dengan {{ $p->name }} (opsional)…"></textarea>
              <div class="rev-file rev-drop" role="button" tabindex="0" aria-label="Tambah foto ulasan">
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/heic,image/heif" class="rev-input">
                <img class="rev-prev" alt="" hidden>
                <span>Seret foto ke sini atau klik untuk pilih · JPG/PNG/WEBP/HEIC · foto besar otomatis dikompres (maks 2 MB)</span>
              </div>
              <div><button class="btn solid" type="submit" style="height:40px;padding:0 20px;font-size:.82rem">Kirim Ulasan</button></div>
            </form>
          </div>
        @empty
          <p style="color:var(--muted);font-size:.9rem">Produk pada pesanan ini sudah tidak tersedia untuk diulas. Terima kasih sudah belanja di Bersemint!</p>
        @endforelse
      </div>
    @endif

    <div class="card">
      <h2>Butuh bantuan?</h2>
      <p style="color:var(--muted);font-size:.9rem">Hubungi kami lewat WhatsApp, sebutkan Order ID <b style="color:var(--ink)">{{ $order->order_id }}</b>, kami bantu cek dan ubah pesanan jika memungkinkan.</p>
      <div class="actions">
        <a class="btn solid" href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Bersemint, saya ingin menanyakan pesanan ' . $order->order_id) }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        @auth
          <a class="btn line" href="{{ route('profile.index') }}">Profil &amp; Riwayat Saya</a>
        @else
          <a class="btn line" href="{{ route('customer.login') }}">Masuk untuk lihat semua pesanan</a>
        @endauth
      </div>
    </div>
  </div>

  @include('partials.compress-photo')
  <script>
    // Pilih bintang (klik = isi radio sampai bintang tsb)
    document.querySelectorAll('.rev-stars').forEach(g => {
      g.addEventListener('click', (e) => {
        const lab = e.target.closest('.rev-star'); if (!lab) return;
        const stars = [...g.querySelectorAll('.rev-star')];
        const idx = stars.indexOf(lab);
        stars.forEach((s, i) => {
          s.classList.toggle('on', i <= idx);
          const input = s.querySelector('input');
          input.checked = (i === idx);
        });
      });
    });
    // Foto ulasan: pratinjau saat pilih file + seret & jatuhkan (drag-and-drop)
    document.querySelectorAll('.rev-file').forEach(zone => {
      const inp = zone.querySelector('.rev-input');
      const img = zone.querySelector('.rev-prev');
      const MAX = 1900 * 1024; // di bawah limit upload PHP 2 MB
      const isHeic = t => /^image\/(heic|heif)$/.test(t);
      // HEIC tidak bisa didekode Chrome — pratinjau disembunyikan (file tetap terkirim).
      img.addEventListener('error', () => { img.hidden = true; });
      const setFile = (f) => {
        if (!f) return false;
        if (!/^image\/(jpeg|png|webp|heic|heif)$/.test(f.type)) { alert('Foto harus JPG, PNG, WEBP, atau HEIC.'); return false; }
        const dt = new DataTransfer();
        dt.items.add(f);
        inp.files = dt.files;
        inp.dispatchEvent(new Event('change'));
        return true;
      };
      // Pratinjau saat file dipilih lewat tombol browse / seret & jatuhkan.
      // Foto > 2 MB (foto HP) dikompres dulu supaya lolos limit upload server.
      inp.addEventListener('change', async () => {
        let f = inp.files[0];
        if (!f) { img.hidden = true; img.removeAttribute('src'); return; }
        if (!/^image\/(jpeg|png|webp|heic|heif)$/.test(f.type)) { alert('Foto harus JPG, PNG, WEBP, atau HEIC.'); inp.value = ''; img.hidden = true; return; }
        if (f.size > MAX) {
          const out = await window.bersemintCompress(f, MAX);
          // HEIC tidak bisa dikompres di browser — loloskan, server yang konversi & kompres.
          if (out.size > MAX && !isHeic(f.type)) { alert('Foto maksimal 2 MB.'); inp.value = ''; img.hidden = true; return; }
          if (out !== f) {
            const dt = new DataTransfer();
            dt.items.add(out);
            inp.files = dt.files; // tanpa dispatch change → tidak rekursif
            f = out;
          }
        }
        img.src = URL.createObjectURL(f); img.hidden = false;
      });
      // Seret foto ke area ini lalu lepaskan
      ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.add('over'); }));
      ['dragleave', 'dragend'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.remove('over'); }));
      zone.addEventListener('drop', e => {
        e.preventDefault(); e.stopPropagation();
        zone.classList.remove('over');
        setFile(e.dataTransfer.files[0]);
      });
      zone.addEventListener('click', e => { if (e.target !== inp) inp.click(); });
      zone.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); inp.click(); } });
    });
    // File yang dijatuhkan di luar area foto → cegah browser membuka file di tab baru
    ['dragover', 'drop'].forEach(ev => document.addEventListener(ev, e => e.preventDefault()));
  </script>
</body>
</html>
