@extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')
    <h1>Sertifikat saya</h1>

    @forelse ($certificates as $certificate)
        <p>
            <strong>{{ $certificate->registration->campaign->judul ?? $certificate->registration->campaign->title }}</strong><br>
            {{ $certificate->number }}, terbit {{ $certificate->issued_at->format('d-m-Y') }}<br>
            <a href="{{ route('relawan.sertifikat.download', $certificate) }}">Unduh PDF</a>
        </p>
    @empty
        <p>Belum ada sertifikat. Sertifikat muncul setelah diterbitkan oleh campaigner.</p>
    @endforelse
@endsection
