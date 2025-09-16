@extends('layouts.app', ['title' => 'Update Image on Gallery'])
@section('content')
<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="{{ url('client/gallery') }}" class="btn btn-outline-danger">Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <form action="{{ url('client/gallery', $gallery->id) }}" method="post" enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf
                                    <div class="form-group">
                                        <label for="image">Image</label>
                                        <div class="mb-3">
                                            <input type="file" name="image" id="image"><br>
                                        </div>
                                        <a href="{{ url($gallery->filename) }}" class="btn btn-primary btn-sm" target="_blank">{{ $gallery->base_filename }}</a>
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