@extends('Backend.Layouts.app')
@section('title', 'Rincian Buku Kas')
@section('contents')
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="mb-0">Data Rincian Buku Kas Bulan {{$bulan}}</h6>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="" class="table table-hover table-bordered" style="font-size: 9pt;">
                    <thead>
                    <tr>
                        <th rowspan="2" class="text-center" style="width: 5%">No.BK</th>
                        <th rowspan="2" class="text-center" style="width: 30%">Uraian</th>
                        <th rowspan="2" class="text-center" style="width: 10%">Debet</th>
                        <th rowspan="2" class="text-center" style="width: 10%">Kredit</th>
                        <th rowspan="2" class="text-center" style="width: 10%">Saldo</th>
                        <th colspan="2" class="text-center" style="width: 10%">Tunai</th>
                        <th colspan="2" class="text-center" style="width: 10%">Bank</th>
                    </tr>
                    <tr>
                        <th class="text-center">Debet</th>
                        <th class="text-center">Kredit</th>
                        <th class="text-center">Debet</th>
                        <th class="text-center">Kredit</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $tot_debet = 0;
                        $tot_kredit = 0;
                        $tot_saldo = 0;
                        $tot_debet_tunai = 0;
                        $tot_kredit_tunai = 0;
                        $tot_debet_bank = 0;
                        $tot_kredit_bank = 0;
                    @endphp
                    @foreach ($data as $val )
                        @php
                            $tot_debet += $val->debet;
                            $tot_kredit += $val->kredit;
                            $tot_saldo += $val->saldo;
                            $tot_debet_tunai += $val->debet_tunai;
                            $tot_kredit_tunai += $val->kredit_tunai;
                            $tot_debet_bank += $val->debet_bank;
                            $tot_kredit_bank += $val->kredit_bank;
                        @endphp
                        <tr>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{ $val->no_bk }}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">
                                @if($val->no_bk == '')
                                    <strong>{{$val->uraian}}</strong>
                                @else
                                    {{$val->uraian}}
                                @endif
                            </td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->debet == '' ? '' : price_format($val->debet)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->kredit == '' ? '' : price_format($val->kredit)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->saldo == '' ? '' : price_format($val->saldo)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->debet_tunai == '' ? '' : price_format($val->debet_tunai)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->kredit_tunai == '' ? '' : price_format($val->kredit_tunai)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->debet_bank == '' ? '' : price_format($val->debet_bank)}}</td>
                            <td style="{{$val->no_bk == 'PM' ? 'font-weight: bold' : ''}}">{{$val->kredit_bank == '' ? '' : price_format($val->kredit_bank)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="2" class="text-center"><strong>Jumlah</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_debet)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_kredit)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_debet-$tot_kredit)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_debet_tunai)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_kredit_tunai)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_debet_bank)}}</strong></td>
                        <td class="text-center"><strong>{{price_format($tot_kredit_bank)}}</strong></td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
