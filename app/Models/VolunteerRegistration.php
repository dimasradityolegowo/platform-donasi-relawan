<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VolunteerRegistration extends Model
{
    // status, reviewed_by, reviewed_at sengaja tidak fillable
    protected $fillable = ['user_id', 'campaign_id', 'phone', 'skills', 'motivation'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function campaign() { return $this->belongsTo(Campaign::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function certificate() { return $this->hasOne(Certificate::class); }
}
