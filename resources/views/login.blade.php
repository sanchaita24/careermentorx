<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images/bg-remove-logo.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CareermentorX | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap all css  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <style>
    /* .navbar {
        width: 100%;
        position: fixed;
        z-index: 1050;

    } */
    </style>
</head>

<body id="login">


    <!-- 🔝 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/bg-remove-logo.png') }}" alt="Logo" width="" height="60" class="me-2">
                <span class="fw-bold"></span>
            </a>
            <div>
                <a href="{{ url('/login') }}" class="btn btn-outline-light me-2">Login</a>
                <a href="{{ url('/registration') }}" class="btn btn-warning">Register</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 8rem !important;">

        <form method="POST" class="login-form" id="loginForm">

            <!-- form name with logo -->
            <div class="logo-image-part">
                <img src="images/bg-remove-logo.png" alt="logo" id="img">
            </div>

            <h3 class="text-light"> Login </h3>
            <!-- errro show -->
            <h4 class="text-center text-danger fw-semibold" id="error"></h4>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label text-light">Email Address</label>
                <input type="email" name="email" id="email" class="form-control text-light">
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label text-light">Password</label>
                <input type="password" name="password" id="password" class="form-control text-light">
            </div>
            <button type="submit" class="btn btn-primary mb-3">Login</button>
            <a href="{{ url('/register') }}" class="text-light"> For new registration</a>
        </form>
    </div>
    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>



    <script>
    $(document).ready(function() {

        $('#loginForm').submit(function(e) {
            e.preventDefault();

            var loginData = {

                '_token': `{{csrf_token()}}`,

                'email': $('#email').val(),
                'password': $("#password").val()
            };
            $.ajax({
                url: "/login",
                type: "POST",
                data: loginData,
                success: function(res) {
                    if (res.status == 1) {
                        // alert(res.message);

                        // Role check kore specific route-e redirect
                        if (res.role == 'admin') {
                            window.location.href = "/admin/dashboard";
                        } else if (res.role == 'mentor') {
                            window.location.href = "/mentor/dashboard";
                        } else if (res.role == 'candidate') {
                            window.location.href = "/candidate/dashboard";
                        }
                    } else if (res.status == 0) {
                        $("#error").text(res.message);

                        // alert(res.status); // Invalid credentials
                        // window.location.href = "/login"; 
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $("#error").text(Object.values(errors).flat().join(', '));
                    } else {
                        alert("Something went wrong");
                    }
                }
            });

        });

    });
    </script>
</body>

</html>