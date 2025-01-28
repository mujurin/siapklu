@extends('Backend.Layouts.app')
@section('title', 'Unduh Potongan Gaji Komulatif')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Unduh Potongan Gaji Komulatif</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Unduh Potongan Gaji Komulatif</li>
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

    <div class="card">
        <div class="card-header">
            <form class="form" action="/potongangaji/unduh/act" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label class="form-label"><strong>Aksi :</strong></label><br>
                        <button type="submit" class="btn btn-sm btn-primary">Unduh <i class="lni lni-download"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

