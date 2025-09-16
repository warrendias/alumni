@extends('layouts.app', ['title' => 'Announcements'])
@section('content')
<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline">
                    @if (auth()->user()->role == 'Admin')
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="{{ url('client/announcements/create') }}" class="btn btn-outline-primary">Create Announcement</a>
                        </div>
                    </div>
                    @endif
                    <div class="card-body">
                        <div>
                            @forelse ($announcements as $item)
                            <div class="mb-3" style="padding: 10px 15px !important; border-radius: 5px !important; border: 1px solid #007bff">   
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4>{{ $item->title }}</h4>
                                        <small>Date Pulished: {{ $item->created_at_display }} {!! isset($item->user) ? '&bull; '.$item->user->fullname : '' !!}</small>
                                    </div>
                                    @if (auth()->user()->role == 'Admin')
                                    <div>
                                        <a href="{{ url('client/announcements', $item->id) }}/edit" class="btn btn-outline-success btn-sm"><i class="fas fa-edit fa-fw"></i> Edit</a>
                                        <a href="#!" onclick="deleteAnnouncement({{ $item->id }})" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt fa-fw"></i> Delete</a>
                                    </div>
                                    @endif
                                </div>
                                <div class="mt-3">
                                    @if (auth()->user()->role == 'Admin')
                                    {!! $item->content_display !!}
                                    @else
                                    {!! $item->content !!}
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div style="padding: 10px 15px !important; border-radius: 5px !important;">
                                <div class="d-flex justify-content-center">
                                    <h4>No data available</h4>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script>
function deleteAnnouncement(id) {
    if(confirm('Are you sure you want to delete this announcment?')) {
        $.ajax({
            type: "DELETE",
            url: "{{ url('client/announcements') }}/"+id,
            dataType: "json",
            success: function (response) {
                location.reload();
            }
        });
    }
}
</script>
@endsection