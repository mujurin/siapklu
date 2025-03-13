<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Anggota;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use App\Models\Realisasi;

class DashboardController extends Controller
{
    public function index(){

        $month = Carbon::now()->format('n');
        $year = Carbon::now()->year;
        // $year = 2024;

        // $anggotaReset = Anggota::all();
        
        // foreach($anggotaReset as $item) {
        //     $agt = Anggota::where('nip',$item->nip)->first();
        //     $agt->password = Hash::make($item->nip);
        //     $agt->save();
        // }
        // dd('selesai');

        $berita = DB::select(DB::raw("
                        SELECT users.name, count(id_bagian) as total FROM blogs
                        JOIN users ON blogs.id_bagian = users.bagian
                        WHERE Year(blogs.created_at) = '$year'
                        AND blogs.id_bagian > 0
                        GROUP BY blogs.id_bagian
                        ORDER BY total desc;
                    "));

        $labelBerita = array();
        $dataBerita = array();

        foreach($berita as $val) {
            $labelBerita[] = strtoupper($val->name);
            $dataBerita[] = $val->total;
        }
        
        $semua = [];
        $bagian = Auth::user()->bagian;
        $isAdmin = Auth::user()->isAdmin;

        if ($isAdmin == 'admin' && $bagian == 0) {
            $semua = Realisasi::where('tahun', $year)->get();
        } else {
            $semua = Realisasi::where('id', '!=', $bagian)->where('tahun', $year)->get();
        }
        
        $labelRealisasi = array();
        $dataRealisasi = array();

        foreach($semua as $val) {
            $labelRealisasi[] = strtoupper($val->nama);
            $realisasi = ($val->realisasi == 0 ? 0 : ($val->realisasi/$val->anggaran)*100);
            $dataRealisasi[] = ($val->realisasi == 0 ? 0 : number_format(($realisasi > 100 ? 0 : $realisasi), 2));
        }
        
        return view('Backend.Dashboard.index',[
            'currentMonth' => $month,
            'currentYear' => $year,
            'nowYear' => Carbon::now()->year,
            'labelBerita' => $labelBerita,
            'dataBerita' => $dataBerita,
            'labelRealisasi' => $labelRealisasi,
            'dataRealisasi' => $dataRealisasi,
        ]);
    }

}
