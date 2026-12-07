<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    protected $fillable = ['pelanggan_id', 'nama_acara', 'tanggal_acara', 'lokasi'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}