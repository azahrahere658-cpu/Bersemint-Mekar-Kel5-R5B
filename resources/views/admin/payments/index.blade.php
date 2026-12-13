@extends('admin.layout')
@section('title','Pembayaran')
@section('content')
<h1>Manajemen Pembayaran</h1>
<p class="sub">Status pembayaran pelanggan. Pesanan tunai dikonfirmasi dari halaman detail pesanan.</p>
<div class="panel">
  <div class="ph">
    <h2>Daftar Pembayaran</h2><span class="sp"></span>
    <form method="GET" action="{{ route('admin.payments') }}" style="display:flex;gap:8px;flex-wrap:wrap">
      <select class="search" name="status" onchange="this.form.submit()" style="height:36px">
        <option value="">Semua status</option>
        @foreach (array_keys(\App\Models\Order::STATUS_FLOW) as $s)
          <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Order::STATUS_LABELS[$s] ?? $s }}</option>
        @endforeach
      </select>
    </form>
  </div>
  <table>
    <thead><tr><th>Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Metode</th><th>Waktu</th><th></th></tr></thead>
    <tbody>
    @forelse($payments as $p)
      <tr>
        <td><a href="{{ route('admin.orders.show',$p) }}">{{ $p->order_id }}</a></td>
        <td>{{ $p->customer_name }}</td>
        <td>Rp {{ number_format($p->gross_amount,0,',','.') }}</td>
        <td><span class="st {{ $p->transaction_status }}">{{ $p->label() }}</span></td>
        <td>{{ $p->paymentMethodLabel() }}</td>
        <td>{{ $p->created_at->format('d M Y H:i') }}</td>
        <td>
          @if ($p->isCash() && $p->transaction_status === 'pending')
            <form method="POST" action="{{ route('admin.orders.confirm-cash', $p) }}" class="inline">
              @csrf
              <button class="btn sm" type="submit" onclick="return confirm('Konfirmasi pembayaran tunai diterima?')">Terima Tunai</button>
            </form>
          @else
            <a class="btn sm ghost" href="{{ route('admin.orders.show',$p) }}">Kelola →</a>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="7" style="color:var(--muted)">Belum ada data pembayaran.</td></tr>
    @endforelse
    </tbody>
  </table>
  <div class="pager">{{ $payments->links() }}</div>
</div>
@endsection
