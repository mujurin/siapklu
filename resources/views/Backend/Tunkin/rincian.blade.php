@extends('Backend.Layouts.app')
@section('title', 'Rincian Gaji')
@section('contents')
    <div class="row">
        <div class="card">
            <div class="card-header text-center">
                <div class="col-md-12">
                    <img src="{{ asset('guest') }}/tribrata.png" width="10%" alt="logo icon">
                </div>
                <div class="col-md-12">
                    <h5 class="mb-0 ">POLRES LOMBOK UTARA</h5>
                    <h6>TUNJANGAN ANGGOTA</h6>
                    <p>Periode : Bulan {{ date("F", mktime(0, 0, 0, $bulan, 1))}} Tahun {{$tahun}}</p>
                </div>
            </div>
            <div class="card-body">
                <div class="ms-auto">
                    <p>Nama : <strong>{{$data->anggota->nmpeg}}</strong></p>
                    <p>NRP : <strong>{{$data->nip}}</strong></p>
                    @php
                        $jumlahNip = strlen($data->nip);
                    @endphp
                    @if($jumlahNip < 10)
                        <p>Pangkat : <strong>{{ $data->anggota->pangkat->pangkat}}</strong></p>
                    @endif
                </div>
                <div class="ms-auto">
                    <table id="example2" class="table table-hover" style="font-size: 9pt">
                        <tr class="text-bg-secondary text-white">
                            <td colspan="2"><strong>1. TUNJANGAN</strong></td>
                        </tr>
                        <tr>
                            <td>Tunjangan</td>
                            <td>Rp. {{price_format($data->jumlah)}}</td>
                        </tr>
                        <tr style="color: green">
                            <td class="float-lg-end"><strong>Sub Total</strong></td>
                            <td><strong>Rp. {{price_format($data->jumlah)}}</strong></td>
                        </tr>
                        <tr class="text-bg-secondary text-white">
                            <td colspan="2"><strong>3. POTONGAN LAINNYA</strong></td>
                        </tr>
                        @php $totalpot = 0; @endphp
                        @foreach($data->potongan_tunkin as $val)
                            @php
                            $totalpot +=$val->jumlah;
                            @endphp
                            <tr>
                                <td>{{$val->jenis_pot}}</td>
                                <td>Rp. {{price_format($val->jumlah)}}</td>
                            </tr>
                        @endforeach
                        <tr style="color: red">
                            <td class="float-lg-end"><strong>Sub Total</strong></td>
                            <td><strong>Rp. {{price_format($totalpot)}}</strong></td>
                        </tr>
                        <tr style="color: green">
                            <td class="float-lg-end"><i><strong>Total Tunjangan Dibayarkan</strong></i></td>
                            <td><i><strong>Rp. {{price_format($data->jumlah-$totalpot)}}</strong></i></td>
                        </tr>
                    </table>
                </div>
                <div class="float-lg-end">
                    <div class="position-relative">
                        <a href="/tunkin/cetak/{{$data->nip}}/{{$bulan}}/{{$tahun}}" class="btn btn-sm btn-primary mb-3 mb-lg-0"><i
                                class="bx bxs-printer"></i> CETAK</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
