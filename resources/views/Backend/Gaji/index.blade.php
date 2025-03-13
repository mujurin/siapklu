@extends('Backend.Layouts.app')
@section('title', 'Anggota')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Anggota</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Anggota</li>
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
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Status Gaji</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($statusTampil as $val )
                        <tr>
                            <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                            <td>{{$val->tahun}}</td>
                            <td>
                            <span class="{{ getBadgeColorTunkin($val->status) }}">
                                {{ $val->status }}
                            </span>
                            </td>
                            <td class="">
                                @if($val->status == 'draft')
                                    <div style="display: flex; gap: 10px;">
                                        <!-- First Form - Show Data -->
                                        <form action="{{ route('gaji.update_status', $val->bulan) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-warning btn-sm" title="tampilkan di anggota"
                                                    onclick="return confirm('apakah anda yakin menampilkan gaji bulan ini di akun anggota?')" type="submit">
                                                    <i class="lni lni-upload" style="font-size: 10px; color: white"></i> 
                                            </button>
                                        </form>
                                        
                                        <!-- Second Form - Delete Data -->
                                        <form action="{{ route('gaji.hapus_by_bulan_tahun', [$val->bulan, $val->tahun]) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-danger btn-sm" title="hapus data"
                                                    onclick="return confirm('apakah anda yakin menghapus gaji bulan {{date("F", mktime(0, 0, 0, $val->bulan, 1))}} tahun {{$val->tahun}}?')" type="submit">
                                                    <i class="lni lni-trash" style="font-size: 10px;"></i> 
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="mb-0">Data Anggota</h6>
                </div>
                <div class="ms-auto">
                    <form action="/importAnggota" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="file" class="form-control"  name="file" id="inputGroupFile03" placeholder="pilih file" aria-describedby="inputGroupFileAddon03" aria-label="Upload" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                            <button class="btn btn-primary" type="submit" id="inputGroupFileAddon03"> <i class="bx bx-upload"></i> import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive ">
                <table id="example2" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>NPWP</th>
                        <th width="100">Bank</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($data as $val )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{$val->nmpeg}}</strong><br>
                            <small>NRP : <strong>{{$val->nip}}</strong></small><br>
                            <small>Pangkat : <strong>{{($val->pangkat == null ? '--' : $val->pangkat->pangkat)}}</strong></small>
                            </td>
                            <td>{{$val->npwp}}</td>
                            <td>{{$val->nm_bank}}<br>
                                <small>No.Rek : <strong>{{$val->rekening}}</strong></small>
                            </td>
                            <td>
                                <a href="anggota/detail/{{$val->nip}}" class="btn btn-info btn-sm text-white" title="Detail Gaji">
                                    <i class="lni lni-notepad"></i>
                                </a>
                                <button type="button" class="btn btn-primary btn-sm text-white" title="Profile" data-bs-toggle="modal" data-bs-target="#showProfile-{{ $val->nip }}">
                                    <i class="bx bx-user"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

{{--    EDIT ANGGOTA--}}
    @foreach ($data as $emp )
        <div class="modal fade" id="showProfile-{{ $emp->nip }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-primary ">
                        <h5 class="modal-title text-white">Profil Anggota</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="form" action="/updateAnggota/{{$emp->nip}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label"><strong>Nama :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bx-user"></i></span>
                                    <input type="text" class="form-control" name="nama" value="{{$emp->nmpeg}}" disabled>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>NRP :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bx-key"></i></span>
                                    <input type="text" class="form-control" name="nip" value="{{$emp->nip}}" disabled>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>NPWP :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bx-card"></i></span>
                                    <input type="text" class="form-control" name="npwp" value="{{$emp->npwp}}" disabled>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Pangkat :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bx-star"></i></span>
                                    <select name="kdgol" class="form-control" required>
                                        @foreach($pangkat as $item)
                                            <option value="{{$item->kdgol}}" {{($item->kdgol == $emp->kdgol ? 'selected' : '')}}> {{ $item->pangkat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Bank :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bx-building"></i></span>
                                    <input type="text" class="form-control" name="nm_bank" value="{{$emp->nm_bank}}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Rekening :</strong></label>
                                <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1"><i class="bx bxs-note"></i></span>
                                    <input type="text" class="form-control" name="rekening" value="{{$emp->rekening}}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Password Baru:</strong><small> (kosongkan jika tidak
                                        ingin mengubah password)</small></label>
                                <div class="input-group mb-3" id="show_hide_password"><span class="input-group-text"
                                                                                            id="basic-addon1"><i
                                            class="bx bx-key"></i></span>
                                    <input type="password" class="form-control" placeholder="Pasword baru"
                                           id="inputChoosePassword" aria-label="password"
                                           aria-describedby="basic-addon1" name="newpassword">
                                    <a href="javascript:;" class="input-group-text bg-transparent"><i
                                            class="bx bx-hide"></i></a>
                                </div>

                                <input type="hidden" class="form-control" placeholder="password" id="inputChoosePassword"
                                       aria-label="password" aria-describedby="basic-addon1" name="password"
                                       value="{{$emp->password}}" required>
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
    @endforeach


@endsection
