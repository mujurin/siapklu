<?php

namespace App\Http\Controllers;

use App\Imports\TunkinImport;
use App\Models\Anggota;
use App\Models\PotonganKat;
use App\Models\PotonganTunkin;
use PDF;
use App\Models\Tunkin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TunkinController extends Controller
{
    public function index()
    {
        $month = Carbon::now()->format('n');
        $yearNow = Carbon::now()->year;
        $data = Tunkin::with('anggota')
            ->where('bulan', $month)
            ->orderBy('jumlah','desc')
            ->get();

        $ambilStatus = Tunkin::select('bulan', 'status')->where('tahun', $yearNow)->groupBy('bulan', 'status')->get();

        $year = Carbon::now()->year;
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));

        $ambilBulanLast = PotonganTunkin::latest('id')->first();
        $kirimBulan = ($ambilBulanLast == null ? 0 : $ambilBulanLast->bulan);
        $cekBalance = DB::select(DB::raw("
                SELECT g.nip, anggota.nmpeg, g.bulan, g.tahun, g.jumlah-p.jlhpot as total
                FROM tunkin AS g
                LEFT JOIN (
                    SELECT
                        SUM(jumlah) as jlhpot
                        ,nip
                    FROM potongan_tunkin
                    WHERE bulan = '$kirimBulan'
                    GROUP BY nip
                ) AS p ON g.nip = p.nip
                LEFT JOIN anggota ON g.nip = anggota.nip
                WHERE g.bulan = '$kirimBulan'
                AND g.tahun = '$year'
                AND g.jumlah < p.jlhpot
                GROUP BY g.bulan,p.jlhpot;
            "));

        return view('Backend.Tunkin.index', [
            'data' => $data,
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
            'balance' => $cekBalance,
            'statusTampil' => $ambilStatus,

        ]);
    }

    public function importTunkin(Request $req)
    {
        $req->validate([
            'bulan' => 'required',
            'tahun' => 'required',
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $bulan = $req->bulan;
        $tahun = $req->tahun;
        $save = Excel::import(new TunkinImport($bulan, $tahun), $req->file);
        if ($save) {
            return back()->with('success', 'Data berhasil di import');
        } else {
            return back()->with('error', 'Data gagal di import');

        }
    }

    public function detail($id)
    {
        $year = Carbon::now()->year;
        $namaAnggota = Anggota::where('nip', $id)->first()->nmpeg;
        $data = DB::select(DB::raw("
                SELECT g.nip, g.bulan, g.tahun,
                SUM(g.gjpokok+g.tjistri+g.tjanak+g.tlauk+g.tjupns+g.tjberas+g.pembul)-SUM(g.iwp+g.potswrum+g.bpjs) as pokok, p.jlhpot
                FROM `gaji` AS g
                LEFT JOIN (
                    SELECT
                        SUM(jumlah) as jlhpot
                        ,nip
                    FROM potongan
                    GROUP BY nip
                ) AS p ON g.nip = p.nip
                WHERE g.nip = '$id'
                AND g.tahun = '$year'
                GROUP BY g.bulan,p.jlhpot;
            "));

        return view('Backend.Gaji.detail', [
            'data' => $data,
            'nip' => $id,
            'nama' => $namaAnggota,
            'tahun' => $year
        ]);
    }

    public function rincian($id, $bulan, $tahun)
    {
        $data = Tunkin::with('anggota.pangkat')
            ->with(['potongan_tunkin' => function ($query) use($bulan) {
                $query->where('bulan', $bulan);
            }])
            ->where('nip', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        return view('Backend.Tunkin.rincian', [
            'data' => $data,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
    }

    public function cetak($id, $bulan, $tahun) {
        $tunkin = Tunkin::with('anggota.pangkat')
            ->with(['potongan_tunkin' => function ($query) use($bulan) {
                $query->where('bulan', $bulan);
            }])
            ->where('nip', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();
        $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();

        $data = array(
            'data' => $tunkin,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bendahara' => $bendahara,
        );

//                return view('Backend.Tunkin.cetak', [
//            'data' => $tunkin,
//            'bulan' => $bulan,
//            'tahun' => $tahun,
//            'bendahara' => $bendahara,
//        ]);

        $config = ['format' => 'A4-P', // Landscape
            // 'margin_top' => 0
        ];
        $pdf = PDF::loadview('Backend/Tunkin/cetak', $data, [], $config);
        $pdf->save(public_path('/cetak/' . 'Tunkin ' . $id.' Bulan '.$bulan . ' Tahun ' . $tahun . '.pdf'));
        $nama_file = 'Tunkin ' . $id.' Bulan '.$bulan . ' Tahun ' . $tahun . '.pdf';
        return $pdf->download($nama_file);
    }

    public function balance($nip, $bulan, $tahun) {
        $data = Tunkin::with('anggota.pangkat')
            ->with(['potongan_tunkin' => function ($query) use($bulan) {
                $query->where('bulan', $bulan);
            }])
            ->where('nip', $nip)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        return view('Backend.Tunkin.balance', [
            'data' => $data,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
    }

    public function saveBalance(Request $request) {
        $nip = $request->nip;
        foreach ($request->potongan as $key => $val) {
            PotonganTunkin::where('id', $key)
                ->where('nip', $nip)
                ->update([
                    'jumlah' => $val
                ]);
        }
        return redirect()->to('/tunkin')->with('success', 'Data berhasil di rubah');
    }

    public function potTunkin() {
        $data = PotonganKat::orderBy('id', 'desc')->get();
        return view('Backend.Potongan_tunkin.katpot', [
            'data' => $data,
        ]);
    }

    public function addpotTunkin(Request $request) {
        $cekNama = PotonganKat::where('nama', strtoupper($request->nama))->count();
        if ($cekNama > 0) {
            return back()->with('error', 'Gagal simpan data, karena jenis potongan sudah ada');
        } else {
            $add = PotonganKat::insert([
                'nama' => strtoupper($request->nama)
            ]);

            if ($add) {
                return back()->with('success', 'Berhasil simpan data');
            } else {
                return back()->with('error', 'Gagal simpan data');
            }
        }
    }

    public function unduh() {
        dd('ok bro tunggu besok saya kerjakan :D');
    }

    public function unduhtunkin() {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));
        return view('Backend.Tunkin.download', [
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
        ]);
    }

    public function unduhtunkinact(Request $request) {
        ini_set('max_execution_time', '300');
        ini_set("pcre.backtrack_limit", "5000000");
        // $bulan = '';
        // $cekPar = str_split($request->bulan);
        // if ($cekPar[0] !== 1) {
        //     $bulan = '0' . $cekPar[0];
        // } else {
        //     $bulan = $request->bulan;
        // }
        $paramBulan = $request->bulan;
        $semua = Tunkin::with('anggota.pangkat')
            ->with(['potongan_tunkin' => function ($query) use ($paramBulan) {
                $query->where('bulan', $paramBulan);
            }])
            ->where('bulan', $paramBulan)
            ->where('tahun', $request->tahun)
            ->orderBy('nip', 'asc')
            ->get();

        $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();

        $data = array(
            'datas' => $semua,
            'bulan' => $paramBulan,
            'tahun' => $request->tahun,
            'bendahara' => $bendahara,
        );

        $config = ['format' => 'A4-P', // Landscape
            // 'margin_top' => 0
        ];
        $pdf = PDF::loadview('Backend/Tunkin/download_kom', $data, [], $config);
        $nama_file = 'Kitir Tunkin Komulatif Bulan ' . $paramBulan . ' Tahun ' . $request->tahun . '.pdf';

        if (count($semua) > 0) {
            return $pdf->download($nama_file);
        } else {
            return back()->with('error', 'Data pada bulan yang dipilih belum ada');
        }
    }

    public function update_status($bulan) {
        $year = Carbon::now()->year;
        $updateStatus = Tunkin::where('bulan', $bulan)
                        ->where('tahun', $year)
                        ->update([
                            'status' => 'tampil'
                        ]);
        if($updateStatus) {
            return back()->with('success', 'Data berhasil ditampilkan di semua anggota');
        } else {
            return back()->with('error', 'Terjadi kesalahan pada saat update data');
        }
    }
}
