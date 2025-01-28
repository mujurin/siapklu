<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = "anggota";
    protected $fillable = [
        'nip',
        'password',
        'nmpeg',
        'kdgol',
        'npwp',
        'nmrek',
        'nm_bank',
        'rekening',
    ];

    public function pangkat()
    {
        return $this->hasOne('App\Models\Pangkat', 'kdgol', 'kdgol');
    }
}
