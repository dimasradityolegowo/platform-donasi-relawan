<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesOwnCampaigns;
use App\Models\VolunteerRegistration;
use Illuminate\Http\Request;

class VolunteerDataController extends Controller
{
    use ManagesOwnCampaigns;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('cari', ''));

        $volunteers = VolunteerRegistration::with(['user', 'campaign'])
            ->whereIn('campaign_id', $this->ownedCampaignIds())
            ->when($search !== '', fn ($query) => $query->whereHas('user', fn ($user) => $user
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->latest()
            ->get();

        return view('campaigner.relawan.data.index', compact('volunteers', 'search'));
    }

    public function edit(VolunteerRegistration $registration)
    {
        $this->authorizeOwnedCampaign($registration->campaign_id);

        return view('campaigner.relawan.data.edit', compact('registration'));
    }

    public function update(Request $request, VolunteerRegistration $registration)
    {
        $this->authorizeOwnedCampaign($registration->campaign_id);

        $registration->update($request->validate([
            'phone'      => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'skills'     => ['nullable', 'string', 'max:255'],
            'motivation' => ['nullable', 'string', 'max:1000'],
        ]));

        return redirect()->route('campaigner.relawan.data.index')
            ->with('success', 'Data relawan diperbarui.');
    }

    public function destroy(VolunteerRegistration $registration)
    {
        $this->authorizeOwnedCampaign($registration->campaign_id);

        $registration->delete();

        return back()->with('success', 'Data relawan dihapus.');
    }
}
