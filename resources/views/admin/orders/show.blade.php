@extends('admin.layout')

@section('title', 'Detail ' . $order->order_id)
@section('content')
  @php
    $flow     = $order->nextStatuses();
    $timeline = $order->timeline();
    $active   = collect($timeline)->search(fn ($t) => ! $t['done']);
    if ($active === false) { $active = count($timeline) - 1; }
  @endphp

  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
    <div>
      <h1>{{ $order->order_id }}</h1>
      <p class="sub"><span class="st {{ $order->transaction_status }}">{{ $order->label() }}</span>
        • {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
        @if ($order->isCash())<span class="st pending" style="margin-left:6px">TUNAI</span>@endif
      </p>
    </div>
    <div class="row-actions">
      <a class="btn ghost sm" href="{{ route('orders.show', $order->order_id) }}" target="_blank" rel="noopener">Lihat sisi pelanggan</a>
      <a class="btn ghost sm" href="{{ route('admin.orders') }}">← Daftar pesanan</a>
    </div>
  </div>

  {{-- ===== ALUR & AKSI: ini yang selanjutnya harus dikerjakan admin ===== --}}
  <div class="panel">
    <div class="ph"><h2>Alur Pesanan</h2><span class="sp"></span>
      <small style="color:var(--muted)">Status sekarang: <b style="color:var(--ink)">{{ $order->label() }}</b></small>
    </div>
    <div style="padding:16px 20px;display:grid;gap:14px">

      @if ($order->transaction_status === 'done')
        {{-- Status final: cukup satu baris ringkas, tanpa kotak langkah & tanpa baris aksi --}}
        <div style="font-size:.9rem;color:var(--muted)">Pesanan selesai — tidak ada aksi lagi.</div>
      @else
      {{-- Penunjuk langkah berikutnya --}}
      <div style="background:var(--blush);border:1px dashed var(--rose);border-radius:12px;padding:12px 14px;font-size:.9rem">
        <b style="color:var(--rose)">Langkah berikutnya:</b>
        @if ($order->isCash() && $order->transaction_status === 'pending')
          Menunggu pembayaran tunai dari pelanggan. Setelah uang diterima, klik <b>Terima Pembayaran Tunai</b> di bawah, lalu lanjutkan ke tahap berikutnya.
        @elseif ($order->transaction_status === 'pending')
          Menunggu pembayaran online masuk (notifikasi Midtrans) atau konfirmasi admin. Jika sudah bayar tunai, gunakan tombol konfirmasi di bawah.
        @elseif ($order->transaction_status === 'settlement')
          Pembayaran lunas — segera proses: klik <b>Mulai Dirangkai</b> untuk masuk tahap florist.
        @elseif ($order->transaction_status === 'processing')
          Buket sedang dirangkai. Setelah siap, klik <b>Kirim</b> dan isi data pengiriman (bisa lewat menu Pengiriman).
        @elseif ($order->transaction_status === 'shipped')
          Pesanan dalam perjalananan. Setelah diterima pelanggan, klik <b>Selesaikan</b>.
        @else
          Pilih status tujuan di bawah untuk melanjutkan pesanan ini.
        @endif
      </div>

      {{-- Aksi cepat --}}
      <div class="row-actions" style="flex-wrap:wrap;gap:10px">
        @if ($order->isCash() && $order->transaction_status === 'pending')
          <form method="POST" action="{{ route('admin.orders.confirm-cash', $order) }}" class="inline">
            @csrf
            <button class="btn sm" type="submit" onclick="return confirm('Konfirmasi pembayaran tunai Rp {{ number_format($order->gross_amount, 0, ',', '.') }} diterima?')">Terima Pembayaran Tunai</button>
          </form>
        @endif

        @if ($flow)
          @foreach ($flow as $next)
            @php
              $isPrimary = in_array($next, ['settlement', 'processing', 'shipped', 'done'], true)
                && ($next !== 'settlement' || $order->isCash());
              $label = match ($next) {
                'settlement' => $order->isCash() ? 'Terima Pembayaran Tunai' : 'Tandai Lunas',
                'processing' => 'Mulai Dirangkai',
                'shipped'    => 'Kirim',
                'done'       => 'Selesaikan',
                'cancel'     => 'Batalkan',
                'expire'     => 'Tandai Kedaluwarsa',
                'failure'    => 'Tandai Gagal',
                'deny'       => 'Tolak',
                'pending'    => 'Buka Kembali (pending)',
                default      => $next,
              };
            @endphp
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="inline">
              @csrf @method('PUT')
              <input type="hidden" name="transaction_status" value="{{ $next }}">
              <button class="btn sm {{ $isPrimary ? '' : ($next === 'cancel' || $next === 'deny' || $next === 'expire' || $next === 'failure' ? 'danger' : 'ghost') }}"
                      type="submit"
                      @if (! in_array($next, ['cancel', 'deny', 'expire', 'failure', 'pending']))
                        onclick="return confirm('Ubah status ke "{{ \App\Models\Order::STATUS_LABELS[$next] ?? $next }}"?')"
                      @endif>
                {{ $label }}
              </button>
            </form>
          @endforeach
        @else
          <span style="color:var(--muted);font-size:.88rem">Status final — pesanan tidak bisa diubah lagi.</span>
        @endif
      </div>

      {{-- Pilih status manual (tetap dibatasi alur yang benar) --}}
      @if ($flow)
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          @csrf @method('PUT')
          <label style="font-size:.85rem;color:var(--muted)">Atau pilih status:</label>
          <select name="transaction_status" class="search" style="min-width:200px;height:36px">
            @foreach ($flow as $next)
              <option value="{{ $next }}">{{ \App\Models\Order::STATUS_LABELS[$next] ?? $next }}</option>
            @endforeach
          </select>
          <button class="btn sm ghost" type="submit">Simpan Status</button>
        </form>
      @endif
      @endif {{-- /status final --}}
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:14px;align-items:start">
    <div>
      {{-- ===== Progres ===== --}}
      <div class="panel">
        <div class="ph"><h2>Progres</h2></div>
        <div style="padding:16px 20px;display:grid;gap:8px">
          @foreach ($timeline as $i => $t)
            <div style="display:flex;gap:10px;align-items:center;padding:8px 10px;border-radius:10px;{{ $t['done'] ? 'background:#fffdfb;border:1px solid var(--edge);' : 'opacity:.55;' }}{{ $i === $active && ! $t['done'] ? 'background:var(--blush);border:1px solid var(--rose);opacity:1;' : '' }}">
              <span style="width:12px;height:12px;border-radius:50%;flex:none;background:{{ $t['done'] ? 'var(--rose)' : 'var(--edge)' }}"></span>
              <div style="font-size:.9rem">
                <b>{{ $t['t'] }}</b>
                @if (! empty($t['note']))<small style="display:block;color:var(--muted)">{{ $t['note'] }}</small>@endif
              </div>
              @if ($i === $active && ! $t['done'])<span style="margin-left:auto;font-size:.78rem;color:var(--rose);font-weight:600">sekarang</span>@endif
            </div>
          @endforeach
        </div>
      </div>

      {{-- ===== Item ===== --}}
      <div class="panel">
        <div class="ph"><h2>Item</h2><span class="sp"></span><small style="color:var(--muted)">Qty total: {{ collect((array) $order->items)->sum('qty') }}</small></div>
        <div style="overflow-x:auto">
        <table>
          <thead><tr><th>Produk</th><th style="text-align:right">Harga</th><th style="text-align:right">Qty</th><th style="text-align:right">Subtotal</th></tr></thead>
          <tbody>
          @foreach ((array) $order->items as $it)
            <tr>
              <td>{{ $it['name'] ?? 'Item' }}</td>
              <td style="text-align:right">Rp {{ number_format($it['price'] ?? 0, 0, ',', '.') }}</td>
              <td style="text-align:right">{{ $it['qty'] ?? 0 }}</td>
              <td style="text-align:right">Rp {{ number_format(($it['price'] ?? 0) * ($it['qty'] ?? 0), 0, ',', '.') }}</td>
            </tr>
          @endforeach
          @if ($order->discount)
            <tr><td colspan="3" style="text-align:right;color:var(--muted)">Diskon promo {{ $order->promo_code }}</td><td style="text-align:right">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td></tr>
          @endif
          <tr><td colspan="3" style="text-align:right"><b>Total</b></td><td style="text-align:right"><b>Rp {{ number_format($order->gross_amount, 0, ',', '.') }}</b></td></tr>
          </tbody>
        </table>
        </div>
      </div>
    </div>

    <div>
      {{-- ===== Pelanggan ===== --}}
      <div class="panel">
        <div class="ph"><h2>Pelanggan</h2></div>
        <dl class="kv">
          <dt>Nama</dt><dd>{{ $order->customer_name }}</dd>
          <dt>Email</dt><dd>{{ $order->customer_email }}</dd>
          <dt>WhatsApp</dt>
          <dd>
            {{ $order->customer_phone }}
            <a class="btn ghost sm" style="margin-left:8px" target="_blank" rel="noopener"
               href="https://wa.me/{{ preg_replace('/\D/', '', $order->customer_phone) }}?text={{ urlencode('Halo ' . $order->customer_name . ', pesanan ' . $order->order_id . ' sedang kami proses. Terima kasih!') }}">Chat WA</a>
          </dd>
          <dt>Akun</dt><dd>{{ $order->user_id ? \App\Models\User::find($order->user_id)?->name ?? 'Terdaftar' : 'Tamu (checkout tanpa login)' }}</dd>
        </dl>
      </div>

      {{-- ===== Pembayaran ===== --}}
      <div class="panel">
        <div class="ph"><h2>Pembayaran</h2></div>
        <dl class="kv">
          <dt>Status</dt><dd><span class="st {{ $order->transaction_status }}">{{ $order->label() }}</span></dd>
          <dt>Metode</dt><dd>{{ $order->paymentMethodLabel() }}</dd>
          <dt>ID Transaksi</dt><dd>{{ $order->transaction_id ?? '—' }}</dd>
          <dt>Dibayar</dt><dd>{{ $order->paid_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? 'Belum dibayar' }}</dd>
          <dt>Total</dt><dd><b>Rp {{ number_format($order->gross_amount, 0, ',', '.') }}</b></dd>
        </dl>
        @if ($order->isCash() && $order->transaction_status === 'pending')
          <div style="padding:0 20px 16px">
            <form method="POST" action="{{ route('admin.orders.confirm-cash', $order) }}">
              @csrf
              <button class="btn sm" style="width:100%" type="submit" onclick="return confirm('Konfirmasi pembayaran tunai diterima?')">Terima Pembayaran Tunai</button>
            </form>
          </div>
        @endif
      </div>

      {{-- ===== Pengiriman ===== --}}
      <div class="panel">
        <div class="ph"><h2>Pengiriman</h2><span class="sp"></span>
          <a href="{{ route('admin.shipping') }}" style="font-size:.85rem">Kelola →</a>
        </div>
        <form method="POST" action="{{ route('admin.shipping.update', $order) }}" style="padding:16px 20px;display:grid;gap:10px">
          @csrf @method('PUT')
          <label style="display:grid;gap:4px;font-size:.82rem;font-weight:600">Status pengiriman
            <select name="shipping_status" class="search" style="height:38px;min-width:0">
              @foreach (['pending','processing','shipped','delivered','cancelled'] as $st)
                <option value="{{ $st }}" @selected(($order->shipping_status ?? 'pending') === $st)>{{ $st }}</option>
              @endforeach
            </select>
          </label>
          <label style="display:grid;gap:4px;font-size:.82rem;font-weight:600">Metode
            <input class="search" name="shipping_method" value="{{ $order->shipping_method }}" placeholder="Kurir / Ambil sendiri" style="height:38px;min-width:0">
          </label>
          <label style="display:grid;gap:4px;font-size:.82rem;font-weight:600">Biaya (Rp)
            <input class="search" type="number" name="shipping_cost" value="{{ $order->shipping_cost ?? 0 }}" min="0" style="height:38px;min-width:0">
          </label>
          <label style="display:grid;gap:4px;font-size:.82rem;font-weight:600">Resi
            <input class="search" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Nomor resi" style="height:38px;min-width:0">
          </label>
          <label style="display:grid;gap:4px;font-size:.82rem;font-weight:600">Alamat
            <textarea name="shipping_address" rows="2" class="search" style="min-width:0;padding:8px 14px;height:auto;border-radius:12px" placeholder="Alamat pengiriman">{{ $order->shipping_address }}</textarea>
          </label>
          <button class="btn sm" type="submit">Simpan Pengiriman</button>
        </form>
      </div>
    </div>
  </div>

  <a class="btn ghost" href="{{ route('admin.orders') }}">← Kembali ke daftar pesanan</a>
@endsection
