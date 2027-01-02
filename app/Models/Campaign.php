<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = ['category_id', 'title', 'description', 'photo', 'target_amount', 'deadline'];
    protected $casts = ['deadline' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function updates() { return $this->hasMany(CampaignUpdate::class)->latest(); }

    public function progress(): int
    {
        return min(100, (int) floor($this->collected_amount / max(1, $this->target_amount) * 100));
    }

    public function managedBy(?User $u): bool
    {
        return $u && ($u->role === 'admin' || $u->id === $this->user_id);
    }
}
