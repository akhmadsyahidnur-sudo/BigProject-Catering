<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = ['nama_pelanggan', 'no_telepon', 'alamat'];

    public function acaras()
    {
        return $this->hasMany(Acara::class);
    }
}