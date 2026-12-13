@extends('admin.layout')
@section('title','Stok')
@section('content')
<h1>Manajemen Stok</h1>
<p class="sub">Catat stok masuk/keluar dan peringatan stok menipis.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
<div class="panel">
  <div class="ph"><h2>Penyesuaian Stok</h2></div>
  <form method="POST" action="{{ route('admin.stock.adjust') }}" style="padding:16px 20px;display:grid;gap:12px;max-width:560px">
    @csrf
    <label>Produk
      <select name="product_id" class="search" style="min-width:100%" required>
        @foreach(\App\Models\Product::orderBy('name')->get() as $p)
          <option value="{{ $p->id }}">{{ $p->name }} (stok: {{ $p->stock }})</option>
        @endforeach
      </select>
    </label>
    <label>Tipe
      <select name="type" class="search" style="min-width:100%" required>
        <option value="in">Stok masuk</option>
        <option value="out">Stok keluar</option>
        <option value="adjustment">Penyesuaian (set langsung)</option>
      </select>
    </label>
    <label>Jumlah <input class="search" type="number" name="qty" min="1" required style="min-width:100%"></label>
    <label>Catatan <input class="search" name="note" style="min-width:100%"></label>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>
<div class="panel">
  <div class="ph"><h2>Daftar Produk & Stok</h2></div>
  <table>
    <thead><tr><th>Produk</th><th>Stok</th><th>Ambang</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($products as $p)
      <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->low_stock_threshold }}</td>
        <td><span class="st {{ $p->stock <= $p->low_stock_threshold ? 'deny' : 'settlement' }}">{{ $p->stock <= $p->low_stock_threshold ? 'Menipis' : 'Aman' }}</span></td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager">{{ $products->links() }}</div>
</div>
<div class="panel">
  <div class="ph"><h2>Riwayat Stok (terbaru)</h2></div>
  <table>
    <thead><tr><th>Waktu</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>Sebelum→Sesudah</th><th>Catatan</th></tr></thead>
    <tbody>
    @foreach($logs as $l)
      <tr>
        <td>{{ $l->created_at->format('d M Y H:i') }}</td>
        <td>{{ $l->product?->name }}</td>
        <td>{{ $l->type }}</td>
        <td>{{ $l->qty }}</td>
        <td>{{ $l->stock_before }} → {{ $l->stock_after }}</td>
        <td>{{ $l->note }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
