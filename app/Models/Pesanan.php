<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'acara_id',
        'menu_id',
        'kode_pesanan',
        'jumlah_porsi',
        'total_harga',
        'status',
    ];

    public function acara()
    {
        return $this->belongsTo(Acara::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}