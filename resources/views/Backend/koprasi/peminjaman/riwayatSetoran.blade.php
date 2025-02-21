@extends('Backend.Layouts.app')
@section('title', 'Detail Peminjaman')
@section('contents')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Data Pemohon</strong>
                    </h6>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9lwImwPO675LQDmuGruB2Q-eYUfAdxtA_jA&s" alt="foto Anggota"  width="100" height="75" style="object-fit: fill">
                    </div>
                    <div class="col-md-9">
                        <div class="row ">
                            <label class="col-sm-4 col-form-label">Nama Anggota</label>
                            <div class="col-sm-8 mt-1">
                                <input type="text" disabled class="form-control" value="{{$data->anggota['nmpeg']}}" autofocus>
                            </div>
                        </div>
                        <div class="row ">
                            <label class="col-sm-4 col-form-label">NRP</label>
                            <div class="col-sm-8 mt-1">
                                <input type="text" disabled class="form-control" value="{{$data->anggota['nip']}}" autofocus>
                            </div>
                        </div>
                        <div class="row ">
                            <label class="col-sm-4 col-form-label">NPWP</label>
                            <div class="col-sm-8 mt-1">
                                <input type="text" disabled class="form-control" value="{{$data->anggota['npwp']}}" autofocus>
                            </div>
                        </div>
                        <div class="row ">
                            <label class="col-sm-4 col-form-label">Bank</label>
                            <div class="col-sm-8 mt-1">
                                <input type="text" disabled class="form-control" value="{{$data->anggota['nm_bank']}}" autofocus>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Riwayat Pinjaman</strong>
                    </h6>
                </div>
            </div>
            <div class="card-body " style="height: 90% overflow-x: auto; overflow: hidden; text-overflow: ellipsis;">
                <table class="table  display expandable-table table-striped table-hover">
                    @foreach($datass as $key => $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{$value->tgl}}</td>
                        <td> -> </td>
                        <td>{{formatRupiah($value->jumAcc)}}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Riwayat Angsuran</strong>
                    </h6>
                </div>
            </div>
            <div class="card-body " style="height: 90% overflow-x: auto; overflow: hidden; text-overflow: ellipsis;">
                <table class="table  display expandable-table table-striped table-hover">
                    @foreach($datas as $key => $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{nama_bulan($value->bulan)}}</td>
                        <td>{{formatRupiah($value->jumlahAngsuran)}}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>


@endsection