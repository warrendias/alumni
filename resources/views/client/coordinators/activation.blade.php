@extends('layouts.app', ['title' => 'Coordinators'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-body table-responsive">
                        <table class="table table-striped" id="coordinator-table">
                            <thead>
                                <tr>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Mobile Number</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $item)
                                <tr>
                                    <td>{{ $item->lname }}</td>
                                    <td>{{ $item->fname }}</td>
                                    <td>{{ $item->mname }}</td>
                                    <td>{{ $item->mobile_number }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('client/students/update-status', $item->id) }}" class="btn btn-outline-success btn-sm">Activate</a>
                                        <a href="#!" onclick="deleteUser({{ $item->id }})" class="btn btn-outline-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    $("#coordinator-table").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "print"]
    }).buttons().container().appendTo('#coordinator-table_wrapper .col-md-6:eq(0)');
});

function deleteUser(id) {
    if(confirm('Are you sure you want to delete thid user?')) {
        $.ajax({
            type: "DELETE",
            url: "{{ url('client/coordinators') }}/"+id,
            dataType: "json",
            success: function (response) {
                location.reload();
            }
        });
    }
}
</script>
@endsection

@section('page-css')
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection