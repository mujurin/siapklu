@extends('Backend.Layouts.app')
@section('title', 'Detail Berita / Pengumuman')
@section('contents')

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-6 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Preview Detail {{ $dataBlog->type }}</h3>
                    <h6 class="font-weight-normal mb-0">Judul {{ $dataBlog->type }} : <span
                            class="text-primary">{{ $dataBlog->title  }}</span></h6>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="justify-content-end d-flex">
                        <form action="{{ route('blogs.update', $dataBlog->slug) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" value="{{ $dataBlog->status }}" name="published">
                            <button class="btn {{ $dataBlog->status ? 'btn-info' : 'btn-primary' }}  btn-sm mx-1"
                                title="publish"
                                onclick="return confirm( '{{ !$dataBlog->status ? 'Apakah anda ingin mempublikasikan ?' : 'Apakah anda ingin membatalkan publikasi ?' }}')"
                                type="submit">
                                <i class="mdi mdi-newspaper"></i>
                                {{ $dataBlog->status ? 'Batalkan Publish' : 'Publish Sekarang' }}
                            </button>
                        </form>
                        {{-- <a href="{{ route('publish.update',$dataBlog->slug) }}"
                            class="btn {{ $dataBlog->status ? 'btn-success' : 'btn-primary' }}  btn-sm mx-1"
                            title="publish"><i class="mdi mdi-newspaper"></i> {{ $dataBlog->status ? 'Berhasil di publish' :
                            'Publish' }} </a> --}}
                        <a href="{{ route('blogs.edit', $dataBlog->slug) }}" class="btn btn-warning btn-sm mx-1 text-white"
                            title="ubah"><i class="mdi mdi-tooltip-edit"></i> Perbaharui </a>
                        <form action="{{ route('blogs.destroy', $dataBlog->slug) }}" method="POST">
                            @method('delete')
                            @csrf
                            <button class="btn btn-danger btn-sm" title="hapus" onclick="return confirm('are you sure ?')"
                                type="submit">
                                <i class="mdi mdi-delete"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="chartjs-size-monitor">
                            <div class="chartjs-size-monitor-expand">
                                <div class=""></div>
                            </div>
                            <div class="chartjs-size-monitor-shrink">
                                <div class=""></div>
                            </div>
                        </div>
                        <p class="card-title">Image</p>
                        @if ($dataBlog->image)
                            <div class="mx-auto d-block" style=" max-width: 450px; max-height:450px  overflow:hidden; ">
                                <img src="{{ asset('storage/' . $dataBlog->image)}}" class="img-fluid  "
                                    alt="Responsive image">
                            </div>
                        @else
                            <div class="mx-auto d-block" style=" max-width: 450px; max-height:450px  overflow:hidden; ">
                                <img src="https://source.unsplash.com/1200x400/?news" class="img-fluid  "
                                    alt="Responsive image">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="chartjs-size-monitor">
                            <div class="chartjs-size-monitor-expand">
                                <div class=""></div>
                            </div>
                            <div class="chartjs-size-monitor-shrink">
                                <div class=""></div>
                            </div>
                        </div>
                        <p class="card-title">Detail {{ $dataBlog->type }}</p>
                        <table class="table table-striped table-responsive">
                            <tbody>
                                <tr>
                                    <td>Judul</td>
                                    <td>: {{ $dataBlog->title }}</td>
                                </tr>
                                <tr>
                                    <td>Sumber</td>
                                    @if($dataBlog->id_bagian == '0' || empty($dataBlog->bagian))
                                        <td>: Admin Polres</td>
                                    @else
                                        <td>: {{ $dataBlog->bagian->name }}</td>
                                    @endif

                                </tr>

                                <tr>
                                    <td>Slug</td>
                                    <td>: {{ $dataBlog->slug }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Publish</td>
                                    <td>: {{ dateChange($dataBlog->published_at) }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Buat</td>
                                    <td>: {{ $dataBlog->created_at->diffForHumans()  }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Ubah</td>
                                    <td>: {{ $dataBlog->updated_at->diffForHumans()  }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="chartjs-size-monitor">
                            <div class="chartjs-size-monitor-expand">
                                <div class=""></div>
                            </div>
                            <div class="chartjs-size-monitor-shrink">
                                <div class=""></div>
                            </div>
                        </div>
                        <p class="card-title">ISI {{ $dataBlog->type }}</p>
                        <p class="font-weight-500"> {!! $dataBlog->body !!} </p>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection