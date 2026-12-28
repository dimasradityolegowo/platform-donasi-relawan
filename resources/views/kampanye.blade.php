
@extends('layouts.app')

@section('title', 'Jelajahi Kampanye Donasi')

@section('content')

<style>
    main {
        max-width: 1200px;
        background: transparent;
        padding: 0;
        margin: 30px auto;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 15px 20px;
        margin-bottom: 25px;
        border-radius: 8px;
        border: 1px solid #86efac;
        font-weight: bold;
    }

    .campaign-hero {
        background: linear-gradient(120deg, #064e3b, #16a34a);
        color: white;
        padding: 55px 40px;
        border-radius: 18px;
        margin-bottom: 35px;
    }

    .campaign-hero h1 {
        font-size: 38px;
        margin-bottom: 15px;
    }

    .campaign-hero p {
        font-size: 16px;
        max-width: 550px;
        line-height: 1.7;
    }

    .search-box {
        margin-top: 25px;
        display: flex;
        gap: 10px;
        max-width: 600px;
    }

    .search-box input {
        flex: 1;
        padding: 14px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
    }

    .search-box button {
        background: #facc15;
        color: #14532d;
        font-weight: bold;
        padding: 12px 22px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-heading h2 {
        color: #14532d;
        margin: 0;
    }

    .category-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 25px;
    }

    .category-btn {
        background: white;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 10px 18px;
        border-radius: 25px;
        cursor: pointer;
    }

    .category-btn.active,
    .category-btn:hover {
        background: #15803d;
        color: white;
    }

    .campaign-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .campaign-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
        border: 1px solid #e5e7eb;
    }

    .campaign-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .campaign-body {
        padding: 18px;
    }

    .campaign-category {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .campaign-body h3 {
        font-size: 18px;
        color: #1f2937;
        margin: 0 0 10px;
    }

    .campaign-body p {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        margin: 15px 0 7px;
    }

    .progress-bar {
        height: 8px;
        background: #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #16a34a;
        border-radius: 10px;
    }

    .campaign-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
    }

    .donate-btn {
        background: #15803d;
        color: white;
        text-decoration: none;
        padding: 10px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: bold;
    }

    .donate-btn:hover {
        background: #166534;
        color: white;
    }

    .campaign-empty {
        display: none;
        text-align: center;
        padding: 30px;
        color: #6b7280;
        grid-column: 1 / -1;
    }

    @media (max-width: 850px) {
        .campaign-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 550px) {
        .campaign-grid {
            grid-template-columns: 1fr;
        }

        .campaign-hero {
            padding: 35px 22px;
        }

        .campaign-hero h1 {
            font-size: 28px;
        }

        .search-box {
            flex-direction: column;
        }
    }
</style>

{{-- Notifikasi berhasil donasi --}}
@if(session('success'))
    <div class="success-message">
        ✓ {{ session('success') }}
    </div>
@endif

<section class="campaign-hero">
    <h1>Bersama Kita Bisa Membantu Sesama</h1>

    <p>
        Setiap donasi yang kamu berikan dapat membawa perubahan
        dan harapan baru bagi mereka yang membutuhkan.
    </p>

    <div class="search-box">
        <input type="text" id="searchCampaign"
            placeholder="Cari kampanye donasi...">

        <button type="button" onclick="filterCampaigns()">
            Cari Kampanye
        </button>
    </div>
</section>

<div class="section-heading">
    <h2>Jelajahi Kampanye</h2>
    <span style="color:#6b7280;font-size:14px;">
        Temukan kampanye yang ingin kamu bantu
    </span>
</div>

<div class="category-list">
    <button class="category-btn active"
        onclick="filterCategory('semua', this)">Semua</button>

    <button class="category-btn"
        onclick="filterCategory('kesehatan', this)">Kesehatan</button>

    <button class="category-btn"
        onclick="filterCategory('pendidikan', this)">Pendidikan</button>

    <button class="category-btn"
        onclick="filterCategory('bencana', this)">Bencana</button>

    <button class="category-btn"
        onclick="filterCategory('sosial', this)">Sosial</button>
</div>

