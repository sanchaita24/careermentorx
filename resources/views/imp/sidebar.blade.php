<div class="sidebar">
    <div class="text-center mb-4">
        <img src="{{asset('images/bg-remove-logo.png')}}" alt="Logo" style="width: 80%; max-width: 150px;">
    </div>



    <hr class="text-white mx-3"> @if(Auth::user()->role == 'admin')
    <small class="text-muted mx-3 mt-2 d-block"> MANAGEMENT</small>
    <a href="{{ url('admin/dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ url('admin/mentor_list') }}"><i class=" fas fa-chalkboard-teacher"></i> Mentors</a>
    <a href="{{ url('admin/candidate_list') }}"><i class="fas fa-user-graduate"></i> Candidates</a>
    <a href="#"><i class="fas fa-calendar-check"></i> Sessions</a>
    <a href="#"><i class="fas fa-wallet"></i> Revenue & Payouts</a>
    @endif

    @if(Auth::user()->role == 'mentor')
    <small class="text-muted mx-3 mt-2 d-block">MENTOR MENU</small>
    <a href="{{ url('/mentor/schedule') }}"><i class="fas fa-calendar-alt"></i> My Availability</a>
    <a href="{{ url('/mentor/bookings') }}"><i class="fas fa-book-reader"></i> Student Bookings</a>
    <a href="{{ url('/mentor/wallet') }}"><i class="fas fa-money-bill-wave"></i> Earnings</a>
    @endif

    @if(Auth::user()->role == 'candidate')
    <small class="text-muted fw-bold mx-3 mt-2 d-block">STUDENT MENU</small>
    <a href="{{ url('/student/find-mentor') }}"><i class="fas fa-search"></i> Book a Mentor</a>
    <a href="{{ url('/student/my-classes') }}"><i class="fas fa-video"></i> My Classes</a>
    <a href="{{ url('/student/history') }}"><i class="fas fa-history"></i> Learning History</a>
    @endif

    <hr class="text-white mx-3">

    <small class="text-muted fw-bold mx-3 mt-2 d-block">ACCOUNT</small>
    <a href="{{ url(Auth::user()->role.'/profile') }}"><i class="fas fa-user-circle"></i> My Profile</a>
    <a href="{{ url('/settings') }}"><i class="fas fa-cog"></i> Settings</a>
    <a href="{{ url('/logout') }}" class="text-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
<!-- Main Content -->