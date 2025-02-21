@extends('Backend.Layouts.app')
@section('title', 'Daftar Barang Koprasi')
@section('contents')
<div class="container">
    {{--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal" data-nama="John Doe" data-email="john.doe@example.com">
        Buka Modal
      </button>--}}

    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Stok Barang</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <form method="POST">
                @csrf
                @method('put')
                <div class="form-group mb-1">
                  <label for="qty">Jumlah Barang:</label>
                  <input type="number" class="form-control" id="nama" name="qty" placeholder="Masukan jumblah barang yang ditambahkan" required>
                </div>
                <button type="submit" class="btn btn-primary">Tambahkan Stok</button>
              </form>
            </div>
            {{--<div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>--}}
          </div>
        </div>
      </div>
</div>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Koprasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Barang/Jasa</li>
            </ol>
        </nav>
    </div>
</div>
@if (session()->has('success'))
        <div class="ms-auto">
            
        <div class="col-md-11">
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

<div class="col-md-12">
<div class="row">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <h6 class="mb-0 text-uppercase">
                    <strong>Daftar Barang</strong>
                </h6>
                <div class="ms-auto">
                    <div class="btn-group">
                        <a href="{{route('barangKoprasi.create')}}" class="btn btn-sm btn-primary">Tambah Barang<i
                                class="lni lni-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-1">
            <div class="table-responsive">
                <table id="example5" class="table  display expandable-table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Harga Modal</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($dataBarang as $barang )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><img src="{{ asset('storage/'.$barang->image) }}" alt="Gambar" width="100" height="75" style="object-fit: fill"></td>
                                <td>{{$barang->namaBarang}}</td>
                                <td>{{$barang->stokBarang}} {{$barang->satuan}}</td>
                                <td>{{formatRupiah($barang->harga)}}</td>
                                <td>{{formatRupiah($barang->hargaJual)}}</td>
                                <td><button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#myModal"  data-url="{{ route('barangKoprasi.update',$barang->id) }}">Stok</button> | <a href="{{route('barangKoprasi.edit',$barang->id)}}" class="btn btn-sm btn-success">Edit</a> |<form action="{{ route('barangKoprasi.destroy', $barang->id) }}" method="post">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button></form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
           {{ $dataBarang->links() }} 
        </div>
    </div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="{{asset('guest')}}/js/gestion_utiliskop.js"></script>

@endsection