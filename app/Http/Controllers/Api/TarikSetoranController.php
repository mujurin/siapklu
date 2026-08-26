<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\PotonganTunkin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarikSetoranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('n'));
        $tahun = $request->input('tahun', date('Y'));

        $data = collect();

        if ($request->has('bulan') && $request->has('tahun')) {
            $data = PotonganTunkin::with('anggota')
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('jenis_pot', 'KOPERASI POLRES')
                ->get();

            foreach ($data as $item) {
                $pinjaman = Pinjaman::where('nrp', $item->nip)
                    ->where('status', 'process')
                    ->first();

                if ($pinjaman) {
                    $cekAngsuran = Angsuran::where('idPinjaman', $pinjaman->id)
                        ->where('kompensasi', $pinjaman->kompensasi)
                        ->where('bulan', (int) $bulan)
                        ->first();

                    $item->is_synced = $cekAngsuran ? true : false;
                } else {
                    $item->is_synced = false;
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Data tarik setoran berhasil diambil',
            'data' => [
                'bulan' => (int) $bulan,
                'tahun' => (int) $tahun,
                'items' => $data,
            ],
        ]);
    }
}
