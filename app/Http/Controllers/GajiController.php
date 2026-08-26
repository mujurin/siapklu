<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pangkat;
use App\Models\Potongan;
use App\Models\PotonganGajiKat;
use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Imports\AnggotaImports;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDF;

class GajiController extends Controller
{

    public function index()
    {
        $data = Anggota::with('pangkat')->orderBy('kdgol', 'desc')->get();
        $pangkat = Pangkat::orderBy('kdgol', 'desc')->get();
        $yearNow = Carbon::now()->year;
        $monthNow = Carbon::now()->month;

        if ($monthNow == 12) {
            $ambilStatus = Gaji::select('tahun','bulan', 'status')->where('tahun', $yearNow)->groupBy('tahun', 'bulan', 'status')->get();
        } else {
            $ambilStatus = Gaji::select('tahun', 'bulan', 'status')->where('tahun', $yearNow)->groupBy('tahun', 'bulan', 'status')->get();
        }

        return view('Backend.Gaji.index', [
            'data' => $data,
            'pangkat' => $pangkat,
            'statusTampil' => $ambilStatus,
        ]);
    }

    public function importAnggota(Request $req)
    {
        $req->validate([
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $save = Excel::import(new AnggotaImports, $req->file);
        if ($save) {
            return back()->with('success', 'data berhasil di import');
        } else {
            return back()->with('error', 'data gagal di import');

        }
    }

    public function detail($id)
    {
        $year = Carbon::now()->year;
        $namaAnggota = Anggota::where('nip', $id)->first()->nmpeg;
        $data = DB::select(DB::raw("
                SELECT g.nip, g.bulan, g.tahun,
                SUM(g.gjpokok+g.tjistri+g.tjanak+g.tlauk+g.tjupns+g.tjberas+g.pembul+g.tbabin+g.tsandi+g.tjstruk+g.tjpph)-SUM(g.iwp+g.potswrum+g.bpjs+g.potpph) as pokok
                FROM `gaji` AS g
                WHERE g.nip = '$id'
                AND g.tahun = '$year'
                GROUP BY g.bulan;
            "));

        $bulan = '';
        foreach ($data as $key => $val) {
            $cekPar = str_split($val->bulan);
            if ($cekPar[0] == 0) {
                $bulan = $cekPar[1];
            } else {
                $bulan = $val->bulan;
            }
            $dataPot = Potongan::where('nip', $id)
                ->where('bulan', $bulan)
                ->where('tahun', $year)
                ->selectRaw('sum(jumlah) as jumlah_pot')
                ->groupBy('bulan')
                ->first();

            $data[$key]->potongan = (isset($dataPot) ? $dataPot->jumlah_pot : 0);
        }

        return view('Backend.Gaji.detail', [
            'data' => $data,
            'nip' => $id,
            'nama' => $namaAnggota,
            'tahun' => $year
        ]);
    }

    public function rincian($id, $bulan, $tahun)
    {
        $data = Gaji::with('anggota.pangkat')
            ->where('nip', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $Bulan = '';
        $cekPar = str_split($bulan);
        if ($cekPar[0] == 0) {
            $Bulan = $cekPar[1];
        } else {
            $Bulan = $bulan;
        }
        $dataPot = Potongan::where('nip', $id)
            ->where('bulan', $Bulan)
            ->where('tahun', $tahun)
            ->get();

        return view('Backend.Gaji.rincian', [
            'data' => $data,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'dataPot' => $dataPot,
        ]);
    }

    public function updateAnggota(Request $req)
    {
        $req->validate([
            'kdgol' => 'required',
            'nm_bank' => 'required',
            'rekening' => 'required',
            'password' => 'required',
        ]);

        $passwordNow = $req->password;
        if ($req->newpassword) {
            $passwordNow = Hash::make($req->newpassword);
        }

        $update = Anggota::where('nip', $req->nip)
            ->update([
                'kdgol' => $req->kdgol,
                'nm_bank' => $req->nm_bank,
                'rekening' => $req->rekening,
                'password' => $passwordNow,
            ]);

        if ($update) {
            return back()->with('success', 'Data berhasil diubah');
        } else {
            return back()->with('error', 'Data gagal diubah');

        }
    }

    public function cetak($id, $bulan, $tahun)
    {
        $Bulan = '';
        $cekPar = str_split($bulan);
        if ($cekPar[0] == 0) {
            $Bulan = $cekPar[1];
        } else {
            $Bulan = $bulan;
        }
        $gaji = Gaji::with('anggota.pangkat')
            ->with(['potongan' => function ($query) use ($Bulan, $tahun) {
                $query->where('bulan', $Bulan)->where('tahun', $tahun);
            }])
            ->where('nip', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();

        $data = array(
            'data' => $gaji,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bendahara' => $bendahara,
        );
//        return view('Backend.Gaji.cetak', [
//            'data' => $gaji,
//            'bulan' => $bulan,
//            'tahun' => $tahun,
//            'bendahara' => $bendahara,
//        ]);
        $config = ['format' => 'A4-P', // Landscape
            // 'margin_top' => 0
        ];
        $pdf = PDF::loadview('Backend/Gaji/cetak', $data, [], $config);
        $pdf->save(public_path('/cetak/' . 'Kitir Gaji ' . $id . ' Bulan ' . $bulan . ' Tahun ' . $tahun . '.pdf'));
        $nama_file = 'Kitir Gaji ' . $id . ' Bulan ' . $bulan . ' Tahun ' . $tahun . '.pdf';
        return $pdf->download($nama_file);
    }

    public function unduh()
    {
        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));
        return view('Backend.Gaji.download', [
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
        ]);
    }

    public function unduhact(Request $request)
    {
        ini_set('max_execution_time', '300');
        ini_set("pcre.backtrack_limit", "5000000");
        $bulan = '';

        $cekPar = str_split($request->bulan);
        if ($cekPar[0] !== 1 && count($cekPar) == 1) {
            $bulan = '0' . $cekPar[0];
        } else {
            $bulan = $request->bulan;
        }

        $paramBulan = $request->bulan;
        $paramTahun = $request->tahun;
        $semua = Gaji::with('anggota.pangkat')
            ->with(['potongan' => function ($query) use ($paramBulan, $paramTahun) {
                $query->where('bulan', $paramBulan)->where('tahun', $paramTahun);
            }])
            ->where('bulan', $bulan)
            ->where('tahun', $request->tahun)
            ->groupBY('nip')
            ->orderBy('nip', 'asc')
            ->get();

        $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();

        $data = array(
            'datas' => $semua,
            'bulan' => $bulan,
            'tahun' => $request->tahun,
            'bendahara' => $bendahara,
        );

        $config = ['format' => 'A4-P', // Landscape
            // 'margin_top' => 0
        ];
        $pdf = PDF::loadview('Backend/Gaji/download_kom', $data, [], $config);
        $nama_file = 'Kitir Gaji Komulatif Bulan ' . $bulan . ' Tahun ' . $request->tahun . '.pdf';

        if (count($semua) > 0) {
            return $pdf->download($nama_file);
        } else {
            return back()->with('error', 'Data pada bulan yang dipilih belum ada');
        }
    }

    public function potGaji() {
        $data = PotonganGajiKat::orderBy('id', 'desc')->get();
        return view('Backend.Potongan.katpot', [
            'data' => $data,
        ]);
    }

    public function addpotGaji(Request $request) {
        $cekNama = PotonganGajiKat::where('nama', strtoupper($request->nama))->count();
        if ($cekNama > 0) {
            return back()->with('error', 'Gagal simpan data, karena jenis potongan sudah ada');
        } else {
            $add = PotonganGajiKat::insert([
                'nama' => strtoupper($request->nama)
            ]);

            if ($add) {
                return back()->with('success', 'Berhasil simpan data');
            } else {
                return back()->with('error', 'Gagal simpan data');
            }
        }
    }

    public function update_status($bulan) {
        $year = Carbon::now()->year;
        $updateStatus = Gaji::where('bulan', $bulan)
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

    public function hapus_by_bulan_tahun($bulan, $tahun) {
        $hapus = Gaji::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->delete();
        if ($hapus) {
            return back()->with('success', 'Data berhasil dihapus');
        } else {
            return back()->with('error', 'Data gagal dihapus');
        }
    }
}


