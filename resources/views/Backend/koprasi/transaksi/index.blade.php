@extends('Backend.Layouts.app')
@section('title', 'in&out Barang')
@section('contents')
@if (session()->has('success'))
        <div class="ms-auto">
            
        <div class="col-md-11">
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-white">Berhasil</h6>
                        <div class="text-white">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="ms-auto">
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-white">Gagal</h6>
                        <div class="text-white">{{ session('error') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Koprasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Transaksi Barang</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 text-uppercase">
                    <strong>Daftar Penjualan Barang Koprasi</strong>
                </h6>
                <div class="ms-auto">
                    <div class="btn-group">
                        <a href="{{ route('transaksiKoprasi.create') }}" class="btn btn-sm btn-primary"> <i
                                class="lni lni-plus"></i> Tambah Transaksi
                        </a>
                    </div>
                </div>
            </div>

        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table id="example5" class="table  display expandable-table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tgl Transaksi</th>
                            <th>Jumlah Item</th>
                            <th>Total Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datas as $key => $value)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{$value->tglTransaksi}}</td>
                                <td>{{calculateItemsransaction($value->itemTransaksi)}}</td>
                                <td>{{formatRupiah(calculateTotalItems($value->itemTransaksi))}}</td>
                                <td><a href="{{route("transaksiKoprasi.show",$value->id)}}" class="btn btn-sm btn-success">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection