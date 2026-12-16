
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seri Permai Caterers | Catering Services</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container navbar">

            <a href="index.php" class="brand">
                <span class="brand-icon">SP</span>

                <span class="brand-name">
                    SERI PERMAI
                    <small> CATERERS </small>
                </span>
            </a>

            <button class="menu-toggle" id="menuToggle"
                    aria-label="Toggle navigation" aria-expanded="false">
                ☰
            </button>

            <nav class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#services">Services</a>
                <a href="#packages">Packages</a>
                <a href="#contact">Contact</a>
                <a href="login.php" class="login-btn">Login</a>
            </nav>

        </div>
    </header>


    <!-- HERO SECTION -->
    <section class="hero" id="home">

        <div class="hero-overlay"></div>

        <div class="container hero-content">

            <p class="hero-label">WELCOME TO SERI PERMAI CATERERS</p>

            <h1>
                Making Every
                <span>Occasion Special</span>
            </h1>

            <p class="hero-description">
                Discover catering options for your special occasions.
                Let us help make your event memorable with food and
                service that bring people together.
            </p>

            <div class="hero-buttons">
                <a href="#packages" class="btn btn-gold">
                    Explore Packages
                </a>

                <a href="#about" class="btn btn-outline">
                    Learn More
                </a>
            </div>

            <div class="hero-location">
                <span>⌖</span> Arau, Perlis, Malaysia
            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->
    <section class="about section-padding" id="about">

        <div class="container about-grid">

            <div class="about-image">
                <div class="image-caption">
                    <span>GOOD FOOD</span>
                    <span>MEMORABLE OCCASIONS</span>
                </div>
            </div>

            <div class="about-content">

                <p class="section-label">ABOUT OUR BUSINESS</p>

                <h2>
                    Bringing People Together
                    Through Great Food
                </h2>

                <p>
                    Seri Permai Caterers provides catering services
                    for customers planning their special occasions.
                    We aim to make the catering process convenient
                    by helping customers explore available packages
                    and food selections.
                </p>

                <p>
                    Through our online platform, customers can
                    explore catering options and submit their
                    booking requests more conveniently.
                </p>

                <a href="#services" class="text-link">
                    Discover Our Services →
                </a>

            </div>

        </div>

    </section>


    <!-- SERVICES SECTION -->
    <section class="services section-padding" id="services">

        <div class="container">

            <div class="section-heading">
                <p class="section-label">WHAT WE OFFER</p>

                <h2>Our Catering Services</h2>

                <p>
                    Explore our catering options for your
                    upcoming occasions.
                </p>
            </div>

            <div class="service-grid">

                <div class="service-card">
                    <div class="service-number">01</div>
                    <h3>Event Catering</h3>
                    <p>
                        Explore catering options for different
                        events and special occasions.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-number">02</div>
                    <h3>Food Packages</h3>
                    <p>
                        Browse available catering packages
                        and their details.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-number">03</div>
                    <h3>Custom Food Selection</h3>
                    <p>
                        View available food menus and select
                        items according to your requirements.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- PACKAGES SECTION -->
    <section class="packages section-padding" id="packages">

        <div class="container package-content">

            <div>
                <p class="section-label">PLAN YOUR OCCASION</p>

                <h2>Find the Right Catering Package</h2>

                <p>
                    Explore our catering packages, view food
                    selections and prepare your booking request
                    through our online system.
                </p>
            </div>

            <a href="packages.php" class="btn btn-gold">
                View Packages →
            </a>

        </div>

    </section>


    <!-- CONTACT SECTION -->
    <section class="contact section-padding" id="contact">

        <div class="container contact-content">

            <p class="section-label">GET IN TOUCH</p>

            <h2>Planning Your Next Event?</h2>

            <p>
                Start exploring our catering options and
                prepare your booking with Seri Permai Caterers.
            </p>

            <a href="contact.php" class="btn btn-dark">
                Contact Us
            </a>

            <p class="contact-location">
                Arau, Perlis, Malaysia
            </p>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="container footer-content">

            <div>
                <h3>SERI PERMAI CATERERS</h3>
                <p>Making Every Occasion Special.</p>
            </div>

            <p class="copyright">
                &copy; <?php echo date("Y"); ?>
                Seri Permai Caterers. All Rights Reserved.
            </p>

        </div>

    </footer>


    <script src="assets/js/script.js"></script>

</body>
</html>
