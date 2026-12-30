
@extends('layouts.app')

@section('title', 'Dashboard Relawan')

@section('content')
    <h1>Dashboard Relawan</h1>
    <p>Selamat datang di halaman Relawan.</p>
    <p>Anda dapat melihat kegiatan kerelawanan.</p>
    @include('relawan.menu')
@endsection
