
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Seri Permai Caterers</title>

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

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="index.php">HOME</a>
            <a href="about.php" class="active">ABOUT</a>
            <a href="services.php">SERVICES</a>
            <a href="packages.php">MENU</a>
            <a href="contact.php" class="contact-link">CONTACT</a>
        </nav>

    </header>


    <!-- ABOUT US SECTION -->
    <main class="about-page">

        <section class="about-heading">
            <p>GET TO KNOW US</p>

            <h1>ABOUT SERI PERMAI</h1>

            <div class="gold-line"></div>

            <h2>Making Every Occasion Special</h2>
        </section>


        <section class="about-content">

            <div class="about-image">
                <img src="assets/images/hero-food.jpg"
                     alt="Catering food prepared by Seri Permai Caterers">
            </div>

            <div class="about-text">

                <p class="welcome">OUR STORY</p>

                <h2>Bringing People Together Through Food</h2>

                <p>
                    Seri Permai Caterers is a catering service based
                    in Arau, Perlis, Malaysia, dedicated to making
                    special occasions more memorable through food
                    and catering services.
                </p>

                <p>
                    We aim to provide customers with convenient
                    access to catering information, food selections
                    and catering packages for their events.
                </p>

                <p>
                    Our goal is to make the catering experience
                    easier and more organised, from exploring
                    available menus to submitting catering requests.
                </p>

                <a href="packages.php" class="main-button">
                    EXPLORE OUR MENU →
                </a>

            </div>

        </section>


        <!-- OUR COMMITMENT -->
        <section class="about-commitment">

            <p class="welcome">WHAT WE AIM FOR</p>

            <h2>Our Commitment</h2>

            <div class="gold-line"></div>

            <p>
                To provide a convenient and organised catering
                experience while helping customers find suitable
                food selections with discounted price and packages for their special events.
            </p>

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
