@extends('Backend.Layouts.app')
@section('title', 'Rekapitulasi Keuntungan Koprasi')
@section('contents')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="container-fluid">
    <h4 class="fw-bold py-3 mb-4">Buku Kas Koperasi</h4>
</div>
<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <b><h8>Saldo Kas Koperasi</h8></b>
                        <p class="text-start pt-2">
                            <span class="fs-4 fw-bold">Rp. 10.000.000</span>
                        </p>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <div class="lingkaran">
                            <box-icon type='solid' name='dollar-circle'></box-icon>
                        </div>
                    </div>
                </div>
                <span class="mt-2 fs-6"><strong>Keseluruhan</strong></span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <b><h8>Saldo Kas Koperasi</h8></b>
                        <p class="text-start pt-2">
                            <span class="fs-4 fw-bold">Rp. 10.000.000</span>
                        </p>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <div class="lingkaran">
                            <box-icon type='solid' name='dollar-circle'></box-icon>
                        </div>
                    </div>
                </div>
                <span class="mt-2 fs-6"><strong>Bulan : {{date('F Y')}}</strong></span>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Kredit Koprasi</strong>
                    </h6>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example5" class="table  display expandable-table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataDebit as $key => $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{date_indo($value->created_at, 'datetime')}}</td>
                                    <td>{{formatRupiah($value->jumTerima)}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
    <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h6 class="mb-0 text-uppercase">
                        <strong>Debit Koprasi</strong>
                    </h6>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example5" class="table  display expandable-table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataDebit as $key => $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{date_indo($value->created_at, 'datetime')}}</td>
                                    <td>{{formatRupiah($value->jumTerima)}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<hr>

<div class="container-fluid">
    <h4 class="fw-bold py-3 mb-4">Rekapitulasi Keuntungan Koperasi</h4>
</div>
<div class="row">
    <!-- Kiri -->
    <div class="col-md-6">
        <div class="row">
            <!-- Barang Terjual -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <b><h8>Barang Terjual</h8></b>
                                <p class="text-start pt-2">
                                    <span class="fs-4 fw-bold">{{$totalItem}}</span>
                                    <span class="fs-6"> Item</span>
                                </p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="lingkaran">
                                    <box-icon name='cart-alt'></box-icon>
                                </div>
                            </div>
                        </div>
                        <span class="mt-2 fs-6">Bulan : Agustus 2025</span>
                    </div>
                </div>
            </div>
            
            <!-- Total Penjualan -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <b><h8>Total Penjualan</h8></b>
                                <p class="text-start pt-2">
                                    <span class="fs-5 fw-bold">{{$totalPenjualan}}</span>
                                </p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="lingkaran">
                                    <box-icon type='solid' name='dollar-circle'></box-icon>
                                </div>
                            </div>
                        </div>
                        <span class="mt-4 fs-6">Bulan : Agustus 2025</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kanan -->
    <div class="col-md-6">
        <div class="row">
            <!-- Permohonan Pinjaman -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <b><h9>Antrian Pinjaman</h9></b>
                                <p class="text-start pt-2">
                                    <span class="fs-5 fw-bold">{{$permohonan}}</span>
                                    <span class="fs-6"> Orang</span>
                                </p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="lingkaran">
                                    <box-icon type='solid' name='face'></box-icon>
                                </div>
                            </div>
                        </div>
                        <span class="fs-6">Bulan : Agustus 2025</span>
                    </div>
                </div>
            </div>
            
            <!-- Peminjaman Berjalan -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <b><h9>Peminjaman Berjalan</h9></b>
                                <p class="text-start pt-2">
                                    <span class="fs-5 fw-bold">{{$acc}}</span>
                                    <span class="fs-6"> Orang</span>
                                </p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="lingkaran">
                                    <box-icon name='wallet' type='solid'></box-icon>
                                </div>
                            </div>
                        </div>
                        <span class="fs-6">Bulan : Agustus 2025</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagram Penjualan -->
    <div class="col-md-12 mt-3">
        <div class="card">
            <div class="card-header">
                <h5>Penjualan barang koperasi per bulan</h5>
            </div>
            <div class="card-body">
                <canvas id="diagramPenjualan"></canvas>
            </div>
        </div>
    </div>
</div>
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
<script>
    const ctx = document.getElementById('diagramPenjualan').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($namaBulan),
            datasets: [{
                label: 'Item Terjual : ',
                data: @json($dataGab), 
                backgroundColor: 'rgba(54, 162, 235, 0.2)', 
                borderColor: 'rgba(54, 162, 235, 1)', 
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true 
                }
            }
        }
    });
</script>
<style>
    .lingkaran {
        width: 50px; /* Sesuaikan ukuran lingkaran */
        height: 50px;
        border-radius: 50%; /* Membuat lingkaran */
        background-color: #e9b072; /* Warna latar belakang lingkaran */
        display: flex;
        justify-content: center; /* Posisi horizontal ikon di tengah */
        align-items: center; /* Posisi vertikal ikon di tengah */
    }
</style>
@endsection