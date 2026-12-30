
@extends('layouts.app')

@section('title', 'Dashboard Campaigner')

@section('content')
    <h1>Dashboard Campaigner</h1>
    <p>Selamat datang di halaman Campaigner.</p>
    <p>Anda dapat mengelola kampanye donasi.</p>
    @include('campaigner.relawan.menu')
@endsection
