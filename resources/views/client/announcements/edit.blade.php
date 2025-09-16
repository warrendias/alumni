@extends('layouts.app', ['title' => 'Update Announcement'])
@section('content')
<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="{{ url('client/announcements') }}" class="btn btn-outline-danger">Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <form action="{{ url('client/announcements', $announcement->id) }}" method="post">
                                    @method('PUT')
                                    @csrf
                                    <div class="form-group">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ $announcement->title }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="title">Content</label>
                                        <textarea name="content" id="content">{{ $announcement->content }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-primary" type="sumit">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script src="https://cdn.tiny.cloud/1/ix6qcsm5pzbg1m8swqmip45u0ah4xgr3dxaxxnfnd3po7sn6/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: 'textarea',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    });
</script>
{!! JsValidator::formRequest('App\Http\Requests\AnnouncementRequest') !!}
@endsection