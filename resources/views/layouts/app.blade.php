<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name') }}</title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="{{ url('assets/plugins/fontawesome-free/css/all.min.css') }}" />
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ url('assets/dist/css/adminlte.min.css') }}" />
        @yield('page-css')
        <style>
        .brand-link:hover {
            color: #333;
        }
        .notif-icon {
            border-radius: 100px;
            width: 50px;
            height: 50px;
            object-fit: cover;
            border: 1px solid #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
        }
        @media(min-width: 320px) {
            .chart-btn, .alum-btn {
                margin-top: 0px;
            }
        }
        @media(min-width: 425px) {
            .img-thumbnail {
                display: none;
            }
        }
        @media(min-width: 768px) {
            .img-thumbnail {
                display: block;
            }
        }
        @media(min-width: 1024px) {
            .alum-btn {
                margin-top: 32px;
            }
        }
        @media(min-width: 1200px) {
            .chart-btn {
                margin-top: 32px;
            }
        }
        </style>
    </head>
    <body class="hold-transition sidebar-mini">
        <div class="wrapper">
            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Left navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                    </li>
                    <li class="nav-item d-none d-sm-inline-block">
                        <a href="{{ url('home') }}" class="nav-link">{{ config('app.name') }}</a>
                    </li>
                </ul>

                <!-- Right navbar links -->
                <ul class="navbar-nav ml-auto">
                    @if (auth()->user()->role != 'Admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" data-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            @foreach (auth()->user()->getNotifications() as $item)
                            <a href="{{ $item->link }}" class="dropdown-item">
                                <!-- Message Start -->
                                <div class="media">
                                    {!! $item->notif_type !!}
                                    <div class="media-body">
                                        <p class="text-sm">{{ $item->content }}</p>
                                        <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> {{ $item->created_at_display }}</p>
                                    </div>
                                </div>
                                <!-- Message End -->
                            </a>
                            @endforeach
                            <div class="dropdown-divider"></div>
                            <a href="{{ url('client/notifications') }}" class="dropdown-item dropdown-footer">See All Notifications</a>
                        </div>                        
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" data-slide="true" href="#" role="button">
                            <i class="fas fa-user"></i> &nbsp;&nbsp;
                            Hi {{ auth()->user()->fname }}
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.navbar -->

            <!-- Main Sidebar Container -->
            <aside class="main-sidebar sidebar-white-primary elevation-4" style="background: #fff;">
                <!-- Brand Logo -->
                <div class="brand-link">
                    <img src="{{ url('assets/dist/img/logo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: 0.8;" />
                    <span class="brand-text font-weight-light">{{ config('app.name') }}</span>
                </div>

                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Sidebar Menu -->
                    <nav class="mt-2">
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                            <li class="nav-item">
                                <a href="{{ url('home') }}" class="nav-link {{ (\Request::path() == 'home') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-tachometer-alt"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('client/settings/account') }}" class="nav-link {{ (\Request::path() == 'client/settings/account') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-user-circle"></i>
                                    <p>Account Info</p>
                                </a>
                            </li>
                            @if (auth()->user()->role == 'Student')
                            <li class="nav-item">
                                <a href="{{ url('client/survey/create') }}?tab=information" class="nav-link {{ (\Request::path() == 'client/survey/create') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-clipboard"></i>
                                    <p>Tracer Survey</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('client/messages') }}" class="nav-link {{ (\Request::path() == 'client/messages') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-comments"></i>
                                    <p>Messages</p>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role == 'Coordinator' || auth()->user()->role == 'Admin')
                            <li class="nav-item">
                                <a href="{{ url('client/grad-profile') }}" class="nav-link {{ (\Request::path() == 'client/grad-profile') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-clipboard"></i>
                                    <p>Graduates Profile</p>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role == 'Coordinator')
                            <li class="nav-item">
                                <a href="{{ url('client/messages') }}" class="nav-link {{ (\Request::path() == 'client/messages') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-comments"></i>
                                    <p>Messages</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('client/graduates') }}" class="nav-link {{ (\Request::path() == 'client/graduates') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-user-graduate"></i>
                                    <p>Graduates</p>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role == 'Admin')
                            <li class="nav-item">
                                <a href="#" class="nav-link {{ (\Request::path() == 'client/graduates' || \Request::path() == 'client/coordinators' && !isset($_GET['type'])) ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-users"></i>
                                    <p>
                                        Users
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview" style="display: none;">
                                    <li class="nav-item">
                                        <a href="{{ url('client/graduates') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Graduates</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('client/coordinators') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Coordinators</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(auth()->user()->role == 'Coordinator')
                            <li class="nav-item">
                                <a href="{{ url('client/students') }}" class="nav-link {{ (\Request::path() == 'client/students') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-user-check"></i>
                                    <p>User Activation</p>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role == 'Admin')
                            <li class="nav-item">
                                <a href="{{ url('client/coordinators?type=activation') }}" class="nav-link {{ (isset($_GET['type']) && $_GET['type'] == 'activation') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-user-check"></i>
                                    <p>User Activation</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="{{ url('client/instrument/create') }}" class="nav-link {{ (\Request::path() == 'client/intrument/create') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-clipboard-list fa-fw"></i>
                                    <p>Tracer Instrument</p>
                                </a>
                            </li> --}}
                            <li class="nav-item">
                                <a href="{{ url('client/gallery') }}" class="nav-link {{ (\Request::path() == 'client/gallery') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-images fa-fw"></i>
                                    <p>Gallery</p>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role != 'Student')
                            <li class="nav-item">
                                <a href="{{ url('client/suggestions') }}" class="nav-link {{ (\Request::path() == 'client/suggestions') ? 'active' : '' }}">
                                    <i class="nav-icon fa-fw fas fa-clipboard-list fa-fw"></i>
                                    <p>Suggestions</p>
                                </a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="nav-icon fa-fw fas fa-sign-out-alt"></i>
                                    <p>Logout</p>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </nav>
                    <!-- /.sidebar-menu -->
                </div>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0">{{ $title }}</h1>
                            </div>
                            <!-- /.col -->
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="{{ url('home') }}">Home</a></li>
                                    <li class="breadcrumb-item active">{{ $title }}</li>
                                </ol>
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->
                @yield('content')

            </div>
            <!-- /.content-wrapper -->

            <!-- Main Footer -->
            <footer class="main-footer">
                <!-- To the right -->
                <div class="float-right d-none d-sm-inline">
                    Anything you want
                </div>
                <!-- Default to the left -->
                <strong>Copyright &copy; {{ date('Y') }}.</strong> All rights reserved.
            </footer>
        </div>
        <!-- ./wrapper -->

        <!-- REQUIRED SCRIPTS -->

        <!-- jQuery -->
        <script src="{{ url('assets/plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ url('assets/dist/js/adminlte.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
        <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        </script>
        @yield('page-js')
    </body>
</html>