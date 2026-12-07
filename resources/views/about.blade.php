
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Casa Interiors Pune</title>

    <meta name="description" content="Discover Casa Interiors, a Pune-based interior design studio creating elegant and functional spaces.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top casa-navbar">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                CASA<span>INTERIORS</span>
                <small>DESIGN STUDIO</small>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('about') }}">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#services">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#portfolio">Projects</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('home') }}#contact" class="nav-contact">
                            Book Consultation
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- About Hero -->
    <section class="about-page-hero">

        <div class="about-page-overlay"></div>

        <div class="container about-page-hero-content">

            <p>GET TO KNOW US</p>

            <h1>
                About <span>Casa Interiors</span>
            </h1>

            <div class="about-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>About Us</span>
            </div>

        </div>

    </section>


    <!-- Our Story -->
    <section class="about-story-section section-padding">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="about-story-image">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1200"
                             alt="Elegant living room interior designed with timeless details">
                    </div>

                </div>

                <div class="col-lg-6">

                    <p class="section-label">OUR STORY</p>

                    <h2 class="section-title">
                        Creating spaces<br>
                        <span>that feel like home.</span>
                    </h2>

                    <p class="section-description">
                        Casa Interiors is an interior design studio based in
                        Pune, Maharashtra. We believe that great design is
                        about more than beautiful furniture and decoration.
                        It is about creating spaces that reflect the people
                        who live and work in them.
                    </p>

                    <p class="section-description">
                        Our approach brings together thoughtful planning,
                        creativity, functionality and timeless aesthetics.
                        Every space is an opportunity to create something
                        meaningful and personal.
                    </p>

                    <a href="{{ route('home') }}#contact" class="text-link">
                        Let's Discuss Your Project →
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- Our Philosophy -->
    <section class="about-philosophy-section section-padding">

        <div class="container text-center">

            <p class="section-label">OUR PHILOSOPHY</p>

            <h2 class="section-title">
                Design with purpose.<br>
                <span>Beauty with meaning.</span>
            </h2>

            <p class="section-description mx-auto">
                We believe every detail matters. From the layout of a room
                to the selection of materials, our goal is to create
                harmonious spaces that balance beauty, comfort and
                everyday functionality.
            </p>

        </div>

    </section>


    <!-- Our Values -->
    <section class="about-values-section section-padding">

        <div class="container">

            <div class="text-center section-heading">

                <p class="section-label">WHAT GUIDES US</p>

                <h2 class="section-title">
                    Our Core <span>Values</span>
                </h2>

            </div>

            <div class="row g-4 mt-4">

                <div class="col-md-4">

                    <div class="about-value-card">

                        <span>01</span>

                        <h4>Creativity</h4>

                        <p>
                            We approach every project with fresh ideas
                            and thoughtful design solutions.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="about-value-card">

                        <span>02</span>

                        <h4>Functionality</h4>

                        <p>
                            We create practical spaces that support
                            comfortable and effortless everyday living.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="about-value-card">

                        <span>03</span>

                        <h4>Attention to Detail</h4>

                        <p>
                            We carefully consider every element to
                            create a cohesive and timeless result.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Call to Action -->
    <section class="contact-section section-padding">

        <div class="container text-center">

            <p class="section-label">LET'S CREATE SOMETHING BEAUTIFUL</p>

            <h2>
                Your space deserves<br>
                <span>a thoughtful design.</span>
            </h2>

            <p>
                Tell us about your ideas and let's start planning
                your next interior design project.
            </p>

            <a href="{{ route('home') }}#contact" class="btn-primary-custom">
                Contact Our Studio
            </a>

        </div>

    </section>


    <!-- Footer -->
    <footer class="footer">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5">

                    <a href="{{ route('home') }}" class="footer-brand">
                        CASA INTERIORS
                    </a>

                    <p>
                        Thoughtful spaces. Timeless design.
                        Creating beautiful interiors in Pune.
                    </p>

                </div>

                <div class="col-lg-3">

                    <h5>Explore</h5>

                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('home') }}#services">Our Services</a>
                    <a href="{{ route('home') }}#portfolio">Projects</a>

                </div>

                <div class="col-lg-4">

                    <h5>Our Location</h5>

                    <p>Pune, Maharashtra, India</p>
                    <p>Interior Design Studio</p>

                </div>

            </div>

            <div class="footer-bottom">
                © {{ date('Y') }} Casa Interiors. All Rights Reserved.
            </div>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
