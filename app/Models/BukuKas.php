<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuKas extends Model
{
    use HasFactory;

    protected $table = "buku_kas";
    protected $fillable = [
        'bulan',
        'tahun',
        'no_bk',
        'uraian',
        'debet',
        'kredit',
        'saldo',
        'debet_tunai',
        'kredit_tunai',
        'debet_bank',
        'kredit_bank',
    ];
}
