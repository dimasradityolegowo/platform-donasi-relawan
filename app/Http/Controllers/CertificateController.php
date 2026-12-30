<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\VolunteerRegistration;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    // Kolom pemilik kampanye di tabel campaigns (konfirmasi ke Dana)
    private const OWNER = 'user_id';

    public function manage()
    {
        $registrations = VolunteerRegistration::with(['user', 'campaign'])
            ->where('status', 'approved')
            ->whereHas('campaign', fn ($q) => $q->where(self::OWNER, auth()->id()))
            ->latest()
            ->get();

        $certificates = Certificate::whereIn('volunteer_registration_id', $registrations->pluck('id'))
            ->get()
            ->keyBy('volunteer_registration_id');

        return view('campaigner.relawan.sertifikat', compact('registrations', 'certificates'));
    }

    public function store(VolunteerRegistration $registration)
    {
        abort_unless((int) $registration->campaign->{self::OWNER} === (int) auth()->id(), 403);
        abort_unless($registration->status === 'approved', 422, 'Pendaftaran belum disetujui.');

        Certificate::firstOrCreate(
            ['volunteer_registration_id' => $registration->id],
            [
                'number' => sprintf('SRT/%s/%05d', now()->format('Y'), $registration->id),
                'issued_at' => now(),
            ]
        );

        return back()->with('success', 'Sertifikat diterbitkan.');
    }

    public function index()
    {
        $certificates = Certificate::with('registration.campaign')
            ->whereHas('registration', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest('issued_at')
            ->get();

        return view('relawan.sertifikat.index', compact('certificates'));
    }

    public function download(Certificate $certificate)
    {
        abort_unless((int) $certificate->registration->user_id === (int) auth()->id(), 403);

        return Pdf::loadView('sertifikat.pdf', compact('certificate'))
            ->setPaper('a4', 'landscape')
            ->download('sertifikat-' . $certificate->id . '.pdf');
    }
}
