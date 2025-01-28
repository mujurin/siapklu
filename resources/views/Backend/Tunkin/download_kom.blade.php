<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <link rel="stylesheet" href="{{ asset('public/backend/css/print.css') }}" media="print">
    <link rel="stylesheet" href="{{ asset('public/backend/css/print.css') }}" media="screen">
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            vertical-align: middle;
        }
    </style>
</head>
<body>
@php $numItems = count($datas)-1; @endphp
@foreach($datas as $key => $data)
<div class="row">
    <div class="card">
        <div class="card-header text-center">
            <div class="col-md-12">
                <img src="{{ asset('guest') }}/tribrata.png" width="10%" alt="logo icon">
            </div>
            <div class="col-md-12">
                <hh3 class="mb-0 ">POLRES LOMBOK UTARA</hh3>
                <h4>TUNJANGAN ANGGOTA</h4>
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
                <p>Nomor Rekening : <strong>{{$data->anggota->rekening}}</strong></p>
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
                        <td class="text-right"><strong>Sub Total</strong></td>
                        <td><strong>Rp. {{price_format($data->jumlah)}}</strong></td>
                    </tr>
                    <tr class="text-bg-secondary text-white">
                        <td colspan="2"><strong>2. POTONGAN LAINNYA</strong></td>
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
                        <td class="text-right"><strong>Sub Total</strong></td>
                        <td><strong>Rp. {{price_format($totalpot)}}</strong></td>
                    </tr>
                    <tr style="color: green">
                        <td class="text-right"><i><strong>Total Tunjangan Dibayarkan</strong></i></td>
                        <td><i><strong>Rp. {{price_format($data->jumlah-$totalpot)}}</strong></i></td>
                    </tr>
                </table>
            </div>
            <div class="text-right">
                <div class="position-relative">
                    <p>Gangga, {{date('j F Y')}}</p>
                    <h5 style="padding-right: 30px;">BENDAHARA</h5>
                    <br>
                    <br>
                    <h5 style="padding-right: 14px;margin-bottom: 0px;"><u>{{$bendahara->nmpeg}}</u></h5>
                    <h6 style="padding-right: 14px;margin-top: 1px;">{{$bendahara->pangkat->pangkat}} NRP {{$bendahara->nip}}</h6>
                </div>
            </div>
        </div>
    </div>
</div>
    @if($numItems !== $key)
        <p style="page-break-after: always;"></p>
    @endif
@endforeach
</body>
</html>

