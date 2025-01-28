@extends('Backend.Layouts.app')
@section('title', 'Rincian Gaji')
@section('contents')
    <div class="row">
        <div class="card">
            <div class="card-header text-center">
                <div class="col-md-12">
                    <h5 class="mb-0 ">POLRES LOMBOK UTARA</h5>
                    <h6>PENYESUAIAN TUNJANGAN ANGGOTA</h6>
                    <p>Periode : Bulan {{ date("F", mktime(0, 0, 0, $bulan, 1))}} Tahun {{$tahun}}</p>
                </div>
            </div>

            <div class="card-body">
                <div class="ms-auto">
                    <p>Nama : <strong>{{$data->anggota->nmpeg}}</strong></p>
                    <p>NRP : <strong>{{$data->nip}}</strong></p>
                    <p>Pangkat : <strong>{{$data->anggota->pangkat->pangkat}}</strong></p>
                </div>
                <hr>
                <div class="ms-auto">
                    <form class="form" action="/saveBalance"
                          method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="nip" value="{{$data->nip}}">
                        <div class="mb-3">
                            <label class="form-label"><strong>TOTAL TUNJANGAN:</strong> </label>
                            <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1">Rp</span>
                                <input type="text" class="form-control pagu" placeholder="Jumlah Tunjangan"
                                       aria-label="jumlah"
                                       aria-describedby="basic-addon1" name="jumlah"
                                       value="{{$data->jumlah}}" readonly>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label"><strong>RINCIAN POTONGAN:</strong> </label>
                        </div>
                        @php
                            $potonganTot = 0;
                        @endphp
                        @foreach($data->potongan_tunkin as $val)
                            @php $potonganTot+= $val->jumlah; @endphp
                            <div class="mb-3">
                                <label class="form-label"><strong>{{$val->jenis_pot}}:</strong> </label>
                                <div class="input-group mb-3"><span class="input-group-text" id="basic-addon1">Rp</span>
                                    <input type="text" class="form-control" placeholder="Jumlah Potongan"
                                           aria-label="jumlah"
                                           aria-describedby="basic-addon1"
                                           name="potongan[{{$val->id}}]" value="{{$val->jumlah}}">
                                </div>
                            </div>
                        @endforeach
                        <div class="mb-3">
                            <label class="form-label"><strong>TOTAL POTONGAN:</strong> </label>
                            <div class="input-group mb-3">
                                <span class="input-group-text totalHitung text-white"
                                      id="basic-addon1">Rp. {{price_format($potonganTot)}}</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>TOTAL DITERIMA:</strong> </label>
                            <div class="input-group mb-3">
                                <span class="input-group-text totalTerima text-white"
                                      id="basic-addon1">Rp. {{price_format($data->jumlah-$potonganTot)}}</span>
                            </div>
                        </div>
                        <div class="float-lg-end">
                            <div class="position-relative">
                                <button type="submit" class="btn btn-sm btn-primary mb-3 mb-lg-0"><i
                                            class="bx bxs-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function () {
            $(".totalHitung").addClass('bg-danger');
            $(".totalTerima").addClass('bg-danger');
            $(document).on('keyup', "input[name*='potongan']", function () {
                var sum = 0;
                //iterate through each textboxes and add the values
                $("input[name*='potongan']").each(function () {
                    //add only if the value is number
                    if (!isNaN(this.value) && this.value.length != 0) {
                        sum += parseFloat(this.value);
                    }
                });

                if(parseFloat(sum.toFixed()) <= parseFloat($(".pagu").val())) {
                    $(".totalHitung").removeClass('bg-danger');
                    $(".totalHitung").addClass('bg-primary');
                    $(".totalTerima").removeClass('bg-danger');
                    $(".totalTerima").addClass('bg-success');
                } else {
                    $(".totalHitung").removeClass('bg-primary');
                    $(".totalHitung").addClass('bg-danger');
                    $(".totalTerima").removeClass('bg-success');
                    $(".totalTerima").addClass('bg-danger');
                }

                $(".totalHitung").html("Rp. "+sum.toFixed());
                $(".totalTerima").html("Rp. "+($(".pagu").val()-sum.toFixed()));
            });
        });

        function ubahFormat(th) {
            return $(th).mask('000.000.000.000', {reverse: true});
        }
    </script>
@endpush
