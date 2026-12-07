<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Buddy Location</title>
    <meta name="description"
        content="Explore Buddy Location through our gallery. Reception, open workstations, private cabins, boardrooms, lounges, and more.">

    <!-- Google tag (gtag.js) -->
    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18268472006"></script>
    <script>   window.dataLayer = window.dataLayer || []; function gtag() { dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', 'AW-18268472006'); </script> --}}

    <link rel="canonical" href="/gallery">

    <link rel="shortcut icon" href="/assets/images/logo/favicon.svg" type="image/x-icon">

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
                <a href="/amenities" class="nav-link">Amenities</a>
                <a href="/gallery" class="nav-link active" aria-current="page">Gallery</a>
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


        <section class="page-hero--light" aria-label="Gallery hero">
            <div class="container-pw">
                <div class="page-hero__inner">
                    <span class="section-label">Gallery</span>
                    <h1 class="page-hero__title page-hero__title--navy">
                        See the Space <span class="italic text-gold">Before You Decide</span>
                    </h1>
                    <p class="page-hero__subtitle page-hero__subtitle--muted">
                        A visual tour of Buddy Location: reception, cabins, meeting rooms, lounges, and every corner
                        designed for business.
                    </p>
                </div>
            </div>
        </section>


        <section class="gallery-image-section" aria-label="Gallery images">
            <div class="container-pw">


                <div class="gallery-filters fade-up" role="toolbar" aria-label="Filter by category">
                    <button class="filter-btn filter-btn--active" data-filter="all" aria-pressed="true">All</button>
                    <button class="filter-btn" data-filter="reception" aria-pressed="false">Reception</button>
                    <button class="filter-btn" data-filter="dedicated-desks" aria-pressed="false">Dedicated
                        Desks</button>
                    <button class="filter-btn" data-filter="conference-rooms" aria-pressed="false">Conference
                        Rooms</button>
                    <button class="filter-btn" data-filter="team-area" aria-pressed="false">Team Area</button>
                    <button class="filter-btn" data-filter="meeting-rooms" aria-pressed="false">Meeting Rooms</button>
                    <button class="filter-btn" data-filter="cafeteria" aria-pressed="false">Cafeteria</button>
                    <button class="filter-btn" data-filter="building-exterior" aria-pressed="false">Building
                        Exterior</button>
                </div>


                <div class="gallery-page-grid" id="gallery-grid">

                    <div class="gallery-page-item fade-up" data-category="reception">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/reception/reception.png"
                                alt="Reception area with polished welcome desk and lounge seating"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Reception</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="dedicated-desks">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/dedicated desks/dedicated_01.png"
                                alt="Open workstation area with ergonomic chairs and desks"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Dedicated Desks</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="dedicated-desks">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/dedicated desks/dedicated_02.png"
                                alt="Dedicated desks with ergonomic setup" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Dedicated Desks</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="dedicated-desks">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/dedicated desks/dedicated_03.png"
                                alt="Dedicated desks with ergonomic setup" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Dedicated Desks</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="conference-rooms">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/conference area/Conference_01.png"
                                alt="Private cabin office with glass partition" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="conference-rooms">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/conference area/Conference_02.png"
                                alt="Executive cabin with client seating" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="conference-rooms">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/conference area/Conference_03.png"
                                alt="Executive cabin with client seating" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="team-area">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/team work area/team_02.png"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Team Area</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="team-area">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/team work area/team_01.png"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Team Area</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="meeting-rooms">
                        <div class="gallery-page-item__img-wrap">
                            <img src="/assets/images/meeting room/meeting_01.png"
                                alt="Meeting room with conference table and LED display" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Meeting Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="meeting-rooms">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/meeting room/meeting_02.png"
                                alt="Boardroom with large table and AV setup" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Meeting Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="cafeteria">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/cafeteria/cafe.png"
                                alt="Modern pantry with coffee and beverage station" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Cafeteria</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/building exterior/Anam-2_02.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/building exterior/Anam-2-04.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            {{-- <img src="/assets/images/building exterior/Anam-2-03.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400"> --}}
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div>

                </div>

                <p id="gallery-no-results" class="gallery-no-results" style="display:none;" aria-live="polite">
                    No images found for this category.
                </p>

            </div>
        </section>


        <section class="gallery-page-cta" aria-labelledby="gallery-cta-title">
            <div class="container-pw">
                <div class="fade-up gallery-cta__inner">
                    <span class="section-label section-label--center">Ready to See It in Person?</span>
                    <h2 class="section-title text-navy mt-8" id="gallery-cta-title">
                        Schedule a <span class="italic text-gold">Physical Tour</span>
                    </h2>
                    <p class="section-subtitle mb-32">
                        Photos show you what it looks like. A tour shows you how it feels to work here. Visit us with no
                        commitment required.
                    </p>
                    <div class="gallery-page-cta__btns">
                        <a href="#" data-modal-open class="btn btn--primary btn--lg">Book a Tour</a>
                        <a href="https://wa.me/919106752838" class="btn btn--whatsapp btn--lg" target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>


    <footer class="site-footer" role="contentinfo">
        <div class="container-pw footer__main">
            <div>
                <a href="/" class="header__logo" class="text-white"><img src="/assets/images/logo/Footer_logo.svg"
                        alt="logo-light" class="w-100" /></a>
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
                        <span>Mon - Sat, 9:00 AM - 7:00 PM</span>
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

    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer">
        <button class="lightbox__close" id="lightbox-close" aria-label="Close image viewer">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
        <button class="lightbox__prev" id="lightbox-prev" aria-label="Previous image">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <img class="lightbox__img" id="lightbox-img" src="" alt="">
        <button class="lightbox__next" id="lightbox-next" aria-label="Next image">
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>
        <div class="lightbox__counter" id="lightbox-counter" aria-live="polite"></div>
    </div>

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
    <script>
        /* --- Gallery filter --- */
        (function () {
            var filters = document.querySelectorAll('.filter-btn');
            var items = document.querySelectorAll('.gallery-page-item');
            var noRes = document.getElementById('gallery-no-results');

            filters.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var cat = this.getAttribute('data-filter');

                    filters.forEach(function (b) {
                        b.classList.remove('filter-btn--active');
                        b.setAttribute('aria-pressed', 'false');
                    });
                    this.classList.add('filter-btn--active');
                    this.setAttribute('aria-pressed', 'true');

                    var visible = 0;
                    items.forEach(function (item) {
                        if (cat === 'all' || item.getAttribute('data-category') === cat) {
                            item.style.display = '';
                            visible++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    noRes.style.display = visible === 0 ? 'block' : 'none';
                });
            });
        }());

        /* --- Lightbox --- */
        (function () {
            var allItems = Array.from(document.querySelectorAll('.gallery-page-item'));
            var lightbox = document.getElementById('lightbox');
            var lbImg = document.getElementById('lightbox-img');
            var lbClose = document.getElementById('lightbox-close');
            var lbPrev = document.getElementById('lightbox-prev');
            var lbNext = document.getElementById('lightbox-next');
            var lbCounter = document.getElementById('lightbox-counter');
            var current = 0;
            var visible = [];

            if (!lightbox) return;

            function getVisible() {
                return allItems.filter(function (item) {
                    return item.style.display !== 'none';
                });
            }

            function show(idx) {
                var img = visible[idx].querySelector('img');
                lbImg.src = img.src;
                lbImg.alt = img.alt;
                lbCounter.textContent = (idx + 1) + ' / ' + visible.length;
                current = idx;
            }

            function open(idx) {
                visible = getVisible();
                show(idx);
                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
                lbClose.focus();
            }

            function close() {
                lightbox.classList.remove('open');
                document.body.style.overflow = '';
            }

            function prev() { show((current - 1 + visible.length) % visible.length); }
            function next() { show((current + 1) % visible.length); }

            allItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    visible = getVisible();
                    var idx = visible.indexOf(item);
                    if (idx !== -1) open(idx);
                });
            });

            lbClose.addEventListener('click', close);
            lbPrev.addEventListener('click', prev);
            lbNext.addEventListener('click', next);

            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) close();
            });

            document.addEventListener('keydown', function (e) {
                if (!lightbox.classList.contains('open')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') prev();
                if (e.key === 'ArrowRight') next();
            });
        }());
    </script>

</body>

</html>
