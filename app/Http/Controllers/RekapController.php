<?php

namespace App\Http\Controllers;

use App\Models\ItemTransaksiBarang;
use App\Models\Pinjaman;
use App\Models\Barang;
use App\Models\TransaksiBarang;
use App\Models\Angsuran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\LogPinjaman;
use App\Models\Mutasi;
use App\Models\Saldo;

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

        $saldo = Saldo::first()->saldo;

        //debit 
        $dataDebit = Mutasi::where('status','keluar')
        ->whereMonth('created_at', $bulanIni)
        ->whereYear('created_at', $tahunIni)
        ->latest()->get();
        
        $dataKredit = Mutasi::where('status','masuk')
        ->whereMonth('created_at', $bulanIni)
        ->whereYear('created_at', $tahunIni)
        ->latest()->get();

        //hitung debit bulan ini
        $debitBulanIni = Mutasi::where('status','keluar')
        ->whereMonth('created_at', $bulanIni)
        ->whereYear('created_at', $tahunIni)
        ->sum('jumlah');

        //hitung kredit bulan ini
        $kreditBulanIni = Mutasi::where('status','masuk')
        ->whereMonth('created_at', $bulanIni)
        ->whereYear('created_at', $tahunIni)
        ->sum('jumlah');
        

        return view('Backend.koprasi.report.rekap',[
            "namaBulan"=>$namaBulan,
            'dataGab'=>$dataGabungan2,
            'permohonan'=>$permohonan,
            'acc'=>$pinjaman,
            "totalPenjualan"=>formatRupiah($penjualan),
            "totalItem"=>$itemTerjual,
            "saldo"=>$saldo,
            "dataDebit"=>$dataDebit,
            "dataKredit"=>$dataKredit,
            "debitBulanIni"=>$debitBulanIni,
            "kreditBulanIni"=>$kreditBulanIni
        ]);
    }

    public function storeMutasi(Request $request)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:masuk,keluar',
            'jumlah' => 'required|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $jumlahNominal=str_replace(".", "", $request->jumlah);

        // Simpan data ke database
        $simpan = Mutasi::create([
            'status' => $request->status,
            'jumlah' => $jumlahNominal,
            'keterangan' => 'Input admin : '.$request->keterangan,
        ]);

        if ($simpan) {
            $saldo = Saldo::findOrFail(1);
            if ($request->status == 'masuk') {
                $saldo->saldo += $jumlahNominal;
            } else {
                $saldo->saldo -= $jumlahNominal;
            }
            $saldo->save();
        }

        return back()->with('success', 'Mutasi berhasil ditambahkan!');
    }
}