@extends('Backend.Layouts.app')
@section('title', 'Jenis Potongan Tunkin')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Jenis Potongan Tunkin</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Jenis Potongan Tunkin</li>
                </ol>
            </nav>
        </div>
    </div>
    @if (session()->has('success'))
        <div class="ms-auto">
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
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0">Data Jenis Potongan Tunkin</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive ">
                        <table id="" class="table table-hover" style="font-size: 9pt">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Potongan</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($data as $val )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{$val->nama}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0">Tambah Jenis Potongan Tunkin</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form class="form" action="/addpotTunkin" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label"><strong>Nama Potongan :</strong></label>
                                <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                            class="bx bx-plus"></i></span>
                                    <input type="text" name="nama" class="form-control" placeholder="Input Jenis Potongan" required>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="reset" class="btn btn-sm btn-secondary">Reset
                            </button> &nbsp;&nbsp;
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
