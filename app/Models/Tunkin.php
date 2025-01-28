<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tunkin extends Model
{
    use HasFactory;
    protected $table = "tunkin";
    protected $fillable = [
        'nip',
        'jumlah',
    ];

    public function anggota()
    {
        return $this->hasOne('App\Models\Anggota', 'nip', 'nip');
    }

    public function potongan_tunkin()
    {
        return $this->hasMany('App\Models\PotonganTunkin', 'nip', 'nip');
    }
}

