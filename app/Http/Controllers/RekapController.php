<?php

namespace App\Http\Controllers;

use App\Models\ItemTransaksiBarang;
use App\Models\Pinjaman;
use App\Models\TransaksiBarang;
use App\Models\Angsuran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\LogPinjaman;

class RekapController extends Controller
{
    function index()  {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $data = TransaksiBarang::whereMonth('created_at', $bulanIni)
                  ->whereYear('created_at', $tahunIni)
                  ->get();
        $permohonan= Pinjaman::where("permohonan","=","1")->count();
        $pinjaman= Pinjaman::where("status","=","process")->count();
        $penjualan=0;
        $itemTerjual=0;
        foreach($data as $key=>$value){
            $penjualan+=calculateTotalItems($value->itemTransaksi);
            $itemTerjual+=calculateItemsransaction($value->itemTransaksi);
        }
        $data = ItemTransaksiBarang::selectRaw('MONTH(created_at) as bulan, SUM(qty) as jumlah')
                  ->groupBy('bulan')
                  ->get();
        $namaBulan = ["january", "february", "march", "april", "may", "june","july", "august", "september", "october", "november", "december"];
        
        $dataGabungan2 = [];
        foreach ($namaBulan as $bulan) {
            $dataBulan = $data->firstWhere('bulan', array_search(strtolower($bulan), array_map('strtolower', $namaBulan)) + 1);
                if ($dataBulan) {
                    
                    $dataGabungan2[]=$dataBulan->jumlah;
                } else {
                    
                    $dataGabungan2[]=0;

                }
        }

        //debit 
        $dataDebit = LogPinjaman::with('peminjaman.Anggota')->get();
        // dd($dataDebit);

        //kredit = 
        $dataKredit = Angsuran::with('pinjaman.Anggota')->get();
        $dataKredit2 = TransaksiBarang::with('itemTransaksi')->get();
        foreach($dataKredit2 as $key => $value){
            dd($value->itemTransaksi);
        }
        return view('Backend.koprasi.report.rekap',[
            "namaBulan"=>$namaBulan,
            'dataGab'=>$dataGabungan2,
            'permohonan'=>$permohonan,
            'acc'=>$pinjaman,
            "totalPenjualan"=>formatRupiah($penjualan),
            "totalItem"=>$itemTerjual,
            "dataDebit"=>$dataDebit,
            "dataKredit"=>$dataKredit
        ]);
    }
}