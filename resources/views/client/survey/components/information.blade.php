<form action="{{ url('client/survey') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" name="fname" id="fname" class="form-control" value="{{ $user->fname ?? '' }}">
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="mname">Middle Name</label>
                <input type="text" name="mname" id="mname" class="form-control" value="{{ $user->mname ?? '' }}">
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" name="lname" id="lname" class="form-control" value="{{ $user->lname ?? '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $user->email ?? '' }}" readonly>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="telephone">Telephone Number</label>
                <input type="text" name="telephone" id="telephone" class="form-control" value="{{ $user->telephone ?? '' }}">
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="mobile_number">Mobile Number</label>
                <input type="text" name="mobile_number" id="mobile_number" class="form-control" value="{{ $user->mobile_number ?? '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="civil_status">Civil Status</label>
                <select name="civil_status" id="civil_status" class="custom-select">
                    <option value="">--</option>
                    <option value="Single" {{ (isset($user->civil_status) && $user->civil_status == 'Single') ? 'selected' : '' }}>Single</option>
                    <option value="Married" {{ (isset($user->civil_status) && $user->civil_status == 'Married') ? 'selected' : '' }}>Married</option>
                    <option value="Married but not living with spouse" {{ (isset($user->civil_status) && $user->civil_status == 'Married but not living with spouse') ? 'selected' : '' }}>Married but not living with spouse</option>
                    <option value="Single Parent (born a child but not married)" {{ (isset($user->civil_status) && $user->civil_status == 'Single Parent (born a child but not married)') ? 'selected' : '' }}>Single Parent (born a child but not married)</option>
                </select>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="Gender">Gender</label>
                <select name="Gender" id="Gender" class="custom-select">
                    <option value="">--</option>
                    <option value="Male" {{ (isset($user->Gender) && $user->Gender == 'Male') ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ (isset($user->Gender) && $user->Gender == 'Female') ? 'selected' : '' }}>Female</option>
                </select>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="birthdate">Birthdate</label>
                <input type="date" name="birthdate" id="birthdate" class="form-control" value="{{ $user->birthdate ?? '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="region">Region of Origin</label>
                <select name="region" id="region" class="custom-select">
                    <option value="">--</option>
                    @foreach ($regions as $item)
                    <option value="{{ $item['name'] }}" {{ (isset($user->region) && $user->region == $item['name']) ? 'selected' : '' }}>{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xl-9 col-lg-6 col-md-12">
            <div class="form-group">
                <label for="permanent_address">Permanent Address</label>
                <input type="text" name="permanent_address" id="permanent_address" class="form-control" value="{{ $user->permanent_address ?? '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="form-group">
                <label for="location">Location of Residence</label>
                <input type="text" name="location" id="location" class="form-control" value="{{ $user->location ?? '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <input type="hidden" name="what" value="information">
                <button class="btn btn-primary btn-flat" type="submit">Save Changes</button>
            </div>
        </div>
    </div>
</form>