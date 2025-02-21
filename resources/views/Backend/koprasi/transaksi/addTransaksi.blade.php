@extends('Backend.Layouts.app')
@section('title', 'Tambah Transaksi')
@section('contents')
    <div class="card ">    
        <form id="formTransaksi" action="{{ route('transaksiKoprasi.store') }}" method="POST">
            @csrf
            <input id="dataBarang" type="hidden" name="dataBarang">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-10">
                        <div class="row">
                            <label class="col-sm-2 col-form-label">Tanggal Transaksi</label>
                            <div class="col-sm-3">
                                <input type="date" class="form-control" id="tanggal" name="tgl">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a onclick="sendData()" class="btn btn-sm btn-primary float-right">Simpan Transaksi</a>
                    </div> 
                </div>
            </div>
        </form>
    </div>

<div class="row">
    <div class="col-md-7">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-center">
                        <span>Koprasi / Form Tambah Transaksi</span>
                    </h4>
                    <div class="row mb-3 mt-5">
                        <label class="col-sm-3 col-form-label">Barang</label>
                        <div class="col-sm-9">
                            <select id="mySelect" class="selectpicker form-select" data-live-search="true">
                                <option selected>Pilih Barang</option>
                                @foreach ($data as $option)
                                    <option value="{{ $option->id }}">{{ $option->namaBarang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>   
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jumlah Barang</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" id="jumlah"
                                       placeholder="masukan jumlah Penjualan barang" name="jumlah" value="{{ old('jumlah') }}" required autofocus>
                                @error('jumlah')
                                <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button onclick="tambahData()" class="btn btn-sm btn-success float-right">Tambah</button>
                        </div>
                </div>
            </div>
        </div> 
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-center">
                        <span>Daftar barang keluar</span>
                    </h6>
                    <div class="table-responsive">
                        <table id="example4" class="table  display expandable-table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>  
    </div>
    <div class="col-md-5">
        <div class="card" style="display: none" id="detailnya">
            <div class="card-body">
                <h9 class="card-title text-center">
                    <span><b>Detail Barang</b></span>
                </h9>
                <hr>
                <img id="imageBarang" alt="Gambar Produk" width="200" height="200" style="object-fit: fill" >
                <h5 id="namaBarang" class="mt-1"></h5>
                <hr>
                <p>Stok Tersisa : <b><span id="stokBarang"></span></b></p>
                <h9 class="card-title text-center">
                    <span>Spesifikasi :</span>
                </h9>
                <hr>
                <ul id="spesifikasi">
                </ul>
            </div>
        </div>
    </div>
</div>
    <script>
        // Untuk mengatur nilai default ke hari ini:
        const tanggalInput = document.getElementById('tanggal');
        const today = new Date().toISOString().slice(0, 10); // Format YYYY-MM-DD
        tanggalInput.value = today;
        
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });

        

        const data={!! $data !!};
        //detail barang
        const selectElement = document.getElementById('mySelect');
        const card = document.getElementById('detailnya');
        const imageBarang = document.getElementById('imageBarang');
        const namaBarang = document.getElementById('namaBarang');
        const stokBarang = document.getElementById('stokBarang');
        const spesifikasi = document.getElementById('spesifikasi');

        var tempData=[];

        selectElement.addEventListener('change', function() {
            const selectedValue = this.value;
            if(selectedValue=="Pilih Barang"){
            card.style.display="none";
            }else{
            card.style.display="block";
            const barang=cariBarangBerdasarkanId(parseInt(selectedValue), data);
            imageBarang.src="/storage/"+barang.image;
            namaBarang.textContent=barang.namaBarang;
            stokBarang.textContent=barang.stokBarang+" "+barang.satuan;
            const spec=JSON.parse(barang.spesifikasi);
            const entries = Object.entries(spec);
            for (const [key, value] of entries) {
                const item1 = document.createElement('li');
                item1.textContent = key+" = "+value;
                spesifikasi.appendChild(item1);
                }
            }  
        });
        function cariBarangBerdasarkanId(idPencarian, dataBarang) {
             if (!Array.isArray(dataBarang) || typeof idPencarian !== 'number') {
                return "Data barang atau ID pencarian tidak valid.";
            }
            const barangDitemukan = dataBarang.find(barang => barang.id === idPencarian);
            if (barangDitemukan) {
                return barangDitemukan;
            }    else{
                return null;
            }
        }
        //input ke tabel
        let no = 1; // Nomor urut awal

    function tambahData() {
    const barang=cariBarangBerdasarkanId(parseInt(selectElement.value), data);
      const jumlah = document.getElementById("jumlah").value;

      if ( jumlah.trim() === ""|| barang === null) {
        alert("Silakan isi data barang dan jumlah.");
        return;
      }
      
    if(cekStok(barang.id,parseInt(jumlah),barang.stokBarang)){
        const tableBody = document.querySelector("#example4 tbody");
        console.log(tableBody);
      const newRow = tableBody.insertRow(); // Tambahkan baris baru

      // Tambahkan sel ke dalam baris
      const noCell = newRow.insertCell();
      const barangCell = newRow.insertCell();
      const jumlahCell = newRow.insertCell();
      const action = newRow.insertCell();
      const id = newRow.insertCell();

      // Isi sel dengan data
      noCell.textContent = "#";
      barangCell.textContent = barang.namaBarang;
      jumlahCell.textContent = jumlah;
      // Membuat dan menambahkan tombol hapus
      const tombolHapus = document.createElement('button');
      tombolHapus.textContent = 'Hapus';
      tombolHapus.classList.add('btn', 'btn-danger', 'btn-sm');



      tombolHapus.addEventListener('click', function() {
        newRow.remove();
        updateTempData();
      });
      action.appendChild(tombolHapus);

      const spanHide = document.createElement('span');
      spanHide.style.display='none';
      spanHide.textContent = barang.id;
      id.appendChild(spanHide);

      // Reset input fields
      document.getElementById("jumlah").value = "";
      selectElement.selectedIndex = 0;
      card.style.display="none";

      updateTempData();
    }else{
        alert("Stok Kurang");
    }
    }

    function updateTempData(){
        const tabel = document.getElementById('example4'); // Ganti 'namaTabel' dengan ID tabel Anda
      const dataArray = Array.from(tabel.querySelectorAll('tr')).map(row => {
      return Array.from(row.querySelectorAll('td')).map(cell => cell.textContent);
      });
      dataArray.shift();
      tempData=dataArray;
    }

    function cekStok(id,jumlahBeli,stok){
        if(tempData === null){
            return true;
        }
        tempjumlahstok=0;
        tempData.forEach(function(item, index, array) {
            if(id==item[4]){
                tempjumlahstok+=parseInt(item[2]);
            }
        });
        tempjumlahstok+=jumlahBeli;
        if(tempjumlahstok>stok){
            return false;
        }else{
            return true;
        }
        
    }

    function sendData(){
        const form = document.getElementById('formTransaksi');
        const input = document.getElementById('dataBarang');
        input.value=JSON.stringify(tempData);
        form.submit();
    }

    </script>
        
@endsection
