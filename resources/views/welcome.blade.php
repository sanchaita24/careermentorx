<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Mentor</title>
    @vite(['resources/css/footer.css'])
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <style>
    .navbar {
        position: fixed;
        z-index: 1050;
        width: 100%;
    }

    .hero {
        background: linear-gradient(to right, #4facfe, #00f2fe);
        color: white;
        padding: 100px 0;
        text-align: center;
    }

    .feature-box {
        padding: 30px 20px;
        border-radius: 12px;
        background: #f8f9fa;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .feature-box i {
        font-size: 40px;
        color: #4facfe;
        margin-bottom: 15px;
    }

    .feature-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }


    /* owl carousel */
    .owl-carousel .card {
        border-radius: 12px;
        overflow: hidden;
        transition: 0.3s;
    }

    .owl-carousel .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        height: 180px;
        object-fit: cover;
    }

    /* user section css */
    .user {
        padding: 60px 15px;
    }

    .user_card {
        border: none;
        background: transparent;
        text-align: center;
        transition: 0.3s;
    }

    .user_card:hover {
        transform: translateY(-8px);
    }

    .user_card img {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 50%;
        margin: 0 auto;
        display: block;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .user_card h3 {
        font-size: 20px;
        font-weight: 600;
        margin-top: 15px;
    }

    .user_card p {
        font-size: 14px;
        color: #555;
    }

    /* 📱 Mobile */
    @media (max-width: 576px) {
        .user_card img {
            width: 120px;
            height: 120px;
        }

        .user_card h3 {
            font-size: 18px;
        }

        .user {
            padding: 40px 10px;
        }
    }

    /*  Tablet */
    @media (min-width: 577px) and (max-width: 991px) {
        .user_card img {
            width: 130px;
            height: 130px;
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

    <!--  Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 class="display-4 fw-bold">Learn Skills from Expert Mentors</h1>
            <p class="lead mt-3">Upgrade your career with real-world skills and guidance.</p>
            <a href="{{ route('registration') }}" class="btn btn-light btn-lg mt-4">Get Started</a>
        </div>
    </section>

    <!--  Features -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-5">Why Choose Us?</h2>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="feature-box">
                        <i class="bi bi-mortarboard-fill"></i>
                        <h5>Courses Management</h5>
                        <p>Manage courses easily with powerful tools.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-box">
                        <i class="bi bi-calendar-event-fill"></i>
                        <h5>Events with Style</h5>
                        <p>Present your events with a modern system.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-box">
                        <i class="bi bi-images"></i>
                        <h5>Image Galleries</h5>
                        <p>Showcase images with smooth UI experience.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-box">
                        <i class="bi bi-people-fill"></i>
                        <h5>Mentor Management</h5>
                        <p>Manage mentors and users from dashboard.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--  Courses Preview -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-5">Popular Skills</h2>

            <!-- owl carousel -->
            <div class="owl-carousel owl-theme">
                <!-- Card 1 -->
                <div class="item">
                    <div class="card h-100  shadow">
                        <img src="https://media.istockphoto.com/id/1488105257/photo/chatbot-powered-by-ai-transforming-industries-and-customer-service-yellow-chatbot-icon-over.jpg?s=1024x1024&w=is&k=20&c=Q4raY3uxy-_J15PgbIfOzIhndHkCQ-UFSkxVDBitJcI="
                            class="card-img-top" alt="Android Development">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">Android
                                    Development</a></h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="item">
                    <div class="card h-100 shadow">
                        <img src="https://media.istockphoto.com/id/1343499203/photo/lock-data-concept.jpg?s=1024x1024&w=is&k=20&c=gyh18XcZSgXHYlimy5EpH0iVro5oBqmIeybKbgcIXWk="
                            class="card-img-top" alt="Cyber Security">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">Cyber
                                    Security</a>
                            </h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="item">
                    <div class="card h-100 shadow">
                        <img src="https://media.istockphoto.com/id/1448152453/vector/big-data-technology-and-data-science-illustration-data-flow-concept-querying-analysing.jpg?s=1024x1024&w=is&k=20&c=INMsT5od0nLuKgWn0y_1UkzhuJL_LDs7yF3aZh-_dqY="
                            class="card-img-top" alt="Data Structures">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">Data
                                    Structures</a>
                            </h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="item">
                    <div class="card h-100  shadow">
                        <img src="https://media.istockphoto.com/id/1500238408/photo/program-code-development-icon-on-a-digital-lcd-display-with-reflection.jpg?s=1024x1024&w=is&k=20&c=9k0ISvEy4At1nzoYrDP-pwOyN5qyvOWf_MruUHANUKc="
                            class="card-img-top" alt="Data Analyst">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">Data Analyst</a>
                            </h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="item">
                    <div class="card h-100  shadow">
                        <img src="https://media.istockphoto.com/id/1488105257/photo/chatbot-powered-by-ai-transforming-industries-and-customer-service-yellow-chatbot-icon-over.jpg?s=1024x1024&w=is&k=20&c=Q4raY3uxy-_J15PgbIfOzIhndHkCQ-UFSkxVDBitJcI="
                            class="card-img-top" alt="UI/UX Development">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">UI/UX
                                    Development</a></h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>
                <!-- card 6 -->
                <div class="item">
                    <div class="card h-100 shadow">
                        <img src="https://media.istockphoto.com/id/1500238408/photo/program-code-development-icon-on-a-digital-lcd-display-with-reflection.jpg?s=1024x1024&w=is&k=20&c=9k0ISvEy4At1nzoYrDP-pwOyN5qyvOWf_MruUHANUKc="
                            class="card-img-top" alt="HTML & CSS">
                        <div class="card-body">
                            <h5 class="card-title"><a href="course.php" class="text-decoration-none">HTML & CSS</a>
                            </h5>
                            <p class="card-text">Some quick example text...</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!--  Call to Action -->
    <section class="text-center py-5">
        <div class="container">
            <h2>Start Your Learning Journey Today</h2>
            <a href="/register" class="btn btn-primary mt-3">Join Now</a>
        </div>
    </section>

    <!-- user reviews -->
    <section class="user">
        <div class="container">
            <div class="row text-center g-4">

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card user_card">
                        <img
                            src="https://d3njjcbhbojbot.cloudfront.net/api/utilities/v1/imageproxy/https://images.ctfassets.net/wp1lcwdav1p1/N4qrT1XIveNL5SMHSkjTH/b57854e9246bd3aa9fe9ebc51ce650d1/Circle_Kenia.png">
                        <div class="card-body">
                            <h3 class="text-primary">Sana Sen</h3>
                            <p>Some quick example text to build on the card title and make up the bulk of the card’s
                                content.

                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card user_card">
                        <img
                            src="https://d3njjcbhbojbot.cloudfront.net/api/utilities/v1/imageproxy/https://images.ctfassets.net/wp1lcwdav1p1/66DwUMt1tQTmR4q1JaHPdV/71cbdd4415999eecfcd899283086260c/Circle_Ryan.png">
                        <div class="card-body">
                            <h3 class="text-primary">Kiyan Roy</h3>
                            <p>Some quick example text to build on the card title and make up the bulk of the card’s
                                content.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card user_card">
                        <img
                            src="https://d3njjcbhbojbot.cloudfront.net/api/utilities/v1/imageproxy/https://images.ctfassets.net/wp1lcwdav1p1/28Nv1NZrGQsLf4kt8CXMdd/66d2002ee1d804a0a1a9729376648060/Vishal_Verma.png">
                        <div class="card-body">
                            <h3 class="text-primary">Nikhil Ghosh</h3>
                            <p>Some quick example text to build on the card title and make up the bulk of the card’s
                                content.</p>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- end user section -->
    <!--  Footer -->
    <footer class="footer">
        @include('imp.footer')
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- owl script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: true,
        autoplay: true, // enable auto-slide
        autoplayTimeout: 3000, // 3s delay
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 4
            } //desktop break  points
        }
    });
    </script>
</body>

</html>