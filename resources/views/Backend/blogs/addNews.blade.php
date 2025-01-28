@extends('Backend.Layouts.app')
@section('title', 'Tambah Berita')
@section('contents')
    <style>
        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none;
        }
    </style>
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">
                    <span>Form Berita / Pengumuman Terbaru</span>
                </h4>
                <p class="card-description text-center">
                    Isikan Berita / Pengumuman faktual
                </p>
                <form action="{{ route('blogs.store') }}" class="forms-sample" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Judul</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                   placeholder="Judul" name="title" value="{{ old('title') }}" required autofocus>
                            @error('title')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Slug</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('slug') is-invalid @enderror "
                                   placeholder="Slug" name="slug" value="{{ old('slug') }}" id="slug" required autofocus
                                   readonly>
                            @error('slug')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Tipe</label>
                        <div class="col-sm-10">
                            <select class="announce form-control" name="type" required autofocus>
                                @if (old('type')=='Berita')
                                    <option value="Berita" selected>Berita</option>
                                    <option value="Pengumuman">Pengumuman</option>
                                @elseif (old('type')=='Pengumuman')
                                    <option value="Berita">Berita</option>
                                    <option value="Pengumuman" selected>Pengumuman</option>
                                @else
                                    <option value="Berita">Berita</option>
                                    <option value="Pengumuman">Pengumuman</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Isi Berita</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="body" rows="10"></textarea>
{{--                            <input type="hidden" name="body" id="body" required value="{{ old('body') }}" autofocus>--}}
{{--                            <trix-editor input="body"></trix-editor>--}}
{{--                            @error('body')--}}
{{--                            <small class="form-text text-danger">{{ $message }}</small>--}}
{{--                            @enderror--}}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">File upload </label>
                        <div class="col-sm-10">
                            <input type="file" name="image" id="image"
                                   class="form-control  @error('image') is-invalid @enderror" onchange="previewImage()">
                            <small class="form-text text-muted">maximal size 2Mb - Rekomendasi 800x600 pixel</small>
                            @error('image')
                            <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                            <img class="img-preview img-fluid col-sm-4">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-2 col-form-label"></div>
                        <div class="col-sm-10 col-md-10 float-lg-end">
                            <button type="submit" class="btn btn-sm btn-primary mr-2">Simpan</button>
                            <button class="btn btn-sm btn-light">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('trix-file-accept', function (e) {
            e.preventDefault();
        });

        {{--  Create automatis slug  --}}
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');

        title.addEventListener('change', function () {
            fetch('/slugs/checkSlug?title=' + title.value)
                .then(response => response.json())
                .then(data => slug.value = data.slug)
        });

        {{--  Create PreviewImage  --}}
        function previewImage() {
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview');

            imgPreview.style.display = 'block';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function (oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
@endsection
