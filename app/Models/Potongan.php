<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Potongan extends Model
{
    protected $table = "potongan";
    public $timestamps = false;
    protected $primaryKey   = 'id';

    function gaji(){
		return $this->hasOne('App\Models\Anggota', 'nip', 'nip');
	}
}
