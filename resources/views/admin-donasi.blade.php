
@extends('layouts.app')

@section('content')

<style>
    .admin-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }

    .admin-header {
        margin-bottom: 25px;
    }

    .admin-header h1 {
        font-size: 28px;
        font-weight: bold;
        color: #166534;
    }

    .admin-header p {
        color: #64748b;
        margin-top: 8px;
    }

    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .btn-export {
        display: inline-block;
        padding: 11px 18px;
        background: #15803d;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-export:hover {
        background: #166534;
    }

    .donasi-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 3px 10px rgba(0,0,0,.04);
    }

    .donasi-card h3 {
        color: #166534;
        font-size: 19px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .donasi-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .donasi-info p {
        color: #475569;
        font-size: 14px;
    }

    .donasi-info strong {
        color: #1e293b;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .menunggu {
        background: #fef3c7;
        color: #92400e;
    }

    .diverifikasi {
        background: #dcfce7;
        color: #166534;
    }

    .ditolak {
        background: #fee2e2;
        color: #991b1b;
    }

    .proof-link {
        color: #15803d;
        text-decoration: underline;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-terima, .btn-tolak {
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-terima {
        background: #16a34a;
    }

    .btn-tolak {
        background: #dc2626;
    }

    .btn-terima:hover {
        background: #15803d;
    }

    .btn-tolak:hover {
        background: #b91c1c;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .back-button {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #16a34a;
        color: white;
        border-radius: 8px;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        .donasi-info {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="admin-container">

    <div class="admin-header">
        <h1>Verifikasi Donasi</h1>
        <p>Daftar seluruh donasi yang masuk ke platform.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="header-actions">
        <div>
            <strong>Data Donatur</strong>
            <p style="color: #64748b; font-size: 14px;">
                Total {{ $donasis->count() }} data donasi
            </p>
        </div>

        <a href="{{ route('admin.donasi.export') }}" class="btn-export">
            ↓ Export Data Donatur (Excel)
        </a>
    </div>

    @if($donasis->isEmpty())

        <div class="empty-state">
            <h3>Belum Ada Donasi</h3>
            <p>Belum ada donasi yang masuk.</p>
        </div>

    @else

        @foreach($donasis as $donasi)

            <div class="donasi-card">

                <h3>{{ $donasi->nama_kampanye }}</h3>

                <div class="donasi-info">

                    <p>
                        <strong>Nama Donatur:</strong><br>
                        {{ $donasi->nama_donatur }}
                    </p>

                    <p>
                        <strong>Nominal:</strong><br>
                        Rp {{ number_format($donasi->nominal, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Metode Pembayaran:</strong><br>
                        {{ $donasi->metode_pembayaran }}
                    </p>

                    <p>
                        <strong>Email Akun:</strong><br>
                        {{ $donasi->user->email ?? '-' }}
                    </p>

                    <p>
                        <strong>Tanggal Donasi:</strong><br>
                        {{ $donasi->created_at->format('d M Y, H:i') }}
                    </p>

                    <p>
                        <strong>Status:</strong><br>

                        @if($donasi->status == 'menunggu')
                            <span class="status menunggu">
                                Menunggu Verifikasi
                            </span>
                        @elseif($donasi->status == 'diverifikasi')
                            <span class="status diverifikasi">
                                Diverifikasi
                            </span>
                        @elseif($donasi->status == 'ditolak')
                            <span class="status ditolak">
                                Ditolak
                            </span>
                        @endif
                    </p>

                    <p>
                        <strong>Bukti Transfer:</strong><br>
                        <a
                            href="{{ asset('storage/' . $donasi->bukti_transfer) }}"
                            target="_blank"
                            class="proof-link"
                        >
                            Lihat Bukti Transfer
                        </a>
                    </p>

                </div>

                @if($donasi->pesan)
                    <p style="margin-top: 15px; color: #475569;">
                        <strong>Pesan Donatur:</strong>
                        {{ $donasi->pesan }}
                    </p>
                @endif

                @if($donasi->status == 'menunggu')

                    <div class="action-buttons">

                        <form
                            action="{{ route('admin.donasi.verifikasi', $donasi->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menerima donasi ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn-terima">
                                ✓ Terima Donasi
                            </button>
                        </form>

                        <form
                            action="{{ route('admin.donasi.tolak', $donasi->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menolak donasi ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn-tolak">
                                ✕ Tolak Donasi
                            </button>
                        </form>

                    </div>

                @endif

            </div>

        @endforeach

    @endif

    <a href="{{ route('admin') }}" class="back-button">
        Kembali ke Dashboard Admin
    </a>

</div>

@endsection
