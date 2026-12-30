<?php

namespace App\Http\Controllers;

use App\Models\ActivitySchedule;
use App\Models\VolunteerRegistration;
use Illuminate\Support\Facades\Auth;

class ActivityScheduleController extends Controller
{
    public function index()
    {
        // Hanya kampanye yang pendaftarannya sudah disetujui
        $campaignIds = VolunteerRegistration::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->pluck('campaign_id');

        $schedules = ActivitySchedule::with('campaign')
            ->whereIn('campaign_id', $campaignIds)
            ->orderBy('starts_at')
            ->get();

        $upcoming = $schedules->filter(fn ($s) => $s->ends_at->isFuture())->values();
        $past     = $schedules->filter(fn ($s) => $s->ends_at->isPast())->sortByDesc('starts_at')->values();

        return view('relawan.jadwal.index', compact('upcoming', 'past'));
    }
}
