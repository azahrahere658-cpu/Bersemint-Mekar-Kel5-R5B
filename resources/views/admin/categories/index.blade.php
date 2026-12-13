@extends('admin.layout')
@section('title','Kategori')
@section('content')
<h1>Kategori</h1>
<p class="sub">Kelola kategori produk.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
<div class="panel">
  <div class="ph"><h2>Tambah Kategori</h2></div>
  <form method="POST" action="{{ route('admin.categories.store') }}" style="padding:16px 20px;display:flex;gap:10px;flex-wrap:wrap">
    @csrf
    <input class="search" name="name" placeholder="Nama kategori" required>
    <input class="search" name="description" placeholder="Deskripsi (opsional)">
    <button class="btn" type="submit">Tambah</button>
  </form>
</div>
<div class="panel">
  <div class="ph"><h2>Daftar Kategori</h2></div>
  <table>
    <thead><tr><th>Nama</th><th>Slug</th><th>Produk</th><th>Aktif</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($categories as $c)
      <tr>
        <td>{{ $c->name }}</td><td>{{ $c->slug }}</td><td>{{ $counts[$c->id] ?? 0 }}</td>
        <td><span class="st {{ $c->is_active?'settlement':'' }}">{{ $c->is_active?'Aktif':'Nonaktif' }}</span></td>
        <td class="row-actions">
          <form method="POST" action="{{ route('admin.categories.update',$c) }}" class="inline" style="display:flex;gap:6px">
            @csrf @method('PUT')
            <input type="hidden" name="name" value="{{ $c->name }}">
            <input type="hidden" name="description" value="{{ $c->description }}">
            <input type="hidden" name="is_active" value="{{ $c->is_active?0:1 }}">
            <button class="btn sm ghost" type="submit">{{ $c->is_active?'Nonaktifkan':'Aktifkan' }}</button>
          </form>
          <form method="POST" action="{{ route('admin.categories.destroy',$c) }}" class="inline" onsubmit="return confirm('Hapus kategori?')">
            @csrf @method('DELETE')
            <button class="btn sm danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
