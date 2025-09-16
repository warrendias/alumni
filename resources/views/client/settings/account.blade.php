@extends('layouts.app', ['title' => 'Account Information'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <div class="d-flex align-items-center justify-content-center h-full">
                    <img src="{{ url(auth()->user()->display_photo) }}" alt="user-avatar" class="img-circle img-fluid" style="width: 100px; height: 100px; object-fit: cover">
                </div>
                @if (auth()->user()->role != 'Admin')
                <div class="text-center mt-3">
                    {{ (auth()->user()->role == 'Student') ? 'Student' : 'Employee' }} ID: {{ auth()->user()->student_number }}
                </div>
                @endif
            </div>
            <div class="col-lg-9 col-md-12">
                @if(auth()->user()->role == 'Student')
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-3">Full Name</dt>
                            <dd class="col-sm-9">{{ auth()->user()->fullname }}</dd>
                            <dt class="col-sm-3">Degree</dt>
                            <dd class="col-sm-9">{{ isset(auth()->user()->course) ? auth()->user()->course->name : '' }}</dd>
                            <dt class="col-sm-3">Specialization</dt>
                            <dd class="col-sm-9">{{ auth()->user()->specialization }}</dd>
                            <dt class="col-sm-3">Campus</dt>
                            <dd class="col-sm-9">{{ isset(auth()->user()->campus) ? auth()->user()->campus->name : '' }}</dd>
                        </dl>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 col-md-12">
                @if(auth()->user()->role == 'Coordinator' || auth()->user()->role == 'Admin')
                <div class="mt-5"></div>
                @endif
                <div class="card card-outline">
                    <div class="card-body">
                        @if(auth()->user()->role == 'Coordinator' || auth()->user()->role == 'Admin')
                        <dl class="row">
                            <dt class="col-sm-3">Full name</dt>
                            <dd class="col-sm-9">{{ auth()->user()->fullname }}</dd>
                        </dl>
                        @endif
                        <dl class="row">
                            <dt class="col-sm-3">Email Address</dt>
                            <dd class="col-sm-9">{{ auth()->user()->email }}</dd>
                        </dl>
                        @if(auth()->user()->role == 'Student')
                        <dl class="row">
                            <dt class="col-sm-3">Year Graduated</dt>
                            <dd class="col-sm-9">{{ auth()->user()->year_graduated }}</dd>
                        </dl>
                        <dl class="row">
                            <dt class="col-sm-3">Permanent Address</dt>
                            <dd class="col-sm-9">{{ auth()->user()->permanent_address }}</dd>
                        </dl>
                        <dl class="row">
                            <dt class="col-sm-3">Residential Address</dt>
                            <dd class="col-sm-9">{{ auth()->user()->residential_address }}</dd>
                        </dl>
                        @endif
                        @if(auth()->user()->role == 'Coordinator')
                        <dl class="row">
                            <dt class="col-sm-3">Campus</dt>
                            <dd class="col-sm-9">{{ auth()->user()->campus->name }}</dd>
                        </dl>
                        @endif
                        <dl class="row">
                            <dt class="col-sm-3">Mobile Number</dt>
                            <dd class="col-sm-9">{{ auth()->user()->mobile_number }}</dd>
                        </dl>
                        @if(auth()->user()->role == 'Student')
                        <dl class="row">
                            <dt class="col-sm-3">Civil Status</dt>
                            <dd class="col-sm-9">{{ auth()->user()->civil_status }}</dd>
                        </dl>
                        @endif
                        <dl class="row">
                            <dt class="col-sm-3">Gender</dt>
                            <dd class="col-sm-9">{{ auth()->user()->Gender }}</dd>
                        </dl>
                        <dl class="row">
                            <dt class="col-sm-3">Birthday</dt>
                            <dd class="col-sm-9">{{ auth()->user()->birthdate_display }}</dd>
                        </dl>
                        @if(auth()->user()->role == 'Student')
                        <dl class="row">
                            <dt class="col-sm-3">Region of Origin</dt>
                            <dd class="col-sm-9">{{ auth()->user()->region }}</dd>
                        </dl>
                        <dl class="row">
                            <dt class="col-sm-3">Province</dt>
                            <dd class="col-sm-9">{{ auth()->user()->province }}</dd>
                        </dl>
                        <dl class="row">
                            <dt class="col-sm-3">Location of Residence</dt>
                            <dd class="col-sm-9">{{ auth()->user()->location }}</dd>
                        </dl>
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end">
                            <a href="{{ url('client/settings/edit-account') }}" class="btn btn-outline-primary">Modify</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection