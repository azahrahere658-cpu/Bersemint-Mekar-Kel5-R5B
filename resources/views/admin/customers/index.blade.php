@extends('admin.layout')
@section('title','Pelanggan')
@section('content')
<h1>Manajemen Pelanggan</h1>
<p class="sub">Data pelanggan dan riwayat pembelian.</p>
<form method="GET" style="margin-bottom:12px"><input class="search" name="q" value="{{ $q }}" placeholder="Cari nama/email"></form>
<div class="panel">
  <table>
    <thead><tr><th>Nama</th><th>Email</th><th>Pesanan</th><th>Bergabung</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($customers as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->email }}</td>
        <td>{{ $c->orders_count }}</td>
        <td>{{ $c->created_at->format('d M Y') }}</td>
        <td><a class="btn sm ghost" href="{{ route('admin.customers.show',$c) }}">Detail</a></td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager">{{ $customers->links() }}</div>
</div>
@endsection
