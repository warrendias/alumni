@extends('layouts.app', ['title' => 'Messages'])
@section('content')
<div class="content">
    <div class="container-fluid">
        @if (auth()->user()->role == 'Coordinator')
            @include('client.messages.roles.coordinator')
        @endif
        @if (auth()->user()->role == 'Student')
            @include('client.messages.roles.student')
        @endif
    </div>
</div>
@endsection