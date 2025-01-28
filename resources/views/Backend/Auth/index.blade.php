<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('guest/logo.png') }}" type="image/png"/>
    <!--plugins-->
    <link href="{{ asset('guest') }}/plugins/simplebar/css/simplebar.css" rel="stylesheet"/>
    <link href="{{ asset('guest') }}/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet"/>
    <link href="{{ asset('guest') }}/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet"/>
    <!-- loader-->
    <link href="{{ asset('guest') }}/css/pace.min.css" rel="stylesheet"/>
    <script src="{{ asset('guest') }}/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('guest') }}/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('guest') }}/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="{{ asset('guest') }}/css/app.css" rel="stylesheet">
    <link href="{{ asset('guest') }}/css/icons.css" rel="stylesheet">
    <title>Login - POLRES LOTARA</title>
</head>

<body class="">
<!--wrapper-->
<div class="wrapper">
    <div class="section-authentication-cover">
        <div class="">
            <div class="row g-0">

                <div
                    class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">

                    <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
                        <div class="card-body">
                            <img src="{{ asset('guest') }}/images/login-images/login-cover.svg"
                                 class="img-fluid auth-img-cover-login" width="650" alt=""/>
                        </div>
                    </div>

                </div>

                <div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
                    <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                        <div class="card-body p-sm-5">
                            <div class="">
                                <div class="mb-3 text-center">
                                    <img src="{{ asset('guest/tribrata.png') }}" width="60" alt="">
                                </div>
                                <div class="text-center mb-4">
                                    <h5 class="">POLRES LOTARA</h5>
                                </div>
                                <div class="form-body">
                                    <form class="row g-3" action="/authentication" method="POST"
                                          autocomplete="chrome-off">
                                        @csrf
                                        <div class="col-12">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                   required>
                                        </div>
                                        <div class="col-12">
                                            <label for="inputChoosePassword" class="form-label">Password</label>
                                            <div class="input-group" id="show_hide_password">
                                                <input type="password" class="form-control border-end-0"
                                                       id="inputChoosePassword" name="password" required>
                                                <a href="javascript:;" class="input-group-text bg-transparent"><i
                                                        class="bx bx-hide"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="input-group-append">
                                                {!! NoCaptcha::display() !!}
                                            </div>
                                            @if ($errors->has('g-recaptcha-response'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary">Sign in</button>
                                            </div>
                                        </div>
                                        @if (session()->has('loginError'))
                                            <div class="alert alert-danger alert-dismissible fade show text-center"
                                                 role="alert">
                                                <strong>Gagal, </strong> Username atau password yang anda masukan salah
                                            </div>
                                        @endif
                                        @if (session()->has('success'))
                                            <div class="alert alert-success alert-dismissible fade show text-center"
                                                 role="alert">
                                                <strong>Terima kasih,</strong> Sampai Berjumpa Lagi
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--end row-->
        </div>
    </div>
</div>
<!--end wrapper-->
<!-- Bootstrap JS -->
<script src="{{ asset('guest') }}/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="{{ asset('guest') }}/js/jquery.min.js"></script>
<script src="{{ asset('guest') }}/plugins/simplebar/js/simplebar.min.js"></script>
<script src="{{ asset('guest') }}/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="{{ asset('guest') }}/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--Password show & hide js -->
<script>
    $(document).ready(function () {
        $("#show_hide_password a").on('click', function (event) {
            event.preventDefault();
            if ($('#show_hide_password input').attr("type") == "text") {
                $('#show_hide_password input').attr('type', 'password');
                $('#show_hide_password i').addClass("bx-hide");
                $('#show_hide_password i').removeClass("bx-show");
            } else if ($('#show_hide_password input').attr("type") == "password") {
                $('#show_hide_password input').attr('type', 'text');
                $('#show_hide_password i').removeClass("bx-hide");
                $('#show_hide_password i').addClass("bx-show");
            }
        });
    });
</script>
<!--app JS-->
<script src="{{ asset('guest') }}/js/app.js"></script>
</body>
</html>
