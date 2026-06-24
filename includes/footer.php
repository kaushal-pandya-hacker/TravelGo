    </main> <!-- End of Main Page Content -->

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">Travel<span>Go</span></div>
                    <p class="footer-desc">Your ultimate travel partner. Explore the world's most beautiful destinations and make lifetime memories with our curated travel packages.</p>
                </div>
                
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>destinations.php">Destinations</a></li>
                        <li><a href="<?php echo BASE_URL; ?>packages.php">Travel Packages</a></li>
                        <li><a href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Support</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo BASE_URL; ?>contact.php">Contact Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>login.php">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>register.php">Sign Up</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact Info</h4>
                    <ul class="footer-links">
                        <li style="opacity: 0.85; font-size: 0.95rem;">📍 Dholka, Ahmedabad, Gujarat, India</li>
                        <li style="opacity: 0.85; font-size: 0.95rem;">📞 +91 7600295310</li>
                        <li style="opacity: 0.85; font-size: 0.95rem;">✉️ rathodjayveer511@gmail.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> TravelGo. All rights reserved. Designed for local XAMPP setup.</p>
            </div>
        </div>
    </footer>

    <!-- Mobile Navigation Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('nav-menu');
            
            if (hamburger && navMenu) {
                hamburger.addEventListener('click', function() {
                    navMenu.classList.toggle('active');
                    hamburger.classList.toggle('active');
                    
                    // Optional visual feedback on hamburger lines
                    const spans = hamburger.querySelectorAll('span');
                    if (hamburger.classList.contains('active')) {
                        spans[0].style.transform = 'rotate(45deg) translate(5px, 6px)';
                        spans[1].style.opacity = '0';
                        spans[2].style.transform = 'rotate(-45deg) translate(5px, -6px)';
                    } else {
                        spans[0].style.transform = 'none';
                        spans[1].style.opacity = '1';
                        spans[2].style.transform = 'none';
                    }
                });
            }
        });
    </script>
</body>
</html>
