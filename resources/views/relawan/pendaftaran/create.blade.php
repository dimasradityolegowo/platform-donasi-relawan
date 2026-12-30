@extends('layouts.app')

@section('title', 'Daftar Relawan')

@section('content')
<style>
    .rw-form label { display:block; margin:14px 0 6px; font-weight:bold; }
    .rw-form input, .rw-form textarea {
        width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size:14px;
    }
    .rw-form .btn { background:#2563eb; margin-top:18px; }
    .rw-error { color:#dc2626; font-size:13px; margin-top:4px; }
</style>

<h2>Daftar Relawan</h2>
{{-- Sesuaikan nama kolom judul dengan tabel campaigns milik Dana --}}
<p>Kampanye: <strong>{{ $campaign->judul ?? $campaign->title ?? 'Kampanye #'.$campaign->id }}</strong></p>

<form class="rw-form" method="POST" action="{{ route('relawan.pendaftaran.store', $campaign) }}">
    @csrf

    <label for="phone">Nomor Telepon</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
    @error('phone') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="skills">Keahlian (opsional)</label>
    <input type="text" id="skills" name="skills" value="{{ old('skills') }}" placeholder="Contoh: fotografi, P3K, mengajar">
    @error('skills') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="motivation">Alasan Ingin Bergabung (opsional)</label>
    <textarea id="motivation" name="motivation" rows="4">{{ old('motivation') }}</textarea>
    @error('motivation') <div class="rw-error">{{ $message }}</div> @enderror

    <button type="submit" class="btn">Kirim Pendaftaran</button>
</form>
@endsection
