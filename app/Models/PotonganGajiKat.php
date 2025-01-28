<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotonganGajiKat extends Model
{
    use HasFactory;
    protected $table = "pot_gaji_kat";
    protected $fillable = [
        'nama',
    ];
}
