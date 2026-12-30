@extends('layouts.app')

@section('title', 'Ubah Data Relawan')

@section('content')
    <h2>Ubah data {{ $registration->user->name }}</h2>

    @if ($errors->any())
        <p style="color:#dc2626">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('campaigner.relawan.data.update', $registration) }}">
        @csrf @method('PUT')

        <p><label>Nomor telepon<br>
            <input type="text" name="phone" value="{{ old('phone', $registration->phone) }}" style="width:100%; padding:9px"></label></p>
        <p><label>Keahlian<br>
            <input type="text" name="skills" value="{{ old('skills', $registration->skills) }}" style="width:100%; padding:9px"></label></p>
        <p><label>Motivasi<br>
            <textarea name="motivation" rows="4" style="width:100%; padding:9px">{{ old('motivation', $registration->motivation) }}</textarea></label></p>

        <button type="submit" style="background:#2563eb">Simpan perubahan</button>
        <a href="{{ route('campaigner.relawan.data.index') }}">Batal</a>
    </form>
@endsection
