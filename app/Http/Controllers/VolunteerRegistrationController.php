<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\VolunteerRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VolunteerRegistrationController extends Controller
{
    public function index()
    {
        $registrations = VolunteerRegistration::with('campaign')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('relawan.pendaftaran.index', compact('registrations'));
    }

    public function create(Campaign $campaign)
    {
        $sudahDaftar = VolunteerRegistration::where('user_id', Auth::id())
            ->where('campaign_id', $campaign->id)
            ->exists();

        if ($sudahDaftar) {
            return redirect()->route('relawan.pendaftaran.index')
                ->with('error', 'Kamu sudah mendaftar sebagai relawan di kampanye ini.');
        }

        return view('relawan.pendaftaran.create', compact('campaign'));
    }

    public function store(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'phone'      => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'skills'     => ['nullable', 'string', 'max:255'],
            'motivation' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex'    => 'Format nomor telepon tidak valid.',
        ]);

        $sudahDaftar = VolunteerRegistration::where('user_id', Auth::id())
            ->where('campaign_id', $campaign->id)
            ->exists();

        if ($sudahDaftar) {
            return redirect()->route('relawan.pendaftaran.index')
                ->with('error', 'Kamu sudah mendaftar sebagai relawan di kampanye ini.');
        }

        VolunteerRegistration::create($data + [
            'user_id'     => Auth::id(),
            'campaign_id' => $campaign->id,
        ]);

        return redirect()->route('relawan.pendaftaran.index')
            ->with('success', 'Pendaftaran terkirim. Tunggu persetujuan.');
    }
}
