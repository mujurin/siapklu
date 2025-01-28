<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    use HasFactory;
    protected $table = "gaji";
    protected $fillable = [
        'bulan',
        'tahun',
        'gjpokok',
        'tjistri',
        'tjanak',
        'tjupns',
        'tjstruk',
        'tjfungs',
        'tjdaerah',
        'tpolwan',
        'tjpencil',
        'pembul',
        'tjberas',
        'tjpph',
        'tlauk',
        'tbabin',
        'tsandi',
        'tbrevet',
        'tkhusus',
        'tbatas',
        'potkelbtj',
        'potpfk2',
        'potpfk10',
        'potpph',
        'iwp',
        'bpjs',
        'bpjs2',
        'potswrum',
        'potkelbtj1',
        'potlain',
        'bersih',
    ];

    public function potongan()
    {
        return $this->hasMany('App\Models\Potongan', 'nip', 'nip');
    }

    public function anggota()
    {
        return $this->hasOne('App\Models\Anggota', 'nip', 'nip');
    }
}
