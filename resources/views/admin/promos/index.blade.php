@extends('admin.layout')
@section('title','Promo')
@section('content')
<h1>Manajemen Promo</h1>
<p class="sub">Kelola diskon atau kode promo.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
<div class="panel">
  <div class="ph"><h2>Tambah Promo</h2></div>
  <form method="POST" action="{{ route('admin.promos.store') }}" style="padding:16px 20px;display:grid;gap:10px;max-width:600px">
    @csrf
    <input class="search" name="code" placeholder="Kode promo" required style="min-width:100%">
    <input class="search" name="name" placeholder="Nama promo" required style="min-width:100%">
    <select name="type" class="search" style="min-width:100%"><option value="percent">Persen</option><option value="fixed">Nominal</option></select>
    <input class="search" type="number" name="value" placeholder="Nilai" required style="min-width:100%">
    <input class="search" type="number" name="min_order" placeholder="Min. order" style="min-width:100%">
    <input class="search" type="date" name="start_date" style="min-width:100%">
    <input class="search" type="date" name="end_date" style="min-width:100%">
    <label class="check"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>
<div class="panel">
  <table>
    <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>Nilai</th><th>Periode</th><th>Aktif</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($promos as $p)
      <tr>
        <td>{{ $p->code }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->type }}</td>
        <td>{{ $p->value }}</td>
        <td>{{ $p->start_date?->format('d M Y') }} - {{ $p->end_date?->format('d M Y') }}</td>
        <td><span class="st {{ $p->is_active?'settlement':'' }}">{{ $p->is_active?'Aktif':'Nonaktif' }}</span></td>
        <td>
          <form method="POST" action="{{ route('admin.promos.destroy',$p) }}" onsubmit="return confirm('Hapus?')">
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
