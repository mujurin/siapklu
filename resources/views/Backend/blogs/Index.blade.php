@extends('Backend.Layouts.app')
@section('title', 'Daftar Berita')
@section('contents')

    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Berita</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Berita</li>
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
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Data Berita / Pengumuman</strong>
                    </h6>
                    <div class="ms-auto d-flex align-items-center" style="gap: 10px;">
                        <form action="{{ route('blogs.laporanHarian') }}" target="_blank" method="GET"
                            class="d-flex align-items-center mb-0" style="gap: 5px;">
                            <input type="date" name="tanggal" class="form-control form-control-sm"
                                value="{{ date('Y-m-d') }}" required>
                            <button type="submit" class="btn btn-sm btn-success text-nowrap"><i
                                    class="lni lni-download"></i> Laporan Harian</button>
                        </form>
                        <div class="btn-group">
                            <a href="{{ route('blogs.create') }}" class="btn btn-sm btn-primary">Tambah <i
                                    class="lni lni-plus"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example2" class="table  display expandable-table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Sumber</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    @if($blog->id_bagian == '0' || empty($blog->bagian))
                                        <td>Admin Polres</td>
                                    @else
                                        <td>{{$blog->bagian->name}}</td>
                                    @endif
                                    <td>
                                        <a href=" {{ route('blogs.show', $blog->slug)}}" style="text-decoration: none">
                                            {{ limitStripTags($blog->title) }}
                                        </a>
                                    </td>
                                    <td>{{$blog->type}}</td>
                                    <td>
                                        {{ dateChange($blog->created_at)}}
                                    </td>
                                    <td>
                                        <form action="{{ route('blogs.destroy', $blog->slug) }}" method="POST">
                                            @method('delete')
                                            @csrf
                                            <a href="{{ route('blogs.edit', $blog->slug) }}" class="btn btn-warning btn-sm"
                                                title="ubah"><i class="lni lni-popup text-white"></i></a>
                                            <button class="btn btn-danger btn-sm" title="hapus"
                                                onclick="return confirm('are you sure ?')" type="submit">
                                                <i class="lni lni-trash"></i>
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
@endsection