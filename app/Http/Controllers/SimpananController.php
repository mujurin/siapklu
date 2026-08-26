<?php

namespace App\Http\Controllers;

use App\Models\Saldo;
use App\Models\Mutasi;
use App\Models\Simpanan;
use App\Models\PenarikanSimpanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SimpananImport;

class SimpananController extends Controller
{
    public function index()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $simpanan = Simpanan::select(
                        'anggota.nip',
                        'anggota.nmpeg',
                        DB::raw('SUM(simpanan.jumlah) as total_simpanan'),
                        DB::raw('COALESCE(penarikan_total.total_penarikan, 0) as total_penarikan'),
                        DB::raw('(SUM(simpanan.jumlah) - COALESCE(penarikan_total.total_penarikan, 0)) as saldo_akhir')
                    )
                    ->join('anggota', 'simpanan.nrp', '=', 'anggota.nip')
                    ->leftJoin(
                        DB::raw('(SELECT nrp, SUM(jumlah) as total_penarikan FROM penarikan_simpanan GROUP BY nrp) as penarikan_total'),
                        'simpanan.nrp', '=', 'penarikan_total.nrp'
                    )
                    ->groupBy('anggota.nip', 'anggota.nmpeg', 'penarikan_total.total_penarikan')
                    ->get();

        $dataJlhSim = Simpanan::selectRaw('sum(jumlah) as total, bulan, tahun')->where('tahun', $year)
         ->groupBy('bulan', 'tahun')->orderBy('id', 'asc')->get();

        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));
         
        return view('Backend.koprasi.simpanan.daftar_simpanan', [
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
            "simpanan"=>$simpanan,
            "dataJlhSim"=>$dataJlhSim
        ]);
    }

    public function detail($nrp) {
        $totalSimpanan = Simpanan::where('nrp', $nrp)->sum('jumlah');
        $totalTarik = PenarikanSimpanan::where('nrp', $nrp)->sum('jumlah');
        $data = Simpanan::with('anggota')->where('nrp', $nrp)->get();
        $penarikan = PenarikanSimpanan::where('nrp', $nrp)->latest()->get();
        return view('Backend.koprasi.simpanan.detail_simpanan', [
            'detail'=>$data,
            'totalSimpanan'=>$totalSimpanan-$totalTarik,
            'penarikan'=>$penarikan,
            'nrp' => $nrp
        ]);
    }

    public function importSimpanan(Request $req) {
        $req->validate([
            'bulan' => 'required',
            'tahun' => 'required',
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $bulan = $req->bulan;
        $tahun = $req->tahun;
        $jenis_pot = $req->jenis_pot;
        $save = Excel::import(new SimpananImport($bulan, $tahun), $req->file);
        if ($save) {
            return back()->with('success', 'data berhasil di import');
        } else {
            return back()->with('error', 'data gagal di import');

        }
    }

    public function tarikSimpanan($nrp, Request $req) {
        $req->validate([
            'jumlah' => 'required',
            'penanggung_jawab' => 'required',
        ]);
        //cek simpanan by nrp
        $simpananTotal = Simpanan::where('nrp', $nrp)->sum('jumlah');
        $totalTarik = PenarikanSimpanan::where('nrp', $nrp)->sum('jumlah');
        $simpanan = $simpananTotal - $totalTarik;
        $jumlahNominal=str_replace(".", "", $req->jumlah);
        
        if($simpanan > 0 && $simpanan >= $jumlahNominal) {
            $data = new PenarikanSimpanan;
            $data->nrp = $nrp;
            $data->jumlah = $jumlahNominal;
            $data->keterangan = $req->keterangan;
            $data->penanggung_jawab = $req->penanggung_jawab;
            if($data->save()) {
                $mutasi = Mutasi::create([
                    'status' => 'keluar',
                    'jumlah' => $jumlahNominal,
                    'keterangan' => 'Penarikan simpanan, nrp '.$nrp.', sejumlah '.$jumlahNominal.', pada '.Carbon::now(),
                ]);
                if($mutasi) {
                    $saldo = Saldo::findOrFail(1);
                    $saldo->saldo -= $jumlahNominal;
                    $saldo->save();
                }
            }
        } else {
            return back()->with('error', 'Jumlah simpanan yang anda tarik kosong atau melebihi simpanan anda');
        }

        return back()->with('success', 'Data berhasil diproses');
    }

    public function cetakSimpanan($id) {
        $data = PenarikanSimpanan::with('anggota')->where('id', $id)->first();
        return view('Backend.koprasi.simpanan.cetak_simpanan', ['data' => $data]);

    }
}
