@extends('layouts.app', ['title' => 'Notifications'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-9 right">
                <div class="box shadow-sm rounded bg-white mb-3">
                    <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Earlier</h6>
                    </div>
                    <div class="box-body p-0">
                        @foreach ($notifications as $item)
                        <div class="p-3 d-flex align-items-center bg-light border-bottom osahan-post-header">
                            <div class="dropdown-list-image mr-3">
                                {!! $item->notif_type !!}
                            </div>
                            <div class="font-weight-bold mr-3">
                                <div class="text-truncate" style="text-transform: uppercase">{{ $item->type }}</div>
                                <div class="small">{{ $item->content }}</div>
                            </div>
                            <span class="ml-auto mb-auto">
                                {{-- <div class="btn-group">
                                    <button type="button" class="btn btn-light btn-sm rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="mdi mdi-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <button class="dropdown-item" type="button"><i class="mdi mdi-delete"></i> Delete</button>
                                        <button class="dropdown-item" type="button"><i class="mdi mdi-close"></i> Turn Off</button>
                                    </div>
                                </div>
                                <br /> --}}
                                <div class="text-right text-muted pt-1"><i class="far fa-clock mr-1"></i> {{ $item->created_at_display }}</div>
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-css')
<style>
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
</style>
@endsection