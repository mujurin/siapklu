<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanSub extends Model
{
    use HasFactory;

    protected $table = "kegiatan_sub";
    protected $fillable = [
        'id_kegiatan',
        'nama_sub_kegiatan',
        'pagu',
        'ket',
        'jan',
        'feb',
        'mar',
        'apr',
        'may',
        'jun',
        'jul',
        'aug',
        'sep',
        'oct',
        'nov',
        'dec'
    ];
}
