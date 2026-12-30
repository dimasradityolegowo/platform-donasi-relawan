<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivitySchedule extends Model
{
    protected $fillable = ['campaign_id', 'title', 'description', 'location', 'starts_at', 'ends_at'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function campaign() { return $this->belongsTo(Campaign::class); }
    public function documentations() { return $this->hasMany(Documentation::class); }
}
