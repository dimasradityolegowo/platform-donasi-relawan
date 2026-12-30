@extends('layouts.app')

@section('title', 'Terbitkan Sertifikat')

@section('content')
    <h1>Terbitkan sertifikat relawan</h1>
    <p>Terbitkan hanya untuk relawan yang benar-benar mengikuti kegiatan.</p>

    @if (session('success'))
        <p style="color:#15803d">{{ session('success') }}</p>
    @endif

    <div style="overflow-x:auto">
        <table style="width:100%; border-collapse:collapse" cellpadding="8" border="1">
            <tr><th>Relawan</th><th>Kampanye</th><th>Sertifikat</th></tr>
            @forelse ($registrations as $registration)
                <tr>
                    <td>{{ $registration->user->name }}</td>
                    <td>{{ $registration->campaign->judul ?? $registration->campaign->title }}</td>
                    <td>
                        @if ($certificates->has($registration->id))
                            {{ $certificates[$registration->id]->number }}
                        @else
                            <form method="POST" action="{{ route('campaigner.sertifikat.store', $registration) }}">
                                @csrf
                                <button type="submit">Terbitkan sertifikat</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada relawan yang disetujui.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
