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
            label {
                color: white !important;
            }

            .form-control {
                background-color: transparent !important;
                color: white !important;
                border: 1px solid rgba(255,255,255,0.5);
            }
        </style>
</head>

<body>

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

    <form action="{{ route('register.submit') }}" method="POST" class="registration-form" enctype="multipart/form-data" novalidate>
        @csrf

            <div class="logo-image-part">
                <img src="images/bg-remove-logo.png" alt="logo" id="img">            
            </div>
        
        <h3 class="text-light">Registration</h3>

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{old('name')}}">
            <span class="text-danger">@error('name') {{$message}} @enderror</span>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{old('email')}}">
            <span class="text-danger">@error('email') {{$message}} @enderror</span>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" value="{{old('password')}}">
            <span class="text-danger">@error('password') {{$message}} @enderror</span>
        </div>

        <!-- Phone -->
    <div class="d-flex g-2">
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{old('phone')}}" oninput="this.value = this.value.replace(/[^0-9]/g,'')">
            <span class="text-danger">@error('phone') {{$message}} @enderror</span>
        </div>

        <!-- Profile Photo -->
        <div class="mb-3 mx-2">
            <label class="form-label">Profile Photo</label>
            <input type="file" name="profile_photo" class="form-control mx-1">
        </div>
    </div>
        <!-- ROLE SELECTION -->
        <div class="mb-3 mx-2">
            <label class="form-label fw-bold">Register As:</label><br>
            <input type="hidden" id="roleField" name="role" value="admin" onclick="showRoleFields('admin')">

            <input type="checkbox" name="role" value="candidate" id="candidate" onclick="showRoleFields('candidate')"> <span class="text-light">Candidate</span> 

            &nbsp;&nbsp;

            <input type="checkbox" name="role" value="mentor" id="mentor" onclick="showRoleFields('mentor')"> <span class="text-light">Mentor</span>
        </div>

        <!-- Candidate Section -->
        <div id="candidateFields" style="display: none;  padding:15px; border-radius:5px;">

            <h4 class="text-light">Candidate Information</h4>

            <div class="mb-3">
                <label class="form-label">Education</label>
                <input type="text" name="education" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Resume</label>
                <input type="file" name="candidate_resume" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Skills (comma separated)</label>
                <input type="text" name="skills" class="form-control">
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
                <input type="number" name="experience_years" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Expertise (comma separated)</label>
                <input type="text" name="expertise" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Resume (PDF)</label>
                <input type="file" name="mentor_resume" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Hourly Rate</label>
                <input type="text" name="hourly_rate" step="0.01" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>

            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control"></textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-primary mt-3">Register</button>
    </form>

    <script>
   
        const candidateCheck = document.getElementById('candidate');
       const mentorCheck = document.getElementById('mentor');


        var candidate=document.getElementById('candidateFields');
        var mentor=document.getElementById('mentorFields');
        //candidate
        function showRoleFields(role) {
         candidateCheck.addEventListener('change', function () {
               if(this.checked && role === 'candidate'){
                   mentorCheck.checked = false;
                   candidate.style.display ='block';
                   mentorFields.style.display = 'none';
               }else{
                  candidate.style.display ='none';
               }
         });

         //Mentor
          mentorCheck.addEventListener('change', function () {
               if(this.checked && role === 'mentor'){
                    candidateCheck.checked = false;
                    mentor.style.display ='block';
                    candidate.style.display ='none';
               }else{
                    mentor.style.display ='none';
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