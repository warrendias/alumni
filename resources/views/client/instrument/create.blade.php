@extends('layouts.app', ['title' => ''])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <div class="card card-primary card-outline card-outline-tabs">
                            <div class="card-header p-0 border-bottom-0">
                                <ul class="nav nav-tabs" id="custom-tabs-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-questionaire-tab" data-toggle="pill" href="#custom-tabs-questionaire" role="tab" aria-controls="custom-tabs-questionaire" aria-selected="true">Questionaire</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-settings-tab" data-toggle="pill" href="#custom-tabs-settings" role="tab" aria-controls="custom-tabs-settings" aria-selected="false">Settings</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-tabContent">
                                    <div class="tab-pane fade show active" id="custom-tabs-questionaire" role="tabpanel" aria-labelledby="custom-tabs-questionaire-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="general_information">A. General Information</label>
                                                    <textarea name="general_information" id="general_information" class="form-control" style="width: 100%" rows="7">{{ $survey->general_information ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="general_information">B. Educational Background</label>
                                                    <textarea name="educational_background" id="educational_background" class="form-control" style="width: 100%" rows="7">{{ $survey->educational_background ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="general_information">C. Training(s)/Advance Studies Attended After College</label>
                                                    <textarea name="advance_study" id="advance_study" class="form-control" style="width: 100%" rows="7">{{ $survey->advance_study ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="general_information">D. Employment Data</label>
                                                    <textarea name="employment_data" id="employment_data" class="form-control" style="width: 100%" rows="7">{{ $survey->employment_data ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-flex justify-content-end">
                                                    <button class="btn btn-primary" type="submit">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="custom-tabs-settings" role="tabpanel" aria-labelledby="custom-tabs-settings-tab">
                                        Mauris tincidunt mi at erat gravida, eget tristique urna bibendum. Mauris pharetra purus ut ligula tempor, et vulputate metus facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis
                                        in faucibus orci luctus et ultrices posuere cubilia Curae; Maecenas sollicitudin, nisi a luctus interdum, nisl ligula placerat mi, quis posuere purus ligula eu lectus. Donec nunc tellus, elementum sit amet ultricies at,
                                        posuere nec nunc. Nunc euismod pellentesque diam.
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection