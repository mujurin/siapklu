<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data input
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'nominPermohonan'=>'required',
            'tenor'=>'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors(),"status"=>false], 400);
        }
        $pinjaman=Pinjaman::where("nrp","=",$request->nrp)->where("status","=","process")->first();
        if($pinjaman){
            $pinjaman->jumlahPermohonan=$request->nominPermohonan;
            $pinjaman->permohonan=true;
            $pinjaman->save();
            return response()->json(['message' => 'Pengajuan Pinjaman Berhasil', "status"=>true], 201);
        }else{
            $pinjaman2=Pinjaman::where("nrp","=",$request->nrp)->where("status","=","new")->first();
            if($pinjaman2){
                $pinjaman2->jumlahPermohonan=$request->nominPermohonan;
                $pinjaman2->tenorPermohonan=$request->tenor;
                $pinjaman2->permohonan=true;
                $pinjaman2->save();
                return response()->json(['message' => 'Pengajuan Pinjaman Berhasil',"status"=>true], 201);
            }else{  
                $anggota=Anggota::where("nip","=",$request->nrp)->first();
                $peminjaman = Pinjaman::create([
                    'nrp' => $anggota->nip,
                    'jumlahPermohonan'=>$request->nominPermohonan,
                    'tenorPermohonan'=>$request->tenor
                ]);
            return response()->json(['message' => 'Pengajuan Pinjaman Berhasil',"status"=>true], 201);

            }
        }

        // Berikan respon sukses
    }
    function index(Request $request) {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $data=Pinjaman::where("nrp","=",$request->nrp)->where("status","=","process")->first();
        if($data){
            $totPinjaman=$data->jumlahPinjaman;
            $tenor=$data->tenor;
            $dataAngsuran=Angsuran::where("idPinjaman","=",$data->id)->get();
            if($data->permohonan==1){
                $dataRespon=["permohonan"=>true,"ajuanTenor"=>$data->tenorPermohonan,"ajuanPinjaman"=>$data->jumlahPermohonan,'totPinjaman' => $totPinjaman,"tenor"=>$tenor,"dataAngsuran"=>$dataAngsuran];
            }else{
                $dataRespon=["permohonan"=>false,"ajuanTenor"=>$data->tenorPermohonan,"ajuanPinjaman"=>$data->jumlahPermohonan,'totPinjaman' => $totPinjaman,"tenor"=>$tenor,"dataAngsuran"=>$dataAngsuran];
            }
            return response()->json(['message' => 'Data ditemukan', "data"=>$dataRespon], 201);

        }else{
            return response()->json(['message' => 'Data tidak ditemukan', 'data' => null], 404);
        }

    }
}