
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Seri Permai Caterers</title>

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
            <a href="packages.php">MENU</a>
            <a href="contact.php" class="active contact-link">CONTACT</a>
        </nav>

    </header>


    <!-- CONTACT PAGE -->
    <main class="contact-page">

        <section class="contact-heading">

            <p>WE WOULD LOVE TO HEAR FROM YOU</p>

            <h1>CONTACT US</h1>

            <div class="gold-line"></div>

            <p>
                Have questions about our catering services?
                Get in touch with us.
            </p>

        </section>


        <!-- CONTACT INFORMATION -->
        <section class="contact-container">

            <div class="contact-information">

                <p class="welcome">GET IN TOUCH</p>

                <h2>Let's Discuss Your Event</h2>

                <p>
                    We welcome your enquiries about our catering
                    services, food selections and event requirements.
                </p>

                <div class="contact-detail">
                    <h3>LOCATION</h3>
                    <p>Arau, Perlis, Malaysia</p>
                </div>

                <div class="contact-detail">
                    <h3>BUSINESS</h3>
                    <p>Seri Permai Caterers</p>
                </div>

                <div class="contact-detail">
                    <h3>ENQUIRIES</h3>
                    <p>Contact us to discuss your catering needs.</p>
                </div>

            </div>


            <!-- CONTACT FORM -->
            <div class="contact-form-area">

                <h2>Send an Enquiry</h2>

                <form action="#" method="POST">

                    <label for="customerName">Full Name</label>

                    <input
                        type="text"
                        id="customerName"
                        name="customerName"
                        placeholder="Enter your full name"
                        required
                    >


                    <label for="customerEmail">Email Address</label>

                    <input
                        type="email"
                        id="customerEmail"
                        name="customerEmail"
                        placeholder="Enter your email address"
                        required
                    >


                    <label for="customerPhone">Phone Number</label>

                    <input
                        type="tel"
                        id="customerPhone"
                        name="customerPhone"
                        placeholder="Enter your phone number"
                        required
                    >


                    <label for="customerMessage">Your Message</label>

                    <textarea
                        id="customerMessage"
                        name="customerMessage"
                        rows="5"
                        placeholder="Tell us about your event or enquiry..."
                        required
                    ></textarea>


                    <button type="submit" class="main-button">
                        SEND ENQUIRY →
                    </button>

                </form>

            </div>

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
