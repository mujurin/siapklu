<?php

namespace App\Http\Controllers;

use App\Imports\BukuKasImport;
use App\Imports\PotonganImport;
use App\Models\BukuKas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BukuKasController extends Controller
{
    public function index()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $data = BukuKas::select('bulan', 'tahun', 'bank_rek', 'saldo')
            ->where('uraian', 'like', '%saldo awal%')
            ->groupBy('bulan', 'tahun')
            ->orderBy('bulan', 'desc')
            ->orderBy('tahun', 'desc')
            ->get();

        $getBankRek = BukuKas::select('bank_rek')->where('bulan', $month)->where('tahun', $year)->first();
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));

        return view('Backend.Buku_kas.index', [
            'data' => $data,
            'bank' => $getBankRek,
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
        ]);
    }

    public function importBukuKas(Request $req)
    {
        $req->validate([
            'bulan' => 'required',
            'tahun' => 'required',
            'bank_rek' => 'required',
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $bulan = $req->bulan;
        $tahun = $req->tahun;
        $bank_rek = $req->bank_rek;

        $cekKas = BukuKas::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();
        if ($cekKas == null) {
            $save = Excel::import(new BukuKasImport($bulan, $tahun, $bank_rek), $req->file);
            if ($save) {
                return back()->with('success', 'Data berhasil di import');
            } else {
                return back()->with('error', 'Data gagal di import');

            }
        } else {
            return back()->with('error', 'Data untuk bulan tersebut sudah diimport');
        }

    }

    public function bukasDetail($bulan, $tahun) {
        $data = BukuKas::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('id', 'asc')
            ->get();

        $monthToWord = date('F', mktime(0, 0, 0, $bulan, 1));

        return view('Backend.Buku_kas.detail', [
            'data' => $data,
            'bulan' => $monthToWord,
            'tahun' => $tahun,
        ]);
    }

    public function delete($bulan, $tahun) {
        $hapus = BukuKas::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->delete();
        if ($hapus) {
            return back()->with('success', 'Hapus buku kas berhasil');
        } else {
            return back()->with('error', 'Hapus buku kas gagal');
        }
    }
}
