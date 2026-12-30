@extends('layouts.app')

@section('title', 'Pendaftaran Relawan Saya')

@section('content')
<style>
    .rw-table { width:100%; border-collapse:collapse; margin-top:14px; }
    .rw-table th, .rw-table td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
    .rw-badge { padding:3px 10px; border-radius:12px; font-size:12px; color:white; }
    .rw-pending { background:#d97706; }
    .rw-approved { background:#16a34a; }
    .rw-rejected { background:#dc2626; }
    .rw-alert { padding:10px 14px; border-radius:5px; margin-bottom:12px; }
    .rw-ok { background:#dcfce7; color:#166534; }
    .rw-err { background:#fee2e2; color:#991b1b; }
</style>

<h2>Pendaftaran Relawan Saya</h2>

@if (session('success'))
    <div class="rw-alert rw-ok">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="rw-alert rw-err">{{ session('error') }}</div>
@endif

@if ($registrations->isEmpty())
    <p>Kamu belum mendaftar di kampanye mana pun.</p>
@else
    <table class="rw-table">
        <thead>
            <tr><th>Kampanye</th><th>Tanggal Daftar</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach ($registrations as $r)
                <tr>
                    <td>{{ $r->campaign->judul ?? $r->campaign->title ?? 'Kampanye #'.$r->campaign_id }}</td>
                    <td>{{ $r->created_at->format('d M Y') }}</td>
                    <td>
                        @if ($r->status === 'approved')
                            <span class="rw-badge rw-approved">Disetujui</span>
                        @elseif ($r->status === 'rejected')
                            <span class="rw-badge rw-rejected">Ditolak</span>
                        @else
                            <span class="rw-badge rw-pending">Menunggu</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
