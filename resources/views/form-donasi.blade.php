
@extends('layouts.app')

@section('title', 'Formulir Donasi')

@section('content')

<style>
    main {
        max-width: 850px;
        background: transparent;
        padding: 10px;
        box-shadow: none;
    }

    .donation-container {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.06);
    }

    .donation-header {
        margin-bottom: 25px;
    }

    .donation-header h1 {
        color: #166534;
        margin-bottom: 10px;
    }

    .donation-header p {
        color: #6b7280;
    }

    .campaign-info {
        background: #f0fdf4;
        border-left: 5px solid #16a34a;
        padding: 18px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .campaign-info h3 {
        color: #166534;
        margin: 0 0 8px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #374151;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #16a34a;
    }

    .donation-button {
        width: 100%;
        background: #15803d;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    .donation-button:hover {
        background: #166534;
    }

    .back-link {
        display: inline-block;
        margin-top: 18px;
        color: #15803d;
        text-decoration: none;
        font-weight: bold;
    }

    .required {
        color: red;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 20px;
    }
</style>

<div class="donation-container">

    <div class="donation-header">
        <h1>Formulir Donasi</h1>
        <p>
            Setiap bantuan yang kamu berikan sangat berarti
            bagi mereka yang membutuhkan.
        </p>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="campaign-info">
        <h3>Bantu Pendidikan Anak Kurang Mampu</h3>
        <p>Program bantuan perlengkapan dan kebutuhan pendidikan anak.</p>
    </div>

    <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Nama Donatur <span class="required">*</span></label>
            <input
                type="text"
                name="nama_donatur"
                value="{{ old('nama_donatur') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
            @error('nama_donatur')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nominal Donasi <span class="required">*</span></label>
            <input
                type="number"
                name="nominal"
                value="{{ old('nominal') }}"
                placeholder="Contoh: 50000"
                min="1000"
                required
            >
            <small>Minimal donasi Rp1.000</small>
            @error('nominal')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Metode Pembayaran <span class="required">*</span></label>
            <select name="metode_pembayaran" required>
                <option value="">Pilih metode pembayaran</option>
                <option value="transfer_bca">Transfer Bank BCA</option>
                <option value="transfer_bri">Transfer Bank BRI</option>
                <option value="transfer_bni">Transfer Bank BNI</option>
                <option value="transfer_mandiri">Transfer Bank Mandiri</option>
                <option value="ewallet">E-Wallet</option>
            </select>
            @error('metode_pembayaran')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Pesan atau Doa</label>
            <textarea
                name="pesan"
                placeholder="Tuliskan pesan atau doa untuk penerima donasi..."
            >{{ old('pesan') }}</textarea>
            @error('pesan')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Bukti Transfer <span class="required">*</span></label>
            <input
                type="file"
                name="bukti_transfer"
                accept=".jpg,.jpeg,.png"
                required
            >
            <small>Format gambar JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            @error('bukti_transfer')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="donation-button">
            Kirim Donasi
        </button>

    </form>

    <a href="{{ route('kampanye') }}" class="back-link">
        ← Kembali ke Daftar Kampanye
    </a>

</div>

@endsection
