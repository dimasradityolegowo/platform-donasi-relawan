<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

trait ManagesOwnCampaigns
{
    /**
     * Nama kolom pemilik kampanye di tabel campaigns (milik Dana).
     * SESUAIKAN kalau berbeda, misalnya 'campaigner_id'.
     */
    protected function campaignOwnerColumn(): string
    {
        return 'user_id';
    }

    protected function ownedCampaigns()
    {
        return Campaign::where($this->campaignOwnerColumn(), Auth::id())->get();
    }

    protected function ownedCampaignIds()
    {
        return Campaign::where($this->campaignOwnerColumn(), Auth::id())->pluck('id');
    }

    protected function authorizeOwnedCampaign($campaignId): void
    {
        abort_unless($this->ownedCampaignIds()->contains((int) $campaignId), 403);
    }
}
