@extends('Backend.Layouts.app')
@section('title', 'Pangkat')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Pangkat</div>

        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Pangkat</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="mb-0">Data Pangkat</h6>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive ">
                <table id="example2" class="table table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Golongan</th>
                        <th>Pangkat</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($data as $val )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{$val->kdgol}}</td>
                            <td>{{$val->pangkat}}
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
