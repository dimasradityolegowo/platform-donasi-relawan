@extends('layouts.app')

@section('title', 'Kelola Foto Dokumentasi')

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

<h2>Foto Dokumentasi Kegiatan</h2>
@if (session('success'))
    <div class="rw-alert rw-ok">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="rw-alert rw-err">{{ session('error') }}</div>
@endif

@if ($campaigns->isEmpty())
    <p class="rw-muted">Kamu belum punya kampanye.</p>
@else
    <h3>Unggah Foto</h3>
    <form class="rw-form" method="POST" action="{{ route('campaigner.relawan.dokumentasi.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="campaign_id">Kampanye</label>
        <select id="campaign_id" name="campaign_id">
            @foreach ($campaigns as $c)
                <option value="{{ $c->id }}" @selected(old('campaign_id') == $c->id)>{{ $c->judul ?? $c->title ?? 'Kampanye #'.$c->id }}</option>
            @endforeach
        </select>

        <label for="activity_schedule_id">Kegiatan (opsional)</label>
        <select id="activity_schedule_id" name="activity_schedule_id">
            <option value="">- Tidak dikaitkan -</option>
            @foreach ($schedules as $s)
                <option value="{{ $s->id }}" @selected(old('activity_schedule_id') == $s->id)>{{ $s->title }} ({{ $s->starts_at->format('d M Y') }})</option>
            @endforeach
        </select>
        @error('activity_schedule_id') <div class="rw-error">{{ $message }}</div> @enderror

        <label for="caption">Keterangan (opsional)</label>
        <input type="text" id="caption" name="caption" value="{{ old('caption') }}">

        <label for="photo">Foto (jpg, png, webp, maks 2 MB)</label>
        <input type="file" id="photo" name="photo" accept="image/*">
        @error('photo') <div class="rw-error">{{ $message }}</div> @enderror

        <button type="submit" class="rw-btn-blue" style="margin-top:16px;">Unggah</button>
    </form>

    <h3 style="margin-top:30px;">Foto yang Sudah Diunggah</h3>
    @if ($photos->isEmpty())
        <p class="rw-muted">Belum ada foto.</p>
    @else
        <div class="rw-grid">
            @foreach ($photos as $d)
                <div class="rw-card">
                    <img src="{{ asset('storage/'.$d->photo_path) }}" alt="{{ $d->caption ?? 'Dokumentasi kegiatan' }}">
                    <div class="rw-cap">
                        {{ $d->caption ?? 'Tanpa keterangan' }}
                        <div class="rw-muted">{{ $d->campaign->judul ?? $d->campaign->title ?? 'Kampanye #'.$d->campaign_id }}</div>
                        <form method="POST" action="{{ route('campaigner.relawan.dokumentasi.destroy', $d) }}"
                              onsubmit="return confirm('Hapus foto ini?')" style="margin-top:8px;">
                            @csrf @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
@endsection
