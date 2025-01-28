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
    <div class="cetak">
        <div class="row">
            <div class="card">
                <div class="card-header text-center">
                    <div class="col-md-12">
                        <img src="{{ asset('guest') }}/tribrata.png" width="10%" alt="logo icon">
                    </div>
                    <div class="col-md-12">
                        <h3 class="mb-0 ">POLRES LOMBOK UTARA</h3>
                        <h4>KITIR GAJI</h4>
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
                        <table style="font-size: 8pt; text-align: left">
                            <tr class="text-bg-secondary text-white">
                                <td colspan="2"><strong>1. GAJI DAN TUNJANGAN</strong></td>
                            </tr>
                            <tr>
                                <td>Gaji Pokok</td>
                                <td>Rp. {{price_format($data->gjpokok)}}</td>
                            </tr>
                            @if($data->tjistri > 0)
                                <tr>
                                    <td>Tunjangan Istri</td>
                                    <td>Rp. {{price_format($data->tjistri)}}</td>
                                </tr>
                            @endif
                            @if($data->tjanak > 0)
                                <tr>
                                    <td>Tunjangan Anak</td>
                                    <td>Rp. {{price_format($data->tjanak)}}</td>
                                </tr>
                            @endif
                            @if($data->tlauk > 0)
                                <tr>
                                    <td>Tunjangan Lauk Pauk</td>
                                    <td>Rp. {{price_format($data->tlauk)}}</td>
                                </tr>
                            @endif
                            @if($data->tpolwan > 0)
                                <tr>
                                    <td>Tunjangan Polwan</td>
                                    <td>Rp. {{price_format($data->tpolwan)}}</td>
                                </tr>
                            @endif
                            @if($data->tjupns > 0)
                                <tr>
                                    <td>Tunjangan Umum</td>
                                    <td>Rp. {{price_format($data->tjupns)}}</td>
                                </tr>
                            @endif
                            @if($data->tjberas > 0)
                                <tr>
                                    <td>Tunjangan Beras</td>
                                    <td>Rp. {{price_format($data->tjberas)}}</td>
                                </tr>
                            @endif
                            @if($data->tjstruk > 0)
                                <tr>
                                    <td>Tunjangan Struktural</td>
                                    <td>Rp. {{price_format($data->tjstruk)}}</td>
                                </tr>
                            @endif
                            @if($data->tjpph > 0)
                                <tr>
                                    <td>Tunjangan pph</td>
                                    <td>Rp. {{price_format($data->tjpph)}}</td>
                                </tr>
                            @endif
                            @if($data->tbabin > 0)
                                <tr>
                                    <td>Tunjangan Babin</td>
                                    <td>Rp. {{price_format($data->tbabin)}}</td>
                                </tr>
                            @endif
                            @if($data->tsandi > 0)
                                <tr>
                                    <td>Tunjangan Sandi</td>
                                    <td>Rp. {{price_format($data->tsandi)}}</td>
                                </tr>
                            @endif
                            @if($data->pembul > 0)
                                <tr>
                                    <td>Tunjangan Pembulatan</td>
                                    <td>Rp. {{price_format($data->pembul)}}</td>
                                </tr>
                            @endif

                            <tr style="color: green;">
                                <td class="text-right"><strong>Sub Total</strong></td>
                                <td>
                                    <strong>Rp. {{price_format($data->gjpokok+$data->tjistri+$data->tjanak+$data->tlauk+$data->tjupns+$data->tjberas+$data->pembul+$data->tbabin+$data->tsandi+$data->tjstruk+$data->tjpph+$data->tpolwan)}}</strong>
                                </td>
                            </tr>
                            @php $gajipokok = $data->gjpokok+$data->tjistri+$data->tjanak+$data->tlauk+$data->tjupns+$data->tjberas+$data->pembul+$data->tbabin+$data->tsandi+$data->tjstruk+$data->tjpph+$data->tpolwan @endphp
                            <tr class="text-bg-secondary text-white">
                                <td colspan="2"><strong>2. POTONGAN WAJIB</strong></td>
                            </tr>
                            @if($data->iwp > 0)
                                <tr>
                                    <td>IWP</td>
                                    <td>Rp. {{price_format($data->iwp)}}</td>
                                </tr>
                            @endif
                            @if($data->potswrum > 0)
                                <tr>
                                    <td>Sewa Rumah Dinas</td>
                                    <td>Rp. {{price_format($data->potswrum)}}</td>
                                </tr>
                            @endif
                            @if($data->bpjs > 0)
                                <tr>
                                    <td>BPJS</td>
                                    <td>Rp. {{price_format($data->bpjs)}}</td>
                                </tr>
                            @endif
                            @if($data->potpph > 0)
                                <tr>
                                    <td>potpph</td>
                                    <td>Rp. {{price_format($data->potpph)}}</td>
                                </tr>
                            @endif
                            <tr style="color: red">
                                <td class="text-right"><strong>Sub Total</strong></td>
                                <td><strong>Rp. {{price_format($data->iwp+$data->potswrum+$data->bpjs+$data->potpph)}}</strong></td>
                            </tr>
                            @php $potwajib = $data->iwp+$data->potswrum+$data->bpjs+$data->potpph @endphp
                            <tr class="text-bg-secondary text-white">
                                <td colspan="2"><strong>3. POTONGAN LAINNYA</strong></td>
                            </tr>
                            @php $totalpot = 0; @endphp
                            @foreach($data->potongan as $val)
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
                                <td class="text-right"><i><strong>Total Gaji Dibayarkan</strong></i></td>
                                <td><i><strong>Rp. {{price_format($gajipokok-$potwajib-$totalpot)}}</strong></i></td>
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
    </div>
    @if($numItems !== $key)
        <p style="page-break-after: always;"></p>
    @endif
@endforeach
</body>
</html>
