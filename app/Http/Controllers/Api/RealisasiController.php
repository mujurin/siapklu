<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Realisasi;
use App\Models\RealisasiDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RealisasiController extends Controller
{
    public function bagian()
    {
        $data = Realisasi::all();
        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,

            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],

            ];
        }
        return response()->json($out);
    }

    public function bagian_detail(Request $request)
    {
        $data = Realisasi::with('kegiatan.kegiatanSub')
            ->where('id', $request->id)
            ->first();

        if (!empty($data)) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,

            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],

            ];
        }
        return response()->json($out);
    }

    public function bagian_detail_excel(Request $request)
    {
        $year = Carbon::now()->year;
        $cek = RealisasiDetail::with('realisasi')
            ->where('id_realisasi', $request->id)
            ->where('tahun', $year)
            ->groupBy('bulan')
            ->get();

        $data = [];
        foreach ($cek as $val) {
            $path = asset('/realisasi/'.$val->file);
            $data[] = array(
                'bulan' => $val->bulan,
                'file' => $path
            );
        }

        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,

            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],

            ];
        }
        return response()->json($out);
    }
}
