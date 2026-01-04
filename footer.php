        </main> <!-- Close main tag from header.php -->

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-column">
                        <h3>LaundryTech</h3>
                        <p>Laundry made simple. Professional laundry service with pickup and delivery.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="how-it-works.php">How It Works</a></li>
                            <li><a href="services.php">Services</a></li>
                            <li><a href="pricing.php">Pricing</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="contact.php">Contact</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h3>Services</h3>
                        <ul>
                            <li><a href="services.php">Standard Laundry</a></li>
                            <li><a href="services.php">Dry Cleaning</a></li>
                            <li><a href="services.php">Ironing Service</a></li>
                            <li><a href="services.php">Stain Removal</a></li>
                            <li><a href="services.php">Subscription Plans</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h3>Contact Info</h3>
                        <ul class="contact-info">
                            <li><i class="fas fa-map-marker-alt"></i> 123 Clean Street, Accra, Ghana</li>
                            <li><i class="fas fa-phone"></i> +233 24 123 4567</li>
                            <li><i class="fas fa-envelope"></i> info@laundrytech.com</li>
                            <li><i class="fab fa-whatsapp"></i> +233 24 123 4567</li>
                        </ul>
                    </div>
                </div>
                
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> LaundryTech. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- WhatsApp Float Button -->
        <a href="https://wa.me/233241234567" class="whatsapp-float" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>

        <script src="js/main.js"></script>
        <script src="js/form-validation.js"></script>
        
        <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php'): ?>
            <script src="js/dashboard.js"></script>
        <?php endif; ?>
        
        <!-- Initialize any page-specific scripts -->
        <script>
            // Initialize any page-specific functionality
            document.addEventListener('DOMContentLoaded', function() {
                // WhatsApp float button animation
                const whatsappFloat = document.querySelector('.whatsapp-float');
                if (whatsappFloat) {
                    setTimeout(() => {
                        whatsappFloat.classList.add('pulse-animation');
                    }, 2000);
                }
                
                // Add any page-specific initialization here
            });
        </script>
    </body>
</html>