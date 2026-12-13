@extends('admin.layout')

@section('title', 'Pesanan')
@section('content')
  <h1>Pesanan</h1>
  <p class="sub">{{ $stats['total'] }} pesanan • {{ $stats['paid'] }} lunas • Rp {{ number_format($stats['revenue'], 0, ',', '.') }} pendapatan.</p>

  <div class="panel">
    <div class="ph">
      <form method="GET" action="{{ route('admin.orders') }}" style="display:flex;gap:8px;flex-wrap:wrap">
        <select class="search" name="status" onchange="this.form.submit()">
          <option value="">Semua status</option>
          @foreach (array_keys(\App\Models\Order::STATUS_FLOW) as $s)
            <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Order::STATUS_LABELS[$s] ?? $s }}</option>
          @endforeach
        </select>
        <input class="search" type="search" name="q" value="{{ $q }}" placeholder="Cari order / nama…">
      </form>
    </div>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
      <tbody>
      @forelse ($orders as $o)
        <tr>
          <td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_id }}</a>
            @if ($o->isCash())<br><small style="color:var(--muted)">Tunai</small>@endif
          </td>
          <td>{{ $o->customer_name }}<br><small style="color:var(--muted)">{{ $o->customer_phone }}</small></td>
          <td>Rp {{ number_format($o->gross_amount, 0, ',', '.') }}</td>
          <td><span class="st {{ $o->transaction_status }}">{{ $o->label() }}</span></td>
          <td>{{ $o->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
          <td><a class="btn sm ghost" href="{{ route('admin.orders.show', $o) }}">Kelola →</a></td>
        </tr>
      @empty
        <tr><td colspan="6" style="color:var(--muted)">Belum ada pesanan yang cocok.</td></tr>
      @endforelse
      </tbody>
    </table>
    </div>
    @if ($orders->hasPages())
      <div class="pager">{{ $orders->links() }}</div>
    @endif
  </div>
@endsection
