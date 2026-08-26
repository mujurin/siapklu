@extends('Backend.Layouts.app')
@section('title', 'Management Users')
@push('style')
    <link rel="stylesheet"
          href="{{asset('guest')}}/cdn.jsdelivr.net/npm/select2%404.1.0-rc.0/dist/css/select2.min.css"/>
    <link rel="stylesheet"
          href="{{asset('guest')}}/cdn.jsdelivr.net/npm/select2-bootstrap-5-theme%401.3.0/dist/select2-bootstrap-5-theme.min.css"/>
@endpush
@section('contents')
    <div class="container">
        @if (session()->has('success'))
            <div class="ms-auto">
                <div class="col-4">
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
                <div class="col-4">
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
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 text-uppercase">
                    <strong>DATA USER</strong>
                </h6>
                <div class="ms-auto">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modalAdd">Tambah <i class="lni lni-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table">
                <table class="table table-striped table-bordered" id="example2">
                    <thead class="">
                    <tr>
                        <th>No</th>
                        <th class="text-center">Username</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Tipe</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($data as $val)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$val->username}}</td>
                            <td>{{$val->name}}</td>
                            <td class="text-center">
                            <span class="{{ getBadgeColor($val->isAdmin) }}">
                                {{ getStatusUser($val->isAdmin) }}
                            </span>
                            </td>
                            <td>
                                <form action="/user/delete/{{$val->id}}" method="POST">
                                    @method('delete')
                                    @csrf
                                    <div class="btn-group">
                                        <button type="button" data-bs-toggle="modal"
                                                data-bs-target="#modalEdi/{{$val->id}}"
                                                class="btn btn-sm btn-warning text-white" title="Ubah"><i
                                                class="bx bx-key"></i></button>
                                        <button type="submit" name="button" class="btn btn-danger btn-sm" title="Hapus"
                                                onclick="return confirm('apakah anda benar ingin menghapus data tesebut ?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    {{-- MODALL TAMBAH DATA --}}
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary ">
                    <h5 class="modal-title text-white">Tambah User Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="form" action="/user/add" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>Pilih SAT/BAG:</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-building"></i></span>
                                <select class="form-select" id="single-select-clear-field1"
                                        data-placeholder="Pilih Rule" name="bagian" required>
                                    <option>== Pilih Sat/Bagian ==</option>
                                    @foreach($bagian as $val)
                                        <option value="{{$val->id}}">{{$val->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Username:</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-user"></i></span>
                                <input type="text" class="form-control" placeholder="Username" aria-label="Username"
                                       aria-describedby="basic-addon1" name="username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Nama:</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-user"></i></span>
                                <input type="text" class="form-control" placeholder="Nama" aria-label="Nama"
                                       aria-describedby="basic-addon1" name="name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Password:</strong></label>
                            <div class="input-group mb-3" id="show_hide_password"><span class="input-group-text"
                                                                                        id="basic-addon1"><i
                                        class="bx bx-key"></i></span>
                                <input type="password" class="form-control" placeholder="password"
                                       id="inputChoosePassword" aria-label="password" aria-describedby="basic-addon1"
                                       name="password" required>
                                <a href="javascript:;" class="input-group-text bg-transparent"><i
                                        class="bx bx-hide"></i></a>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Pilih Rule:</strong></label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                        class="bx bx-building"></i></span>
                                <select class="form-select" id="single-select-clear-field" data-placeholder="Pilih Rule"
                                        name="isAdmin" required>
                                    <option>== Pilih Role ==</option>
                                    <option value="admin">Admin Utama</option>
                                    <option value="user">Operator</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- MODALL UBAH DATA --}}
    @foreach ($data as $val )
        <div class="modal fade" id="modalEdi/{{$val->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-warning ">
                        <h5 class="modal-title text-white">Ubah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="form" action="/user/edit/{{$val->id}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label"><strong>Username:</strong> </label>
                                <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                            class="bx bx-user"></i></span>
                                    <input type="text" class="form-control" placeholder="Username" aria-label="Username"
                                           aria-describedby="basic-addon1" name="username" value="{{$val->username}}"
                                           required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Nama:</strong> </label>
                                <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                            class="bx bx-user"></i></span>
                                    <input type="text" class="form-control" placeholder="Nama" aria-label="Nama"
                                           aria-describedby="basic-addon1" name="name" value="{{$val->name}}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Password Baru:</strong><small> (kosongkan jika tidak
                                        ingin mengubah password)</small></label>
                                <div class="input-group mb-3" id="show_hide_password"><span class="input-group-text"
                                                                                            id="basic-addon1"><i
                                            class="bx bx-key"></i></span>
                                    <input type="password" class="form-control" placeholder="pasword baru"
                                           id="inputChoosePassword" aria-label="password"
                                           aria-describedby="basic-addon1" name="newpassword">
                                    <a href="javascript:;" class="input-group-text bg-transparent"><i
                                            class="bx bx-hide"></i></a>
                                </div>
                            </div>
                            <input type="hidden" class="form-control" placeholder="password" id="inputChoosePassword"
                                   aria-label="password" aria-describedby="basic-addon1" name="password"
                                   value="{{$val->password}}" required>
                            <input type="hidden" name="opd_id" value="{{$val->opd_id}}">
                            <div class="mb-3">
                                <label class="form-label"><strong>Pilih Rule:</strong></label>
                                <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1"><i
                                            class="bx bx-building"></i></span>
                                    <select class="form-select" id="single-select-clear-field1"
                                            data-placeholder="Pilih Rule" name="isAdmin" required>
                                        <option></option>
                                        <option value="user" {{$val->isAdmin=='user' ? 'selected' : ''}} >Operator</option>
                                        <option value="admin" {{$val->isAdmin=='admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-warning">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
@push('script')
    <script src="{{asset('guest')}}/cdn.jsdelivr.net/npm/select2%404.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{asset('guest')}}/plugins/select2/js/select2-custom.js"></script>
{{--    <script>--}}
{{--        $(document).ready(function () {--}}
{{--            $('#users').DataTable({--}}
{{--                "pageLength": 15,--}}
{{--                "lengthChange": false,--}}
{{--                // "paging": false,--}}
{{--                "info": false,--}}
{{--                // "searching": false,--}}
{{--            });--}}
{{--        });--}}

{{--    </script>--}}
    <script>
        $(document).ready(function () {
            $("#show_hide_password a").on('click', function (event) {
                event.preventDefault();
                if ($('#show_hide_password input').attr("type") == "text") {
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass("bx-hide");
                    $('#show_hide_password i').removeClass("bx-show");
                } else if ($('#show_hide_password input').attr("type") == "password") {
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass("bx-hide");
                    $('#show_hide_password i').addClass("bx-show");
                }
            });
        });
    </script>
@endpush
