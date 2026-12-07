<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amenities | Buddy Location</title>
    <meta name="description"
        content="Enterprise-grade amenities at Buddy Location. High-speed internet, 24/7 power backup, meeting rooms, professional reception, and more.">

    <!-- Google tag (gtag.js) -->
    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18268472006"></script>
    <script>   window.dataLayer = window.dataLayer || []; function gtag() { dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', 'AW-18268472006'); </script> --}}

    <link rel="canonical" href="/amenities">

    <link rel="shortcut icon" href="/assets/images/logo/favicon.svg" type="image/x-icon">

    <link rel="preload" as="image" href="/assets/images/amenities-hero-bg.jpg">
    <link rel="stylesheet" href="/assets/libraries/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/libraries/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/responsive.css">
</head>

<body>


    <header class="site-header" role="banner">
        <div class="container-pw header__inner">
            <a href="/" class="header__logo" aria-label="Buddy Location Home">
                <img src="/assets/images/logo/Navbar_logo.svg" alt="logo-dark" class="w-100" />
            </a>
            <nav class="header__nav" role="navigation" aria-label="Main navigation">
                <a href="/" class="nav-link">Home</a>
                <a href="/amenities" class="nav-link active" aria-current="page">Amenities</a>
                <a href="/gallery" class="nav-link">Gallery</a>
                <a href="/contact" class="nav-link">Contact</a>
            </nav>
            <div class="header__actions">
                <a href="tel:+919106752838" class="btn btn--outline btn--sm">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> +91 9106752838
                </a>
                <a href="#" data-modal-open class="btn btn--primary btn--sm">Book a Tour</a>
                <button class="header__hamburger" data-mobile-open aria-label="Open menu" aria-expanded="false"
                    aria-controls="mobile-menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
            </div>
            <div class="header__mobile-actions">
                <a href="tel:+919106752838" class="btn btn--outline btn--icon" aria-label="Call us">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                </a>
                <a href="#" data-modal-open class="btn btn--primary btn--xs">Book a Tour</a>
                <button class="header__hamburger" data-mobile-open aria-label="Open menu" aria-expanded="false">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </header>


    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="mobile-menu__header">
            <a href="/" class="header__logo">
                <img src="/assets/images/logo/Navbar_logo.svg" alt="logo-dark" class="w-100" /></a>
            <button class="mobile-menu__close" data-mobile-close aria-label="Close menu">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="mobile-menu__nav" aria-label="Mobile navigation">
            <a href="/">Home</a>
            <a href="/amenities">Amenities</a>
            <a href="/gallery">Gallery</a>
            <a href="/contact">Contact</a>
        </nav>
        <div class="mobile-menu__footer">
            <a href="tel:+919106752838" class="btn btn--outline btn--md w-full">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call Us | +91 91067 52838
            </a>
            <a href="https://wa.me/919106752838" class="btn btn--outline btn--md btn--whatsapp-outline w-full"
                target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                WhatsApp Us
            </a>
            <a href="#" data-modal-open class="btn btn--primary btn--md w-full">
                Book a Tour
            </a>
        </div>
    </div>



    <main id="main-content">


        <section class="page-hero--navy-img" aria-label="Amenities hero">
            <div class="page-hero__bg-wrap" aria-hidden="true">
                <img src="/assets/images/dedicated desks/dedicated_03.png" alt="" class="page-hero__bg-img"
                    width="1600" height="900" fetchpriority="high">
                <div class="page-hero__bg-overlay"></div>
            </div>

            <div class="container-pw">
                <div class="page-hero__inner">
                    <span class="section-label">Amenities</span>
                    <h1 class="page-hero__title page-hero__title--white page-hero__title--sm">
                        Enterprise Infrastructure for <span class="italic text-gold">Your Business</span>
                    </h1>
                    <p class="page-hero__subtitle page-hero__subtitle--white">
                        Every amenity designed to support professional operations and client confidence.
                    </p>
                    <div class="amenity-hero__cta">
                        <a href="#" data-modal-open class="btn btn--gold btn--lg">Book a Tour to See Facilities</a>
                    </div>
                </div>
            </div>
        </section>


        <section class="amenity-group bg-background">
            <div class="container-pw">

                <div class="amenity-group__header fade-up">
                    <span class="section-label">Amenity Group</span>
                    <h2 class="amenity-group__title">Essential Infrastructure</h2>
                    <p class="amenity-group__subtitle">Reliable systems that keep your business running without
                        interruption.</p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-wifi"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">High-Speed Internet</h3>
                            <p class="amenity-row__desc">
                                Dedicated enterprise fiber at 100 Mbps with redundant backup lines.
                                Separate networks ensure business-critical tasks never compete for bandwidth.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Tea/Coffee Twice a Day</h3>
                            <p class="amenity-row__desc">
                                Complimentary tea and coffee served twice daily, included in your membership.
                                Stay refreshed and focused without stepping out.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Access Control</h3>
                            <p class="amenity-row__desc">
                                Biometric fingerprint and smart card entry restricts access to authorized members only.
                                Visitor access is managed and logged at reception.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-user-tie"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Office Boy Assistance</h3>
                            <p class="amenity-row__desc">
                                A dedicated on-site assistant handles workspace requests like courier, printing, and
                                errands.
                                Stay in your zone while we manage the rest.
                            </p>
                        </div>
                    </div>

                </div>



            </div>
        </section>


        <section class="amenity-group bg-surface">
            <div class="container-pw">

                <div class="amenity-group__header fade-up">
                    <span class="section-label">Amenity Group</span>
                    <h2 class="amenity-group__title">Productivity Hourly Based</h2>
                    <p class="amenity-group__subtitle">Tools and spaces that enable professional output and client
                        engagement.</p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-people-group"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Meeting Rooms / hour</h3>
                            <p class="amenity-row__desc">
                                Bookable meeting rooms with LED display, whiteboard, and video conferencing.
                                Multiple seating sizes available. Prior booking required, charged hourly.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-utensils"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Lunch Area</h3>
                            <p class="amenity-row__desc">
                                A clean, dedicated space for your lunch and snacks away from the workstation.
                                Keeps the workspace professional and distraction-free.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-display"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Conference Room / hour</h3>
                            <p class="amenity-row__desc">
                                Spacious conference room with presentation display, seating for 12+, and video
                                conferencing.
                                Bookable hourly through reception with prior notice.
                            </p>
                        </div>
                    </div>

                </div>



            </div>
        </section>


        <section class="amenity-group bg-background">
            <div class="container-pw">

                <div class="amenity-group__header fade-up">
                    <span class="section-label">Amenity Group</span>
                    <h2 class="amenity-group__title">Comfort</h2>
                    <p class="amenity-group__subtitle">A professional environment that supports wellbeing without
                        sacrificing business focus.</p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-bowl-food"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Pantry &amp; Beverage Station</h3>
                            <p class="amenity-row__desc">
                                Fully equipped pantry with refrigerator, microwave, and daily-restocked beverages.
                                Everything you need between work sessions, in one organized space.
                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-snowflake"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Climate Control</h3>
                            <p class="amenity-row__desc">
                                Centralized AC with zone controls maintains optimal temperature year-round.
                                Consistent, comfortable working conditions regardless of weather outside.
                            </p>
                        </div>
                    </div>

                </div>



            </div>
        </section>


        <section class="amenities-bottom-cta" aria-labelledby="amenities-cta-title">
            <div class="container-pw">
                <div class="fade-up amenities-bottom-cta__inner">
                    <h2 class="amenities-bottom-cta__title" id="amenities-cta-title">
                        Every Detail Designed for <span class="italic">Professional Excellence</span>
                    </h2>
                    <p class="amenities-bottom-cta__subtitle">
                        From internet speed to coffee quality, we maintain standards that match your business
                        expectations.
                    </p>
                    <div class="amenities-bottom-cta__btn">
                        <a href="#" data-modal-open class="btn btn--gold btn--lg">Get a Workspace Consultation</a>
                    </div>
                </div>
            </div>
        </section>

    </main>


    <footer class="site-footer" role="contentinfo">
        <div class="container-pw footer__main">
            <div>
                <a href="/" class="header__logo">
                    <img src="/assets/images/logo/Footer_logo.svg" alt="logo-light" class="w-100" /></a>
                <p class="footer__brand-text">Space to inspire. Community to grow.</p>
                <div class="footer__socials">
                    <a href="https://www.facebook.com/profile.php?id=61595679761816" class="footer__social-link"
                        aria-label="Facebook" target="_blank"><i class="fa-brands fa-facebook-f"
                            aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/buddy.coworking2026/" class="footer__social-link"
                        aria-label="Instagram" target="_blank"><i class="fa-brands fa-instagram"
                            aria-hidden="true"></i></a>
                </div>
            </div>
            <div>
                <h4 class="footer__col-title">Quick Links</h4>
                <nav class="footer__links">
                    <a href="/">Home</a>
                    <a href="/amenities">Amenities</a>
                    <a href="/gallery">Gallery</a>
                    <a href="/contact">Contact</a>
                </nav>
            </div>
            <div>
                <h4 class="footer__col-title">Workspaces</h4>
                <nav class="footer__links">
                    <a href="/gallery">Dedicated Desks</a>
                    <a href="/gallery">Team Work Areas</a>
                    <a href="/gallery">Meeting Rooms</a>
                    <a href="/gallery">Conference Room</a>
                </nav>
            </div>
            <div>
                <h4 class="footer__col-title">Contact</h4>
                <address class="footer__contact-list">
                    <div class="footer__contact-item">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <a href="tel:+919106752838">+91 91067 52838</a>
                    </div>
                    <div class="footer__contact-item">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <a href="mailto:buddy.coworking@gmail.com">buddy.coworking@gmail.com</a>
                    </div>
                    <div class="footer__contact-item">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015</span>
                    </div>
                    <div class="footer__contact-item">
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                        <span>Mon – Sat, 9:00 AM – 7:00 PM</span>
                    </div>
                </address>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container-pw footer__bottom-inner">
                <p>&copy; 2026 Buddy Location. All rights reserved.</p>
                <div class="footer__bottom-links">
                    <a href="/privacy-policy">Privacy Policy</a>
                    <a href="/terms">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/919106752838" class="fab-whatsapp" target="_blank" rel="noopener noreferrer"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>

    <button class="back-to-top" id="back-to-top" aria-label="Back to top">
        <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
    </button>

    <div class="modal-overlay" id="modal-enquiry" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-box">
            <button class="modal-close" aria-label="Close enquiry form">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
            <div class="modal-header">
                <span class="section-label">Book a Tour</span>
            </div>
            <form class="contact-enquiry__form modal-form" name="modal-contact-form" action="../contact-submit.php"
                method="POST" novalidate>
                <div class="form-grid-2col">
                    <div class="form-field">
                        <label class="form-label" for="m-full-name">Full Name <span class="required">*</span></label>
                        <input class="form-input" type="text" id="m-full-name" name="full_name"
                            placeholder="e.g. Rajesh Kumar" required autocomplete="name">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="m-email">Email Address</label>
                        <input class="form-input" type="email" id="m-email" name="email" placeholder="you@company.com"
                            autocomplete="email">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="m-phone">Phone Number <span class="required">*</span></label>
                        <input class="form-input" type="tel" id="m-phone" name="phone" placeholder="+91 12345 67890"
                            required autocomplete="tel">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="m-team-size">Team Size <span class="required">*</span></label>
                        <select class="form-input" id="m-team-size" name="team_size" required>
                            <option value="" disabled selected>Select…</option>
                            <option value="solo">Solo / Freelancer</option>
                            <option value="2-5">2–5 members</option>
                            <option value="6-10">6–10 members</option>
                            <option value="11-20">11–20 members</option>
                            <option value="20+">20+ members</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="m-industry">Industry You Work In</label>
                        <input class="form-input" type="text" id="m-industry" name="industry"
                            placeholder="e.g. Information Technology">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="m-source">How Did You Hear About Us?</label>
                        <select class="form-input" id="m-source" name="source">
                            <option value="" disabled selected>Select…</option>
                            <option value="google">Google Search</option>
                            <option value="social-media">Social Media</option>
                            <option value="referral">Referral</option>
                            <option value="signage">Signage</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <p class="form-privacy">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    Your information is secure. We respect your privacy and will never share your details.
                </p>
                <button type="submit" class="btn btn--gold btn--lg w-full">
                    Request Workspace Consultation <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>

    <script src="/assets/libraries/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/js/main.js"></script>

</body>

</html>
