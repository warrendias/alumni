@extends('layouts.app', ['title' => 'Tracer Survey'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ (isset($tab) && $tab == 'information') ? 'active' : '' }}" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="{{ (isset($tab) && $tab == 'information') }}">General Information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (isset($tab) && $tab == 'education') ? 'active' : '' }}" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="{{ (isset($tab) && $tab == 'education') }}">Educational Background</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (isset($tab) && $tab == 'training') ? 'active' : '' }}" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#custom-tabs-one-messages" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="{{ (isset($tab) && $tab == 'training') }}">Trainings/Advance Studies Attended After College</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (isset($tab) && $tab == 'employment') ? 'active' : '' }}" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-settings" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="{{ (isset($tab) && $tab == 'employment') }}">Employment Data</a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link {{ (isset($tab) && $tab == 'suggestion') ? 'active' : '' }}" id="custom-tabs-one-suggestion-tab" data-toggle="pill" href="#custom-tabs-one-suggestion" role="tab" aria-controls="custom-tabs-one-suggestion" aria-selected="{{ (isset($tab) && $tab == 'suggestion') }}">Suggestions</a>
                            </li> --}}
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-one-tabContent">
                            <div class="tab-pane fade {{ (isset($tab) && $tab == 'information') ? 'active show' : '' }}" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                @include('client.survey.components.information')
                            </div>
                            <div class="tab-pane fade {{ (isset($tab) && $tab == 'education') ? 'active show' : '' }}" id="custom-tabs-one-profile" role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
                                @include('client.survey.components.education')
                            </div>
                            <div class="tab-pane fade {{ (isset($tab) && $tab == 'training') ? 'active show' : '' }}" id="custom-tabs-one-messages" role="tabpanel" aria-labelledby="custom-tabs-one-messages-tab">
                                @include('client.survey.components.trainings')
                            </div>
                            <div class="tab-pane fade {{ (isset($tab) && $tab == 'employment') ? 'active show' : '' }}" id="custom-tabs-one-settings" role="tabpanel" aria-labelledby="custom-tabs-one-settings-tab">
                                @if (isset($employment->id))
                                @include('client.survey.components.readonly')
                                @else
                                @include('client.survey.components.employment')
                                @endif
                            </div>
                            {{-- <div class="tab-pane fade {{ (isset($tab) && $tab == 'suggestion') ? 'active show' : '' }}" id="custom-tabs-one-suggestion" role="tabpanel" aria-labelledby="custom-tabs-one-suggestion-tab">
                                @include('client.survey.components.suggestion')
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script src="{{ url('assets/plugins/rating/rating.js') }}"></script>
<script>
$(document).ready(function () {
    $('.checkbox-status').change(function (e) { 
        e.preventDefault();
        var employment_status = $(this).val();

        $('.status-employed').hide();
        $('.present-job-related').hide();
        $('#land-first-job').hide();
        $('.not-first-job').hide();
        $('#status-self-employed').hide();
        $('#status-unemployed').hide();
        $('.self-employed-college').hide();
        $('#single-job-status').hide();
        $('#classification').hide();
        $('#land-present-job').hide();

        if(employment_status == 1) {
            $('.status-employed').show();
            $('.present-job-related').show();
            $('#suggestions-content').show();
            $('#classification').show();
            $('#land-present-job').show();
            $('#is_first_job-1').prop('checked', true);
        }

        if(employment_status == 2 || employment_status == 4) {
            $('.not-first-job').show();
            $('#suggestions-content').show();
            $('#single-job-status').show();
            $('#classification').show();
            $('#land-first-job').show();
            $('.present-job-related').show();
        }

        if(employment_status == 2) {
            $('#status-unemployed').show();
            $('#status-self-employed').hide();
            $('#classification').show();
        }

        if(employment_status == 3) {
            $('#status-unemployed').show();
        }

        if(employment_status == 4) {
            $('#status-self-employed').show();
            $('.self-employed-college').show();
            $('.not-first-job').show();
            $('#status-unemployed').hide();
            $('#classification').show();
        }

        if(employment_status == 5) {
            $('#status-self-employed').show();
            $('.self-employed-college').show();
            $('#classification').show();
        }
    });

    $('#is_first_job-2').change(function (e) { 
        e.preventDefault();
        if($(this).prop('checked', true)) {
            $('.not-first-job').show();
            $('#land-present-job').hide();
            $('#land-first-job').show();
            $('#single-job-status').show();
        }
    });

    $('#is_first_job-1').change(function (e) { 
        e.preventDefault();
        if($(this).prop('checked', true)) {
            $('.not-first-job').hide();
            $('#land-present-job').hide();
            $('#land-first-job').hide();
            $('#single-job-status').hide();
        }
    });

    $('#job_source').change(function (e) { 
        e.preventDefault();
        $('#present_job_div').hide();
        if($(this).val() == 'other') {
            $('#present_job_div').show();
        }
    });
    $('#first_job_source').change(function (e) { 
        e.preventDefault();
        $('#first_job_div').hide();
        if($(this).val() == 'other') {
            $('#first_job_div').show();
        }
    });

    $('#year_duration').change(function (e) { 
        e.preventDefault();
        $('#year_duration_div').hide();
        if($(this).val() == 'other') {
            $('#year_duration_div').show();
        }
    });

    $(".my-rating").starRating({
        starSize: 20,
        useFullStars: true,
        disableAfterRate: false,
        callback: function(currentRating, $el){
            $('#rate').val(currentRating);
        }
    });
});
</script>
@endsection

@section('page-css')
<link rel="stylesheet" type="text/css" href="{{ url('assets/plugins/rating/rating.css') }}">
<link rel="stylesheet" href="{{ url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@endsection