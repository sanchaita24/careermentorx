<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="images/logo.png">
    <title>CareermentorX | Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
    .navbar {
        position: fixed;
        z-index: 1050;
        width: 100%;
        top: 0;
    }


    label {
        color: white !important;
    }

    .form-control {
        background-color: transparent !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    #country option {
        color: black !important;
    }

    #state option {
        color: black !important;
    }

    .form-control::placeholder {
        color: white !important;
        opacity: 1;
        /* Firefox fix */
    }
    </style>
</head>

<body>
    <!-- 🔝 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/bg-remove-logo.png') }}" alt="Logo" width="&0" height="60" class="me-2">
                <span class="fw-bold"></span>
            </a>
            <div>
                <a href="{{ url('/login') }}" class="btn btn-outline-light me-2">Login</a>
                <a href="{{ url('/registration') }}" class="btn btn-warning">Register</a>
            </div>
        </div>
    </nav>

    {{-- Success Message --}}
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST" class="registration-form" enctype="multipart/form-data"
        novalidate>
        @csrf

        <div class="logo-image-part">
            <img src="images/bg-remove-logo.png" alt="logo" id="img">
        </div>

        <h3 class="text-light">Registration</h3>

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{old('name')}}"
                placeholder="Enter your full name (e.g. Sana Rai)">
            <span class="text-danger">@error('name') {{$message}} @enderror</span>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{old('email')}}"
                placeholder="Enter your email (e.g. sana@gmail.com)">
            <span class="text-danger">@error('email') {{$message}} @enderror</span>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" value="{{old('password')}}"
                placeholder="Create a strong password (min 6 characters)">
            <span class="text-danger">@error('password') {{$message}} @enderror</span>
        </div>

        <!-- Phone -->
        <div class="d-flex g-2">
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{old('phone')}}"
                    placeholder="Enter your phone number" oninput="this.value = this.value.replace(/[^0-9]/g,'')">
                <span class="text-danger">@error('phone') {{$message}} @enderror</span>
            </div>

            <!-- Profile Photo -->
            <div class="mb-3 mx-2">
                <label class="form-label">Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control mx-1">
            </div>
        </div>
        <!-- state & country -->
        <div class="row">

            <!-- Country -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Country</label>
                <select id="country" name="country" class="form-control">

                </select>
            </div>

            <!-- State -->
            <div class=" col-md-6 mb-3">
                <label class="form-label">State</label>
                <select id="state" name="state" class="form-control">
                </select>
            </div>

        </div>

        <!-- ROLE SELECTION -->
        <div class="mb-3 mx-2">
            <label class="form-label fw-bold">Register As:</label><br>
            <input type="hidden" id="roleField" name="role" value="admin" onclick="showRoleFields('admin')">

            <input type="checkbox" name="role" value="candidate" id="candidate" onclick="showRoleFields('candidate')">
            <span class="text-light">Candidate</span>

            &nbsp;&nbsp;

            <input type="checkbox" name="role" value="mentor" id="mentor" onclick="showRoleFields('mentor')"> <span
                class="text-light">Mentor</span>
        </div>

        <!-- Candidate Section -->
        <div id="candidateFields" style="display: none;  padding:15px; border-radius:5px;">

            <h4 class="text-light">Candidate Information</h4>

            <div class="mb-3">
                <label class="form-label">Education</label>
                <input type="text" name="education" class="form-control" placeholder="e.g. B.Tech in Computer Science">
            </div>

            <div class="mb-3">
                <label class="form-label">Resume</label>
                <input type="file" name="candidate_resume" class="form-control" accept=".pdf">
            </div>

            <div class="mb-3">
                <label class="form-label">Skills (comma separated)</label>
                <input type="text" name="skills" class="form-control" placeholder="e.g. HTML, CSS, JavaScript">
            </div>

            <div class="mb-3">
                <label class="form-label">Career Goal</label>
                <textarea name="career_goal" class="form-control"></textarea>
            </div>

        </div>

        <!-- Mentor Section -->
        <div id="mentorFields" style="display: none; padding:15px; border-radius:5px;">

            <h4 class="text-light">Mentor Information</h4>


            <div class="mb-3">
                <label class="form-label">Experience (Years)</label>
                <input type="number" name="experience_years" class="form-control" placeholder="e.g. 3">
            </div>

            <div class="mb-3">
                <label class="form-label">Expertise (comma separated)</label>
                <input type="text" name="expertise" class="form-control" placeholder="e.g. Laravel, React, Python">
            </div>

            <div class="mb-3">
                <label class="form-label">Resume (PDF)</label>
                <input type="file" name="mentor_resume" class="form-control" accept=".pdf">
            </div>

            <div class="mb-3">
                <label class="form-label">Hourly Rate</label>
                <input type="text" name="hourly_rate" step="0.01" class="form-control" placeholder="e.g. 500 (INR)"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>

            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" placeholder="Write a short professional bio..."></textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-primary mt-3">Register</button>
    </form>
    <!-- country and state script -->
    <script src="https://cdn.jsdelivr.net/npm/country-state-city@3.2.1/dist/country.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/country-state-city@3.2.1/dist/state.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        const countrySelect = document.getElementById("country");
        const stateSelect = document.getElementById("state");
        stateSelect.innerHTML = '<option value="">Select State</option>';

        //  Load countries
        fetch('/get-countries')
            .then(res => res.json())
            .then(data => {

                console.log(data);
                if (!Array.isArray(data)) return;

                countrySelect.innerHTML = '<option value="">Select Country</option>';
                data.forEach(country => {
                    let option = document.createElement("option");
                    option.value = country.iso2;
                    option.text = country.name;
                    countrySelect.appendChild(option);
                });

            });

        //  Load states
        countrySelect.addEventListener("change", function() {

            stateSelect.innerHTML = "";
            let code = this.value;
            if (!code) {
                stateSelect.innerHTML = '<option value="">Select State</option>';
                return;
            }
            fetch('/get-states/' + code)
                .then(res => res.json())
                .then(statedata => {
                    console.log(statedata);
                    if (!Array.isArray(statedata)) {
                        stateSelect.innerHTML = '<option value="">Select State</option>';
                        return;
                    }

                    stateSelect.innerHTML = '<option value="">Select State</option>';
                    statedata.forEach(state => {
                        let option = document.createElement("option");
                        option.value = state.name;
                        option.text = state.name;
                        stateSelect.appendChild(option);
                    });

                });

        });

    });




    const candidateCheck = document.getElementById('candidate');
    const mentorCheck = document.getElementById('mentor');


    var candidate = document.getElementById('candidateFields');
    var mentor = document.getElementById('mentorFields');
    //candidate
    function showRoleFields(role) {
        candidateCheck.addEventListener('change', function() {
            if (this.checked && role === 'candidate') {
                mentorCheck.checked = false;
                candidate.style.display = 'block';
                mentorFields.style.display = 'none';
            } else {
                candidate.style.display = 'none';
            }
        });

        //Mentor
        mentorCheck.addEventListener('change', function() {
            if (this.checked && role === 'mentor') {
                candidateCheck.checked = false;
                mentor.style.display = 'block';
                candidate.style.display = 'none';
            } else {
                mentor.style.display = 'none';
            }
        });

        // document.getElementById('candidateFields').style.display = (role === 'candidate') ? 'block' : 'none';
        // document.getElementById('mentorFields').style.display = (role === 'mentor') ? 'block' : 'none';
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>