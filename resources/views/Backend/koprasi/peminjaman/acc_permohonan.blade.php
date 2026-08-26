@extends('Backend.Layouts.app')
@section('title', 'Detail Peminjaman')
@section('contents')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h6 class="mb-0 text-uppercase">
                            <strong>Data Pemohon</strong>
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9lwImwPO675LQDmuGruB2Q-eYUfAdxtA_jA&s"
                                alt="foto Anggota" width="100" height="75" style="object-fit: fill">
                        </div>
                        <div class="col-md-9">
                            <div class="row ">
                                <label class="col-sm-4 col-form-label">Nama Anggota</label>
                                <div class="col-sm-8 mt-1">
                                    <input type="text" disabled class="form-control" value="{{$data->anggota['nmpeg']}}"
                                        autofocus>
                                </div>
                            </div>
                            <div class="row ">
                                <label class="col-sm-4 col-form-label">NRP</label>
                                <div class="col-sm-8 mt-1">
                                    <input type="text" disabled class="form-control" value="{{$data->anggota['nip']}}"
                                        autofocus>
                                </div>
                            </div>
                            <div class="row ">
                                <label class="col-sm-4 col-form-label">NPWP</label>
                                <div class="col-sm-8 mt-1">
                                    <input type="text" disabled class="form-control" value="{{$data->anggota['npwp']}}"
                                        autofocus>
                                </div>
                            </div>
                            <div class="row ">
                                <label class="col-sm-4 col-form-label">Bank</label>
                                <div class="col-sm-8 mt-1">
                                    <input type="text" disabled class="form-control" value="{{$data->anggota['nm_bank']}}"
                                        autofocus>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h6 class="mb-0 text-uppercase">
                            <strong>perhitungan</strong>
                        </h6>
                    </div>
                </div>
                <div class="card-body " style="height: 90% overflow-x: auto; overflow: hidden; text-overflow: ellipsis;">
                    <form id="formAcc" action="{{route('permohonan.acc', $data->id)}}" method="POST">
                        @csrf
                        <input type="hidden" name="status" id="status">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Nominal </label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="JumlahNominal" name="JumlahNominal" required
                                    autofocus>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Tenor</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="tenor" name="tenor" required autofocus>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-10"></div>
                            <div class="col-md-2">
                                <a id="hitung" class="btn btn-sm btn-secondary">Hitung</a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-5">
                                <a onclick="acc()" class="btn btn-sm btn-primary col-md-5">Terima</a>
                                <a onclick="tolak()" class="btn btn-sm btn-danger col-md-5">Tolak</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="ml-3 col-md-6 ml-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h6 class="mb-0 text-uppercase">
                            <strong>Detail Perhitungan</strong>
                        </h6>
                    </div>
                </div>
                <div class="card-body " style="height: 90% overflow-x: auto; overflow: hidden; text-overflow: ellipsis;">
                    <p><b>Permohonan</b></p>
                    <hr>
                    <p class="m-1">Permohonan Yang Diajukan</p>
                    <input type="text" disabled class="form-control" value="{{formatRupiah($data['jumlahPermohonan'])}}"
                        autofocus>
                    <p class="m-1">Ansuran yang diajukan</p>
                    <input type="text" disabled class="form-control" value="{{$data['tenorPermohonan']}} Kali" autofocus>
                    {{--=================================================--}}
                    <hr>
                    <p><b>Pinjaman Berjalan</b></p>
                    <hr>
                    <p class="m-1">Sisa Pinjaman</p>
                    <input type="text" disabled class="form-control" value="{{formatRupiah(cekSisaPinjaman($data))}}"
                        autofocus>
                    <p class="m-1">Sisa Angsuran</p>
                    <input type="text" disabled class="form-control" value="{{totalSisaSetoran($data)}} kali" autofocus>

                    {{--=================================================--}}
                    <hr>
                    <p><b>Perhitungan</b></p>
                    <hr>
                    <p class="m-1" id="titleJasa">Jasa per Bulan (Jumlah Pinjaman x 1%) </p>
                    <input id="perhitunganBunga" type="text" disabled class="form-control" value="" autofocus>
                    <p class="m-1" id="titleTotalPinjaman">Total Pinjaman (Jumlah Pinjaman + Sisa Pinjaman + Jasa)</p>
                    <textarea id="totalPeminjamanBaru" type="text" disabled class="form-control" rows="3" autofocus
                        style="resize: none;"></textarea>
                    <p class="m-1">Besar Angsuran perbulan (<b id="labelAnsuran"></b>)</p>
                    <div class="card p-2 bg-success text-dark border ">
                        <h4 id="angsuranPerbulan">Rp.0</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var JumlahNominal = document.getElementById("JumlahNominal");
        var tenor = document.getElementById("tenor");
        var itung = document.getElementById("hitung");

        var sisa = @json(cekSisaPinjaman($data));
        var tenorx = @json(totalSisaSetoran($data));

        itung.addEventListener('click', function (event) {
            // Mencegah tautan untuk berpindah halaman (opsional)

            event.preventDefault();
            if (isNaN(parseInt(JumlahNominal.value)) || isNaN(parseInt(tenor.value))) {
                alert("Silakan isi jumlah pinjaman  dan jumlah angsuran.");
                return;
            } else {
                let rawNumber = JumlahNominal.value.replace(/\./g, "");
                hitung(parseInt(rawNumber), parseInt(tenor.value) + tenorx);

            }

        });
        function hitung(pinjaman, tenor) {
            let jasaPerBulan = 0;
            let totalPinjaman = 0;
            let textBunga = "";
            let textTotal = "";
            let angsuran = 0;

            if (sisa == 0) {
                jasaPerBulan = pinjaman * 0.01;
                totalPinjaman = pinjaman + (jasaPerBulan * tenor);
                angsuran = totalPinjaman / tenor;

                document.getElementById('titleJasa').textContent = "Jasa per Bulan (Jumlah Pinjaman x 1%)";
                textBunga = formatRupiah(pinjaman) + " x 1% = " + formatRupiah(jasaPerBulan);

                document.getElementById('titleTotalPinjaman').textContent = "Total Pinjaman (Jumlah Pinjaman + (Jasa per Bulan x Tenor))";
                textTotal = formatRupiah(pinjaman) + " + (" + formatRupiah(jasaPerBulan) + " x " + tenor + ") = " + formatRupiah(totalPinjaman);
            } else {
                jasaPerBulan = (sisa + pinjaman) * 0.01;
                totalPinjaman = pinjaman + sisa + (jasaPerBulan * tenor);
                angsuran = totalPinjaman / tenor;

                document.getElementById('titleJasa').textContent = "Jasa per Bulan ((Sisa Pinjaman + Jumlah Pinjaman) x 1%)";
                textBunga = "(" + formatRupiah(sisa) + " + " + formatRupiah(pinjaman) + ") x 1% = " + formatRupiah(jasaPerBulan);

                document.getElementById('titleTotalPinjaman').textContent = "Total Pinjaman (Jumlah Pinjaman + Sisa Pinjaman + (Jasa per Bulan x Tenor))";
                textTotal = formatRupiah(pinjaman) + " + " + formatRupiah(sisa) + " + (" + formatRupiah(jasaPerBulan) + " x " + tenor + ") = " + formatRupiah(totalPinjaman);
            }

            document.getElementById('perhitunganBunga').value = textBunga;
            document.getElementById('totalPeminjamanBaru').textContent = textTotal;
            document.getElementById('angsuranPerbulan').textContent = formatRupiah(angsuran);
            document.getElementById('labelAnsuran').textContent = tenor + " kali";
        }
        function formatRupiah(angka) {
            const formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });
            return formatter.format(angka);
        }
        function acc() {
            if (isNaN(parseInt(JumlahNominal.value)) || isNaN(parseInt(tenor.value))) {
                alert("Silakan isi jumlah pinjaman  dan jumlah angsuran.");
                return;
            }
            let form = document.getElementById('formAcc');
            let input = document.getElementById('status');
            input.value = "1";
            form.submit();
        }
        function tolak() {
            let form = document.getElementById('formAcc');
            document.getElementById('JumlahNominal').value = "0";
            document.getElementById('tenor').value = "0";
            let input = document.getElementById('status');
            input.value = "0";
            form.submit();
        }
    </script>
    <script>
        $(document).ready(function () {
            $("#JumlahNominal").on("keyup", function () {
                let value = $(this).val().replace(/\D/g, "");
                let formatted = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                $(this).val(formatted);
            });
        });
    </script>

@endsection