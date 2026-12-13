{{--
  Kartu detail status pesanan — dipakai halaman /pesanan/{id} dan hasil pencarian /cek-pesanan.
  Variabel: $order (App\Models\Order), $full (bool, tampilkan info lengkap)
--}}
@php
  $timeline = $order->timeline();
  $activeIdx = collect($timeline)->search(fn ($t) => ! $t['done']);
  if ($activeIdx === false) { $activeIdx = count($timeline) - 1; }
@endphp

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
    <div>
      <h2 style="margin-bottom:2px">{{ $order->order_id }}</h2>
      <small style="color:var(--muted);font-size:.82rem">Dibuat {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB · <span id="stLive">status diperiksa otomatis tiap 5 detik</span></small>
    </div>
    <span class="badge {{ $order->transaction_status }}" id="stBadge">{{ $order->label() }}</span>
  </div>

  <div class="flash" id="stFlash" style="display:none;margin-bottom:12px;background:#e8f4e0;border:1px solid #cbe3b8;color:#3f6b1f;padding:10px 16px;border-radius:12px;font-size:.9rem"></div>

  <div class="hint" id="stHint">
    <b>Langkah selanjutnya:</b><br>
    <span id="stHintText">{{ $order->nextStepText() }}</span>
  </div>

  {{-- Alur pesanan --}}
  <h2 style="font-size:1.05rem">Alur Pesanan</h2>
  <div class="steps" id="stSteps">
    @foreach ($timeline as $i => $t)
      <div class="step {{ $t['done'] ? 'done' : '' }} {{ $i === $activeIdx && ! $t['done'] ? 'now' : '' }}">
        <span class="dot"></span>
        <div>
          <b>{{ $t['t'] }}</b>
          @if (! empty($t['note']))<small>{{ $t['note'] }}</small>@endif
          @if ($i === $activeIdx && ! $t['done'])<small style="color:var(--rose);font-weight:600">← posisi pesanan sekarang</small>@endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="actions">
    @if ($order->transaction_status === 'pending' && ! $order->isCash() && $order->snap_token)
      <button class="btn solid" type="button" id="btnPayNow">Bayar Sekarang</button>
    @endif
    <a class="btn line" href="{{ route('orders.track') }}">Cek pesanan lain</a>
    <a class="btn line" href="{{ route('home') }}">Belanja lagi</a>
    <a class="btn line" href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Bersemint, saya ingin menanyakan pesanan ' . $order->order_id) }}" target="_blank" rel="noopener">Tanya via WhatsApp</a>
  </div>
</div>

@if ($full ?? false)
  <div class="card">
    <h2>Rincian Pesanan</h2>
    <div class="kv">
      <b>Penerima</b><span>{{ $order->customer_name }}</span>
      <b>WhatsApp</b><span>{{ $order->customer_phone }}</span>
      <b>Email</b><span>{{ $order->customer_email }}</span>
      <b>Metode bayar</b><span>{{ $order->paymentMethodLabel() }}</span>
      @if ($order->paid_at)
        <b>Dibayar</b><span>{{ $order->paid_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
      @endif
      <b>Promo</b><span>{{ $order->promo_code ?: '—' }}{{ $order->discount ? ' (-Rp ' . number_format($order->discount, 0, ',', '.') . ')' : '' }}</span>
      <b>Total</b><span style="color:var(--rose);font-weight:700">Rp {{ number_format($order->gross_amount, 0, ',', '.') }}</span>
      @if ($order->shipping_status)
        <b>Status kirim</b><span>{{ $order->shipping_status }}{{ $order->tracking_number ? ' · Resi ' . $order->tracking_number : '' }}</span>
      @endif
    </div>

    <h2 style="margin-top:16px;font-size:1.05rem">Item</h2>
    <ul class="items">
      @foreach ((array) $order->items as $it)
        <li>{{ $it['name'] ?? 'Item' }} × {{ $it['qty'] ?? 0 }} — Rp {{ number_format(($it['price'] ?? 0) * ($it['qty'] ?? 0), 0, ',', '.') }}</li>
      @endforeach
    </ul>
  </div>

  {{-- Bayar online tertunda → tampilkan Snap lagi --}}
  @if ($order->transaction_status === 'pending' && ! $order->isCash() && $order->snap_token)
    <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
      document.getElementById('btnPayNow')?.addEventListener('click', function () {
        if (typeof window.snap === 'undefined') { alert('Pustaka pembayaran belum termuat. Coba muat ulang halaman.'); return; }
        window.snap.pay({{ json_encode($order->snap_token) }}, {
          onSuccess: () => location.reload(),
          onPending: () => location.reload(),
          onError: () => alert('Pembayaran gagal. Coba metode lain.'),
          onClose: () => {},
        });
      });
    </script>
  @endif
@endif

{{-- ===== Real-time: poll status terbaru supaya perubahan admin langsung terlihat ===== --}}
<script>
(() => {
  const url = @json(route('orders.status', $order->order_id));
  const badge = document.getElementById('stBadge');
  const hintText = document.getElementById('stHintText');
  const steps = document.getElementById('stSteps');
  const flash = document.getElementById('stFlash');
  if (!badge || !steps) return;

  let last = @json($order->transaction_status);
  const esc = (s) => String(s).replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));

  const renderSteps = (timeline) => {
    let active = timeline.findIndex(t => !t.done);
    if (active < 0) active = timeline.length - 1;
    steps.innerHTML = timeline.map((t, i) => `
      <div class="step ${t.done ? 'done' : ''} ${i === active && !t.done ? 'now' : ''}">
        <span class="dot"></span>
        <div>
          <b>${esc(t.t)}</b>
          ${t.note ? `<small>${esc(t.note)}</small>` : ''}
          ${i === active && !t.done ? '<small style="color:var(--rose);font-weight:600">← posisi pesanan sekarang</small>' : ''}
        </div>
      </div>`).join('');
  };

  const showFlash = (msg) => {
    if (!flash) return;
    flash.textContent = msg;
    flash.style.display = 'block';
    clearTimeout(flash._t);
    flash._t = setTimeout(() => { flash.style.display = 'none'; }, 9000);
  };

  async function poll() {
    if (document.hidden) return;               // tab di belakang → jangan boros request
    try {
      const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
      if (!res.ok) return;
      const d = await res.json();
      if (!d.found || d.status === last) return;

      last = d.status;
      badge.className = 'badge ' + d.status;
      badge.textContent = d.label;
      if (hintText) hintText.textContent = d.next_step;
      renderSteps(d.timeline || []);

      if (d.status === 'done') {
        showFlash('Pesanan selesai! 🎉 Muat ulang halaman untuk memberi ulasan…');
        setTimeout(() => location.reload(), 2200);
      } else {
        showFlash('Status diperbarui → ' + d.label + (d.paid_at ? ' · dibayar ' + d.paid_at : ''));
      }
    } catch (e) { /* jaringan putus → coba lagi di siklus berikutnya */ }
  }

  setInterval(poll, 5000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
})();
</script>
