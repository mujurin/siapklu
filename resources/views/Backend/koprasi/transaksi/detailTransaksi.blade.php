@extends('Backend.Layouts.app')
@section('title', 'Tambah Transaksi')
@section('contents')

<div class="row col-md-7">
<div class="card">
    <div class="card-body">
            <div class="row mb-10">
                <label class="col-sm-3 col-form-label">Tanggal Transaksi</label>
                <div class="col-sm-9 mt-1">
                    <input type="text" disabled class="form-control" value="{{$datas->tglTransaksi}}" autofocus>
                </div>
            </div>
            <div class="row mb-10">
                <label class="col-sm-3 col-form-label">Total Transaksi</label>
                <div class="col-sm-9 mt-1">
                    <input type="text" disabled class="form-control" value="{{formatRupiah(calculateTotalItems($datas->itemTransaksi))}}" autofocus>

                </div>
            </div>
            <div class="row mb-10">
                <label class="col-sm-3 col-form-label">Modal</label>
                <div class="col-sm-9 mt-1">
                    <input type="text" disabled class="form-control" value="{{formatRupiah(calculateTotalModal($datas->itemTransaksi))}}" autofocus>
                </div>
            </div>
            
            <div class="row mb-10">
                <label class="col-sm-3 col-form-label">Keuntungan</label>
                <div class="col-sm-9 mt-1">
                    <input type="text" disabled class="form-control" value="{{formatRupiah(calculateTotalItems($datas->itemTransaksi)-calculateTotalModal($datas->itemTransaksi))}}" autofocus>
                </div>
            </div>

    </div>
</div>
</div>

<div class="row">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 text-uppercase">
                    <strong>Daftar Item</strong>
                </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="example5" class="table  display expandable-table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga Modal</th>
                            <th>Harga Jual</th>
                            <th>Jumlah Pembelian</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datas->itemTransaksi as $key => $value)
                        {{--@dd($value->qty)--}}
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{$value->barang['namaBarang']}}</td>
                                <td>{{$value->hargaModal}}</td>
                                <td>{{$value->hargaJual}}</td>
                                <td>{{$value->qty}} {{$value->barang['satuan']}}</td>
                                <td>{{formatRupiah($value->qty*$value->barang['hargaJual'])}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection