@extends('Backend.Layouts.app')
@section('title', 'Tambah Barang')
@section('contents')
    <style>
        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none;
        }
    </style>
    <div class="col-md-10 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">
                    <span>Koprasi / Form Tambah Barang</span>
                </h4>
                <form action="{{ route('barangKoprasi.store') }}" class="forms-sample" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3 mt-5">
                        <label class="col-sm-2 col-form-label">Nama Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('namaBarang') is-invalid @enderror" id="namaBarang"
                                   placeholder="masukan nama barang" name="namaBarang" value="{{ old('namaBarang') }}" required autofocus>
                            @error('namaBarang')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Stok Barang</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok"
                                   placeholder="masukan jumlah stok barang" name="stok" value="{{ old('stok') }}" required autofocus>
                            @error('stok')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label"> Satuan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                                   placeholder="masukan satuan barang" name="satuan" value="{{ old('satuan') }}" required autofocus>
                            @error('satuan')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Harga Modal</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga"
                                   placeholder="masukan Harga Modal" name="harga" value="{{ old('harga') }}" required autofocus>
                            @error('harga')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Harga Jual</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="hargaJual"
                                   placeholder="masukan Harga Jual" name="hargaJual" value="{{ old('harga') }}" required autofocus>
                            @error('harga')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Gambar Barang</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control-file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            <div id="image-preview">
                                <img src="#" alt="Image Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px; display: none;">
                            </div>
                        </div>
                    </div>
                    <hr><h5 class="card-title text-center">
                        <span>Spesifikasi Barang</span>
                    </h5><hr>
                    <div id="containerDeskripsi">
                    </div>
                        <a class="btn btn-sm btn-success" onclick="tambahInput()">Tambah Spesifikasi</a class="btn btn-sm btn-success">

                    <hr>
                    <button type="submit" class="btn btn-sm btn-primary">Tambah Barang</button>
                </form>

            </div>
        </div>
    </div>
    @push('style')
    <script src="{{asset('guest')}}/js/gestion_utiliskop.js"></script>
    @endpush

        
        
@endsection
