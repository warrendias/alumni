@extends('layouts.app', ['title' => 'Gallery'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="{{ url('client/gallery/create') }}" class="btn btn-outline-primary">Add Image</a>
                        </div>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped" id="graduates-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Filename</th>
                                    <th>Date Uploaded</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($galleries as $item)
                                <tr>
                                    <td><img src="{{ url($item->filename) }}" class="img-thumbnail" style="width: 150px; height: 80px; object-fit: cover"></td>
                                    <td>{{ $item->base_filename }}</td>
                                    <td>{{ $item->created_at_display }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('client/gallery', $item->id) }}/edit" class="btn btn-outline-success btn-sm"><i class="fas fa-edit fa-fw"></i> Edit</a>
                                        <a href="#!" onclick="deleteImage({{ $item->id }})" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt fa-fw"></i> Delete</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No data available</td>
                                </tr>
                                @endforelse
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
<script>
function deleteImage(id) {
    if(confirm('Are you sure you want to delete this image?')) {
        $.ajax({
            type: "DELETE",
            url: "{{ url('client/gallery') }}/"+id,
            dataType: "json",
            success: function (response) {
                location.reload();
            }
        });
    }
}
</script>
@endsection