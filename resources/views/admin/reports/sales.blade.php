@extends('admin.layout')
@section('title','Laporan Penjualan')
@section('content')
<h1>Laporan Penjualan</h1>
<p class="sub">Rekap transaksi harian/bulanan.</p>
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px;align-items:center">
  <input class="search" type="date" name="from" value="{{ $from }}">
  <input class="search" type="date" name="to" value="{{ $to }}">
  <button class="btn" type="submit">Tampilkan</button>
  <a class="btn ghost" href="{{ route('admin.export.sales', ['from' => $from, 'to' => $to]) }}">Export Excel</a>
</form>
<div class="cards">
  <div class="stat"><small>Total pesanan</small><b>{{ $summary['count'] }}</b></div>
  <div class="stat"><small>Lunas</small><b>{{ $summary['paid'] }}</b></div>
  <div class="stat"><small>Pendapatan</small><b>Rp {{ number_format($summary['revenue'],0,',','.') }}</b></div>
</div>
<div class="panel">
  <div class="ph"><h2>Per hari</h2></div>
  <table>
    <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Pendapatan</th></tr></thead>
    <tbody>
    @foreach($daily as $d=>$v)
      <tr><td>{{ $d }}</td><td>{{ $v['count'] }}</td><td>Rp {{ number_format($v['revenue'],0,',','.') }}</td></tr>
    @endforeach
    </tbody>
  </table>
</div>
<div class="panel">
  <div class="ph"><h2>Detail Transaksi</h2></div>
  <table>
    <thead><tr><th>Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr><td>{{ $o->order_id }}</td><td>{{ $o->customer_name }}</td><td>Rp {{ number_format($o->gross_amount,0,',','.') }}</td><td>{{ $o->transaction_status }}</td><td>{{ $o->created_at->format('d M Y H:i') }}</td></tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
