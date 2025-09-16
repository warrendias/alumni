@extends('layouts.app', ['title' => auth()->user()->campus->name.' Graduates'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <form action="{{ url('client/students/bulk-update') }}" method="post">
                        @csrf
                        <div class="card-header">
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-outline-success" type="submit" id="activate-btn" disabled><i class="fas fa-check fa-fw"></i> Activate</button>
                                <input type="hidden" id="total_checkbox" value="{{ count($students) }}">
                            </div>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped" id="graduates-table">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            <div class="icheck-primary d-inline">
                                                <input type="checkbox" id="check-all" id="check-all">
                                                <label for="check-all"></label>
                                            </div>
                                        </th>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Year Graduate</th>
                                        <th>Degree</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $item)
                                    <tr>
                                        <td class="text-center">
                                            <div class="icheck-primary d-inline">
                                                <input type="checkbox" class="check-box" id="check-student-{{ $item->id }}" name="student_ids[]" value="{{ $item->id }}">
                                                <label for="check-student-{{ $item->id }}"></label>
                                            </div>
                                        </td>
                                        <td>{{ $item->lname }}</td>
                                        <td>{{ $item->fname }}</td>
                                        <td>{{ $item->mname }}</td>
                                        <td>{{ $item->year_graduated }}</td>
                                        <td>{{ $item->degree }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('client/students/update-status', $item->id) }}" class="btn btn-outline-success btn-flat btn-sm">Activate</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-css')
<link rel="stylesheet" href="{{ url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@endsection

@section('page-js')
<script>
$(document).ready(function () {
    var checked = 0;

    $('#check-all').change(function (e) { 
        e.preventDefault();
        if($(this).is(":checked")) {
            $('.check-box').prop('checked', true);
            $('#activate-btn').prop('disabled', false);
        } else {
            checked = 0;
            $('.check-box').prop('checked', false);
            $('#activate-btn').prop('disabled', true);
        }
    });

    $('.check-box').change(function (e) { 
        e.preventDefault();
        if($(this).is(":checked")) {
            checked++;
        } else {
            checked--;
        }
        
        if(checked == $('#total_checkbox').val()) {
            $('#check-all').prop('checked', true);
        } else {
            $('#check-all').prop('checked', false);
        }

        if(checked != 0) {
            $('#activate-btn').prop('disabled', false);
        } else {
            $('#activate-btn').prop('disabled', true);
        }
    });
});
</script>
@endsection