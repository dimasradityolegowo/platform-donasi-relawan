<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesOwnCampaigns;
use App\Models\VolunteerRegistration;
use Illuminate\Support\Facades\Auth;

class CampaignerRegistrationController extends Controller
{
    use ManagesOwnCampaigns;

    public function index()
    {
        $registrations = VolunteerRegistration::with(['user', 'campaign'])
            ->whereIn('campaign_id', $this->ownedCampaignIds())
            ->latest()
            ->get();

        $pending   = $registrations->where('status', 'pending');
        $processed = $registrations->where('status', '!=', 'pending');

        return view('campaigner.relawan.pendaftaran.index', compact('pending', 'processed'));
    }

    public function approve(VolunteerRegistration $registration)
    {
        return $this->review($registration, 'approved', 'Pendaftaran disetujui.');
    }

    public function reject(VolunteerRegistration $registration)
    {
        return $this->review($registration, 'rejected', 'Pendaftaran ditolak.');
    }

    private function review(VolunteerRegistration $registration, string $status, string $message)
    {
        $this->authorizeOwnedCampaign($registration->campaign_id);

        if ($registration->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $registration->status      = $status;
        $registration->reviewed_by = Auth::id();
        $registration->reviewed_at = now();
        $registration->save();

        return back()->with('success', $message);
    }
}
