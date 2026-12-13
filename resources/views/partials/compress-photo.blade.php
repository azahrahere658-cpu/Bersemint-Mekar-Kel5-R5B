{{--
  Kompres foto besar di BROWSER sebelum diunggah.
  Limit upload PHP (2 MB) menolak foto HP yang biasanya 3–5 MB dengan pesan
  "The image failed to upload." — foto dikecilkan dulu (sisi maks 1920 px,
  JPEG menyesuaikan kualitas) supaya lolos, tanpa merusak tampilan.
  Catatan HEIC (foto iPhone): browser tidak bisa mendecode HEIC, jadi fungsi
  ini mengembalikan file apa adanya — server (App\Support\PhotoUpload) yang
  mengonversinya ke JPG sebelum validasi.
  Dipakai oleh: form produk admin, ulasan cepat (quick view), ulasan halaman pesanan.
--}}
<script>
  window.bersemintCompress = function (file, maxBytes) {
    maxBytes = maxBytes || 1900 * 1024;
    return new Promise((resolve) => {
      if (!file || !/^image\//.test(file.type) || file.size <= maxBytes) return resolve(file);
      const url = URL.createObjectURL(file);
      const img = new Image();
      img.onerror = () => { URL.revokeObjectURL(url); resolve(file); };
      img.onload = () => {
        URL.revokeObjectURL(url);
        (async () => {
          let side = Math.min(1, 1920 / Math.max(img.naturalWidth || 0, img.naturalHeight || 0));
          if (!isFinite(side) || side <= 0) side = 1;
          for (let round = 0; round < 4; round++) {
            const w = Math.max(1, Math.round(img.naturalWidth * side));
            const h = Math.max(1, Math.round(img.naturalHeight * side));
            const c = document.createElement('canvas');
            c.width = w; c.height = h;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#fff';           // PNG transparan → latar putih
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);
            for (const q of [0.86, 0.76, 0.66, 0.56, 0.46]) {
              const blob = await new Promise(r => c.toBlob(r, 'image/jpeg', q));
              if (blob && blob.size <= maxBytes) {
                const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                return new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() });
              }
            }
            side *= 0.75;
          }
          return file; // tetap gagal → biarkan; validasi server yang menolak
        })().then(resolve);
      };
      img.src = url;
    });
  };
</script>
