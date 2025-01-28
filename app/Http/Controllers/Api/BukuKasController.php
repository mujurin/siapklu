<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BukuKas;
use Illuminate\Http\Request;

class BukuKasController extends Controller
{
    public function getBukuKasByBulan(Request $request) {
        $data = BukuKas::select('bulan', 'tahun', 'bank_rek')->groupBy('bulan', 'tahun')->orderBy('bulan', 'desc')->orderBy('tahun', 'desc')->get();
        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "Berikut list data by bulan",
                "data" => $data
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "Tidak ada data buku kas",
                "data" => []
            ];
        }

        return response()->json($out);
    }

    public function detailBukuKas(Request $request) {
        $data = BukuKas::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->orderBy('id', 'asc')
            ->get();

        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "Berikut data rincian",
                "data" => $data
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "Tidak ada data rincian",
                "data" => []
            ];
        }

        return response()->json($out);
    }
}
