@extends('Backend.Layouts.app')
@section('title', 'Dashboard')
@section('contents')

    <div class="row container">
        <div class="card">
            <div class="col-md-12 mx-auto my-4">
                <div class="d-flex align-self-end">
                    <form action="/dashboard" class="float-lg-end " method="GET">
                        <div class="row row-cols-lg-2 row-cols-xl-auto g-2">
                            <div class="col">
                                <h5>Selamat Datang di SIAP KLU (Sistem Informasi Anggaran Polres Kabupaten Lombok Utara) </h5>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row container">
        <div class="card">
            <div class="col-md-12 mx-auto my-4">
                <div class="d-flex align-self-end">
                    <div style="width: 100%; margin: auto;">
                        <canvas id="myChartRealisasi"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row container">
        <div class="card">
            <div class="col-md-12 mx-auto my-4">
                <div class="d-flex align-self-end">
                    <div style="width: 100%; margin: auto;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const labelR = @json($labelRealisasi);
        const dataValueR = @json($dataRealisasi);

        function getRandomColor() {
            const r = Math.floor(Math.random() * 255);
            const g = Math.floor(Math.random() * 255);
            const b = Math.floor(Math.random() * 255);
            return `rgba(${r}, ${g}, ${b}, 0.7)`; // Warna dengan transparansi
        }

        // Membuat array warna acak untuk setiap batang
        const backgroundColorR = dataValueR.map(() => getRandomColor());

        const dataR = {
            labels: labelR,
            datasets: [{
                label: 'Realisasi Anggaran dalam persentase (%)',
                backgroundColor: backgroundColorR,
                borderColor: backgroundColorR.map(color => color.replace('0.7', '1')),
                data: dataValueR,
            }]
        };

        const configR = {
            type: 'bar', // Bisa juga 'line', 'pie', dll
            data: dataR,
            options: {}
        };

        var myChartRealisasi = new Chart(
            document.getElementById('myChartRealisasi'),
            configR
        );
    </script>

    <script>
        const labels = @json($labelBerita);
        const dataValues = @json($dataBerita);

        function getRandomColor() {
            const r = Math.floor(Math.random() * 255);
            const g = Math.floor(Math.random() * 255);
            const b = Math.floor(Math.random() * 255);
            return `rgba(${r}, ${g}, ${b}, 0.7)`; // Warna dengan transparansi
        }

        // Membuat array warna acak untuk setiap batang
        const backgroundColors = dataValues.map(() => getRandomColor());

        const data = {
            labels: labels,
            datasets: [{
                label: 'Jumlah Unggahan Berita',
                backgroundColor: backgroundColors,
                borderColor: backgroundColors.map(color => color.replace('0.7', '1')),
                data: dataValues,
            }]
        };

        const config = {
            type: 'bar', // Bisa juga 'line', 'pie', dll
            data: data,
            options: {}
        };

        var myChart = new Chart(
            document.getElementById('myChart'),
            config
        );
    </script>
@endsection
