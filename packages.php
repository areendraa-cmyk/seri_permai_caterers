
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menu & Packages | Seri Permai Caterers</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

    <!-- NAVIGATION BAR -->
    <header class="navbar">

        <a href="index.php" class="logo">
            <img src="assets/images/seri-permai-logo.webp"
                 alt="Seri Permai Caterers Logo">
        </a>

        <button class="menu-toggle" id="menuToggle">☰</button>

        <nav class="nav-links" id="navLinks">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="services.php">SERVICES</a>
            <a href="packages.php" class="active">MENU</a>
            <a href="contact.php" class="contact-link">CONTACT</a>
        </nav>

    </header>


    <!-- MENU PAGE -->
    <main class="packages-page">

        <section class="packages-heading">

            <p>DISCOVER OUR SELECTIONS</p>

            <h1>OUR MENU & PACKAGES</h1>

            <div class="gold-line"></div>

            <p>
                Explore our food selections and find suitable
                catering choices for your special occasions.
            </p>

        </section>


        <!-- FOOD MENU CARDS -->
        <section class="menu-container">

            <div class="menu-card">

                <img src="assets/images/hero-food.jpg"
                     alt="Traditional catering food">

                <div class="menu-card-content">

                    <p class="menu-number">01</p>

                    <h2>Traditional Cuisine</h2>

                    <p>
                        Enjoy traditional food selections
                        prepared for memorable occasions.
                    </p>

                </div>

            </div>


            <div class="menu-card">

                <img src="assets/images/menu-list.jpg"
                     alt="Catering menu selections">

                <div class="menu-card-content">

                    <p class="menu-number">02</p>

                    <h2>Food Selections</h2>

                    <p>
                        Discover a variety of food choices
                        to suit different event requirements.
                    </p>

                </div>

            </div>


            <div class="menu-card">

                <img src="assets/images/insights.jpg"
                     alt="Catering food presentation">

                <div class="menu-card-content">

                    <p class="menu-number">03</p>

                    <h2>Special Occasion Menu</h2>

                    <p>
                        Explore suitable menu options
                        for your important celebrations.
                    </p>

                </div>

            </div>


            <div class="menu-card">

                <img src="assets/images/food-tasting.jpg"
                     alt="Food tasting selection">

                <div class="menu-card-content">

                    <p class="menu-number">04</p>

                    <h2>Food Tasting</h2>

                    <p>
                        Get familiar with our food selections
                        before making your catering request.
                    </p>

                </div>

            </div>

        </section>


        <!-- ENQUIRY SECTION -->
        <section class="packages-enquiry">

            <h2>Find the Right Menu for Your Event</h2>

            <p>
                Contact us to discuss your catering requirements
                and available food selections.
            </p>

            <a href="contact.php" class="main-button">
                MAKE AN ENQUIRY →
            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <h3>SERI PERMAI CATERERS</h3>

        <p>Making Every Occasion Special</p>

        <p>Arau, Perlis, Malaysia</p>

        <p class="copyright">
            &copy; <?php echo date("Y"); ?>
            Seri Permai Caterers. All Rights Reserved.
        </p>

    </footer>


    <script src="assets/script.js"></script>

</body>
</html>
