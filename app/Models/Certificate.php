<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['volunteer_registration_id', 'certificate_number', 'issued_at'];

    protected $casts = ['issued_at' => 'datetime'];

    public function registration() { return $this->belongsTo(VolunteerRegistration::class, 'volunteer_registration_id'); }
}
