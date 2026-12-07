
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Services | Casa Interiors Pune</title>

    <meta name="description" content="Explore residential interiors, commercial interiors, modular kitchens, bedroom design and renovation services by Casa Interiors in Pune.">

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
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('services') }}">Services</a>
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


    <!-- Services Hero -->
    <section class="services-page-hero">

        <div class="services-page-overlay"></div>

        <div class="container services-page-hero-content">

            <p>WHAT WE OFFER</p>

            <h1>
                Our Design <span>Services</span>
            </h1>

            <div class="services-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Services</span>
            </div>

        </div>

    </section>


    <!-- Services Introduction -->
    <section class="services-intro-section section-padding">

        <div class="container text-center">

            <p class="section-label">DESIGNED AROUND YOU</p>

            <h2 class="section-title">
                Thoughtful Design for<br>
                <span>Every Kind of Space</span>
            </h2>

            <p class="section-description mx-auto">
                From beautiful homes to inspiring workplaces, we create
                interiors that balance style, comfort and functionality.
                Every project begins with understanding your vision.
            </p>

        </div>

    </section>


    <!-- Main Services -->
    <section class="services-list-section section-padding">

        <div class="container">

            <div class="row g-5">

                <!-- Residential -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1200"
                             alt="Luxury residential interior design">

                        <div class="service-detail-content">

                            <span>01 / RESIDENTIAL</span>

                            <h3>Residential Interior Design</h3>

                            <p>
                                We design welcoming and beautiful homes
                                that reflect your personality and lifestyle.
                                From living rooms to complete home interiors,
                                every detail is thoughtfully planned.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Discuss Your Home →
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Commercial -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200"
                             alt="Modern commercial office interior">

                        <div class="service-detail-content">

                            <span>02 / COMMERCIAL</span>

                            <h3>Commercial Interior Design</h3>

                            <p>
                                We create professional and inspiring
                                commercial environments. Our designs focus
                                on functionality, brand identity and
                                comfortable working spaces.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Discuss Your Workspace →
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Modular Kitchen -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200"
                             alt="Modern modular kitchen interior">

                        <div class="service-detail-content">

                            <span>03 / KITCHEN</span>

                            <h3>Modular Kitchen Design</h3>

                            <p>
                                Beautiful and practical kitchen designs
                                with smart storage, efficient layouts
                                and carefully selected finishes.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Design Your Kitchen →
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Bedroom -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=1200"
                             alt="Elegant bedroom interior design">

                        <div class="service-detail-content">

                            <span>04 / BEDROOM</span>

                            <h3>Bedroom Design</h3>

                            <p>
                                Relaxing bedroom interiors designed with
                                comfortable layouts, soothing colours,
                                lighting and elegant details.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Design Your Bedroom →
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Living Room -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=1200"
                             alt="Luxury living room design">

                        <div class="service-detail-content">

                            <span>05 / LIVING SPACES</span>

                            <h3>Living Room Design</h3>

                            <p>
                                Stylish living spaces that bring together
                                comfort, elegant furniture, beautiful
                                materials and thoughtful lighting.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Design Your Living Room →
                            </a>

                        </div>

                    </div>

                </div>


                <!-- Renovation -->
                <div class="col-lg-6">

                    <div class="service-detail-card">

                        <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1200"
                             alt="Renovated contemporary home interior">

                        <div class="service-detail-content">

                            <span>06 / RENOVATION</span>

                            <h3>Renovation & Home Styling</h3>

                            <p>
                                Give your existing space a fresh identity
                                through improved layouts, updated finishes,
                                furniture and decorative styling.
                            </p>

                            <a href="{{ route('home') }}#contact" class="text-link">
                                Refresh Your Space →
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Our Process -->
    <section class="services-process-section section-padding">

        <div class="container">

            <div class="text-center section-heading">

                <p class="section-label">HOW WE WORK</p>

                <h2 class="section-title">
                    Our Design <span>Process</span>
                </h2>

                <p class="section-description mx-auto">
                    A simple and thoughtful process to bring your ideas
                    to life.
                </p>

            </div>

            <div class="row g-4 mt-4">

                <div class="col-md-3">
                    <div class="process-card">
                        <span>01</span>
                        <h4>Consultation</h4>
                        <p>We understand your requirements, preferences and vision.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="process-card">
                        <span>02</span>
                        <h4>Planning</h4>
                        <p>We plan layouts, materials, colours and design concepts.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="process-card">
                        <span>03</span>
                        <h4>Design</h4>
                        <p>We develop the design details around your space and needs.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="process-card">
                        <span>04</span>
                        <h4>Completion</h4>
                        <p>We work towards bringing the planned design to life.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- Contact CTA -->
    <section class="contact-section section-padding">

        <div class="container text-center">

            <p class="section-label">START YOUR DESIGN JOURNEY</p>

            <h2>
                Ready to transform<br>
                <span>your space?</span>
            </h2>

            <p>
                Share your ideas with us and let's create something beautiful.
            </p>

            <a href="{{ route('home') }}#contact" class="btn-primary-custom">
                Book a Consultation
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
                    <a href="{{ route('services') }}">Our Services</a>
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
