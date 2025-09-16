@extends('layouts.app', ['title' => 'Update Information'])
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
                            <dd class="col-sm-9">{{ auth()->user()->campus->name }}</dd>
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
                    <form action="{{ url('client/users', auth()->user()->id) }}" method="post" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="card-body">
                            @if(auth()->user()->role == 'Coordinator' || auth()->user()->role == 'Admin')
                            <dl class="row">
                                <dt class="col-sm-3">First Name</dt>
                                <dd class="col-sm-7">
                                    <div class="form-group mb-0">
                                        <input type="text" name="fname" id="fname" class="form-control" value="{{ auth()->user()->fname }}">
                                    </div>    
                                </dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Middle Name</dt>
                                <dd class="col-sm-7">
                                    <div class="form-group mb-0">
                                        <input type="text" name="mname" id="mname" class="form-control" value="{{ auth()->user()->mname }}">
                                    </div>    
                                </dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Last Name</dt>
                                <dd class="col-sm-7">
                                    <div class="form-group mb-0">
                                        <input type="text" name="lname" id="lname" class="form-control" value="{{ auth()->user()->lname }}">
                                    </div>    
                                </dd>
                            </dl>
                            @endif
                            <dl class="row">
                                <dt class="col-sm-3">Email Address</dt>
                                <dd class="col-sm-7">
                                    <div class="form-group mb-0">
                                        <input type="email" name="email" id="email" class="form-control" value="{{ auth()->user()->email }}">
                                    </div>
                                </dd>
                            </dl>
                            @if(auth()->user()->role == 'Student')
                            <dl class="row">
                                <dt class="col-sm-3">Year Graduated</dt>
                                <dd class="col-sm-7">
                                    <div class="form-group mb-0">
                                        <input type="number" name="year_graduated" id="year_graduated" class="form-control" value="{{ auth()->user()->year_graduated }}" max="{{ date('Y') }}">
                                    </div>
                                </dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Permanent Address</dt>
                                <dd class="col-sm-7"><input type="text" name="permanent_address" id="permanent_address" class="form-control" value="{{ auth()->user()->permanent_address }}"></dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Residential Address</dt>
                                <dd class="col-sm-7"><input type="text" name="residential_address" id="residential_address" class="form-control" value="{{ auth()->user()->permanent_address }}"></dd>
                            </dl>
                            @endif
                            @if(auth()->user()->role != 'Admin')
                            <dl class="row">
                                <dt class="col-sm-3">Campus</dt>
                                <dd class="col-sm-7">
                                    <select class="custom-select" name="campus_id">
                                        <option value="">--</option>
                                        @foreach ($campuses as $campus)
                                        <option value="{{ $campus->id }}" {{ auth()->user()->campus_id == $campus->id ? 'selected' : '' }}>{{ $campus->name }}</option>
                                        @endforeach
                                    </select>    
                                </dd>
                            </dl>
                            @endif
                            <dl class="row">
                                <dt class="col-sm-3">Mobile Number</dt>
                                <dd class="col-sm-7"><input type="text" name="mobile_number" id="mobile_number" class="form-control" value="{{ auth()->user()->mobile_number }}"></dd>
                            </dl>
                            @if(auth()->user()->role == 'Student')
                            <dl class="row">
                                <dt class="col-sm-3">Civil Status</dt>
                                <dd class="col-sm-7">
                                    <select class="custom-select" name="civil_status" id="civil_status">
                                        <option value="">--</option>
                                        <option value="Single" {{ auth()->user()->civil_status == 'Single' ? 'selected' : '' }}>Single</option>
                                        <option value="Married" {{ auth()->user()->civil_status == 'Married' ? 'selected' : '' }}>Married</option>
                                        <option value="Separated" {{ auth()->user()->civil_status == 'Separated' ? 'selected' : '' }}>Separated</option>
                                        <option value="Widowed" {{ auth()->user()->civil_status == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                    </select>    
                                </dd>
                            </dl>
                            @endif
                            <dl class="row">
                                <dt class="col-sm-3">Gender</dt>
                                <dd class="col-sm-7">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="male" name="Gender" value="Male" {{ auth()->user()->Gender == 'Male' ? 'checked' : '' }} />
                                        <label class="form-check-label" for="male">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="female" name="Gender" value="Female" {{ auth()->user()->Gender == 'Female' ? 'checked' : '' }} />
                                        <label class="form-check-label" for="female">Female</label>
                                    </div>
                                </dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Birthday</dt>
                                <dd class="col-sm-7"><input type="date" name="birthdate" id="birthdate" class="form-control" value="{{ auth()->user()->birthdate }}" max="{{ date('Y') }}"></dd>
                            </dl>
                            @if(auth()->user()->role == 'Student')
                            <dl class="row">
                                <dt class="col-sm-3">Region of Origin</dt>
                                <dd class="col-sm-7"><input type="text" name="region" id="region" class="form-control" value="{{ auth()->user()->region }}"></dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Province</dt>
                                <dd class="col-sm-7"><input type="text" name="province" id="province" class="form-control" value="{{ auth()->user()->province }}"></dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Location of Residence</dt>
                                <dd class="col-sm-7"><input type="text" name="location" id="location" class="form-control" value="{{ auth()->user()->location }}"></dd>
                            </dl>
                            @endif
                            <dl class="row">
                                <dt class="col-sm-3">Password</dt>
                                <dd class="col-sm-7"><input type="password" name="password" id="password" class="form-control"></dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Confirm Password</dt>
                                <dd class="col-sm-7"><input type="password" name="password_confirmation" id="password_confirmation" class="form-control"></dd>
                            </dl>
                            <dl class="row">
                                <dt class="col-sm-3">Upload Photo</dt>
                                <dd class="col-sm-7"><input type="file" name="photo" id="photo"></dd>
                            </dl>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <input type="hidden" name="id" value="{{ auth()->user()->id }}">
                                <input type="hidden" name="role" value="{{ auth()->user()->role }}">
                                <a href="{{ url('client/settings/account') }}" class="btn btn-outline-danger mr-1">Cancel</a>
                                <button class="btn btn-outline-primary" type="submit">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
{!! JsValidator::formRequest('App\Http\Requests\AccountRequest') !!}
@endsection