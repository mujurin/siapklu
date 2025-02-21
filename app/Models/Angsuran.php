<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Angsuran extends Model
{
    use HasFactory;
    protected $table="angsuran";
    protected $fillable=["idPinjaman","jumlahAngsuran","bulan","kompensasi"];
    function pinjaman() {
        return $this->belongsTo(Pinjaman::class,"idPinjaman","id");
    }
}