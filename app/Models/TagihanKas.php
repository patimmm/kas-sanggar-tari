<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanKas extends Model
{
    protected $fillable = [
        'user_id', 'periode', 'nominal', 'status',
        'metode_pembayaran', 'bukti_bayar', 'tanggal_bayar', 'verified_at'
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}