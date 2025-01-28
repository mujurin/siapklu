@extends('Backend.Layouts.app')
@section('title', 'Detail Gaji')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Detail Gaji Tahun {{$tahun}}</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item active" aria-current="page">Nama Anggota : <strong>{{$nama}}</strong></li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        @foreach($data as $item)
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <div>
                            <h6 class="mb-0">Bulan {{ date("F", mktime(0, 0, 0, $item->bulan, 1))}}</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="ms-auto">
                        Total Bersih : <h5>Rp. {{price_format($item->pokok-$item->potongan)}}</h5>
                    </div>
                    <a href="/anggota/rincian/{{$nip}}/{{$item->bulan}}/{{$item->tahun}}" class="btn btn-info btn-sm text-white" title="Rincian Gaji">
                        <i class="lni lni-eye"></i> Rincian
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

@endsection
