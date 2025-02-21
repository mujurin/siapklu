<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPinjaman extends Model
{
    use HasFactory;
    protected $table="logpengajuan";
    protected $fillable=["idPinjaman","tgl","jumlahPermohonan","jumPengajuan","status","jumAcc"];

    function peminjaman() {
        return $this->belongsTo(Pinjaman::class,"idPinjaman","id");
    }
}