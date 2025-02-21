<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;
    protected $table="pinjaman";
    protected $fillable=["nrp","jumlahPinjaman","jumlahPermohonan","tenor","status","permohonan","tenorPermohonan","kompensasi"];
    function angsuran() {
        return $this->hasMany(Angsuran::class,"idPinjaman","id");
    }
    function Anggota() {
        return $this->belongsTo(Anggota::class,"nrp","nip");
    }
    
    function logJJ() {
        return $this->hasmany(LogPinjaman::class,"idPinjaman","id");
    }
}