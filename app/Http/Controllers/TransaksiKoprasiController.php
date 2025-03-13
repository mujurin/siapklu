<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Mutasi;
use App\Models\Saldo;
use App\Models\ItemTransaksiBarang;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;

class TransaksiKoprasiController extends Controller
{ 
    public function index()
    {
        $datas=TransaksiBarang::paginate(10);
        return view('Backend.koprasi.transaksi.index', ['datas'=>$datas]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data=Barang::where('status','=','1')->where('stokBarang','>','0')->get();
        return view('Backend.koprasi.transaksi.addTransaksi', compact('data'));
    }
    public function store(Request $request)
    {
        // dd($request);
        $itemBarang=json_decode($request->dataBarang);
        $transaksi=new TransaksiBarang;
        $transaksi->tglTransaksi=$request->tgl;
        $transaksi->save();
        foreach ($itemBarang as $key => $value) {
            $catat = [];
            $barang=Barang::find($value[4]);
            $itemTransaksi=new ItemTransaksiBarang;
            $itemTransaksi->idBarang=$value[4];
            $itemTransaksi->idTransaksi=$transaksi->id;
            $itemTransaksi->qty=$value[2];
            $itemTransaksi->hargaModal=$barang->harga;
            $itemTransaksi->hargaJual=$barang->hargaJual;
            $itemTransaksi->save();
            $barang->stokBarang-=$value[2];
            if($barang->save()) {
                $mutasi = Mutasi::create([
                    'status' => 'masuk',
                    'jumlah' => $barang->hargaJual*$value[2],
                    'keterangan' => 'Penjualan Barang '.$barang->namaBarang.', Qty '.$value[2].', dengan Total Harga '.$barang->hargaJual*$value[2],
                ]);
                if($mutasi) {
                    $saldo = Saldo::findOrFail(1);
                    $saldo->saldo += $barang->hargaJual*$value[2];
                    $saldo->save();
                }
            }
        }
        return redirect()->route('transaksiKoprasi.index')->with('success', 'Berhasil Tambah Transaksi');
    }

    public function show($id)
    {
        $datas=TransaksiBarang::find($id);
        return view('Backend.koprasi.transaksi.detailTransaksi', ['datas'=>$datas]);
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }
    public function destroy($id)
    {
        //
    }
}