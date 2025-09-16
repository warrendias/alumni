<div class="row">
    <div class="col-12">
        <h5>Please list down all professional or work-related training program(s) including advance studies you have attended after college. You may use extra sheet if needed.</h5>
    </div>
</div>
<form action="{{ url('client/survey') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="title">Title of Training or Advance Study</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $training->title ?? '' }}">
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="credits_earn">Duration and Credits Earned</label>
                <input type="text" name="credits_earn" id="credits_earn" class="form-control" value="{{ $training->credits_earn ?? '' }}">
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="institution">Name of Training Institution/College/University</label>
                <input type="text" name="institution" id="institution" class="form-control" value="{{ $training->institution ?? '' }}">
            </div>
        </div>
        <div class="col-xl-1 col-lg-6 col-md-12">
            <div style="margin-top: 32px;">
                <input type="hidden" name="what" value="trainings">
                <input type="hidden" name="training_id" value="{{ $training->id ?? '' }}">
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
                        <th scope="col">Title of Training or Advance Study</th>
                        <th scope="col">Duration and Credits Earned</th>
                        <th scope="col">Name of Training Institution/College/University</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user->trainings as $item)
                    <tr>
                        <td scope="row">{{ $item->title }}</td>
                        <td>{{ $item->credits_earn }}</td>
                        <td>{{ $item->institution }}</td>
                        <td class="text-center">
                            <a href="{{ url('client/survey/create') }}?tab=training&training_id={{ $item->id }}" class="btn btn-outline-success btn-flat btn-sm">Edit</a>
                            <a href="{{ url('client/survey/training', $item->id) }}" onclick="return confirm('Are you sure you want to delete this?')" class="btn btn-outline-danger btn-flat btn-sm">Delete</a>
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
<div class="row mt-5">
    <div class="col-12">
        <h5>What made you pursue advance studies?</h5>
    </div>
</div>
<form action="{{ url('client/survey') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <table class="table table-light">
                <tbody>
                    <tr>
                        <td>For promotion</td>
                        <td class="text-center">
                            <div class="icheck-primary d-inline">
                                <input type="checkbox" class="check-box" id="for_promotion" name="for_promotion" value="1" {{ ($user->for_promotion == 1) ? 'checked' : '' }}>
                                <label for="for_promotion"></label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>For professional development</td>
                        <td class="text-center">
                            <div class="icheck-primary d-inline">
                                <input type="checkbox" class="check-box" id="for_development" name="for_development" value="1" {{ ($user->for_development == 1) ? 'checked' : '' }}>
                                <label for="for_development"></label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div class="form-group">
                                <label for="others">Others, please specify</label>
                                <input type="text" name="others" id="others" class="form-control" value="{{ $user->advance_studies_other ?? '' }}">
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="d-flex justify-content-end">
                <input type="hidden" name="what" value="advance_studies">
                <button class="btn btn-primary btn-flat" type="submit">Save Changes</button>
            </div>
        </div>
    </div>
</form>