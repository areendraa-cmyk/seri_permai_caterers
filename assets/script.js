
/* =====================================
   SERI PERMAI CATERERS
   NAVIGATION JAVASCRIPT
===================================== */

// Get the menu button
const menuToggle = document.getElementById("menuToggle");

// Get the navigation links
const navLinks = document.getElementById("navLinks");


// Check that both elements exist
if (menuToggle && navLinks) {

    // Open and close the mobile navigation
    menuToggle.addEventListener("click", function () {

        navLinks.classList.toggle("show");

        // Check whether the menu is open
        const isOpen = navLinks.classList.contains("show");

        // Change the button symbol
        menuToggle.textContent = isOpen ? "✕" : "☰";

        // Update accessibility information
        menuToggle.setAttribute("aria-expanded", isOpen);

    });


    // Close the mobile menu after selecting a link
    const navigationLinks = document.querySelectorAll(".nav-links a");

    navigationLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            navLinks.classList.remove("show");

            menuToggle.textContent = "☰";

            menuToggle.setAttribute("aria-expanded", "false");

        });

    });

}
