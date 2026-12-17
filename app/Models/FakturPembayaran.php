<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FakturPembayaran extends Model
{
    protected $fillable = [
        'faktur_id',
        'tanggal_pembayaran',
        'nominal',
        'metode_bayar',
    ];

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }
}
