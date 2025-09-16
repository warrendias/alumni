<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ config('app.name') }} | Register</title>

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
        <link rel="stylesheet" href="{{ url('style.css') }}">
    </head>
    <body class="hold-transition" style="font-family: 'Arimo', sans-serif;">
        <div class="container mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card card-primary card-outline card-tabs">
                        <div class="card-header p-0 pt-1 border-bottom-0">
                            <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="custom-tabs-three-home-tab" data-toggle="pill" href="#custom-tabs-three-home" role="tab" aria-controls="custom-tabs-three-home" aria-selected="true">Graduate</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-three-profile-tab" data-toggle="pill" href="#custom-tabs-three-profile" role="tab" aria-controls="custom-tabs-three-profile" aria-selected="false">Coordinator</a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-three-messages-tab" data-toggle="pill" href="#custom-tabs-three-messages" role="tab" aria-controls="custom-tabs-three-messages" aria-selected="false">University Head</a>
                                </li> --}}
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="custom-tabs-three-tabContent">
                                <div class="tab-pane fade active show" id="custom-tabs-three-home" role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                                    @include('auth.tabs.graduate')
                                </div>
                                <div class="tab-pane fade" id="custom-tabs-three-profile" role="tabpanel" aria-labelledby="custom-tabs-three-profile-tab">
                                    @include('auth.tabs.coordinator')
                                </div>
                                {{-- <div class="tab-pane fade" id="custom-tabs-three-messages" role="tabpanel" aria-labelledby="custom-tabs-three-messages-tab">
                                    ???
                                </div> --}}
                            </div>
                        </div>
                        <!-- /.card -->
                        <p class="mb-5 text-center">
                            <a href="{{ route('login') }}" class="text-center">Already have an Account?</a>
                        </p>
                    </div>                    
                </div>
            </div>
        </div>

        <!-- jQuery -->
        <script src="{{ url('assets/plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ url('assets/dist/js/adminlte.min.js') }}"></script>
        <script src="{{ url('assets/plugins/inputmask/jquery.inputmask.min.js') }}"></script>
        <script>
        $(document).ready(function () {
            $('[data-mask]').inputmask();

            $('#campus').change(function (e) { 
                e.preventDefault();
                var campus_id = $(this).val();
                $('#degree').empty();
                $('#degree').append('<option value="">--</option>');

                $.ajax({
                    type: "GET",
                    url: "{{ url('register/student?campus_id=') }}"+campus_id,
                    dataType: "json",
                    success: function (response) {
                        response.courses.forEach(item => {
                            $('#degree').append('<option value="'+item.id+'">'+item.name+'</option>');
                        });
                    }
                });
            });

            $('#degree').change(function (e) { 
                e.preventDefault();
                var course_id = $(this).val();
                $('#specialization').empty();
                $('#specialization').append('<option value="">--</option>');

                $.ajax({
                    type: "GET",
                    url: "{{ url('register/student?course_id=') }}"+course_id,
                    dataType: "json",
                    success: function (response) {
                        response.specializations.forEach(item => {
                            $('#specialization').append('<option value="'+item.name+'">'+item.name+'</option>');
                        });
                    }
                });
            });
        });
        </script>
        <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
        {!! JsValidator::formRequest('App\Http\Requests\RegisterRequest') !!}
    </body>
</html>