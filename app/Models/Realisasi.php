<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisasi extends Model
{
    use HasFactory;
    protected $table = "realisasi";
    protected $fillable = [
        'nama',
        'anggaran',
    ];

    public function user()
    {
        return $this->hasOne('App\Models\User', 'bagian', 'id_bag');
    }

    public function kegiatan()
    {
        return $this->hasMany('App\Models\Kegiatan', 'id_realisasi', 'id_bag');
    }

    public function realisasiDetail()
    {
        return $this->hasMany('App\Models\RealisasiDetail', 'id_realisasi', 'id_bag');
    }
}
