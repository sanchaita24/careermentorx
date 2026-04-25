<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="images/logo.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CareermentorX | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body id="login">

    <div class="container" style="margin-top: 8rem !important;">

        <form method="POST" class="registration-form" id="loginForm">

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
            <button type="submit" class="btn btn-primary mt-3">Login</button>
            <a href="#" class="text-light"> For new registration</a>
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
                            window.location.href = "/dashboard";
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
                error: function() {
                    alert("Something went wrong");
                }
            });

        });

    });
    </script>
</body>

</html>