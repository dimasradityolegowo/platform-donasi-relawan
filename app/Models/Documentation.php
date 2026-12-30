<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    protected $fillable = ['campaign_id', 'activity_schedule_id', 'uploaded_by', 'photo_path', 'caption'];

    public function campaign() { return $this->belongsTo(Campaign::class); }
    public function schedule() { return $this->belongsTo(ActivitySchedule::class, 'activity_schedule_id'); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
