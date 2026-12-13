@extends('admin.layout')

@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
  <h1>{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
  <p class="sub">Harga 0 = harga custom (tombol beli jadi “Tanya via Chat”).</p>

  <form class="f" method="POST" enctype="multipart/form-data"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <label>Nama
      <input type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="120">
    </label>
    <label>Kategori
      <input type="text" name="category" value="{{ old('category', $product->category) }}" maxlength="60" placeholder="mis. Mawar, Pernikahan">
    </label>
    <label>Harga (Rp)
      <input type="number" name="price" value="{{ old('price', $product->price ?? 0) }}" required min="0" step="1000">
    </label>
    <label>Stok
      <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0">
    </label>
    <label>Ambang stok menipis
      <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" min="0">
    </label>
    <label>Foto produk
      <div class="up-zone" id="upZone">
        <input type="file" name="image" id="imgInput" accept="image/jpeg,image/png,image/webp,image/heic,image/heif" aria-label="Foto produk">
        <img class="up-prev" id="imgPrev" alt="Pratinjau foto terpilih" hidden>
        <span class="up-hint" id="upHint"><b>Seret foto ke sini atau klik untuk pilih</b><small>JPG / PNG / WEBP / HEIC · maks 2 MB · foto besar dikompres otomatis</small></span>
        <button type="button" class="up-del" id="upDel" hidden aria-label="Hapus foto terpilih">✕</button>
      </div>
      @if ($product->image)<small style="color:var(--muted)">Saat ini: {{ $product->image }} (kosongkan untuk tidak mengganti)</small>@endif
      <small id="imgNote" style="color:var(--muted)">Belum ada foto dipilih.</small>
    </label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Tampilkan di katalog</label>

    <div style="display:flex;gap:10px">
      <button class="btn" type="submit">Simpan</button>
      <a class="btn ghost" href="{{ route('admin.products') }}">Batal</a>
    </div>
  </form>
@endsection

@section('scripts')
  @include('partials.compress-photo')
  <style>
    /* Area upload modern untuk foto produk — terhubung ke input[type=file] asli. */
    .up-zone { position: relative; display: flex; align-items: center; justify-content: center; text-align: center; min-height: 116px; padding: 14px; border: 1.5px dashed #e0c4ca; border-radius: 14px; background: var(--blush); overflow: hidden; transition: border-color .15s, background .15s; cursor: pointer; }
    .up-zone:hover, .up-zone.over { border-color: var(--rose); background: #fbe9ec; }
    .up-zone input[type=file] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .up-prev { position: relative; max-width: 100%; max-height: 160px; border-radius: 10px; box-shadow: 0 4px 14px rgba(109,64,70,.25); z-index: 1; }
    .up-hint { display: grid; gap: 4px; color: var(--muted); font-size: .8rem; line-height: 1.5; z-index: 1; pointer-events: none; }
    .up-hint b { color: var(--ink); font-size: .92rem; font-weight: 600; }
    .up-hint b::before { content: "\1F4F7\00A0"; }
    .up-del { position: absolute; top: 8px; right: 8px; z-index: 4; width: 28px; height: 28px; border: 0; border-radius: 50%; background: var(--rose-d); color: #fff; font-size: .85rem; line-height: 1; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,.2); }
    .up-del:hover { background: #8e3140; }
  </style>
  <script>
    // Foto besar (foto HP biasanya 3–5 MB) dikompres dulu di browser supaya
    // lolos limit upload PHP — inilah sebabnya unggahan pernah gagal.
    // HEIC (foto iPhone) tidak bisa didekode browser: dibiarkan apa adanya,
    // server (App\Support\PhotoUpload) yang mengonversinya ke JPG.
    (function () {
      const input = document.getElementById('imgInput');
      const note = document.getElementById('imgNote');
      const zone = document.getElementById('upZone');
      const prev = document.getElementById('imgPrev');
      const del = document.getElementById('upDel');
      const hint = document.getElementById('upHint');
      const form = input && input.closest('form');
      const save = form && form.querySelector('button[type="submit"]');
      if (!input || !form || !zone) return;

      let busy = false;
      const mb = n => (n / 1048576).toFixed(1).replace('.', ',') + ' MB';
      const MAX = 1900 * 1024;
      const isHeic = t => /^image\/(heic|heif)$/.test(t);
      const OK_TYPE = /^image\/(jpeg|png|webp|heic|heif)$/;

      // Pratinjau file terpilih (diambil dari input asli, bukan salinan).
      const showPreview = (f) => {
        if (!f) {
          prev.hidden = true; prev.removeAttribute('src');
          del.hidden = true; hint.hidden = false;
          return;
        }
        prev.onerror = () => { prev.hidden = true; hint.hidden = false; }; // HEIC tak terbaca Chrome
        prev.src = URL.createObjectURL(f);
        prev.hidden = false;
        del.hidden = false;
        hint.hidden = true;
      };
      const resetNote = () => { note.style.color = 'var(--muted)'; note.textContent = 'Belum ada foto dipilih.'; };

      input.addEventListener('change', async () => {
        const f = input.files[0];
        if (!f) { showPreview(null); resetNote(); return; }
        if (!OK_TYPE.test(f.type)) {
          note.textContent = 'File harus gambar JPG, PNG, WEBP, atau HEIC.';
          note.style.color = '#c0392b';
          input.value = '';
          showPreview(null);
          return;
        }
        note.style.color = 'var(--muted)';
        if (f.size <= MAX) {
          note.textContent = isHeic(f.type)
            ? 'Foto HEIC siap — otomatis dikonversi ke JPG di server (' + mb(f.size) + ').'
            : 'Siap diunggah (' + mb(f.size) + ').';
          showPreview(input.files[0]);
          return;
        }

        busy = true; if (save) save.disabled = true;
        note.textContent = 'Mengompres foto ' + mb(f.size) + '…';
        const out = await window.bersemintCompress(f, MAX);
        busy = false; if (save) save.disabled = false;

        if (out !== f) {
          const dt = new DataTransfer();
          dt.items.add(out);
          input.files = dt.files;           // tanpa dispatch change → tidak rekursif
          note.textContent = 'Dikompres otomatis: ' + mb(f.size) + ' → ' + mb(out.size) + '.';
        } else if (isHeic(f.type)) {
          note.textContent = 'Foto HEIC (' + mb(f.size) + ') akan dikonversi otomatis di server.';
        } else {
          note.textContent = 'Foto gagal dikompres — coba foto di bawah 2 MB.';
          note.style.color = '#c0392b';
        }
        showPreview(input.files[0]);
      });

      // Tombol hapus foto terpilih (di dalam label — cegah label membuka dialog pilih file).
      del.addEventListener('click', e => {
        e.preventDefault(); e.stopPropagation();
        input.value = '';
        showPreview(null);
        resetNote();
      });

      // Seret & jatuhkan ke area upload.
      ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.add('over'); }));
      ['dragleave', 'dragend'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); zone.classList.remove('over'); }));
      zone.addEventListener('drop', e => {
        e.preventDefault(); e.stopPropagation();
        zone.classList.remove('over');
        const f = e.dataTransfer.files[0];
        if (!f) return;
        const dt = new DataTransfer();
        dt.items.add(f);
        input.files = dt.files;             // isi input asli → satu sumber kebenaran
        input.dispatchEvent(new Event('change'));
      });

      // File yang dijatuhkan di luar area upload → jangan biarkan browser
      // membuka file tersebut di tab baru.
      ['dragover', 'drop'].forEach(ev => document.addEventListener(ev, e => e.preventDefault()));

      form.addEventListener('submit', e => { if (busy) e.preventDefault(); });
    })();
  </script>
@endsection
