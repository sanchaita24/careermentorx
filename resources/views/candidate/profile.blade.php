<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareermentorX | Candidate Profile - SkillMentor</title>
    <meta name="description"
        content="Professional profile of {{ Auth::user()->name }} on SkillMentor. Explore skills, education, and booked mentorship sessions.">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f4f7f6;
        color: #333;
    }

    /* Glass-morphism Effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
    }

    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 200px;
        border-radius: 15px 15px 0 0;
    }

    .profile-img-container {
        margin-top: -75px;
    }

    .profile-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .skill-badge {
        background: rgba(118, 75, 162, 0.1);
        color: #764ba2;
        border: 1px solid rgba(118, 75, 162, 0.2);
        font-weight: 600;
        padding: 5px 15px;
        border-radius: 20px;
        display: inline-block;
        margin: 5px;
    }

    .sidebar-link {
        text-decoration: none;
        color: #555;
        display: block;
        padding: 10px;
        border-radius: 8px;
        transition: 0.3s;
    }

    .sidebar-link:hover {
        background: #764ba2;
        color: #fff;
    }

    @media (max-width: 768px) {
        .profile-img {
            width: 120px;
            height: 120px;
        }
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

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="glass-card mb-4">
                    <div class="profile-header"></div>
                    <div class="text-center profile-img-container">
                        <img src="{{ asset('images/user-image.jpg') }}" class="rounded-circle profile-img"
                            alt="{{ Auth::user()->name }}">
                        <h1 class="mt-3 fw-bold h3">{{ Auth::user()->name }}</h1>
                        <p class="text-muted"><i class="fas fa-map-marker-alt"></i> West Bengal, India |
                            {{ Auth::user()->role }}</p>
                    </div>

                    <div class="p-4 pt-2">
                        <hr>
                        <h2 class="h5 fw-bold mb-3">About Me</h2>
                        <p>I am a passionate learner looking to grow my skills under expert mentorship. Currently
                            focusing on web development and database management.</p>

                        <div class="mt-4">
                            <h2 class="h5 fw-bold mb-3">Interests & Skills</h2>
                            <span class="skill-badge">PHP</span>
                            <span class="skill-badge">Laravel</span>
                            <span class="skill-badge">MySQL</span>
                            <span class="skill-badge">Material Science</span>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">My Mentorship Sessions</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mentor</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>25 April, 2026</td>
                                    <td><span class="badge bg-warning text-dark">Upcoming</span></td>
                                    <td><a href="#" class="btn btn-sm btn-primary">Join Meet</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <h2 class="h5 fw-bold mb-4">Account Settings</h2>
                    <nav>
                        <a href="#" class="sidebar-link mb-2"><i class="fas fa-edit me-2"></i> Edit Profile</a>
                        <a href="#" class="sidebar-link mb-2"><i class="fas fa-key me-2"></i> Change Password</a>
                        <a href="{{ url('/dashboard') }}" class="sidebar-link mb-2"><i
                                class="fas fa-tachometer-alt me-2"></i> Back to Dashboard</a>
                        <hr>
                        <a href="/logout" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt me-2"></i>
                            Logout</a>
                    </nav>
                </div>

                <div class="glass-card p-4 mt-4">
                    <h2 class="h5 fw-bold mb-3">Contact Information</h2>
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Email Address</p>
                    <p class="fw-bold">{{ Auth::user()->email }}</p>

                    <p class="mb-1 text-muted small text-uppercase fw-bold">Member Since</p>
                    <p class="fw-bold">{{ Auth::user()->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>