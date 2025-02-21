<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemTransaksiBarang extends Model
{
    use HasFactory;
    protected $table="item_transaksi_barang";
    protected $fillable=["idBarang","idTransaksi","hargaModal","hatgaJual","qty"];
    function barang() {
        return $this->belongsTo(Barang::class,"idBarang","id");
    }
    function transaksi() {
        return $this->belongsTo(TransaksiBarang::class,"idTransaksi","id");
    }
}