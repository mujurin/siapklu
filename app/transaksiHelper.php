<?php

use App\Models\Angsuran;
use App\Models\Pinjaman;

    if (! function_exists('calculateTotalItems')) {
        function calculateTotalItems($items) {
            $total = 0;
            if (is_array($items) || is_object($items)) { 
                foreach ($items as $item) {
                    $quantity = $item->qty*$item->hargaJual;
                    $total += $quantity;
                }
            }
            return $total;
        }
    }
    if (! function_exists('calculateTotalModal')) {
        function calculateTotalModal($items) {
            $total = 0;
            if (is_array($items) || is_object($items)) { 
                foreach ($items as $item) {
                    $quantity = $item->qty*$item->hargaModal;
                    $total += $quantity;
                }
            }
            return $total;
        }
    }
    if (! function_exists('calculateItemsransaction')) {
        function calculateItemsransaction($items) {
            $total = 0;
            if (is_array($items) || is_object($items)) { 
                foreach ($items as $item) {
                    $quantity = $item->qty;
                    $total += $quantity;
                }
            }
            return $total;
        }
    }
    if (! function_exists('formatRupiah')) {
        function formatRupiah($angka, $prefix = 'Rp ', $suffix = '') {
            if (is_numeric($angka)) { // Pastikan input adalah angka
                $hasil_rupiah = $prefix . number_format($angka, 0, ',', '.') . $suffix;
                return $hasil_rupiah;
            } else {
                return "Invalid input"; // Atau nilai default lainnya
            }
        }
    }
    
    if (! function_exists('cekSisaPinjaman')) {
        function cekSisaPinjaman($items) {
            $totalPinjaman = $items["jumlahPinjaman"];
            if (is_array($items) || is_object($items)) { 
                $angsurans=Angsuran::where("idPinjaman","=",$items["id"])->where("kompensasi","=",$items["kompensasi"])->get();
                $temp=0;
                if($angsurans->count()>0){
                    foreach ($angsurans as $key =>$values) {
                        $temp += $values["jumlahAngsuran"];  
                    }
                }
                $totalPinjaman -= $temp;
            }
            return $totalPinjaman;
        }
    }

    if (! function_exists('totalSisaSetoran')) {
        function totalSisaSetoran($items) {
            $totalTenorPinjaman=$items['tenor'];
            $total=0;
            if (is_array($items) || is_object($items)) { 
                $total=Angsuran::where("idPinjaman","=",$items["id"])->where("kompensasi","=",$items["kompensasi"])->get()->count();
            }
            return $totalTenorPinjaman-$total;
        }
    }

    if (! function_exists('setor')) {
        function setor($nrp,$jumlahAngsuran,$bulan) {
         $pinjaman=Pinjaman::where("nrp","=",$nrp)->where("status","=","process")->first();
         if($pinjaman){
            if(($pinjaman['jumlahPinjaman']/$pinjaman['tenor'])==$jumlahAngsuran){
                $angsuran=new Angsuran;
                $angsuran->idPinjaman=$pinjaman->id;
                $angsuran->jumlahAngsuran=$jumlahAngsuran;
                $angsuran->bulan=$bulan;
                $angsuran->kompensasi=$pinjaman->kompensasi;
                $angsuran->save();

                $totAngsuran=Angsuran::where("idPinjaman","=",$pinjaman->id)->where("kompensasi","=",$pinjaman->kompensasi)->get();
                $temp=0;
                foreach($totAngsuran as $key => $value){
                $temp+=$value["jumlahAngsuran"];
                }
                if($pinjaman->jumlahPinjaman==$temp){
                $pinjaman->status="done";
                $pinjaman->permohonan=false;
                $pinjaman->save();
                }
            }else{
                return false;
            }
         }else{
            return false;
         }
         
        }
    }

    if (! function_exists('nama_bulan')) {
        function nama_bulan($angka)
        {
            $bulan = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];
    
            return isset($bulan[$angka]) ? $bulan[$angka] : null;
        }
    }
    

?>