<div class="campaign-grid" id="campaignGrid">

    <div class="campaign-card" data-category="kesehatan">
        <img class="campaign-image"
            src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=700"
            alt="Bantuan kesehatan">

        <div class="campaign-body">
            <span class="campaign-category">Kesehatan</span>
            <h3>Bantu Pengobatan Anak Membutuhkan</h3>

            <p>
                Bantu biaya pengobatan anak-anak yang membutuhkan
                bantuan untuk mendapatkan perawatan.
            </p>

            <div class="progress-info">
                <strong>Rp7.500.000</strong>
                <span>Target Rp15.000.000</span>
            </div>

            <div class="progress-bar">
                <div class="progress-fill" style="width:50%"></div>
            </div>

            <div class="campaign-footer">
                <small>Donasi terkumpul 50%</small>
                <a href="{{ route('detail-kampanye') }}" class="donate-btn">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="campaign-card" data-category="pendidikan">
        <img class="campaign-image"
            src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=700"
            alt="Bantuan pendidikan">

        <div class="campaign-body">
            <span class="campaign-category">Pendidikan</span>
            <h3>Bantu Pendidikan Anak Pelosok</h3>

            <p>
                Wujudkan kesempatan belajar yang lebih baik
                melalui bantuan perlengkapan sekolah.
            </p>

            <div class="progress-info">
                <strong>Rp4.000.000</strong>
                <span>Target Rp10.000.000</span>
            </div>

            <div class="progress-bar">
                <div class="progress-fill" style="width:40%"></div>
            </div>

            <div class="campaign-footer">
                <small>Donasi terkumpul 40%</small>
                <a href="{{ route('detail-kampanye') }}" class="donate-btn">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="campaign-card" data-category="bencana">
        <img class="campaign-image"
            src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=700"
            alt="Bantuan bencana">

        <div class="campaign-body">
            <span class="campaign-category">Bencana</span>
            <h3>Bantuan Korban Bencana Alam</h3>

            <p>
                Salurkan bantuan kebutuhan pokok untuk masyarakat
                yang terdampak bencana alam.
            </p>

            <div class="progress-info">
                <strong>Rp12.000.000</strong>
                <span>Target Rp20.000.000</span>
            </div>

            <div class="progress-bar">
                <div class="progress-fill" style="width:60%"></div>
            </div>

            <div class="campaign-footer">
                <small>Donasi terkumpul 60%</small>
                <a href="{{ route('detail-kampanye') }}" class="donate-btn">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="campaign-card" data-category="sosial">
        <img class="campaign-image"
            src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=700"
            alt="Bantuan sosial">

        <div class="campaign-body">
            <span class="campaign-category">Sosial</span>
            <h3>Berbagi Makanan untuk Sesama</h3>

            <p>
                Bantu menyediakan makanan bagi masyarakat
                yang membutuhkan.
            </p>

            <div class="progress-info">
                <strong>Rp3.000.000</strong>
                <span>Target Rp8.000.000</span>
            </div>

            <div class="progress-bar">
                <div class="progress-fill" style="width:37.5%"></div>
            </div>

            <div class="campaign-footer">
                <small>Donasi terkumpul 37,5%</small>
                <a href="{{ route('detail-kampanye') }}" class="donate-btn">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="campaign-empty" id="emptyCampaign">
        Kampanye tidak ditemukan.
    </div>

</div>

<script>
    let selectedCategory = 'semua';

    function filterCampaigns() {
        const search = document.getElementById('searchCampaign')
            .value.toLowerCase();

        const cards = document.querySelectorAll('.campaign-card');
        let visible = 0;

        cards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const category = card.dataset.category;

            const matchSearch = title.includes(search);
            const matchCategory = selectedCategory === 'semua' ||
                category === selectedCategory;

            const show = matchSearch && matchCategory;

            card.style.display = show ? 'block' : 'none';

            if (show) visible++;
        });

        document.getElementById('emptyCampaign').style.display =
            visible === 0 ? 'block' : 'none';
    }

    function filterCategory(category, button) {
        selectedCategory = category;

        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        button.classList.add('active');
        filterCampaigns();
    }

    document.getElementById('searchCampaign').addEventListener(
        'keyup',
        filterCampaigns
    );
</script>

@endsection
