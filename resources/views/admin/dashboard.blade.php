@extends('admin.layout')

@section('title', 'Dashboard')
@section('content')
  <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
    <h1>Dashboard</h1>
    <a class="btn ghost" href="{{ route('admin.export.dashboard') }}">Export Excel</a>
  </div>
  <p class="sub">Ringkasan toko Bersemint hari ini.</p>

  <div class="cards">
    <div class="stat"><small>Total pesanan</small><b>{{ $stats['total'] }}</b></div>
    <div class="stat"><small>Sudah dibayar</small><b>{{ $stats['paid'] }}</b></div>
    <div class="stat"><small>Menunggu bayar</small><b>{{ $stats['pending'] }}</b></div>
    <div class="stat"><small>Pendapatan</small><b>Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</b></div>
    <div class="stat"><small>Produk aktif</small><b>{{ $stats['products'] }}</b></div>
    <div class="stat"><small>Stok menipis</small><b>{{ $stats['low_stock'] }}</b></div>
  </div>

  {{-- ===== Panel utama: pesanan yang harus ditindaklanjuti ===== --}}
  <div class="panel" style="margin-bottom:14px">
    <div class="ph">
      <h2>Perlu Tindakan</h2><span class="sp"></span>
      <a href="{{ route('admin.orders') }}">Semua pesanan →</a>
    </div>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Langkah berikutnya</th><th></th></tr></thead>
      <tbody>
      @forelse ($needsAction as $o)
        <tr>
          <td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_id }}</a>
            @if ($o->isCash())<br><small style="color:var(--muted)">Tunai</small>@endif
          </td>
          <td>{{ $o->customer_name }}</td>
          <td>Rp {{ number_format($o->gross_amount, 0, ',', '.') }}</td>
          <td><span class="st {{ $o->transaction_status }}">{{ $o->label() }}</span></td>
          <td>{{ $o->nextActionLabel() }}</td>
          <td><a class="btn sm ghost" href="{{ route('admin.orders.show', $o) }}">Kelola →</a></td>
        </tr>
      @empty
        <tr><td colspan="6" style="color:var(--muted)">Tidak ada pesanan yang menunggu tindakan. 🎉</td></tr>
      @endforelse
      </tbody>
    </table>
    </div>
  </div>

  <div class="panel" style="margin-bottom:14px">
    <div class="ph"><h2>Grafik Penjualan (7 hari)</h2></div>
    <div style="padding:16px"><canvas id="salesChart" height="90"></canvas></div>
  </div>

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:14px;align-items:start">
    <div class="panel">
      <div class="ph"><h2>Pesanan terbaru</h2><span class="sp"></span><a href="{{ route('admin.orders') }}">Lihat semua →</a></div>
      <div style="overflow-x:auto">
      <table>
        <thead><tr><th>Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
        <tbody>
        @forelse ($recent as $o)
          <tr>
            <td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_id }}</a></td>
            <td>{{ $o->customer_name }}</td>
            <td>Rp {{ number_format($o->gross_amount, 0, ',', '.') }}</td>
            <td><span class="st {{ $o->transaction_status }}">{{ $o->label() }}</span></td>
            <td>{{ $o->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
            <td><a class="btn sm ghost" href="{{ route('admin.orders.show', $o) }}">Kelola →</a></td>
          </tr>
        @empty
          <tr><td colspan="6" style="color:var(--muted)">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
      </table>
      </div>
    </div>
    <div style="display:grid;gap:14px">
      <div class="panel">
        <div class="ph"><h2>Pesanan per status</h2></div>
        <div style="overflow-x:auto">
        <table>
          <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
          <tbody>
          @forelse ($byStatus as $st => $c)
            <tr>
              <td><a href="{{ route('admin.orders', ['status' => $st]) }}"><span class="st {{ $st }}">{{ \App\Models\Order::STATUS_LABELS[$st] ?? $st }}</span></a></td>
              <td><a href="{{ route('admin.orders', ['status' => $st]) }}">{{ $c }}</a></td>
            </tr>
          @empty
            <tr><td colspan="2" style="color:var(--muted)">Belum ada data.</td></tr>
          @endforelse
          </tbody>
        </table>
        </div>
      </div>
      <div class="panel">
        <div class="ph"><h2>Produk terlaris</h2></div>
        <div style="overflow-x:auto">
        <table>
          <thead><tr><th>Produk</th><th>Terjual</th></tr></thead>
          <tbody>
          @forelse ($topProducts as $name => $qty)
            <tr><td>{{ $name }}</td><td>{{ $qty }}</td></tr>
          @empty
            <tr><td colspan="2" style="color:var(--muted)">Belum ada data.</td></tr>
          @endforelse
          </tbody>
        </table>
        </div>
      </div>
      <div class="panel">
        <div class="ph"><h2>Stok menipis</h2><span class="sp"></span><a href="{{ route('admin.stock') }}">Kelola →</a></div>
        <div style="overflow-x:auto">
        <table>
          <thead><tr><th>Produk</th><th>Stok</th></tr></thead>
          <tbody>
          @forelse ($lowStock as $p)
            <tr><td>{{ $p->name }}</td><td>{{ $p->stock }}</td></tr>
          @empty
            <tr><td colspan="2" style="color:var(--muted)">Tidak ada.</td></tr>
          @endforelse
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    const ctx = document.getElementById('salesChart');
    if (ctx) {
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: @json($chartLabels),
          datasets: [{
            label: 'Pendapatan',
            data: @json($chartData),
            backgroundColor: 'rgba(193,78,92,.6)',
            borderColor: 'rgba(193,78,92,1)',
            borderWidth: 1,
            borderRadius: 6,
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });
    }
  </script>
@endsection