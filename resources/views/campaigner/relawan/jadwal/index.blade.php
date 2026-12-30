@extends('layouts.app')

@section('title', 'Kelola Jadwal Kegiatan')

@section('content')
<style>
    .rw-table { width:100%; border-collapse:collapse; margin:10px 0 28px; }
    .rw-table th, .rw-table td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; vertical-align:top; }
    .rw-muted { color:#777; }
    .rw-alert { padding:10px 14px; border-radius:5px; margin-bottom:12px; }
    .rw-ok { background:#dcfce7; color:#166534; }
    .rw-err { background:#fee2e2; color:#991b1b; }
    .rw-form label { display:block; margin:12px 0 5px; font-weight:bold; }
    .rw-form input, .rw-form textarea, .rw-form select { width:100%; padding:9px; border:1px solid #ccc; border-radius:5px; font-size:14px; }
    .rw-btn-ok { background:#16a34a; }
    .rw-btn-blue { background:#2563eb; }
    .rw-error { color:#dc2626; font-size:13px; margin-top:4px; }
    .rw-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:14px; margin:10px 0; }
    .rw-card { border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; }
    .rw-card img { width:100%; height:140px; object-fit:cover; display:block; background:#f3f4f6; }
    .rw-card .rw-cap { padding:10px; font-size:13px; }
</style>

<h2>Jadwal Kegiatan Relawan</h2>
@if (session('success'))
    <div class="rw-alert rw-ok">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="rw-alert rw-err">{{ session('error') }}</div>
@endif

@if ($campaigns->isEmpty())
    <p class="rw-muted">Kamu belum punya kampanye.</p>
@else
    <h3>Tambah Jadwal</h3>
    <form class="rw-form" method="POST" action="{{ route('campaigner.relawan.jadwal.store') }}">
        @csrf
        <label for="campaign_id">Kampanye</label>
        <select id="campaign_id" name="campaign_id">
            @foreach ($campaigns as $c)
                <option value="{{ $c->id }}" @selected(old('campaign_id') == $c->id)>{{ $c->judul ?? $c->title ?? 'Kampanye #'.$c->id }}</option>
            @endforeach
        </select>
        @error('campaign_id') <div class="rw-error">{{ $message }}</div> @enderror

        <label for="title">Nama Kegiatan</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">
        @error('title') <div class="rw-error">{{ $message }}</div> @enderror

        <label for="description">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>

        <label for="location">Lokasi</label>
        <input type="text" id="location" name="location" value="{{ old('location') }}">
        @error('location') <div class="rw-error">{{ $message }}</div> @enderror

        <label for="starts_at">Mulai</label>
        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
        @error('starts_at') <div class="rw-error">{{ $message }}</div> @enderror

        <label for="ends_at">Selesai</label>
        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
        @error('ends_at') <div class="rw-error">{{ $message }}</div> @enderror

        <button type="submit" class="rw-btn-blue" style="margin-top:16px;">Simpan Jadwal</button>
    </form>

    <h3 style="margin-top:30px;">Daftar Jadwal</h3>
    @if ($schedules->isEmpty())
        <p class="rw-muted">Belum ada jadwal.</p>
    @else
        <table class="rw-table">
            <thead><tr><th>Kegiatan</th><th>Kampanye</th><th>Lokasi</th><th>Waktu</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($schedules as $s)
                    <tr>
                        <td>{{ $s->title }}</td>
                        <td>{{ $s->campaign->judul ?? $s->campaign->title ?? 'Kampanye #'.$s->campaign_id }}</td>
                        <td>{{ $s->location }}</td>
                        <td>{{ $s->starts_at->format('d M Y, H:i') }} - {{ $s->ends_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('campaigner.relawan.jadwal.edit', $s) }}">Ubah</a>
                            <form method="POST" action="{{ route('campaigner.relawan.jadwal.destroy', $s) }}"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endif
@endsection
