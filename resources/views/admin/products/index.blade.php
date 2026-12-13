@extends('admin.layout')

@section('title', 'Produk')
@section('content')
  <h1>Produk</h1>
  <p class="sub">{{ $products->total() }} produk di katalog.</p>

  <div class="panel">
    <div class="ph">
      <form method="GET" action="{{ route('admin.products') }}">
        <input class="search" type="search" name="q" value="{{ $q }}" placeholder="Cari produk…">
      </form>
      <span class="sp"></span>
      <a class="btn" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
    </div>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse ($products as $p)
        <tr>
          <td><img class="thumb" src="{{ $p->image }}" alt=""></td>
          <td><b>{{ $p->name }}</b></td>
          <td>{{ $p->category ?? '—' }}</td>
          <td>{{ $p->price > 0 ? 'Rp ' . number_format($p->price, 0, ',', '.') : 'Custom' }}</td>
          <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
          <td>
            <div class="row-actions">
              <a class="btn ghost sm" href="{{ route('admin.products.edit', $p) }}">Ubah</a>
              <form class="inline" method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus {{ $p->name }}?')">
                @csrf @method('DELETE')
                <button class="btn danger sm" type="submit">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="color:var(--muted)">Belum ada produk.</td></tr>
      @endforelse
      </tbody>
    </table>
    </div>
    @if ($products->hasPages())
      <div class="pager">{{ $products->links() }}</div>
    @endif
  </div>
@endsection
