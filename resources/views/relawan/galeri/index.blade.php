@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')

@section('content')
<style>
    .rw-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:14px; margin:10px 0 28px; }
    .rw-card { border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; background:#fff; }
    .rw-card img { width:100%; height:160px; object-fit:cover; display:block; background:#f3f4f6; }
    .rw-card .rw-cap { padding:10px; font-size:13px; }
    .rw-muted { color:#777; }
</style>

<h2>Galeri Dokumentasi</h2>
<p class="rw-muted">Foto kegiatan dari kampanye yang pendaftaran relawanmu sudah disetujui.</p>

@forelse ($galleries as $campaignId => $photos)
    <h3>{{ $photos->first()->campaign->judul ?? $photos->first()->campaign->title ?? 'Kampanye #'.$campaignId }}</h3>

    <div class="rw-grid">
        @foreach ($photos as $d)
            <div class="rw-card">
                <img src="{{ asset('storage/'.$d->photo_path) }}" alt="{{ $d->caption ?? 'Dokumentasi kegiatan' }}">
                <div class="rw-cap">
                    {{ $d->caption ?? 'Tanpa keterangan' }}
                    @if ($d->schedule)
                        <div class="rw-muted">{{ $d->schedule->title }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@empty
    <p class="rw-muted">Belum ada dokumentasi.</p>
@endforelse
@endsection
