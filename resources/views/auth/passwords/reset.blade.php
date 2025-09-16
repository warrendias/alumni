<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ config('app.name') }} | Log in</title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;500;600;700&display=swap" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ url('assets/plugins/fontawesome-free/css/all.min.css') }}" />
        <!-- icheck bootstrap -->
        <link rel="stylesheet" href="{{ url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" />
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ url('assets/dist/css/adminlte.min.css') }}" />
    </head>
    <body class="hold-transition" style="font-family: 'Arimo', sans-serif;">
        <div style="height: 95vh; margin-top: 120px">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center mb-5">
                        <img src="{{ url('assets/dist/img/logo.png') }}" style="width: 10%">
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-3"></div>
                <div class="col-3">
                    <div class="login-logo">
                        <a href="{{ url('/') }}"><b>{{ config('app.name') }}</b></a>
                    </div>
                    <!-- /.login-logo -->
                    <div class="card">
                        <div class="card-body login-card-body">
                            <p class="login-box-msg">Password Reset</p>
        
                            <form action="{{ route('password.update') }}" method="post">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="input-group mb-3">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ $email ?? old('email') }}" />
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-envelope"></span>
                                        </div>
                                    </div>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password" />
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-lock"></span>
                                        </div>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Retype Password" name="password_confirmation" />
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <span class="fas fa-lock"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-8 d-flex align-items-center"></div>
                                    <!-- /.col -->
                                    <div class="col-4">
                                        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>
        
                            <p class="mb-5">
                                <hr>
                            </p>
                            <p class="mb-0 text-center">
                                <a href="{{ route('login') }}" class="text-center">Login Account</a>
                            </p>
                        </div>
                        <!-- /.login-card-body -->
                    </div>
                </div>
                <div class="col-3 px-5">
                    <div class="text-center">
                        <h3>About the System</h3>
                    </div>
                    <div>
                        <p>E-vistiguim Alumni is a web-based system that could help Pangasinan State University to have an efficient and effective mechanism or tool to assess the employability of graduates. As an innovation of the  traditional system, this could reduce the difficulty of the conduct of tracer studies in order to improve the quality of the degree programs’ curriculum aligned to the thrusts of the world work market. Thus, it could also provide strong support to the conduct of quality assurance mechanisms (e.g. AACCUP accreditation, ISO, IiP, etc.).</p>
                    </div>
                </div>
                <div class="col-3"></div>
            </div>
        </div>
        <!-- /.login-box -->

        <!-- jQuery -->
        <script src="{{ url('assets/plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ url('assets/dist/js/adminlte.min.js') }}"></script>
    </body>
</html>