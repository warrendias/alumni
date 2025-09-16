<form action="{{ route('register') }}" method="post">
    @csrf
    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="form-group">
                <label for="student_number">Student ID</label>
                <input type="text" class="form-control" id="student_number" name="student_number" placeholder="Student ID" data-inputmask="'mask': ['99-9999-999']" data-mask />
            </div>
            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" class="form-control" id="lname" name="lname" placeholder="Last Name" />
            </div>
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" class="form-control" id="fname" name="fname" placeholder="First Name" />
            </div>
            <div class="form-group">
                <label for="mname">Middle Name</label>
                <input type="text" class="form-control" id="mname" name="mname" placeholder="Middle Name" />
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" />
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" />
            </div>
            <div class="form-group">
                <label for="birthdate">Birthdate</label>
                <input type="date" class="form-control" id="birthdate" name="birthdate" />
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            <label>Semester and Year of Graduated</label>
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                        <select class="custom-select" name="semester">
                            <option value="1st">1st Semester</option>
                            <option value="2nd">2nd Semester</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                        <select class="custom-select" name="year_graduated">
                            <option value="">--</option>
                            @foreach ($years as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="degree">Degree</label>
                        <select class="custom-select" name="course_id" id="degree">
                            <option value="">--</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <select class="custom-select" name="specialization" id="specialization">
                            <option value="">--</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="mobile_number">Mobile Number</label>
                <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Mobile Number" />
            </div>
            <div class="form-group">
                <label for="civil_status">Civil Status</label>
                <select class="custom-select" name="civil_status" id="civil_status">
                    <option value="">--</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Married but not living with spouse">Married but not living with spouse</option>
                    <option value="Single Parent (born a child but not married)">Single Parent (born a child but not married)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="male" name="Gender" value="Male" />
                    <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="female" name="Gender" value="Female" />
                    <label class="form-check-label" for="female">Female</label>
                </div>
            </div>                                            
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                <input type="hidden" name="role" value="Student">
                <button class="btn btn-primary btn-flat btn-lg px-5" type="submit">Register</button>
            </div>
        </div>
    </div>
</form>