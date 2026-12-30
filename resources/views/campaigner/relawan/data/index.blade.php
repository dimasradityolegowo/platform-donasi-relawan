@extends('layouts.app')

@section('title', 'Data Relawan')

@section('content')
    <h2>Data relawan</h2>

    @if (session('success'))
        <p style="color:#166534">{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('campaigner.relawan.data.index') }}">
        <input type="text" name="cari" value="{{ $search }}" placeholder="Cari nama atau email" style="padding:9px">
        <button type="submit" style="background:#2563eb">Cari</button>
    </form>

    <div style="overflow-x:auto; margin-top:15px">
        <table style="width:100%; border-collapse:collapse" cellpadding="8" border="1">
            <tr><th>Nama</th><th>Kontak</th><th>Keahlian</th><th>Kampanye</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($volunteers as $v)
                <tr>
                    <td>{{ $v->user->name }}</td>
                    <td>{{ $v->user->email }}<br>{{ $v->phone }}</td>
                    <td>{{ $v->skills ?: '-' }}</td>
                    <td>{{ $v->campaign->judul ?? $v->campaign->title ?? 'Kampanye #'.$v->campaign_id }}</td>
                    <td>{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$v->status] ?? $v->status }}</td>
                    <td>
                        <a href="{{ route('campaigner.relawan.data.edit', $v) }}">Ubah</a>
                        <form method="POST" action="{{ route('campaigner.relawan.data.destroy', $v) }}"
                              onsubmit="return confirm('Hapus data relawan ini beserta sertifikatnya?')">
                            @csrf @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data relawan.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
