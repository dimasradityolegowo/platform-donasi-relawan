
@extends('layouts.app')

@section('content')
<style>
    .history-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
    }

    .history-header {
        margin-bottom: 25px;
    }

    .history-header h1 {
        color: #166534;
        font-size: 28px;
        font-weight: bold;
    }

    .history-header p {
        color: #64748b;
        margin-top: 8px;
    }

    .history-card {
        background: white;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 3px 10px rgba(0,0,0,.04);
    }

    .history-card h3 {
        font-size: 19px;
        font-weight: bold;
        color: #166534;
        margin-bottom: 12px;
    }

    .history-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .history-info p {
        color: #475569;
        font-size: 14px;
    }

    .history-info strong {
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

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .empty-state h3 {
        font-size: 20px;
        font-weight: bold;
        color: #334155;
        margin-bottom: 8px;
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
        .history-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="history-container">

    <div class="history-header">
        <h1>Riwayat Donasi</h1>
        <p>Daftar donasi yang pernah kamu kirimkan.</p>
    </div>

    @if($donasis->isEmpty())

        <div class="empty-state">
            <h3>Belum Ada Donasi</h3>
            <p>Kamu belum memiliki riwayat donasi.</p>

            <a href="{{ route('kampanye') }}" class="back-button">
                Lihat Kampanye
            </a>
        </div>

    @else

        @foreach($donasis as $donasi)
            <div class="history-card">

                <h3>{{ $donasi->nama_kampanye }}</h3>

                <div class="history-info">

                    <p>
                        <strong>Nama Donatur:</strong><br>
                        {{ $donasi->nama_donatur }}
                    </p>

                    <p>
                        <strong>Nominal Donasi:</strong><br>
                        Rp {{ number_format($donasi->nominal, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Metode Pembayaran:</strong><br>
                        {{ $donasi->metode_pembayaran }}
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
                        <strong>Pesan:</strong>
                        {{ $donasi->pesan }}
                    </p>
                @endif

            </div>
        @endforeach

    @endif

    <a href="{{ route('kampanye') }}" class="back-button">
        Kembali ke Kampanye
    </a>

</div>
@endsection
