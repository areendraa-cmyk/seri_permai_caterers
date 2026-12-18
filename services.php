
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Services | Seri Permai Caterers</title>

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
            <a href="services.php" class="active">SERVICES</a>
            <a href="packages.php">MENU</a>
            <a href="contact.php" class="contact-link">CONTACT</a>
        </nav>

    </header>


    <!-- SERVICES PAGE -->
    <main class="services-page">

        <section class="services-heading">
            <p>WHAT WE OFFER</p>
            <h1>OUR CATERING SERVICES</h1>
            <div class="gold-line"></div>
            <p class="services-intro">
                Making your special occasions memorable with
                delicious food and convenient catering services.
            </p>
        </section>


        <!-- SERVICE 1 -->
        <section class="service-item">

            <div class="service-image">
                <img src="assets/images/hero-food.jpg"
                     alt="Catering food selection">
            </div>

            <div class="service-description">
                <p class="welcome">SERVICE 01</p>
                <h2>Event Catering</h2>

                <p>
                    Catering arrangements for special occasions
                    and events, with food selections suitable
                    for different customer needs.
                </p>
            </div>

        </section>


        <!-- SERVICE 2 -->
        <section class="service-item reverse">

            <div class="service-image">
                <img src="assets/images/menu-list.jpg"
                     alt="Catering menu selection">
            </div>

            <div class="service-description">
                <p class="welcome">SERVICE 02</p>
                <h2>Food & Menu Selection</h2>

                <p>
                    Explore available food selections and
                    catering menus to find suitable choices
                    for your occasion.
                </p>
            </div>

        </section>


        <!-- SERVICE 3 -->
        <section class="service-item">

            <div class="service-image">
                <img src="assets/images/food-tasting.jpg"
                     alt="Food tasting experience">
            </div>

            <div class="service-description">
                <p class="welcome">SERVICE 03</p>
                <h2>Food Tasting</h2>

                <p>
                    Discover food options and experience
                    the flavours before making your catering
                    arrangements.
                </p>
            </div>

        </section>


        <section class="services-contact">
            <h2>Planning Your Next Event?</h2>

            <p>
                Explore our menu and get in touch with
                Seri Permai Caterers.
            </p>

            <a href="contact.php" class="main-button">
                CONTACT US →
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
