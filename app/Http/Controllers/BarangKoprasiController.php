<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangKoprasiController extends Controller
{
    public function index()
    {
        $dataBarang=Barang::where('status','=','1')->paginate(20);
        return view('Backend.koprasi.barang.daftar_barang', compact('dataBarang'));
    }

    public function create()
    {
        return view('Backend.koprasi.barang.addBarang');
    }
    public function store(Request $request)
    {
        $request->validate([
            'namaBarang' => 'required',
            'stok' => 'required',
            'harga'=>'required',
            'satuan'=>'required'
        ]);
        $barang=new Barang;
        $barang->harga=$request->harga;
        $barang->satuan=$request->satuan;
        $barang->namaBarang=$request->namaBarang;
        $barang->hargaJual=$request->hargaJual;
        $barang->stokBarang=$request->stok;
        if (isset($request->image)) {
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);  
            $barang->image=$request->file('image')->store('koprasi-barang-images','public');
        }
        if (isset($request->keterangan)) {
            $desc=array_combine($request->keterangan,$request->nilai);
            $barang->spesifikasi=json_encode($desc);
        }
        $barang->save();
        return redirect()->route('barangKoprasi.index')->with('success', 'Berhasil Tambah data Barang');

    }
    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $barang = Barang::find($id);
        return view('Backend.koprasi.barang.editBarang', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $model = Barang::find($id);
        if ($model) {
            $model->stokBarang=$model->stokBarang+$request->qty;
            $model->save();
            return redirect()->route('barangKoprasi.index')->with('success', 'Berhasil Hapus data Barang');
        }
        
    }
    public function update2(Request $request, $id)
    {
        $barang = Barang::find($id);
        $request->validate([
            'namaBarang' => 'required',
            'stok' => 'required',
            'harga'=>'required',
            'satuan'=>'required'
        ]);
        $barang->harga=$request->harga;
        $barang->satuan=$request->satuan;
        $barang->namaBarang=$request->namaBarang;
        $barang->stokBarang=$request->stok;
        if (isset($request->image)) {
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);  
            $barang->image=$request->file('image')->store('koprasi-barang-images','public');
        }
        if (isset($request->keterangan)) {
            $desc=array_combine($request->keterangan,$request->nilai);
            $barang->spesifikasi=json_encode($desc);
        }
        $barang->save();
        return redirect()->route('barangKoprasi.index')->with('success', 'Berhasil Edit data Barang');
        
    }

    public function destroy($id)
    {
        $model = Barang::find($id);
        if ($model) {
            $model->status=false;
            $model->save();
            return redirect()->route('barangKoprasi.index')->with('success', 'Berhasil Hapus data Barang');
        }
    }
}