<?php $base = $base ?? ''; // '' on live, '/website' on the old local path ?>
<footer class="site-footer" role="contentinfo">

    <div class="container-pw footer__main">

        <div>
            <a href="<?= $base ?>/" class="header__logo text-white" aria-label="Buddy Location">
                <img src="<?= $base ?>/assets/images/logo/budyfooter.svg" alt="logo-light" class="w-100">
            </a>
            <p class="footer__brand-text">
            Your Space Your Achievement
            </p>
            <div class="footer__socials" aria-label="Social media links">
                <a href="https://www.facebook.com/profile.php?id=61595679761816" class="footer__social-link"
                    aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                </a>
                <a href="https://www.instagram.com/buddy.coworking2026/" class="footer__social-link"
                    aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="mailto:buddy.coworking@gmail.com" class="footer__social-link"
                    aria-label="Email">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                </a>
                <a href="https://www.linkedin.com/company/buddy-location/" class="footer__social-link"
                    aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div>
            <h4 class="footer__col-title">Quick Links</h4>
            <nav class="footer__links" aria-label="Footer quick links">
                <a href="<?= $base ?>/">Home</a>
                <a href="<?= $base ?>/amenities">Amenities</a>
                <a href="<?= $base ?>/gallery">Gallery</a>
                <a href="<?= $base ?>/contact">Contact</a>
            </nav>
        </div>

        <div>
            <h4 class="footer__col-title">Workspaces</h4>
            <nav class="footer__links" aria-label="Workspace types">
                <a href="<?= $base ?>/gallery">Dedicated Desks</a>
                <a href="<?= $base ?>/gallery">Team Work Areas</a>
                <a href="<?= $base ?>/gallery">Meeting Rooms</a>
                <a href="<?= $base ?>/gallery">Conference Room</a>
            </nav>
        </div>

        <div>
            <h4 class="footer__col-title">Contact</h4>
            <address class="footer__contact-list">
                <div class="footer__contact-item">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');">+91 91067 52838</a>
                </div>
                <div class="footer__contact-item">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <a href="mailto:buddy.coworking@gmail.com">buddy.coworking@gmail.com</a>
                </div>
                <div class="footer__contact-item">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span>Shapath-2, 506,
                        Sarkhej – Gandhinagar Hwy,
                        opp. Rajpath Club, near Gordhan Thal,
                        Bodakdev, Ahmedabad, Gujarat 380015</span>
                </div>
                <div class="footer__contact-item">
                    <i class="fa-solid fa-clock" aria-hidden="true"></i>
                    <span>Monday – Friday, 9:00 AM – 6:30 PM</span>
                </div>
            </address>
        </div>

    </div>

    <div class="footer__bottom">
        <div class="container-pw footer__bottom-inner">
            <p>&copy; 2026 Buddy Location. All rights reserved.</p>
            <div class="footer__bottom-links">
                <!-- <a href="<?= $base ?>/pages/privacy-policy.php">Privacy Policy</a> -->
                <!-- <a href="<?= $base ?>/pages/terms-conditions.php">Terms of Service</a> -->
            </div>
        </div>
    </div>

</footer>