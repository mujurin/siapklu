@extends('Backend.Layouts.app')
@section('title', 'Daftar Pinjaman Anggota')
@section('contents')

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Koprasi</div>

    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 text-uppercase">
                    <strong>Daftar Peminjaman Anggota</strong>
                </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="example5" class="table  display expandable-table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nrp</th>
                            <th>Nama Anggota</th>
                            <th>Besar Pinjaman</th>
                            <th>Sisa Pinjaman</th>
                            <th>Setoran Perbulan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datas as $key => $value)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{$value->anggota['nip']}}</td>
                                <td>{{$value->anggota['nmpeg']}}</td>
                                <td>{{formatRupiah($value['jumlahPinjaman'])}}</td>
                                <td>{{formatRupiah(cekSisaPinjaman($value))}}</td>
                                <td>{{formatRupiah($value['jumlahPinjaman']/$value['tenor'])}}</td>
                                <td><a href="{{route('peminjaman.riwayat',$value->id)}}" class="btn btn-sm btn-success">Riwayat Setoran</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection