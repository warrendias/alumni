<div class="card" style="border: 1px solid #7abaff;">
    <div class="card-body">
        <form action="{{ url('client/survey') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-12">
                    <h5>Educational Attainment (Baccalaureate Degree only)</h5>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="degree">Degree & Specialization</label>
                        <input type="text" name="degree" id="degree" class="form-control" value="{{ $education->degree ?? auth()->user()->degree }}">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="school">College or University</label>
                        <input type="text" name="school" id="school" class="form-control" value="{{ $education->school ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="year_graduated">Year Graduated</label>
                        <input type="text" name="year_graduated" id="year_graduated" class="form-control" value="{{ $education->year_graduated ?? auth()->user()->year_graduated }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="awards">Honor(s) or Award(s) Received</label>
                        <input type="text" name="awards" id="awards" class="form-control" value="{{ $education->awards ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-6 col-md-12">
                    <div style="margin-top: 32px;">
                        <input type="hidden" name="what" value="education">
                        <input type="hidden" name="education_id" value="{{ $education->id ?? '' }}">
                        <button class="btn btn-primary btn-flat" type="submit">Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">
            <div class="col-12">
                <div class="table-responsive mt-5">
                    <table class="table table-primary">
                        <thead>
                            <tr>
                                <th scope="col">Degree & Specialization</th>
                                <th scope="col">College or University</th>
                                <th scope="col">Year Graduated</th>
                                <th scope="col">Honor(s) or Award(s) Received</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($user->educations as $item)
                            <tr>
                                <td scope="row">{{ $item->degree }}</td>
                                <td>{{ $item->school }}</td>
                                <td>{{ $item->year_graduated }}</td>
                                <td>{{ $item->awards }}</td>
                                <td class="text-center">
                                    <a href="{{ url('client/survey/create') }}?tab=education&education_id={{ $item->id }}" class="btn btn-outline-success btn-flat btn-sm">Edit</a>
                                    <a href="{{ url('client/survey/education', $item->id) }}" onclick="return confirm('Are you sure you want to delete this?')" class="btn btn-outline-danger btn-flat btn-sm">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card" style="border: 1px solid #7abaff;">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <h5>Professional Examination(s) Passed</h5>
            </div>
        </div>
        <form action="{{ url('client/survey') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="title">Examination</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ $exam->title ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="date_taken">Date Taken</label>
                        <input type="date" name="date_taken" id="date_taken" class="form-control" value="{{ $exam->date_taken ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12">
                    <div class="form-group">
                        <label for="rating">Rating</label>
                        <input type="text" name="rating" id="rating" class="form-control" value="{{ $exam->rating ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-6 col-md-12">
                    <div style="margin-top: 32px;">
                        <input type="hidden" name="what" value="examination">
                        <input type="hidden" name="exam_id" value="{{ $exam->id ?? '' }}">
                        <button class="btn btn-primary btn-flat" type="submit">Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">
            <div class="col-12">
                <div class="table-responsive mt-5">
                    <table class="table table-primary">
                        <thead>
                            <tr>
                                <th scope="col">Examination</th>
                                <th scope="col">Date Taken</th>
                                <th scope="col">Rating</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($user->exams as $item)
                            <tr>
                                <td scope="row">{{ $item->title }}</td>
                                <td>{{ $item->date_taken_display }}</td>
                                <td>{{ $item->rating }}</td>
                                <td class="text-center">
                                    <a href="{{ url('client/survey/create') }}?tab=education&exam_id={{ $item->id }}" class="btn btn-outline-success btn-flat btn-sm">Edit</a>
                                    <a href="{{ url('client/survey/exam', $item->id) }}" onclick="return confirm('Are you sure you want to delete this?')" class="btn btn-outline-danger btn-flat btn-sm">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form action="{{ url('client/survey') }}" method="post">
    @csrf
    <div class="card" style="border: 1px solid #7abaff;">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <h5>Reason(s) for taking the course(s) or pursuing degree(s). You may check (&#x2713;) more than one answer.</h5>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <table class="table table-light">
                        <tbody>
                            @foreach ($course_reasons as $key => $item)
                            @if ($key <= 5)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td class="text-center">
                                    <div class="icheck-primary d-inline">
                                        <input type="checkbox" class="check-box" id="education-{{ $item['id'] }}" name="reason_courses[]" value="{{ $item['id'] }}" {{ $user->checkReason($item['id']) ?? '' }}>
                                        <label for="education-{{ $item['id'] }}"></label>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach                            
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-6 col-md-12">
                    <table class="table table-light">
                        <tbody>
                            @foreach ($course_reasons as $key => $item)
                            @if ($key > 5)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td class="text-center">
                                    <div class="icheck-primary d-inline">
                                        <input type="checkbox" class="check-box" id="education-{{ $item['id'] }}" name="reason_courses[]" value="{{ $item['id'] }}" {{ $user->checkReason($item['id']) ?? '' }}>
                                        <label for="education-{{ $item['id'] }}"></label>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach   
                            <tr>
                                <td colspan="2">
                                    <div class="form-group">
                                        <label for="others">Others, please specify</label>
                                        <input type="text" name="others" id="others" class="form-control" value="{{ $user->reason_for_taking_course_other ?? '' }}">
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <input type="hidden" name="what" value="reasons">
                        <button class="btn btn-primary btn-flat" type="submit">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>