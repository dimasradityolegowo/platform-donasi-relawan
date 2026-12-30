<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\VolunteerRegistration;
use Illuminate\Support\Facades\Auth;

class DocumentationController extends Controller
{
    public function index()
    {
        // Hanya kampanye yang pendaftarannya sudah disetujui
        $campaignIds = VolunteerRegistration::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->pluck('campaign_id');

        $galleries = Documentation::with(['campaign', 'schedule'])
            ->whereIn('campaign_id', $campaignIds)
            ->latest()
            ->get()
            ->groupBy('campaign_id');

        return view('relawan.galeri.index', compact('galleries'));
    }
}
