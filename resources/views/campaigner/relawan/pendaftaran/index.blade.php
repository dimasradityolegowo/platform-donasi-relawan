@extends('layouts.app')

@section('title', 'Persetujuan Relawan')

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

<h2>Persetujuan Pendaftaran Relawan</h2>
@if (session('success'))
    <div class="rw-alert rw-ok">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="rw-alert rw-err">{{ session('error') }}</div>
@endif

<h3>Menunggu Persetujuan</h3>
@if ($pending->isEmpty())
    <p class="rw-muted">Tidak ada pendaftaran yang menunggu.</p>
@else
    <table class="rw-table">
        <thead>
            <tr><th>Relawan</th><th>Kampanye</th><th>Kontak dan Keahlian</th><th>Alasan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach ($pending as $r)
                <tr>
                    <td>{{ $r->user->name ?? 'Pengguna #'.$r->user_id }}</td>
                    <td>{{ $r->campaign->judul ?? $r->campaign->title ?? 'Kampanye #'.$r->campaign_id }}</td>
                    <td>{{ $r->phone }}<div class="rw-muted">{{ $r->skills ?? '-' }}</div></td>
                    <td>{{ $r->motivation ?? '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('campaigner.relawan.pendaftaran.approve', $r) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="rw-btn-ok">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('campaigner.relawan.pendaftaran.reject', $r) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit">Tolak</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h3>Sudah Diproses</h3>
@if ($processed->isEmpty())
    <p class="rw-muted">Belum ada.</p>
@else
    <table class="rw-table">
        <thead><tr><th>Relawan</th><th>Kampanye</th><th>Status</th></tr></thead>
        <tbody>
            @foreach ($processed as $r)
                <tr>
                    <td>{{ $r->user->name ?? 'Pengguna #'.$r->user_id }}</td>
                    <td>{{ $r->campaign->judul ?? $r->campaign->title ?? 'Kampanye #'.$r->campaign_id }}</td>
                    <td>{{ $r->status === 'approved' ? 'Disetujui' : 'Ditolak' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
