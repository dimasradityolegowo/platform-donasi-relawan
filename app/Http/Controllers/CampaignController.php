<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    public function index(Request $r)
    {
        $campaigns = Campaign::with('category')
            ->where('status', 'approved')
            ->when($r->q, fn ($x, $q) => $x->where('title', 'like', "%$q%"))
            ->when($r->category, fn ($x, $c) => $x->where('category_id', $c))
            ->when($r->time === 'active', fn ($x) => $x->whereDate('deadline', '>=', today()))
            ->when($r->time === 'ended', fn ($x) => $x->whereDate('deadline', '<', today()))
            ->latest()->paginate(9)->withQueryString();

        return view('campaigns.index', ['campaigns' => $campaigns, 'categories' => Category::orderBy('name')->get()]);
    }

    public function mine(Request $r)
    {
        $campaigns = Campaign::with('category')->where('user_id', $r->user()->id)->latest()->paginate(9);

        return view('campaigns.index', ['campaigns' => $campaigns, 'categories' => collect(), 'mine' => true]);
    }

    public function show(Request $r, Campaign $campaign)
    {
        abort_unless($campaign->status === 'approved' || $campaign->managedBy($r->user()), 404);

        return view('campaigns.show', compact('campaign'));
    }

    public function create(Request $r)
    {
        abort_unless(in_array($r->user()->role, ['admin', 'campaigner']), 403);

        return view('campaigns.form', ['campaign' => new Campaign, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        abort_unless(in_array($r->user()->role, ['admin', 'campaigner']), 403);
        $data = $this->validated($r, 'after:today');
        if ($r->hasFile('photo')) {
            $data['photo'] = $r->file('photo')->store('campaigns', 'public');
        }
        $campaign = new Campaign($data);
        $campaign->user_id = $r->user()->id;
        $campaign->save();

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Kampanye dikirim, menunggu persetujuan admin.');
    }

    public function edit(Request $r, Campaign $campaign)
    {
        abort_unless($campaign->managedBy($r->user()), 403);

        return view('campaigns.form', ['campaign' => $campaign, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $r, Campaign $campaign)
    {
        abort_unless($campaign->managedBy($r->user()), 403);
        $data = $this->validated($r, 'after_or_equal:2000-01-01');
        if ($r->hasFile('photo')) {
            if ($campaign->photo) Storage::disk('public')->delete($campaign->photo);
            $data['photo'] = $r->file('photo')->store('campaigns', 'public');
        }
        $campaign->fill($data);
        if ($campaign->status === 'rejected') $campaign->status = 'pending';
        $campaign->save();

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Perubahan disimpan.');
    }

    public function destroy(Request $r, Campaign $campaign)
    {
        abort_unless($campaign->managedBy($r->user()), 403);
        if ($campaign->collected_amount > 0) {
            return back()->with('error', 'Kampanye yang sudah menerima donasi tidak bisa dihapus.');
        }
        $campaign->delete();
        if ($campaign->photo) Storage::disk('public')->delete($campaign->photo);

        return redirect()->route('campaigns.mine')->with('success', 'Kampanye dihapus.');
    }

    public function storeUpdate(Request $r, Campaign $campaign)
    {
        abort_unless($campaign->managedBy($r->user()), 403);
        $campaign->updates()->create($r->validate(['title' => 'required|max:150', 'content' => 'required']));

        return back()->with('success', 'Perkembangan ditambahkan.');
    }

    private function validated(Request $r, string $deadlineRule): array
    {
        return $r->validate([
            'title' => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|min:20',
            'target_amount' => 'required|integer|min:10000',
            'deadline' => "required|date|$deadlineRule",
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}
