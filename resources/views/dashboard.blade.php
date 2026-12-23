@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

    <p>Selamat datang di Platform Donasi dan Relawan.</p>

    <p>
        Role akun kamu:
        <strong>{{ ucfirst(Auth::user()->role) }}</strong>
    </p>
@endsection
