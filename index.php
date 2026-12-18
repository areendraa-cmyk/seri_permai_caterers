
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seri Permai Caterers | Home</title>

    <!-- Website CSS -->
    <link rel="stylesheet" href="assets/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body>

    <!-- =========================
         NAVIGATION BAR
    ========================== -->

    <header class="navbar">

        <a href="index.php" class="logo">
            <img src="assets/images/seri-permai-logo.webp"
                 alt="Seri Permai Caterers Logo">
        </a>

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <nav class="nav-links" id="navLinks">

            <a href="index.php" class="active">HOME</a>

            <a href="about.php">ABOUT</a>

            <a href="services.php">SERVICES</a>

            <a href="packages.php">MENU</a>

            <a href="contact.php" class="contact-link">CONTACT</a>

        </nav>

    </header>


    <!-- =========================
         HOMEPAGE MAIN CONTENT
    ========================== -->

    <section class="homepage">

        <!-- LEFT MAIN SECTION -->

        <div class="hero-section">

            <div class="hero-content">

                <p class="welcome">
                    WELCOME TO
                </p>

                <h1>SERI PERMAI</h1>

                <h2>CATERERS</h2>

                <div class="gold-line"></div>

                <p class="tagline">
                    MAKING EVERY OCCASION SPECIAL
                </p>

                <p class="description">
                    Experience the taste of tradition with our
                    carefully prepared catering services for
                    your special occasions.
                </p>

                <a href="packages.php" class="main-button">
                    EXPLORE OUR MENU →
                </a>

            </div>

            <div class="location">
                ARAU, PERLIS, MALAYSIA
            </div>

        </div>


        <!-- RIGHT IMAGE PANELS -->

        <div class="side-panels">

            <!-- MENU PANEL -->

            <a href="packages.php" class="panel menu-panel">

                <div class="panel-content">

                    <h2>MENU LIST</h2>

                    <p>Discover our delicious selections.</p>

                    <span>Explore →</span>

                </div>

            </a>


            <!-- FOOD PANEL -->

            <a href="services.php" class="panel food-panel">

                <div class="panel-content">

                    <h2>OUR FOOD</h2>

                    <p>Traditional flavours, unforgettable taste.</p>

                    <span>Explore →</span>

                </div>

            </a>


            <!-- FOOD TASTING PANEL -->

            <a href="contact.php" class="panel tasting-panel">

                <div class="panel-content">

                    <h2>FOOD TASTING</h2>

                    <p>Experience our food before your event.</p>

                    <span>Contact Us →</span>

                </div>

            </a>

        </div>

    </section>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">

        <h3>SERI PERMAI CATERERS</h3>

        <p>Making Every Occasion Special</p>

        <p>Arau, Perlis, Malaysia</p>

        <p class="copyright">
            &copy; <?php echo date("Y"); ?>
            Seri Permai Caterers. All Rights Reserved.
        </p>

    </footer>


    <!-- Website JavaScript -->
    <script src="assets/script.js"></script>

</body>
</html>
