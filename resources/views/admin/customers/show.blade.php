@extends('admin.layout')
@section('title','Detail Pelanggan')
@section('content')
<h1>{{ $user->name }}</h1>
<p class="sub">{{ $user->email }} · {{ $user->username }}</p>
<div class="panel">
  <div class="ph"><h2>Riwayat Pesanan</h2></div>
  <table>
    <thead><tr><th>Order</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td><a href="{{ route('admin.orders.show',$o) }}">{{ $o->order_id }}</a></td>
        <td>Rp {{ number_format($o->gross_amount,0,',','.') }}</td>
        <td><span class="st {{ $o->transaction_status }}">{{ $o->transaction_status }}</span></td>
        <td>{{ $o->created_at->format('d M Y H:i') }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
