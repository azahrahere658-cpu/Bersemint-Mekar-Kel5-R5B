@extends('admin.layout')
@section('title','Form Pengguna')
@section('content')
<h1>{{ $user->exists ? 'Edit' : 'Tambah' }} Pengguna</h1>
<p class="sub"></p>
@if($errors->any())<div class="errs"><ul style="margin-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form class="f" method="POST" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}">
  @csrf
  @if($user->exists) @method('PUT') @endif
  <label>Nama <input type="text" name="name" value="{{ old('name',$user->name) }}" required></label>
  <label>Username <input type="text" name="username" value="{{ old('username',$user->username) }}" required></label>
  <label>Email <input type="email" name="email" value="{{ old('email',$user->email) }}" required></label>
  <label>Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }} <input type="password" name="password" {{ $user->exists?'':'required' }}></label>
  <label>Konfirmasi Password <input type="password" name="password_confirmation" {{ $user->exists?'':'required' }}></label>
  <label>Role
    <select name="role" required>
      <option value="customer" {{ old('role',$user->role)==='customer'?'selected':'' }}>customer</option>
      <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>admin</option>
    </select>
  </label>
  <button class="btn" type="submit">Simpan</button>
</form>
@endsection
