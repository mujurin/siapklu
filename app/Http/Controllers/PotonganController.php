<?php

namespace App\Http\Controllers;

use App\Exports\PotTunkinExport;
use App\Imports\PotonganImport;
use App\Models\Potongan;
use App\Models\PotonganGajiKat;
use App\Models\PotonganTunkin;
use App\Models\Tunkin;
use Carbon\Carbon;
use App\Models\Gaji;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PotGajiExport;

class PotonganController extends Controller
{
    public function index()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $data = Potongan::selectRaw('sum(jumlah) as total, bulan, tahun, jenis_pot')
            ->groupBy('bulan', 'tahun', 'jenis_pot')
            ->orderBy('id', 'desc')
            ->get();

        $dataJlhPot = Potongan::selectRaw('sum(jumlah) as total, bulan, tahun')->where('tahun', $year)
            ->groupBy('bulan', 'tahun')->orderBy('id', 'asc')->get();


        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));

        $jenisPot = PotonganGajiKat::orderBy('id', 'desc')->get();

        return view('Backend.Potongan.index', [
            'data' => $data,
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
            'jenisPot' => $jenisPot,
            'dataJlhPot' => $dataJlhPot,
        ]);
    }

    public function importPotongan(Request $req)
    {
        $req->validate([
            'bulan' => 'required',
            'tahun' => 'required',
            'jenis_pot' => 'required',
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $bulan = $req->bulan;
        $tahun = $req->tahun;
        $jenis_pot = $req->jenis_pot;
        $save = Excel::import(new PotonganImport($bulan, $tahun, $jenis_pot), $req->file);
        if ($save) {
            return back()->with('success', 'data berhasil di import');
        } else {
            return back()->with('error', 'data gagal di import');

        }
    }

    public function delete($bulan, $tahun, $jenis_pot)
    {
        $hapus = Potongan::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('jenis_pot', $jenis_pot)
            ->delete();
        if ($hapus) {
            return back()->with('success', 'Hapus potongan berhasil');
        } else {
            return back()->with('error', 'Hapus potongan di gagal');
        }


    }

    public function unduh() {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));
        return view('Backend.Potongan.download_pot_gaji_kom', [
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
        ]);
    }

    public function unduhact(Request $request) {
        $dataPotongan = DB::select(DB::raw("
                    SELECT anggota.nmpeg, anggota.nip, potongan.jenis_pot, potongan.jumlah, anggota.rekening
                    FROM potongan
                    JOIN anggota ON potongan.nip = anggota.nip
                    WHERE potongan.bulan = '$request->bulan'
                    AND potongan.tahun = '$request->tahun'
                    ORDER BY potongan.nip asc;
                "));

        $jenisPotongan = Potongan::select('jenis_pot')
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->groupBy('jenis_pot')
            ->get();

        $potGrouping = [];
        $potGroupingNama = [];
        foreach($jenisPotongan as $item) {
            $potGroupingNama[] = $item->jenis_pot;
            $potGrouping[$item->jenis_pot] = 0;
        }

        $dataGrouping = [];
        foreach($dataPotongan as $key => $item) {
            $dataGrouping[$item->nip.'/'.$item->nmpeg.'/'.$item->rekening][] = array(
                'jenis_pot' => $item->jenis_pot,
                'jumlah' => (int)$item->jumlah
            );
        }

        foreach($dataGrouping as $key => $item) {
            $dataGrouping[$key]= array_merge($potGrouping,array_column($item, 'jumlah', 'jenis_pot'));
        }

        if (count($dataPotongan) > 0) {
            return Excel::download(new PotGajiExport($potGroupingNama, $dataGrouping), 'Potongan Gaji '.$request->bulan.'-'.$request->tahun.'.xlsx');
        } else {
            return back()->with('error', 'Data pada bulan yang dipilih belum ada');
        }
    }
}
