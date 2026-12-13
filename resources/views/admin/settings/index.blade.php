@extends('admin.layout')
@section('title','Pengaturan Website')
@section('content')
<h1>Pengaturan Website</h1>
<p class="sub">Atur logo, informasi kontak, dan identitas usaha.</p>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
<div class="panel">
  <form method="POST" action="{{ route('admin.settings.update') }}" class="f">
    @csrf
    <label>Nama Toko <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? '') }}"></label>
    <label>Tagline <input type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}"></label>
    <label>Alamat <input type="text" name="store_address" value="{{ old('store_address', $settings['store_address'] ?? '') }}"></label>
    <label>Maps URL <input type="text" name="store_maps_url" value="{{ old('store_maps_url', $settings['store_maps_url'] ?? '') }}"></label>
    <label>Instagram <input type="text" name="store_instagram" value="{{ old('store_instagram', $settings['store_instagram'] ?? '') }}"></label>
    <label>WhatsApp <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"></label>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>
@endsection
