
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Casa Interiors | Luxury Interior Design Studio Pune</title>

    <meta name="description" content="Casa Interiors is a Pune-based interior design studio creating elegant residential and commercial spaces.">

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
        <a class="nav-link active" href="{{ route('home') }}">Home</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('about') }}">About</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('services') }}">Services</a>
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


    <!-- Hero Section -->
    <section class="hero-section" id="home">

        <div class="hero-overlay"></div>

        <div class="container hero-content">

            <p class="hero-label">
                INTERIOR DESIGN STUDIO · PUNE
            </p>

            <h1>
                Designing Spaces.<br>
                <span>Creating Experiences.</span>
            </h1>

            <p class="hero-description">
                We transform ordinary spaces into extraordinary experiences
                through thoughtful design, timeless elegance and creativity.
            </p>

            <div class="hero-buttons">

                <a href="#portfolio" class="btn-primary-custom">
                    Explore Our Projects
                </a>

                <a href="#about" class="btn-outline-custom">
                    Discover Our Studio
                </a>

            </div>

        </div>

        <div class="hero-bottom-text">
            <span>RESIDENTIAL DESIGN</span>
            <span>COMMERCIAL DESIGN</span>
            <span>THOUGHTFUL LIVING</span>
        </div>

    </section>


    <!-- About Section -->
    <section class="about-section section-padding" id="about">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1000"
                             alt="Elegant luxury living room interior">
                    </div>

                </div>

                <div class="col-lg-6">

                    <p class="section-label">ABOUT CASA INTERIORS</p>

                    <h2 class="section-title">
                        Spaces that reflect<br>
                        <span>your lifestyle.</span>
                    </h2>

                    <p class="section-description">
                        At Casa Interiors, we believe every space tells a story.
                        Our approach combines creativity, functionality and
                        refined aesthetics to create interiors that feel
                        personal, beautiful and timeless.
                    </p>

                    <p class="section-description">
                        From contemporary homes to inspiring commercial spaces,
                        we design environments that make everyday living better.
                    </p>

                    <a href="#contact" class="text-link">
                        Let's Create Together →
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- Services Section -->
    <section class="services-section section-padding" id="services">

        <div class="container">

            <div class="text-center section-heading">

                <p class="section-label">WHAT WE DO</p>

                <h2 class="section-title">
                    Our Design <span>Services</span>
                </h2>

                <p class="section-description mx-auto">
                    Thoughtfully designed spaces for modern living and working.
                </p>

            </div>

            <div class="row g-4 mt-4">

                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-number">01</div>
                        <h4>Residential Interiors</h4>
                        <p>Beautiful, functional homes designed around your lifestyle.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-number">02</div>
                        <h4>Commercial Interiors</h4>
                        <p>Professional environments that inspire people and business.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-number">03</div>
                        <h4>Modular Kitchens</h4>
                        <p>Smart kitchen layouts combining beauty and practicality.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-number">04</div>
                        <h4>Renovation & Styling</h4>
                        <p>Refresh existing spaces with carefully selected details.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- Portfolio Section -->
    <section class="portfolio-section section-padding" id="portfolio">

        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">

                <div>
                    <p class="section-label">SELECTED WORK</p>

                    <h2 class="section-title">
                        Our Featured <span>Projects</span>
                    </h2>
                </div>

                <a href="#contact" class="text-link">
                    Start Your Project →
                </a>

            </div>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="portfolio-card">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1000"
                             alt="Luxury residential living room">

                        <div class="portfolio-info">
                            <span>RESIDENTIAL</span>
                            <h4>The Modern Residence</h4>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="portfolio-card">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1000"
                             alt="Modern luxury home interior">

                        <div class="portfolio-info">
                            <span>CONTEMPORARY</span>
                            <h4>Urban Elegance</h4>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="portfolio-card">
                        <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1000"
                             alt="Luxury bedroom interior">

                        <div class="portfolio-info">
                            <span>BEDROOM</span>
                            <h4>Serene Living</h4>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="portfolio-card">
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=1000"
                             alt="Premium interior design">

                        <div class="portfolio-info">
                            <span>COMMERCIAL</span>
                            <h4>Creative Workspace</h4>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Contact CTA -->
    <section class="contact-section section-padding" id="contact">

        <div class="container text-center">

            <p class="section-label">LET'S WORK TOGETHER</p>

            <h2>
                Have a space in mind?<br>
                <span>Let's design it.</span>
            </h2>

            <p>
                Tell us about your dream home or workspace.
                We would love to hear from you.
            </p>

            <a href="mailto:hello@casainteriors.example"
               class="btn-primary-custom">
                Get In Touch
            </a>

        </div>

    </section>


    <!-- Footer -->
    <footer class="footer">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5">

                    <a href="#home" class="footer-brand">
                        CASA INTERIORS
                    </a>

                    <p>
                        Thoughtful spaces. Timeless design.
                        Creating beautiful interiors in Pune.
                    </p>

                </div>

                <div class="col-lg-3">

                    <h5>Explore</h5>

                    <a href="#about">About Us</a>
                    <a href="#services">Our Services</a>
                    <a href="#portfolio">Projects</a>
                    <a href="#contact">Contact</a>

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
