
@extends('layouts.app')

@section('title', 'Detail Kampanye')

@section('content')

<style>
    main {
        max-width: 1100px;
        background: transparent;
        padding: 10px;
        box-shadow: none;
    }

    .detail-container {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,.06);
    }

    .detail-image {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .detail-title {
        color: #166534;
        margin-bottom: 10px;
    }

    .detail-description {
        line-height: 1.8;
        color: #555;
    }

    .progress-track {
        height: 12px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        margin: 12px 0;
    }

    .progress-fill {
        height: 100%;
        width: 65%;
        background: #16a34a;
    }

    .donation-button {
        display: inline-block;
        background: #16a34a;
        color: white;
        padding: 13px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 20px;
    }

    .donation-button:hover {
        background: #15803d;
    }
</style>

<div class="detail-container">

    <img
        src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1200"
        class="detail-image"
        alt="Kegiatan bantuan sosial"
    >

    <h1 class="detail-title">Bantu Pendidikan Anak Kurang Mampu</h1>

    <p class="detail-description">
        Banyak anak-anak dari keluarga kurang mampu membutuhkan bantuan
        untuk mendapatkan pendidikan yang layak. Melalui kampanye ini,
        dana yang terkumpul akan digunakan untuk membeli perlengkapan
        sekolah, buku, dan kebutuhan pendidikan lainnya.
    </p>

    <hr>

    <h3>Informasi Penggalangan Dana</h3>

    <p><strong>Dana terkumpul:</strong> Rp6.500.000</p>
    <p><strong>Target donasi:</strong> Rp10.000.000</p>

    <div class="progress-track">
        <div class="progress-fill"></div>
    </div>

    <p>65% dari target donasi telah terkumpul.</p>

<a href="{{ route('form-donasi') }}" class="donation-button">
    Donasi Sekarang
</a>

</div>

@endsection
