@extends('admin.layout')
@section('title','Pengiriman')
@section('content')
<h1>Manajemen Pengiriman</h1>
<p class="sub">Kelola alamat, metode, biaya, dan status pengiriman.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
<div class="panel">
  <div class="ph"><h2>Daftar Pengiriman</h2></div>
  <table>
    <thead><tr><th>Order</th><th>Pelanggan</th><th>Metode</th><th>Biaya</th><th>Status</th><th>Resi</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->order_id }}</td>
        <td>{{ $o->customer_name }}</td>
        <td>{{ $o->shipping_method ?? '-' }}</td>
        <td>Rp {{ number_format($o->shipping_cost,0,',','.') }}</td>
        <td><span class="st {{ $o->shipping_status }}">{{ $o->shipping_status }}</span></td>
        <td>{{ $o->tracking_number ?? '-' }}</td>
        <td>
          <form method="POST" action="{{ route('admin.shipping.update',$o) }}" style="display:flex;gap:6px;flex-wrap:wrap">
            @csrf @method('PUT')
            <input class="search" name="shipping_method" value="{{ $o->shipping_method }}" placeholder="Metode" style="min-width:90px;height:32px">
            <input class="search" type="number" name="shipping_cost" value="{{ $o->shipping_cost }}" placeholder="Biaya" style="min-width:80px;height:32px">
            <select name="shipping_status" class="search" style="min-width:110px;height:32px">
              @foreach(['pending','processing','shipped','delivered','cancelled'] as $st)
                <option value="{{ $st }}" {{ $o->shipping_status===$st?'selected':'' }}>{{ $st }}</option>
              @endforeach
            </select>
            <input class="search" name="tracking_number" value="{{ $o->tracking_number }}" placeholder="Resi" style="min-width:100px;height:32px">
            <textarea name="shipping_address" style="display:none">{{ $o->shipping_address }}</textarea>
            <button class="btn sm" type="submit">Simpan</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager">{{ $orders->links() }}</div>
</div>
@endsection
