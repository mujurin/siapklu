@extends('Backend.Layouts.app')
@section('title', 'RPD')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">RPD</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data RPD</li>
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

    <div class="row d-flex justify-content-end">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <b><h5>DIPA {{date('Y')}}</h5></b>
                            <p class="text-start pt-2">
                            <span class="fs-4 fw-bold text-primary">Rp. {{price_format($pagu)}}</span>
                            </p>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                                <i class="lni lni-coin fs-1"></i>
                        </div>
                    </div>
                    <span class="mt-2 fs-6">Keseluruhan pagu yang dikelola</span>
                </div>
            </div>
        </div>
    </div>

    @if($isAdmin !== 'admin' && $bagian > 0)
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div class="ms-auto">
                        <div class="input-group mb-3">
                            <label class="btn btn-sm btn-primary"> Total Pagu <strong>{{$namaBagian}}</strong> : Rp. {{price_format($totAnggaran)}}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive ">
                    <table id="" class="table table-hover" style="font-size: 9pt">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Bagian</th>
                            <th>Pagu Dipa</th>
                            <th>Realisasi</th>
                            <th>Persentase Realisasi</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $val )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val->nama }}</td>
                                <td>Rp. {{ price_format($val->anggaran) }}</td>
                                <td>Rp. {{price_format($val->realisasi)}}</td>
                                <td>{{($val->realisasi == 0 ? 0 : number_format(($val->realisasi/$val->anggaran)*100, 2))}}%</td>
                                <td>
                                    <a href="/realisasi/rincian/{{$val->id_bag}}" class="btn btn-info btn-sm text-white"
                                       title="Rincian Realisasi">
                                        <i class="lni lni-list"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="mb-0">Data RPD dan Realisasi</h6>
                </div>
                @if(count($semua) == 0)
                <div class="ms-auto">
                    <div class="input-group mb-3">
                        <form action="/copyRealisasiTahunBaru/{{date('Y')}}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Buka RPD dan Realisasi Baru <i class="lni lni-files"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive ">
                <table id="example2" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Bagian</th>
                        <th>Pagu Dipa</th>
                        <th>Realisasi</th>
                        <th>Persentase Realisasi</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($semua as $val )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $val->nama }}</td>
                            <td>Rp. {{ price_format($val->anggaran) }}</td>
                            <td>Rp. {{price_format($val->realisasi)}}</td>
                            <td>{{($val->realisasi == 0 ? 0 : number_format(($val->realisasi/$val->anggaran)*100, 2))}}%</td>
                            <td>
                                <a href="/realisasi/rincian/{{$val->id_bag}}" class="btn btn-info btn-sm text-white"
                                   title="Rincian Realisasi">
                                    <i class="lni lni-list"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
