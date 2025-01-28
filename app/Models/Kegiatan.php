<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = "kegiatan";
    protected $fillable = [
        'id_realisasi',
        'tahun',
        'nama_kegiatan',
    ];

    public function kegiatanSub()
    {
        return $this->hasMany('App\Models\KegiatanSub', 'id_kegiatan', 'id');
    }
}
