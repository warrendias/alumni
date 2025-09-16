<?php
$page_title = (auth()->user()->role == 'Coordinator') ? auth()->user()->campus->name.' Graduates' : 'UdD Graduates';
?>
@extends('layouts.app', ['title' => $page_title])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <form action="{{ url('client/graduates/students') }}" method="post" id="student-form">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if (auth()->user()->role == 'Coordinator')
                                    <div class="btn-group">
                                        <a href="#!" class="btn btn-outline-success" id="upload-csv">Upload gradutes information (.csv file)</a>
                                        <a href="#!" class="btn btn-outline-primary" id="add-account">Add Account Information</a>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <div class="row">
                                        <div class="col-xl-6 col-md-12">
                                            <div class="form-group">
                                                <label>Year Graduated</label>
                                                <select class="custom-select" name="semester" id="semester">
                                                    <option value="">All Semesters</option>
                                                    <option value="1st" {{ (isset($semester) && $semester == '1st') ? 'selected' : '' }}>1st Semester</option>
                                                    <option value="2nd" {{ (isset($semester) && $semester == '2nd') ? 'selected' : '' }}>2nd Semester</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-12">
                                            <div class="form-group chart-btn">
                                                <select name="year_graduated" id="year_graduated" class="custom-select">
                                                    @foreach ($years as $year)
                                                    <option value="{{ $year }}" {{ ($year_graduated == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped" id="graduates-table">
                            <thead>
                                <tr>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Year Graduate</th>
                                    <th>Degree</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $item)
                                <tr>
                                    <td>{{ $item->lname }}</td>
                                    <td>{{ $item->fname }}</td>
                                    <td>{{ $item->mname }}</td>
                                    <td>{{ $item->year_graduated }}</td>
                                    <td>{{ isset($item->course) ? $item->course->name : '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (auth()->user()->role == 'Coordinator')
    <div class="modal fade" id="modal-account">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Account</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('client/graduates') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="fname">First Name</label>
                            <input type="text" name="fname" id="fname" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name</label>
                            <input type="text" name="mname" id="mname" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name</label>
                            <input type="text" name="lname" id="lname" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year_graduated">Year Graduated</label>
                                    <input type="number" name="year_graduated" id="year_graduated" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="degree">Degree</label>
                                    <select class="custom-select" name="course_id" id="degree">
                                        <option value="">--</option>
                                        @foreach ($courses as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-upload-account">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Upload New Account from CSV File</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('client/graduates/upload-csv') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="file">CSV File</label>
                            <div>
                                <input type="file" name="file" id="file">
                            </div>
                        </div>
                        <div class="form-group">
                            <a href="{{ url('docs/Graduates Information.xlsx') }}" class="btn btn-success btn-xs" target="_blank"><i class="fas fa-file-excel"></i> Excel File</a>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="subtmi" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('page-js')
<script src="{{ url('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ url('assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ url('assets/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ url('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script>
$(document).ready(function () {
    $("#graduates-table").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "print"]
    }).buttons().container().appendTo('#graduates-table_wrapper .col-md-6:eq(0)');

    $('#upload-csv').click(function (e) { 
        e.preventDefault();
        $('#modal-upload-account').modal('show');
    });

    $('#add-account').click(function (e) { 
        e.preventDefault();
        $('#modal-account').modal('show');
    });

    $('#campus_id, #semester, #year_graduated').change(function (e) { 
        e.preventDefault();
        $('#student-form').submit();
    });
});
</script>
{!! JsValidator::formRequest('App\Http\Requests\GraduateRequest') !!}
@endsection

@section('page-css')
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection