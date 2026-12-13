@extends('admin.layout')
@section('title','Pengguna')
@section('content')
<h1>Manajemen Pengguna</h1>
<p class="sub">Kelola akun admin dan pengguna.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
@if(session('err'))<div class="errs">{{ session('err') }}</div>@endif
<div style="margin-bottom:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
  <a class="btn" href="{{ route('admin.users.create') }}">+ Tambah Pengguna</a>
  <a class="btn ghost" href="{{ route('admin.export.users') }}">Export Excel</a>
</div>
<div class="panel">
  <table>
    <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($users as $u)
      <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->username }}</td>
        <td>{{ $u->email }}</td>
        <td><span class="st {{ $u->role==='admin'?'settlement':'' }}">{{ $u->role }}</span></td>
        <td class="row-actions">
          <a class="btn sm ghost" href="{{ route('admin.users.edit',$u) }}">Edit</a>
          <form method="POST" action="{{ route('admin.users.destroy',$u) }}" class="inline" onsubmit="return confirm('Hapus?')">
            @csrf @method('DELETE')
            <button class="btn sm danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager">{{ $users->links() }}</div>
</div>
@endsection
