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
                    <span>Koprasi / Form Edit Barang</span>
                </h4>
                <form action="{{ route('barangKoprasi.update2',$barang->id) }}" class="forms-sample" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row mb-3 mt-5">
                        <label class="col-sm-2 col-form-label">Nama Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('namaBarang') is-invalid @enderror"
                                id="namaBarang" placeholder="masukan nama barang" name="namaBarang"
                                value="{{ $barang->namaBarang }}" required autofocus>
                            @error('namaBarang')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Stok Barang</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok"
                                placeholder="masukan jumlah stok barang" name="stok" value="{{ $barang->stokBarang }}"
                                required autofocus>
                            @error('stok')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label"> Satuan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                                placeholder="masukan satuan barang" name="satuan" value="{{ $barang->satuan }}" required
                                autofocus>
                            @error('satuan')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Harga Jual</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga"
                                placeholder="masukan Harga barang" name="harga" value="{{ $barang->harga }}" required
                                autofocus>
                            @error('harga')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Ubah Gambar</label>
                        <div class="col-sm-10">
                            <input type="file" class="form-control-file" id="image" name="image" accept="image/*"
                                onchange="previewImage(this)">
                            <div id="image-preview">
                                <img src="#" alt="Image Preview" class="img-thumbnail"
                                    style="max-width: 200px; max-height: 200px; display: none;">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h5 class="card-title text-center">
                        <span>Spesifikasi Barang</span>
                    </h5>
                    <hr>
                    <div id="containerDeskripsi">
                    </div>
                    <a class="btn btn-sm btn-success" onclick="tambahInput()">Tambah Spesifikasi</a
                        class="btn btn-sm btn-success">
                    <hr>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </form>

            </div>
        </div>
    </div>

    <script>
        const data = @json($barang->spesifikasi);
        const data2 = JSON.parse(data);
        for (const key in data2) {
            isifield(key, data2[key]);
        }

        function isifield(key, value) {
            var containerDeskripsi = document.getElementById("containerDeskripsi");
            var card1 = document.createElement("div");
            card1.classList.add("card", "p-3");
            var div1 = document.createElement("div");
            div1.classList.add("row", "mb-2");
            var label1 = document.createElement("label");
            label1.classList.add("col-sm-2", "col-form-label");
            label1.textContent = "keterangan";
            var div2 = document.createElement("div");
            div2.classList.add("col-sm-10", "mb-2");
            var input1 = document.createElement("input");
            input1.classList.add("form-control");
            input1.type = "text";
            input1.name = "keterangan[]"
            input1.value = key;

            var label2 = document.createElement("label");
            label2.classList.add("col-sm-2", "col-form-label");
            label2.textContent = "nilai";
            var div3 = document.createElement("div");
            div3.classList.add("col-sm-10");
            var input2 = document.createElement("input");
            input2.classList.add("form-control");
            input2.type = "text";
            input2.name = "nilai[]";
            input2.value = value;

            var msauto = document.createElement("div");
            msauto.classList.add("ms-auto");
            var btngroup = document.createElement("div");
            btngroup.classList.add("btn-group");
            var a1 = document.createElement("a");
            a1.classList.add("btn", "btn-sm", "btn-danger");
            a1.textContent = "Hapus";
            a1.onclick = function() {
                hapusInput(this);
            };

            btngroup.appendChild(a1);
            msauto.appendChild(btngroup);

            div3.appendChild(input2);
            div2.appendChild(input1);

            div1.appendChild(label1);
            div1.appendChild(div2);
            div1.appendChild(label2);
            div1.appendChild(div3);
            card1.appendChild(div1);
            card1.appendChild(msauto);
            containerDeskripsi.appendChild(card1);
        }

        function tambahInput() {
            var containerDeskripsi = document.getElementById("containerDeskripsi");
            var card1 = document.createElement("div");
            card1.classList.add("card", "p-3");
            var div1 = document.createElement("div");
            div1.classList.add("row", "mb-2");
            var label1 = document.createElement("label");
            label1.classList.add("col-sm-2", "col-form-label");
            label1.textContent = "keterangan";
            var div2 = document.createElement("div");
            div2.classList.add("col-sm-10", "mb-2");
            var input1 = document.createElement("input");
            input1.classList.add("form-control");
            input1.type = "text";
            input1.name = "keterangan[]";

            var label2 = document.createElement("label");
            label2.classList.add("col-sm-2", "col-form-label");
            label2.textContent = "nilai";
            var div3 = document.createElement("div");
            div3.classList.add("col-sm-10");
            var input2 = document.createElement("input");
            input2.classList.add("form-control");
            input2.type = "text";
            input2.name = "nilai[]";

            var msauto = document.createElement("div");
            msauto.classList.add("ms-auto");
            var btngroup = document.createElement("div");
            btngroup.classList.add("btn-group");
            var a1 = document.createElement("a");
            a1.classList.add("btn", "btn-sm", "btn-danger");
            a1.textContent = "Hapus";
            a1.onclick = function() {
                hapusInput(this);
            };

            btngroup.appendChild(a1);
            msauto.appendChild(btngroup);

            div3.appendChild(input2);
            div2.appendChild(input1);

            div1.appendChild(label1);
            div1.appendChild(div2);
            div1.appendChild(label2);
            div1.appendChild(div3);
            card1.appendChild(div1);
            card1.appendChild(msauto);
            containerDeskripsi.appendChild(card1);
        }

        function hapusInput(tombol) {
            const cardRemove = tombol.parentNode.parentNode.parentNode;
            cardRemove.remove();
        }


        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image-preview img').attr('src', e.target.result);
                    $('#image-preview img').css('display', 'block');
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                $('#image-preview img').attr('src', '#');
                $('#image-preview img').css('display', 'none');
            }
        }
    </script>



@endsection
