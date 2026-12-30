@extends('layouts.app')

@section('title', 'Jadwal Kegiatan Relawan')

@section('content')
<style>
    .rw-table { width:100%; border-collapse:collapse; margin:10px 0 28px; }
    .rw-table th, .rw-table td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
    .rw-muted { color:#777; }
</style>

<h2>Jadwal Kegiatan Relawan</h2>
<p class="rw-muted">Hanya menampilkan kampanye yang pendaftaran relawanmu sudah disetujui.</p>

<h3>Akan Datang</h3>
@if ($upcoming->isEmpty())
    <p class="rw-muted">Belum ada kegiatan yang akan datang.</p>
@else
    <table class="rw-table">
        <thead>
            <tr><th>Kegiatan</th><th>Kampanye</th><th>Lokasi</th><th>Mulai</th><th>Selesai</th></tr>
        </thead>
        <tbody>
            @foreach ($upcoming as $s)
                <tr>
                    <td>
                        <strong>{{ $s->title }}</strong>
                        @if ($s->description)
                            <div class="rw-muted">{{ $s->description }}</div>
                        @endif
                    </td>
                    <td>{{ $s->campaign->judul ?? $s->campaign->title ?? 'Kampanye #'.$s->campaign_id }}</td>
                    <td>{{ $s->location }}</td>
                    <td>{{ $s->starts_at->format('d M Y, H:i') }}</td>
                    <td>{{ $s->ends_at->format('d M Y, H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h3>Riwayat Kegiatan</h3>
@if ($past->isEmpty())
    <p class="rw-muted">Belum ada riwayat kegiatan.</p>
@else
    <table class="rw-table">
        <thead>
            <tr><th>Kegiatan</th><th>Kampanye</th><th>Lokasi</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @foreach ($past as $s)
                <tr>
                    <td>{{ $s->title }}</td>
                    <td>{{ $s->campaign->judul ?? $s->campaign->title ?? 'Kampanye #'.$s->campaign_id }}</td>
                    <td>{{ $s->location }}</td>
                    <td>{{ $s->starts_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
