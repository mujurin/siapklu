@extends('Backend.Layouts.app')
@section('title', 'Rincian Detail RPD')
@section('contents')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Rincian RPD
                        <strong>{{$data->nama}}</strong></li>
                </ol>
            </nav>
        </div>
    </div>
    @if (session()->has('success'))
        <div class="ms-auto">
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-white">Berhasil</h6>
                        <div class="text-white">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="ms-auto">
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-white">Gagal</h6>
                        <div class="text-white">{{ session('error') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div class="ms-auto">
{{--                    <form action="/importRealisasi/{{$id}}" method="post" enctype="multipart/form-data">--}}
{{--                        @csrf--}}
{{--                        <div class="input-group mb-3">--}}
{{--                            <input type="file" class="form-control" name="file" id="inputGroupFile03"--}}
{{--                                   placeholder="pilih file" aria-describedby="inputGroupFileAddon03"--}}
{{--                                   aria-label="Upload"--}}
{{--                                   accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"--}}
{{--                                   required>--}}
{{--                            <button class="btn btn-primary" type="submit" id="inputGroupFileAddon03"><i--}}
{{--                                    class="bx bx-upload"></i> import RPD--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </form>--}}
                    @if($id == $bagian && count($data->kegiatan) == 0 )
                        <form action="/importRealisasi/{{$id}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="file" class="form-control" name="file" id="inputGroupFile03"
                                       placeholder="pilih file" aria-describedby="inputGroupFileAddon03"
                                       aria-label="Upload"
                                       accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                       required>
                                <button class="btn btn-primary" type="submit" id="inputGroupFileAddon03"><i
                                            class="bx bx-upload"></i> import RPD
                                </button>
                            </div>
                        </form>
                    @elseif($id == $bagian && count($data->kegiatan) > 0)
                        <div class="ms-auto">
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalLihatRealisasi">Lihat Realisasi <i
                                            class="lni lni-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal fade" id="modalLihatRealisasi" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary ">
                                        <h5 class="modal-title text-white">Realisasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <div class="table-responsive ">
                                        <table id="" class="table table-hover" style="font-size: 9pt">
                                            <thead>
                                            <tr>
                                                <th>Bulan</th>
                                                <th>Jumlah</th>
                                                <th>Dokumen Realisasi</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($dataDetail as $val)
                                                <tr>
                                                    <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                                                    <td>Rp. {{ price_format($val->jumlah) }}</td>
                                                    <td><a href="{{asset('/realisasi/'.$val->file)}}" target="_blank">Unduh</a> </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalImportRealisasi">Import Realisasi <i
                                            class="lni lni-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal fade" id="modalImportRealisasi" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary ">
                                        <h5 class="modal-title text-white">Input Realisasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <form class="form" action="/importRealisasiDetail/{{$id}}" method="post"
                                          enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Bulan :</strong></label>
                                                <div class="input-group mb-3"><span class="input-group-text"
                                                                                    id="basic-addon1"><i
                                                                class="bx bx-moon"></i></span>
                                                    <select name="bulan" class="form-control" required>
                                                        @for ($month = 1; $month <= 12; $month++)
                                                            <option
                                                                    value="{{ $month }}" {{ ($month == $currentMonth-1) ? 'selected' : '' }}>
                                                                {{ \Carbon\Carbon::parse("2023-$month-01")->format('F') }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Total Realisasi:</strong> </label>
                                                <div class="input-group mb-3"><span class="input-group-text"
                                                                                    id="basic-addon1">Rp</span>
                                                    <input type="text" class="form-control"
                                                           placeholder="Jumlah Realisasi" aria-label="jumlah"
                                                           aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                           name="jumlah" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Unggah Bukti:</strong></label>
                                                <div class="input-group mb-3"><span class="input-group-text"
                                                                                    id="basic-addon1"><i
                                                                class="bx bx-file"></i></span>
                                                    <input type="file" class="form-control" name="file"
                                                           id="inputGroupFile03"
                                                           placeholder="pilih file"
                                                           aria-describedby="inputGroupFileAddon03"
                                                           aria-label="Upload"
                                                           accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                                           required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-secondary"
                                                    data-bs-dismiss="modal">Tutup
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="ms-auto">
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalLihatRealisasi">Lihat Realisasi <i
                                            class="lni lni-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal fade" id="modalLihatRealisasi" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary ">
                                        <h5 class="modal-title text-white">Realisasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <div class="table-responsive ">
                                        <table id="" class="table table-hover" style="font-size: 9pt">
                                            <thead>
                                            <tr>
                                                <th>Bulan</th>
                                                <th>Jumlah</th>
                                                <th>Dokumen Realisasi</th>
                                                <th>Aksi</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($dataDetail as $val)
                                                <tr>
                                                    <td>{{ date("F", mktime(0, 0, 0, $val->bulan, 1))}}</td>
                                                    <td>Rp. {{ price_format($val->jumlah) }}</td>
                                                    <td><a href="{{asset('/realisasi/'.$val->file)}}" target="_blank">Unduh</a> </td>
                                                    <td>
                                                        <form action="/realisasi/delete/{{$val->id}}" method="POST">
                                                            @method('delete')
                                                            @csrf
                                                            <button type="submit" name="button" class="btn btn-danger btn-sm" title="Hapus Realisasi"
                                                                    onclick="return confirm('apakah anda benar ingin menghapus realisasi ini ?')">
                                                                <i class="bx bx-trash p-3"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive ">
                <table id="rincian" class="table table-bordered table-hover" style="font-size: 9pt">
                    <thead>
                    <tr>
                        <th width="100">Kegiatan</th>
                        <th>Jenis Kegiatan</th>
                        <th>Pagu</th>
                        <th>Jan</th>
                        <th>Feb</th>
                        <th>Mar</th>
                        <th>Apr</th>
                        <th>Mei</th>
                        <th>Jun</th>
                        <th>Jul</th>
                        <th>Ags</th>
                        <th>Sep</th>
                        <th>Okt</th>
                        <th>Nov</th>
                        <th>Des</th>
                        <th>Total</th>
                        <th>Sisa</th>
                        @if($bagian == '0')
                            <th>Aksi</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data->kegiatan as $val)
                        <tr>
                            <td><strong>{{$val->nama_kegiatan}}</strong></td>
                            <td colspan="18"></td>
                        </tr>
                        @if(count($val->kegiatanSub) > 0)
                            @foreach($val->kegiatanSub as $item)
                                @php $total = $item->jan+$item->feb+$item->mar+$item->apr+$item->may+$item->jun+$item->jul+$item->aug+$item->sep+$item->oct+$item->nov+$item->dec; @endphp
                                <tr>
                                    <td>
                                        &nbsp;&nbsp; <i class="lni lni-more-alt"></i> {{$item->nama_sub_kegiatan}}
                                    </td>
                                    <td>{{$item->ket}}</td>
                                    <td>Rp. {{price_format($item->pagu)}}</td>
                                    <td>Rp. {{price_format($item->jan)}}</td>
                                    <td>Rp. {{price_format($item->feb)}}</td>
                                    <td>Rp. {{price_format($item->mar)}}</td>
                                    <td>Rp. {{price_format($item->apr)}}</td>
                                    <td>Rp. {{price_format($item->may)}}</td>
                                    <td>Rp. {{price_format($item->jun)}}</td>
                                    <td>Rp. {{price_format($item->jul)}}</td>
                                    <td>Rp. {{price_format($item->aug)}}</td>
                                    <td>Rp. {{price_format($item->sep)}}</td>
                                    <td>Rp. {{price_format($item->oct)}}</td>
                                    <td>Rp. {{price_format($item->nov)}}</td>
                                    <td>Rp. {{price_format($item->dec)}}</td>
                                    <td>Rp. {{price_format($total)}}</td>
                                    <td>Rp. {{price_format($item->pagu-$total)}}</td>
                                    @if($bagian == '0')
                                        <td>
                                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                                data-bs-target="#modalEditRealisasi{{$item->id}}"> ubah
                                        </button>

                                        <div class="modal fade" id="modalEditRealisasi{{$item->id}}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-md">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary ">
                                                    <h5 class="modal-title text-white">Edit Kegiatan Realisasi</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <form class="form" action="/editRealisasiDetail/{{$item->id}}" method="post"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Kegiatan</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Kegiatan Realisasi" aria-label="kegiatan"
                                                                    aria-describedby="basic-addon1"
                                                                    name="kegiatan" value="{{$item->nama_sub_kegiatan}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Pagu</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Pagu" aria-label="pagu"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="pagu" value="{{number_format(($item->pagu == null ? 0 : $item->pagu), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Jan</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Januari" aria-label="jan"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="jan" value="{{number_format(($item->jan == null ? 0 : $item->jan), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Feb</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Februari" aria-label="feb"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="feb" value="{{number_format(($item->feb == null ? 0 : $item->feb), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Mar</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Maret" aria-label="mar"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="mar" value="{{number_format(($item->mar == null ? 0 : $item->mar), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Apr</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="April" aria-label="apr"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="apr" value="{{number_format(($item->apr == null ? 0 : $item->apr), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Mei</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Mei" aria-label="mei"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="mei" value="{{number_format(($item->may == null ? 0 : $item->may), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Jun</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Juni" aria-label="jun"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="jun" value="{{number_format(($item->jun == null ? 0 : $item->jun), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Jul</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Juli" aria-label="jul"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="jul" value="{{number_format(($item->jul == null ? 0 : $item->jul), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Aug</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Agustus" aria-label="aug"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="aug" value="{{number_format(($item->aug == null ? 0 : $item->aug), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Sept</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="September" aria-label="sep"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="sep" value="{{number_format(($item->sep == null ? 0 : $item->sep), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Okt</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Oktober" aria-label="okt"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="okt" value="{{number_format(($item->oct == null ? 0 : $item->oct), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Nov</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="November" aria-label="nov"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="nov" value="{{number_format(($item->nov == null ? 0 : $item->nov), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="input-group mb-3"><span class="input-group-text"
                                                                                                id="basic-addon1">Des</span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Desember" aria-label="dec"
                                                                    aria-describedby="basic-addon1" onkeyup="ubahFormat(this)"
                                                                    name="dec" value="{{number_format(($item->dec == null ? 0 : $item->dec), 0, ',', '.')}}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary"
                                                                data-bs-dismiss="modal">Tutup
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
<script>
    function ubahFormat(th) {
        return $(th).mask('000.000.000.000', {reverse: true});
    }
</script>
@push('script')
    {{--    <script>--}}
    {{--        $(document).ready(function () {--}}
    {{--            $('#rincian').DataTable({--}}
    {{--                "pageLength": 20,--}}
    {{--                "lengthChange": false,--}}
    {{--                // "paging": false,--}}
    {{--                "info": false,--}}
    {{--                // "searching": false,--}}
    {{--            });--}}
    {{--        });--}}

    {{--    </script>--}}
@endpush
