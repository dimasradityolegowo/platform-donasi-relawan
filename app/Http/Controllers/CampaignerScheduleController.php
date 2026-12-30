<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesOwnCampaigns;
use App\Models\ActivitySchedule;
use Illuminate\Http\Request;

class CampaignerScheduleController extends Controller
{
    use ManagesOwnCampaigns;

    public function index()
    {
        $campaigns = $this->ownedCampaigns();

        $schedules = ActivitySchedule::with('campaign')
            ->whereIn('campaign_id', $campaigns->pluck('id'))
            ->orderBy('starts_at')
            ->get();

        return view('campaigner.relawan.jadwal.index', compact('campaigns', 'schedules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'location'    => ['required', 'string', 'max:255'],
            'starts_at'   => ['required', 'date'],
            'ends_at'     => ['required', 'date', 'after:starts_at'],
        ]);

        $this->authorizeOwnedCampaign($data['campaign_id']);

        ActivitySchedule::create($data);

        return back()->with('success', 'Jadwal kegiatan ditambahkan.');
    }

    public function edit(ActivitySchedule $schedule)
    {
        $this->authorizeOwnedCampaign($schedule->campaign_id);

        $campaigns = $this->ownedCampaigns();

        return view('campaigner.relawan.jadwal.edit', compact('schedule', 'campaigns'));
    }

    public function update(Request $request, ActivitySchedule $schedule)
    {
        $this->authorizeOwnedCampaign($schedule->campaign_id);

        $data = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'location'    => ['required', 'string', 'max:255'],
            'starts_at'   => ['required', 'date'],
            'ends_at'     => ['required', 'date', 'after:starts_at'],
        ]);

        $this->authorizeOwnedCampaign($data['campaign_id']);

        $schedule->update($data);

        return redirect()->route('campaigner.relawan.jadwal.index')
            ->with('success', 'Jadwal kegiatan diperbarui.');
    }

    public function destroy(ActivitySchedule $schedule)
    {
        $this->authorizeOwnedCampaign($schedule->campaign_id);

        $schedule->delete();

        return back()->with('success', 'Jadwal kegiatan dihapus.');
    }
}
