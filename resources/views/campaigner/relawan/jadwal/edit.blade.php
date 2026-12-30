@extends('layouts.app')

@section('title', 'Ubah Jadwal Kegiatan')

@section('content')
<style>
    .rw-form label { display:block; margin:12px 0 5px; font-weight:bold; }
    .rw-form input, .rw-form textarea, .rw-form select { width:100%; padding:9px; border:1px solid #ccc; border-radius:5px; font-size:14px; }
    .rw-error { color:#dc2626; font-size:13px; margin-top:4px; }
</style>

<h2>Ubah Jadwal Kegiatan</h2>

<form class="rw-form" method="POST" action="{{ route('campaigner.relawan.jadwal.update', $schedule) }}">
    @csrf
    @method('PUT')

    <label for="campaign_id">Kampanye</label>
    <select id="campaign_id" name="campaign_id">
        @foreach ($campaigns as $c)
            <option value="{{ $c->id }}" @selected(old('campaign_id', $schedule->campaign_id) == $c->id)>{{ $c->judul ?? $c->title ?? 'Kampanye #'.$c->id }}</option>
        @endforeach
    </select>
    @error('campaign_id') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="title">Nama Kegiatan</label>
    <input type="text" id="title" name="title" value="{{ old('title', $schedule->title) }}">
    @error('title') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="description">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="3">{{ old('description', $schedule->description) }}</textarea>
    @error('description') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="location">Lokasi</label>
    <input type="text" id="location" name="location" value="{{ old('location', $schedule->location) }}">
    @error('location') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="starts_at">Mulai</label>
    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $schedule->starts_at->format('Y-m-d\TH:i')) }}">
    @error('starts_at') <div class="rw-error">{{ $message }}</div> @enderror

    <label for="ends_at">Selesai</label>
    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $schedule->ends_at->format('Y-m-d\TH:i')) }}">
    @error('ends_at') <div class="rw-error">{{ $message }}</div> @enderror

    <p>
        <button type="submit" style="background:#2563eb">Simpan perubahan</button>
        <a href="{{ route('campaigner.relawan.jadwal.index') }}">Batal</a>
    </p>
</form>
@endsection
