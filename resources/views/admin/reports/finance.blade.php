@extends('admin.layout')
@section('title','Laporan Keuangan')
@section('content')
<h1>Laporan Keuangan</h1>
<p class="sub">Pendapatan, pengeluaran, dan ringkasan.</p>
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px;align-items:center">
  <input class="search" type="date" name="from" value="{{ $from }}">
  <input class="search" type="date" name="to" value="{{ $to }}">
  <button class="btn" type="submit">Tampilkan</button>
  <a class="btn ghost" href="{{ route('admin.export.finance', ['from' => $from, 'to' => $to]) }}">Export Excel</a>
</form>
<div class="cards">
  <div class="stat"><small>Pendapatan</small><b>Rp {{ number_format($income,0,',','.') }}</b></div>
  <div class="stat"><small>Pengeluaran</small><b>Rp {{ number_format($totalExpense,0,',','.') }}</b></div>
  <div class="stat"><small>Laba bersih</small><b>Rp {{ number_format($income-$totalExpense,0,',','.') }}</b></div>
</div>
<div class="panel">
  <div class="ph"><h2>Tambah Pengeluaran</h2></div>
  <form method="POST" action="{{ route('admin.expenses.store') }}" style="padding:16px 20px;display:grid;gap:10px;max-width:560px">
    @csrf
    <input class="search" name="title" placeholder="Judul" required style="min-width:100%">
    <input class="search" type="number" name="amount" placeholder="Jumlah" required style="min-width:100%">
    <input class="search" name="category" placeholder="Kategori" style="min-width:100%">
    <input class="search" type="date" name="expense_date" required style="min-width:100%">
    <textarea class="search" name="note" placeholder="Catatan" style="min-width:100%"></textarea>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>
<div class="panel">
  <div class="ph"><h2>Daftar Pengeluaran</h2></div>
  <table>
    <thead><tr><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($expenses as $e)
      <tr>
        <td>{{ $e->expense_date->format('d M Y') }}</td>
        <td>{{ $e->title }}</td>
        <td>{{ $e->category }}</td>
        <td>Rp {{ number_format($e->amount,0,',','.') }}</td>
        <td>
          <form method="POST" action="{{ route('admin.expenses.destroy',$e) }}" onsubmit="return confirm('Hapus?')">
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
