@extends('Backend.Layouts.app')
@section('title', 'Potongan')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Potongan</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Potongan</li>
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
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Total Potongan Per Bulan</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($dataJlhPot as $val )
                        <tr>
                            <td>{{ $val->bulan }}</td>
                            <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                                <td>Rp. {{price_format($val->total)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Data Potongan</h6>
                    </div>
                    <div class="ms-auto">
                        <div class="input-group mb-3">
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalAddPotongan">Tambah <i class="lni lni-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive ">
                    <table id="example2" class="table table-hover" style="font-size: 9pt">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Jenis Potongan</th>
                            <th>Total Keseluruhan</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $val )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                                <td>{{$val->tahun}}</td>
                                <td>{{$val->jenis_pot}}
                                <td>Rp. {{price_format($val->total)}}
                                </td>
                                <td>
                                    <form action="/potongan/delete/{{$val->bulan}}/{{$val->tahun}}/{{$val->jenis_pot}}" method="POST">
                                        @method('delete')
                                        @csrf
                                        <button type="submit" name="button" class="btn btn-danger btn-sm" title="Hapus Potongan"
                                                onclick="return confirm('apakah anda benar ingin menghapus potongan tesebut ?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODALL TAMBAH DATA --}}
    <div class="modal fade" id="modalAddPotongan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary ">
                    <h5 class="modal-title text-white">Tambah Potongan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="form" action="/importPotongan" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>Bulan :</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-moon"></i></span>
                                <select name="bulan" class="form-control" required>
                                    @for ($month = 1; $month <= 12; $month++)
                                        <option
                                            value="{{ $month }}" {{ ($month == $currentMonth) ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse("2023-$month-01")->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Tahun :</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-yen"></i></span>
                                <select name="tahun" class="form-control" required>
                                    @php
                                        $startYear = $nowYear-2; // Ubah tahun awal sesuai kebutuhan
                                    @endphp
                                    @for ($year = $nowYear+1; $year >= $startYear; $year--)
                                        <option
                                            value="{{ $year }}" {{ ($year == $currentYear) ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Jenis Potongan :</strong></label>
                            <div class="input-group mb-3" id="show_hide_password"><span class="input-group-text"
                                                                                        id="basic-addon1"><i
                                        class="bx bx-cut"></i></span>
                                <select name="jenis_pot" class="form-control" required>
                                    <option value="">== Pilih Jenis Potongan ==</option>
                                    @foreach($jenisPot as $item)
                                        <option value="{{$item->nama}}">{{$item->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Unggah Dokumen:</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-file"></i></span>
                                <input type="file" class="form-control" name="file" id="inputGroupFile03"
                                       placeholder="pilih file" aria-describedby="inputGroupFileAddon03"
                                       aria-label="Upload"
                                       accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                       required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
