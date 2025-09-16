@extends('layouts.app', ['title' => 'Add Image on Gallery'])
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
                                <form action="{{ url('client/gallery') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label for="image">Image</label>
                                        <div>
                                            <input type="file" name="image" id="image">
                                        </div>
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