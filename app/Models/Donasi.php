<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Donasi extends Model
{
    protected $fillable = [
        'user_id',
        'nama_donatur',
        'nama_kampanye',
        'nominal',
        'metode_pembayaran',
        'pesan',
        'bukti_transfer',
        'status',
    ];

    // Relasi donasi dengan pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
