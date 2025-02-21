<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $table="barang";
    protected $fillable = ['namaBarang','stokBarang','spesifikasi','image','harga','status','satuan','hargaJual'];

    function transaksiBarang() {
        return $this->hasMany(TransaksiBarang::class,"idBarang","id");
    }
}