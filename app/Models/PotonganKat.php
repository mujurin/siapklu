<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotonganKat extends Model
{
    use HasFactory;
    protected $table = "pot_tukin_kat";
    protected $fillable = [
        'nama',
    ];
}
