<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Exports\DonaturExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DonasiController extends Controller
{
    // Menyimpan donasi
    public function store(Request $request)
    {
        $request->validate([
            'nama_donatur' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1000',
            'metode_pembayaran' => 'required|string',
            'pesan' => 'nullable|string',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bukti = $request->file('bukti_transfer')
            ->store('bukti-donasi', 'public');

        Donasi::create([
            'user_id' => auth()->id(),
            'nama_donatur' => $request->nama_donatur,
            'nama_kampanye' => 'Bantu Pendidikan Anak Kurang Mampu',
            'nominal' => $request->nominal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'pesan' => $request->pesan,
            'bukti_transfer' => $bukti,
            'status' => 'menunggu',
        ]);

        return redirect()->route('kampanye')
            ->with('success', 'Donasi berhasil dikirim dan menunggu verifikasi.');
    }

    // Riwayat donasi pengguna
    public function riwayat()
    {
        $donasis = Donasi::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('riwayat-donasi', compact('donasis'));
    }

    // Menampilkan semua donasi untuk admin
    public function index()
    {
        $donasis = Donasi::with('user')
            ->latest()
            ->get();

        return view('admin-donasi', compact('donasis'));
    }

    // Menerima donasi
    public function verifikasi($id)
    {
        $donasi = Donasi::findOrFail($id);

        if ($donasi->status !== 'menunggu') {
            return redirect()->route('admin.donasi')
                ->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $donasi->update([
            'status' => 'diverifikasi',
        ]);

        return redirect()->route('admin.donasi')
            ->with('success', 'Donasi berhasil diverifikasi.');
    }

    // Menolak donasi
    public function tolak($id)
    {
        $donasi = Donasi::findOrFail($id);

        if ($donasi->status !== 'menunggu') {
            return redirect()->route('admin.donasi')
                ->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        $donasi->update([
            'status' => 'ditolak',
        ]);

        return redirect()->route('admin.donasi')
            ->with('success', 'Donasi berhasil ditolak.');
    }

    // Export data donatur ke Excel
    public function export()
    {
        return Excel::download(
            new DonaturExport,
            'data-donatur.xlsx'
        );
    }
}
