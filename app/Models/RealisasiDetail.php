<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealisasiDetail extends Model
{
    use HasFactory;
    protected $table = "realisasi_detail";
    protected $fillable = [
        'id_realisasi',
        'jumlah',
    ];

    public function realisasi()
    {
        return $this->hasOne('App\Models\Realisasi', 'id', 'id_realisasi');
    }

}
