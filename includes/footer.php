<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3><?php echo sanitize_output(SITE_NAME); ?></h3>
            <p><?php echo sanitize_output(SITE_TAGLINE); ?></p>
            <div class="social-links">
                <a href="<?php echo sanitize_output(FACEBOOK_URL); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <img src="assets/images/facebook.png" alt="Facebook" style="width:16px;height:16px;vertical-align:middle;margin-right:6px;"> Facebook
                </a>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="committee.php">Committee Members</a></li>
                <li><a href="programs.php">Programs</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Contact Info</h4>
            <p> <?php echo sanitize_output(CONTACT_ADDRESS); ?></p>
            <p> <a href="mailto:<?php echo sanitize_output(CONTACT_EMAIL); ?>"><?php echo sanitize_output(CONTACT_EMAIL); ?></a></p>
            <p> <a href="tel:<?php echo sanitize_output(CONTACT_PHONE); ?>"><?php echo sanitize_output(CONTACT_PHONE); ?></a></p>
        </div>
        
        <div class="footer-section">
            <h4>Get Involved</h4>
            <ul>
                <li><a href="volunteer.php">Become a Volunteer</a></li>
                <li><a href="donate.php">Donate</a></li>
                <li><a href="contact.php">Partner With Us</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <?php echo sanitize_output(SITE_NAME); ?> – All Rights Reserved</p>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
