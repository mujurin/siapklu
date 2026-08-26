<?php

namespace App\Http\Controllers;

use App\Imports\PotonganTunkinImport;
use App\Models\PotonganKat;
use App\Models\PotonganTunkin;
use App\Models\Tunkin;
use App\Exports\PotTunkinExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class PotonganTunkinController extends Controller
{
    public function index()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $data = PotonganTunkin::selectRaw('sum(jumlah) as total, bulan, tahun, jenis_pot')
            ->groupBy('bulan', 'tahun', 'jenis_pot')->orderBy('id', 'desc')->get();

        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));

        $jenisPot = PotonganKat::orderBy('id', 'desc')->get();

        $dataJlhPot = PotonganTunkin::selectRaw('sum(jumlah) as total, bulan, tahun')->where('tahun', $year)
            ->groupBy('bulan', 'tahun')->orderBy('bulan', 'asc')->get();

        return view('Backend.Potongan_tunkin.index', [
            'data' => $data,
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
            'jenisPot' => $jenisPot,
            'dataJlhPot' => $dataJlhPot,
        ]);
    }

    public function importPotonganTunkin(Request $req)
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
        $save = Excel::import(new PotonganTunkinImport($bulan, $tahun, $jenis_pot), $req->file);
        if ($save) {
            return back()->with('success', 'data berhasil di import');
        } else {
            return back()->with('error', 'data gagal di import');

        }
    }

    public function delete($bulan, $tahun, $jenis_pot)
    {
        $hapus = PotonganTunkin::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('jenis_pot', $jenis_pot)
            ->delete();

        if ($hapus) {
            return back()->with('success', 'Hapus potongan berhasil');
        } else {
            return back()->with('error', 'Hapus potongan di gagal');
        }


    }

    public function unduh()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));
        return view('Backend.Potongan_tunkin.download_pot_kom', [
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
        ]);
    }

    public function unduhact(Request $request)
    {
        $dataPotongan = DB::select(DB::raw("
                    SELECT anggota.nmpeg, anggota.nip, potongan_tunkin.jenis_pot, potongan_tunkin.jumlah, anggota.rekening
                    FROM potongan_tunkin
                    JOIN anggota ON potongan_tunkin.nip = anggota.nip
                    WHERE potongan_tunkin.bulan = '$request->bulan'
                    AND potongan_tunkin.tahun = '$request->tahun'
                    AND potongan_tunkin.nip = '82061271'
                    ORDER BY potongan_tunkin.nip asc;
                "));
                
        $paramBulan = $request->bulan;
        $paramTahun = $request->tahun;
        $semua = Tunkin::with('anggota.pangkat')
            ->with(['potongan_tunkin' => function ($query) use ($paramBulan, $paramTahun) {
                $query->where('bulan', $paramBulan)->where('tahun', $paramTahun);
            }])
            ->where('bulan', $paramBulan)
            ->where('tahun', $request->tahun)
            ->orderBy('nip', 'asc')
            ->get();
             
        $jenisPotongan = PotonganTunkin::select('jenis_pot')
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
        foreach($semua as $key => $item) {
            // TAMBAHKAN PENGECEKAN INI
            if ($item->anggota) { 
                if(count($item->potongan_tunkin) > 0) {
                    foreach($item->potongan_tunkin as $hut) {
                        // Kode aman karena sudah dipastikan $item->anggota tidak null
                        $dataGrouping[$item->anggota->nip.'/'.$item->anggota->nmpeg.'/'.$item->anggota->rekening.'/'.$item->jumlah][] = array(
                            'jenis_pot' => $hut->jenis_pot,
                            'jumlah' => (int)$hut->jumlah
                        );
                    }
                } else {
                    foreach($potGroupingNama as $kos) {
                        // Kode aman karena sudah dipastikan $item->anggota tidak null
                        $dataGrouping[$item->anggota->nip.'/'.$item->anggota->nmpeg.'/'.$item->anggota->rekening.'/'.$item->jumlah][] = array(
                            'jenis_pot' => $kos,
                            'jumlah' => 0
                        );
                    }
                }
            }
            // Jika $item->anggota null, item ini akan dilewati dan tidak menyebabkan error.
        }
        
        foreach($dataGrouping as $key => $item) {
            $pisah = explode( '/', $key);
            $totalTunkin = $pisah[3];

            $dataGrouping[$key]= array_merge($potGrouping,array_column($item, 'jumlah', 'jenis_pot'));
            $dataGrouping[$key]['TOTAL_TUNKIN'] = (int)$totalTunkin;
        }

        if (count($dataPotongan) > 0) {
            return Excel::download(new PotTunkinExport($potGroupingNama, $dataGrouping), 'Potongan Tunkin '.$request->bulan.'-'.$request->tahun.'.xlsx');
        } else {
            return back()->with('error', 'Data pada bulan yang dipilih belum ada');
        }

    }
}
