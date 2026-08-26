@extends('Backend.Layouts.app')
@section('title', 'Tunjangan')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Tunjangan Kinerja</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Tunjangan Kinerja</li>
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

    @if(count($balance) > 0)
        <div class="card">
            <div class="card-header bg-danger">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0 text-white">Data potongan anggota tidak sesuai</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive ">
                    <table id="" class="table table-hover" style="font-size: 9pt">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($balance as $key => $val )
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td>
                                    <strong>
                                        {{$val->nmpeg}}
                                    </strong>
                                </td>
                                <td>
                                    {{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}
                                </td>
                                <td>
                                    {{$val->tahun}}
                                </td>
                                <td>
                                    Rp. {{price_format($val->total)}}
                                </td>
                                <td>
                                    <a href="/tunkin/rincianMinus/{{$val->nip}}/{{$val->bulan}}/{{$val->tahun}}"
                                       class="btn btn-info btn-sm text-white" title="Detail Tunkin">
                                        <i class="lni lni-notepad"></i>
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
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Status Tunkin</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($statusTampil as $val )
                        <tr>
                            <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                            <td>
                            <span class="{{ getBadgeColorTunkin($val->status) }}">
                                {{ $val->status }}
                            </span>
                            </td>
                            <td>
                                {{-- Container untuk membuat form sejajar --}}
                                <div style="display: flex; gap: 5px; align-items: center;">
                                    @if($val->status == 'draft')
                                        {{-- Form Pertama - Update Status --}}
                                        <form action="{{ route('tunkin.update_status', $val->bulan) }}" method="POST" style="margin-bottom: 0;">
                                            @csrf
                                            <button class="btn btn-warning btn-sm" title="tampilkan di anggota"
                                                    onclick="return confirm('apakah anda yakin menampilkan tunkin ini di akun anggota?')" type="submit">
                                                <i class="lni lni-upload" style="font-size: 10px;"></i> 
                                            </button>
                                        </form>

                                        {{-- Form Kedua - Hapus Data --}}
                                        <form action="{{ route('tunkin.hapus_by_bulan_tahun', [$val->bulan, $val->tahun]) }}" method="POST" style="margin-bottom: 0;">
                                            @csrf
                                            <button class="btn btn-danger btn-sm" title="hapus data"
                                                    onclick="return confirm('apakah anda yakin menghapus tunkin bulan {{date("F", mktime(0, 0, 0, $val->bulan, 1))}} tahun {{$val->tahun}}?')" type="submit">
                                                <i class="lni lni-trash" style="font-size: 10px;"></i> 
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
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
                        <h6 class="mb-0">Data Tunjangan Kinerja</h6>
                    </div>
                    @if(count($balance) == 0)
                        <div class="ms-auto">
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalAddTunkin">Tambah <i class="lni lni-plus"></i>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="card mb-4 border border-primary">
                    <div class="card-body">
                        <form method="GET" action="{{ route('tunkin.index') }}">
                            <div class="row align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label mb-1"><strong>Cari Nama / NRP :</strong></label>
                                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                                        placeholder="Ketik nama atau NRP...">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label mb-1"><strong>Bulan :</strong></label>
                                    <select name="bulan" class="form-select form-select-sm">
                                        <option value="">-- Semua Bulan --</option>
                                        @for ($month = 1; $month <= 12; $month++)
                                            <option value="{{ $month }}" {{ request('bulan') == $month ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::createFromDate(null, $month, 1)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-1"><strong>Tahun :</strong></label>
                                    <select name="tahun" class="form-select form-select-sm">
                                        <option value="">-- Semua --</option>
                                        @for ($year = $nowYear; $year >= $nowYear - 2; $year--)
                                            <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">
                                        <i class="bx bx-search"></i> Cari
                                    </button>
                                    <a href="{{ route('tunkin.index') }}" class="btn btn-sm btn-secondary w-100">
                                        <i class="bx bx-reset"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @if(count($data) > 0)
                    <div class="table-responsive ">
                        <table id="" class="table table-hover" style="font-size: 9pt">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Bulan</th>
                                <th>Tahun</th>
                                <th>Anggota</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($data as $val )
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}
                                    </td>
                                    <td>{{$val->tahun}}</td>
                                    <td>
                                        <strong>
                                            {{($val->anggota == null ? $val->nip : $val->anggota->nmpeg)}}
                                        </strong>
                                    </td>
                                    <td>Rp. {{price_format($val->jumlah-hitungTunPot($val->nip, $val->bulan, $val->tahun))}}
                                    </td>
                                    <td>
                                        <a href="/tunkin/rincian/{{$val->nip}}/{{$val->bulan}}/{{$val->tahun}}"
                                        class="btn btn-info btn-sm text-white" title="Detail Gaji">
                                            <i class="lni lni-notepad"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{-- Tambahkan pagination di bawah tabel --}}
                        <div class="mt-3">
                            {{ $data->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <h5 class="text-red">Data Tunkin Bulan Ini Belum di Import</h5>
                @endif
            </div>
        </div>
    </div>

    {{-- MODALL TAMBAH DATA --}}
    <div class="modal fade" id="modalAddTunkin" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary ">
                    <h5 class="modal-title text-white">Tambah Tunkin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="form" action="/importTunkin" method="post" enctype="multipart/form-data">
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
                                    @for ($year = $nowYear; $year >= $startYear; $year--)
                                        <option
                                            value="{{ $year }}" {{ ($year == $currentYear) ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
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
