<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesOwnCampaigns;
use App\Models\ActivitySchedule;
use App\Models\Documentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CampaignerDocumentationController extends Controller
{
    use ManagesOwnCampaigns;

    public function index()
    {
        $campaigns = $this->ownedCampaigns();

        $schedules = ActivitySchedule::whereIn('campaign_id', $campaigns->pluck('id'))
            ->orderBy('starts_at')
            ->get();

        $photos = Documentation::with(['campaign', 'schedule'])
            ->whereIn('campaign_id', $campaigns->pluck('id'))
            ->latest()
            ->get();

        return view('campaigner.relawan.dokumentasi.index', compact('campaigns', 'schedules', 'photos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campaign_id'          => ['required', 'integer'],
            'activity_schedule_id' => ['nullable', 'integer', 'exists:activity_schedules,id'],
            'caption'              => ['nullable', 'string', 'max:255'],
            'photo'                => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->authorizeOwnedCampaign($data['campaign_id']);

        // Kegiatan yang dipilih harus milik kampanye yang sama
        if (! empty($data['activity_schedule_id'])) {
            $cocok = ActivitySchedule::where('id', $data['activity_schedule_id'])
                ->where('campaign_id', $data['campaign_id'])
                ->exists();

            abort_unless($cocok, 422, 'Kegiatan tidak sesuai dengan kampanye.');
        }

        $path = $request->file('photo')->store('dokumentasi', 'public');

        Documentation::create([
            'campaign_id'          => $data['campaign_id'],
            'activity_schedule_id' => $data['activity_schedule_id'] ?? null,
            'uploaded_by'          => Auth::id(),
            'photo_path'           => $path,
            'caption'              => $data['caption'] ?? null,
        ]);

        return back()->with('success', 'Foto dokumentasi diunggah.');
    }

    public function destroy(Documentation $documentation)
    {
        $this->authorizeOwnedCampaign($documentation->campaign_id);

        Storage::disk('public')->delete($documentation->photo_path);
        $documentation->delete();

        return back()->with('success', 'Foto dihapus.');
    }
}
