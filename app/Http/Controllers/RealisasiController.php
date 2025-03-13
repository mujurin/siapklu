<?php

namespace App\Http\Controllers;

use App\Imports\PotonganImport;
use App\Imports\RealisasiDetailImport;
use App\Imports\RealisasiImport;
use App\Models\Kegiatan;
use App\Models\KegiatanSub;
use App\Models\Realisasi;
use App\Models\RealisasiDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RealisasiController extends Controller
{
    public function index()
    {
        $bagian = Auth::user()->bagian;
        $isAdmin = Auth::user()->isAdmin;
        $namaBagian = Auth::user()->name;
        $year = Carbon::now()->year;
        $data = [];
        $semua = [];

        if ($isAdmin == 'admin' && $bagian == 0) {
            $totalAnggaran = Realisasi::sum('anggaran');
            $semua = Realisasi::where('tahun', $year)->get();
        } else {
            $totalAnggaran = Realisasi::where('id_bag', $bagian)->where('tahun', $year)->sum('anggaran');
            $semua = Realisasi::where('id_bag', '!=', $bagian)->where('tahun', $year)->get();
            $data = Realisasi::where('id_bag', $bagian)->where('tahun', $year)->get();
        }

        $pagu = Realisasi::sum('anggaran');
        
        return view('Backend.Realisasi.index', [
            'totAnggaran' => $totalAnggaran,
            'data' => $data,
            'semua' => $semua,
            'isAdmin' => $isAdmin,
            'bagian' => $bagian,
            'namaBagian' => $namaBagian,
            'pagu' => $pagu
        ]);

    }

    public function rincian($id_bag)
    {
        $year = Carbon::now()->year;
        $bagian = Auth::user()->bagian;
        $data = Realisasi::with(['kegiatan' => function ($query) use ($year) {
            $query->where('tahun', $year);
        }, 'kegiatan.kegiatanSub'])
        ->where('id_bag', $id_bag)
        ->where('tahun', $year)
        ->first();

        $month = Carbon::now()->format('n');
        $monthToWord = date('F', mktime(0, 0, 0, $month, 1));

        $detailRealisasi = RealisasiDetail::where('id_realisasi', $id_bag)->where('tahun', $year)->get();

        return view('Backend.Realisasi.rincian', [
            'id' => $id_bag,
            'data' => $data,
            'dataDetail' => $detailRealisasi,
            'bagian' => $bagian,
            'currentMonth' => $month,
            'monthToWord' => $monthToWord,
        ]);
    }

    public function importRealisasi(Request $req, $id)
    {
        $req->validate([
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);
        $save = Excel::import(new RealisasiImport($id), $req->file);
        if ($save) {
            $bagian = Auth::user()->bagian;
            $cek = Kegiatan::select(DB::raw('SUM(kegiatan_sub.pagu) As anggaran'))
                ->join('kegiatan_sub', 'kegiatan.id', 'kegiatan_sub.id_kegiatan')
                ->where('kegiatan.id_realisasi', $bagian)
                ->where('kegiatan.tahun', Carbon::now()->year)
                ->first();
            $update = Realisasi::where('id_bag', $bagian)->where('tahun', Carbon::now()->year)->first();
            $update->anggaran = $cek['anggaran'];
            if ($update->save()) {
                return back()->with('success', 'Data berhasil di import');
            } else {
                return back()->with('error', 'Data berhasil di import, tapi gagal hitung pagu dipa');
            }
        } else {
            return back()->with('error', 'Data gagal di import');

        }
    }

    public function importRealisasiDetail(Request $req, $id)
    {
        $req->validate([
            'bulan' => 'required',
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);
        $getNamaSATBAG = Realisasi::where('id_bag', $id)->where('tahun', Carbon::now()->year)->first()->nama;
        $bulan = $req->bulan;
        $year = Carbon::now()->year;
        $file = $getNamaSATBAG . '-' . $bulan . '-' . $year . '.' . $req->file->getClientOriginalExtension();
        $pindah = $req->file->move(public_path('/realisasi'), $file);
        if ($pindah) {
            $cekData = RealisasiDetail::where('tahun', $year)
                ->where('bulan', $bulan)
                ->where('id_realisasi', $id)->count();
            if ($cekData > 0) {
                return back()->with('error', 'Data realisasi pada bulan tersebut sudah diinput');
            } else {
                $simpan = RealisasiDetail::insert([
                    'id_realisasi' => $id,
                    'tahun' => $year,
                    'bulan' => $bulan,
                    'jumlah' => $req->jumlah == 0 ? 0 : str_replace('.', '', $req->jumlah),
                    'file' => $file
                ]);
                if ($simpan) {
                    $jumlahRealisasi = RealisasiDetail::where('id_realisasi', $id)
                        ->where('tahun', $year)->sum('jumlah');
                    Realisasi::where('id', $id)
                        ->where('tahun', $year)
                        ->update([
                            'realisasi' => $jumlahRealisasi
                        ]);

                    return back()->with('success', 'Data dan bukti berhasil di simpan');
                } else {
                    return back()->with('error', 'Data gagal disimpan, namun bukti sudah terunggah');
                }
            }
        } else {
            return back()->with('error', 'Data dan bukti gagal disimpan');
        }
    }

    public function editRealisasiDetail($id, Request $req) {
        $data = KegiatanSub::find($id);
        $data->nama_sub_kegiatan = $req->kegiatan;
        $data->pagu = $req->pagu == 0 ? 0 : str_replace('.', '', $req->pagu);
        $data->jan = $req->jan == 0 ? 0 : str_replace('.', '', $req->jan);
        $data->feb = $req->feb == 0 ? 0 : str_replace('.', '', $req->feb);
        $data->mar = $req->mar == 0 ? 0 : str_replace('.', '', $req->mar);
        $data->apr = $req->apr == 0 ? 0 : str_replace('.', '', $req->apr);
        $data->may = $req->mei == 0 ? 0 : str_replace('.', '', $req->mei);
        $data->jun = $req->jun == 0 ? 0 : str_replace('.', '', $req->jun);
        $data->jul = $req->jul == 0 ? 0 : str_replace('.', '', $req->jul);
        $data->aug = $req->aug == 0 ? 0 : str_replace('.', '', $req->aug);
        $data->sep = $req->sep == 0 ? 0 : str_replace('.', '', $req->sep);
        $data->oct = $req->okt == 0 ? 0 : str_replace('.', '', $req->okt);
        $data->nov = $req->nov == 0 ? 0 : str_replace('.', '', $req->nov);
        $data->dec = $req->dec == 0 ? 0 : str_replace('.', '', $req->dec);

        if($data->save()) {
            return back()->with('success', 'Data berhasil dirubah');
        } else {
            return back()->with('success', 'Data gagal dirubah');
        }
    }

    public function deleteRealisasi($id)
    {
        $dataPot = RealisasiDetail::findOrFail($id);
        $realisasi = Realisasi::where('id', $dataPot->id_realisasi)->first();
        $sisaPotongan = $realisasi->realisasi - $dataPot->jumlah;
        $realisasi->realisasi = $sisaPotongan;
        if ($realisasi->save()) {
            $hapus = RealisasiDetail::where('id', $id)->delete();
            if ($hapus) {
                return back()->with('success', 'Data berhasil dihapus');
            } else {
                return back()->with('error', 'Data gagal dihapus');
            }
        } else {
            return back()->with('error', 'Data gagal dihapus, karena gagal potong pagu realisasi');
        }

    }

    public function copyRealisasiTahunBaru($tahun) {
        $data = Realisasi::where('tahun', $tahun)->get();
        if(count($data) > 0) {
            return back()->with('error', 'Data tahun ini sudah ada');
        } else {
            $pramTahun = $tahun-1;
            $copy = Realisasi::where('tahun', $pramTahun)->get();
            foreach ($copy as $data) {
                $newData = $data->replicate(); // Salin data
                $newData->tahun = Carbon::now()->year;
                $newData->anggaran = 0;
                $newData->realisasi = 0;
                $newData->save(); // Simpan data baru
            }
            return back()->with('success', 'Data berhasil dicopy');
        }
    }


}
