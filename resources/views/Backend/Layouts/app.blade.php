<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--favicon-->
    <link rel="icon" href="{{ asset('guest/logo.png') }}" type="image/png"/>
    <!--plugins-->
    <link href="{{asset('guest')}}/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="{{asset('guest')}}/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="{{asset('guest')}}/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet"/>
    <!-- loader-->
    <link href="{{asset('guest')}}/css/pace.min.css" rel="stylesheet"/>
    <script src="{{asset('guest')}}/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="{{asset('guest')}}/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{asset('guest')}}/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="{{asset('guest')}}/css/app.css" rel="stylesheet">
    <link href="{{asset('guest')}}/css/icons.css" rel="stylesheet">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="{{asset('guest')}}/css/dark-theme.css"/>
    <link rel="stylesheet" href="{{asset('guest')}}/css/semi-dark.css"/>
    <link rel="stylesheet" href="{{asset('guest')}}/css/header-colors.css"/>
    <title>SIAPKLU | @yield('title')</title>
    <link href="{{ asset('guest') }}/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
    @stack('style')
    <script src="{{asset('guest')}}/js/jquery.min.js"></script>
    <script src="{{asset('guest')}}/plugins/chartjs/js/chart.js"></script>
</head>

<body >
<div class="wrapper">
    @include('Backend.Layouts.sidebar')
    @include('Backend.Layouts.header')
    <div class="page-wrapper">
        <div class="page-content">
            @yield('contents')
        </div>
    </div>
    <div class="overlay toggle-icon"></div>
    <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
    <footer class="page-footer">
        <p class="mb-0">POLRES LOTARA © 2024. All right reserved.</p>
    </footer>
</div>
@include('Backend.Layouts.footer')
</body>

</html>
