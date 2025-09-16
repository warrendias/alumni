<div class="row">
    <div class="col-12">
        <p><b>Instruction:</b> Kindly complete this questionnaire accurately and truthfully. Your responses will be used for research purposes to assess employability and eventually, improve the curriculum of the programs offered in Pangasinan State University (PSU). Your answers to this survey will be treated with utmost confidentiality. Thank you very much!</p>
    </div>
</div>
<form action="{{ url('client/survey') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-lg-6 col-sm-12">
            <div class="form-group">
                <label>Employment Status</label>
                <div>
                    @foreach ($employment_statuses as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" class="checkbox-status" id="status-{{ $item['id'] }}" name="employment_status" value="{{ $item['id'] }}">
                            <label for="status-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    {{-- Status is Employed --}}
    <div class="row status-employed" style="display: none">
        <div class="col-lg-6 col-sm-12">
            <div class="form-group">
                <label for="">Present Employment Status</label>
                <div>
                    @foreach ($presents as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="present_status-{{ $item['id'] }}" name="employment_status_present" value="{{ $item['id'] }}">
                            <label for="present_status-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row status-employed" style="display: none">
        <div class="col-lg-8 col-sm-12">
            <div class="form-group">
                <label for="occupation">Present occupation (Ex. Grade School Teacher, Electrical Engineer, Computer Technician)</label>
                <input type="text" name="occupation" id="occupation" class="form-control">
            </div>
        </div>
    </div>
    <div class="row" id="classification" style="display: none">
        <div class="col-lg-8 col-sm-12">
            <div class="form-group">
                <label for="">Occupation Classification</label>
                <select name="occupation_classification" id="occupation_classification" class="custom-select">
                    <option value="">--</option>
                    @foreach ($occupations as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row status-employed" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="business_line">Major line of business of the company you are presently employed in</label>
                <select name="business_line" id="business_line" class="custom-select">
                    <option value="">--</option>
                    @foreach ($businesses as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-sm-12">
            <div class="d-flex justify-content-center">
                <div class="form-group">
                    <label for="">Place of Work</label>
                    <div style="height: 36px; display: flex;">
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="place-1" name="workplace" value="Local">
                            <label for="place-1">Local</label>
                        </div>
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="place-2" name="workplace" value="Abroad">
                            <label for="place-2">Abroad</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-sm-12">
            <div class="form-group">
                <label for="">What is your starting Job Level Position in your present job?</label>
                <select name="position_level" id="position_level" class="custom-select">
                    <option value="">--</option>
                    @foreach ($position_levels as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row status-employed" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="gross_income">What is your initial gross monthly earning in you present job?</label>
                <select name="gross_income" id="gross_income" class="custom-select">
                    <option value="">--</option>
                    @foreach ($monthly_earnings as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">How did you find your present job?</label>
                <select name="job_source" id="job_source" class="custom-select">
                    <option value="">--</option>
                    @foreach ($job_sources as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                    <option value="other">Other, please specify</option>
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12" id="present_job_div" style="display: none">
            <div class="form-group">
                <label for="present_job_specify">Please specify how did you find your present job.</label>
                <input type="text" name="present_job_specify" id="present_job_specify" class="form-control">
            </div>
        </div>
    </div>
    <div class="row status-employed" style="display: none">
        <div class="col-lg-5 col-sm-12">
            <div class="form-group">
                <label for="">What are your reason(s) for accepting the job? You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($job_accepts as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="accept_reasons-{{ $item['id'] }}" name="accept_reasons[]" value="{{ $item['id'] }}">
                            <label for="accept_reasons-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row status-employed" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">Is your present job related to the course you took up in college?</label>
                <div style="height: 36px; display: flex;">
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_job_related_to_course-1" name="is_job_related_to_course" value="1">
                        <label for="is_job_related_to_course-1">Yes</label>
                    </div>
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_job_related_to_course-2" name="is_job_related_to_course" value="0">
                        <label for="is_job_related_to_course-2">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-12">
            <div class="form-group">
                <label for="">Is your present job your first job?</label>
                <div style="height: 36px; display: flex;">
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_first_job-1" name="is_first_job" value="1">
                        <label for="is_first_job-1">Yes</label>
                    </div>
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_first_job-2" name="is_first_job" value="0">
                        <label for="is_first_job-2">No</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Not Employed but I was employed then --}}
    <div class="row">
        <div class="col-lg-3 col-sm-12" id="single-job-status" style="display: none">
            <div class="form-group">
                <label for="">First job Employment Status</label>
                <div>
                    @foreach ($presents as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="first-status-{{ $item['id'] }}" name="first_employment_status" value="{{ $item['id'] }}">
                            <label for="first-status-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-7 not-first-job" style="display: none">
            <div class="form-group">
                <label for="first_occupation">First job occupation (Ex. Grade School Teacher, Electrical Engineer, Computer Technician)</label>
                <input type="text" name="first_occupation" id="first_occupation" class="form-control">
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="first_business_line">Major line of business of the company employed in during first job.</label>
                <select name="first_business_line" id="first_business_line" class="custom-select">
                    <option value="">--</option>
                    @foreach ($businesses as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-sm-12">
            <div class="d-flex justify-content-center">
                <div class="form-group">
                    <label for="">Place of work in your first job</label>
                    <div style="height: 36px; display: flex;">
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="workplace-1" name="first_workplace" value="Local">
                            <label for="workplace-1">Local</label>
                        </div>
                        <div class="icheck-primary d-inline mr-3">
                            <input type="radio" id="workplace-2" name="first_workplace" value="Abroad">
                            <label for="workplace-2">Abroad</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 col-sm-12">
            <div class="form-group">
                <label for="">What is your starting Job Level Position in your first job?</label>
                <select name="first_position_level" id="first_position_level" class="custom-select">
                    <option value="">--</option>
                    @foreach ($position_levels as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="first_gross_income">What is your initial gross monthly earning in you first job?</label>
                <select name="first_gross_income" id="first_gross_income" class="custom-select">
                    <option value="">--</option>
                    @foreach ($monthly_earnings as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">How did you find your first job?</label>
                <select name="first_job_source" id="first_job_source" class="custom-select">
                    <option value="">--</option>
                    @foreach ($job_sources as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                    <option value="other">Other, please specify</option>
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12" id="first_job_div" style="display: none">
            <div class="form-group">
                <label for="first_job_specify">Please specify how did you find your first job.</label>
                <input type="text" name="first_job_specify" id="first_job_specify" class="form-control">
            </div>
        </div>
    </div>
    <div class="row" id="land-first-job" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">How long did it take you to land your first job after graduation?</label>
                <select name="year_duration" id="year_duration" class="custom-select">
                    <option value="">--</option>
                    @foreach ($years_take as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                    <option value="other">Other, please specify</option>
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12" style="display: none" id="year_duration_div">
            <div class="form-group">
                <label for="year_duration_specify">Please specify</label>
                <input type="text" name="year_duration_specify" id="year_duration_specify" class="form-control">
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-6 col-sm-12">
            <div class="form-group">
                <label for="">What were your reason(s) for accepting your first job? You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($change_job_reasons as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="first_job_change-{{ $item['id'] }}" name="first_job_change[]" value="{{ $item['id'] }}">
                            <label for="first_job_change-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-5 col-sm-12">
            <div class="form-group">
                <label for="">What were your reason(s) for changing job? You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($change_job_reasons as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="job_change-{{ $item['id'] }}" name="job_change[]" value="{{ $item['id'] }}">
                            <label for="job_change-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">How long did you stay in your first job?</label>
                <select name="job_duration" id="job_duration" class="custom-select">
                    <option value="">--</option>
                    @foreach ($years_take as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row not-first-job" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">Is your first job related to the course you took up in college?</label>
                <div style="height: 36px; display: flex;">
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_first_job_related_to_course-1" name="is_first_job_related_to_course" value="1">
                        <label for="is_first_job_related_to_course-1">Yes</label>
                    </div>
                    <div class="icheck-primary d-inline mr-3">
                        <input type="radio" id="is_first_job_related_to_course-2" name="is_first_job_related_to_course" value="0">
                        <label for="is_first_job_related_to_course-2">No</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="land-present-job" style="display: none">
        <div class="col-lg-6 col-sm-12">
            <div class="form-group">
                <label for="">How long did it take you to land your present job after graduation?</label>
                <select name="year_gap" id="year_gap" class="custom-select">
                    <option value="">--</option>
                    @foreach ($years_take as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row present-job-related" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">What competencies learned in college did you find very useful in your first job/present job? You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($competencies as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="competencies-{{ $item['id'] }}" name="competencies[]" value="{{ $item['id'] }}">
                            <label for="competencies-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="status-unemployed" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">Please state reason/s why you are not presently employed. You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($reasons_unemployed as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="reasons_unemployed-{{ $item['id'] }}" name="reasons_unemployed[]" value="{{ $item['id'] }}">
                            <label for="reasons_unemployed-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="status-self-employed" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">Please state reason why you chose to be self-employed. You may check (&#x2713;) more than one answer</label>
                <div>
                    @foreach ($reasons_selfemployed as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="reasons_selfemployed-{{ $item['id'] }}" name="reasons_selfemployed[]" value="{{ $item['id'] }}">
                            <label for="reasons_selfemployed-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row self-employed-college" style="display: none">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">Major line of business of your company/business.</label>
                <select name="own_business_line" id="own_business_line" class="custom-select">
                    <option value="">--</option>
                    @foreach ($businesses as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">What is your average gross monthly earning in your business?</label>
                <select name="own_gross_income" id="own_gross_income" class="custom-select">
                    <option value="">--</option>
                    @foreach ($monthly_earnings as $item)
                    <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label for="">How long did it take you to establish your business after graduation?</label>
                <select name="own_year_gap" id="own_year_gap" class="custom-select">
                    <option value="">--</option>
                    @foreach ($years_take as $item)
                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row self-employed-college" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">What competencies learned in college did you find very useful in establishing your business?  You may check (&#x2713;) more than one answer.</label>
                <div>
                    @foreach ($competencies as $item)
                    <div style="margin: 5px 0">
                        <div class="icheck-primary d-inline">
                            <input type="checkbox" class="check-box" id="own_competencies-{{ $item['id'] }}" name="own_competencies[]" value="{{ $item['id'] }}">
                            <label for="own_competencies-{{ $item['id'] }}">{{ $item['name'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="suggestions-content" style="display: none">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">List down suggesions to further improve your course curriculum.</label>
                <textarea name="suggestions" id="suggestions" style="width: 100%; resize: none" rows="7" class="form-control"></textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-end">
                <input type="hidden" name="what" value="employment">
                <button class="btn btn-primary btn-flat" type="submit">Submit Survey</button>
            </div>
        </div>
    </div>
</form>