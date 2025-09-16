<div class="row">
    <div class="col-lg-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="m-0">{{ auth()->user()->campus->name }}</h5>
                <form action="{{ url('client/chart') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3 col-md-12">
                            <div class="form-group mr-3">
                                <label for="year_from">Year</label>
                                <select name="year_from" id="year_from" class="custom-select">
                                    @foreach ($years as $year)
                                    <option value="{{ $year }}" {{ ($year_from == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="form-group">
                                <label for="year_to">To</label>
                                <select name="year_to" id="year_to" class="custom-select">
                                    @foreach ($years as $year)
                                    <option value="{{ $year }}" {{ ($year_to == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="form-group">
                                <div class="alum-btn">
                                    <button class="btn btn-primary" id="submit-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="card card-primary card-outline card-outline-tabs">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="first-tab" data-toggle="pill" href="#first" role="tab" aria-controls="first" aria-selected="false">Status of Employment of Graduates</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="second-tab" data-toggle="pill" href="#second" role="tab" aria-controls="second" aria-selected="false">Status of Employment per Program</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="third-tab" data-toggle="pill" href="#third" role="tab" aria-controls="third" aria-selected="false">Percentage of Employment of Graduates</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="forth-tab" data-toggle="pill" href="#forth" role="tab" aria-controls="forth" aria-selected="true">Relevance of the Curriculum to Present Job</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="fifth-tab" data-toggle="pill" href="#fifth" role="tab" aria-controls="fifth" aria-selected="true">Competencies Learned</a>
                            </li>
                            @if (auth()->user()->role == 'Coordinator')
                            <li class="nav-item">
                                <a class="nav-link" id="sixth-tab" data-toggle="pill" href="#sixth" role="tab" aria-controls="sixth" aria-selected="true">Respondents</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-four-tabContent">
                            <div class="tab-pane fade active show" id="first" role="tabpanel" aria-labelledby="first-tab">
                                <div class="mt-3">
                                    <div id="container-status-employment"></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="second" role="tabpanel" aria-labelledby="second-tab">
                                <div class="mt-3">
                                    <div id="container-program-employment"></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="third" role="tabpanel" aria-labelledby="third-tab">
                                <div class="mt-3">
                                    <div id="container-percentage-graduates"></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="forth" role="tabpanel" aria-labelledby="forth-tab">
                                <div class="mt-3">
                                    <div id="container-curriculum"></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="fifth" role="tabpanel" aria-labelledby="fifth-tab">
                                <div class="mt-3">
                                    <div id="container-competencies"></div>
                                </div>
                            </div>
                            @if (auth()->user()->role == 'Coordinator')
                            <div class="tab-pane fade" id="sixth" role="tabpanel" aria-labelledby="sixth-tab">
                                <div class="mt-3">
                                    <div id="container-respondents"></div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <!-- /.card -->
                </div>                
            </div>
        </div>
        <div class="card card-primary card-outline">
            <div class="card-header">
                Reasons for Unemployment
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 20%">Employment Profile</th>
                            <th style="width: 10%" class="text-center">Frequency</th>
                            <th style="width: 10%" class="text-center">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($arr_reasons as $key => $category)
                        <tr>
                            <td>{{ ($key == 'Other reason(s), please specify') ? 'Others (Family Business, Reviewing for Board Exam, Applying for work abroad)' : $key }}</td>
                            <td class="text-center">
                                {{ $category['frequency'] }}
                            </td>
                            <td class="text-center">
                                {{ $category['percentage'] }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>