<?php

namespace App\Exports;

use App\Models\Donasi;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonaturExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Enumerable
    {
        return Donasi::with('user')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Donatur',
            'Email',
            'Nama Kampanye',
            'Nominal Donasi',
            'Metode Pembayaran',
            'Pesan',
            'Status',
            'Tanggal Donasi',
        ];
    }

    public function map($donasi): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $donasi->nama_donatur,
            $donasi->user->email ?? '-',
            $donasi->nama_kampanye,
            $donasi->nominal,
            $donasi->metode_pembayaran,
            $donasi->pesan ?? '-',
            $donasi->status,
            $donasi->created_at->format('d-m-Y H:i'),
        ];
    }
}
