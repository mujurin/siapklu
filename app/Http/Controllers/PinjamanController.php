<?php

namespace App\Http\Controllers;

use App\Imports\BukuKasImport;
use App\Imports\PotonganImport;
use App\Models\Angsuran;
use App\Models\Barang;
use App\Models\LogPinjaman;
use App\Models\Pinjaman;
use App\Models\TransaksiBarang;
use App\Models\Saldo;
use App\Models\Mutasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    public function daftarPermohonanPinjaman()
    {
        $datas = Pinjaman::where("permohonan", "=", true)->orderBy('updated_at', 'asc')->get();
        return view('Backend.koprasi.peminjaman.permohonanPinjaman', compact("datas"));
    }

    public function daftarPinjaman()
    {
        $datas = Pinjaman::whereIn("status", ["process", "done"])->get();
        return view('Backend.koprasi.peminjaman.daftar_pinjaman', ["datas" => $datas]);
    }
    public function riwayatAngsuran($id)
    {
        $data = Pinjaman::find($id);
        $datas = Angsuran::where("idPinjaman", "=", $data->id)->get();
        $datass = LogPinjaman::where("idPinjaman", "=", $data->id)->get();
        return view('Backend.koprasi.peminjaman.riwayatSetoran', ["datas" => $datas, "data" => $data, "datass" => $datass]);
    }
    function show($id)
    {
        $data = Pinjaman::find($id);
        return view('Backend.koprasi.peminjaman.acc_permohonan', compact('data'));
    }
    function acc(Request $request, $id)
    {
        $request->validate([
            'JumlahNominal' => 'required',
            'tenor' => 'required',
            'status' => 'required',
        ]);
        $data = Pinjaman::with('anggota')->find($id);
        $jumlahNominal = str_replace(".", "", $request->JumlahNominal);
        if ($request->status == "1") {
            $sisa = cekSisaPinjaman($data);
            $total_tenor = $request->tenor + totalSisaSetoran($data);

            if ($sisa == 0) {
                $jasaPerBulan = $jumlahNominal * 0.01;
                $temp = $jumlahNominal + ($jasaPerBulan * $total_tenor);
            } else {
                $jasaPerBulan = ($sisa + $jumlahNominal) * 0.01;
                $temp = $jumlahNominal + $sisa + ($jasaPerBulan * $total_tenor);
            }

            $data->status = "process";
            $data->permohonan = false;
            $data->jumlahPinjaman = $temp;
            $data->tenor = $total_tenor;
            $data->kompensasi += 1;
            if ($data->save()) {
                $mutasi = Mutasi::create([
                    'status' => 'keluar',
                    'jumlah' => $jumlahNominal,
                    'keterangan' => 'Pemberian pinjaman kepada ' . $data->anggota->nmpeg . ', Sebesar Rp. ' . $jumlahNominal,
                ]);
                if ($mutasi) {
                    $saldo = Saldo::findOrFail(1);
                    $saldo->saldo -= $jumlahNominal;
                    $saldo->save();
                }
            }

            $log = new LogPinjaman;
            $log->idPinjaman = $data->id;
            $log->tgl = Carbon::now();
            $log->jumPengajuan = $data->jumlahPermohonan;
            $log->jumTerima = $jumlahNominal;
            $log->jumAcc = $temp;
            $log->status = "new";
            $log->save();

        } else {
            $data->permohonan = false;
            $data->save();
        }
        return redirect()->route('permohonan.index')->with('success', 'operation success');
    }
    function setor()
    {
        setor(94070287, 1212000, 2);
    }
}