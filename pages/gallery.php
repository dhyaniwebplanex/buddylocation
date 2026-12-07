<?php
// Folder the site lives in, worked out automatically:
//   ''         on website.test and on the live site
//   '/website' on localhost/website/
if (!isset($base)) {
    $docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $project = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $base    = ($docRoot !== '' && strpos($project, $docRoot) === 0)
        ? rtrim(substr($project, strlen($docRoot)), '/')
        : '';
}?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="<?= $base ?>/js/config.js"></script>
    <title>Coworking Space Photos in Ahmedabad | Buddy Location Gallery</title>
    <meta name="description"
        content="View photos of Buddy Location coworking space in Ahmedabad, including dedicated desks, team offices, meeting rooms, conference rooms and reception. Book a tour.">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Coworking Space Photos in Ahmedabad | Buddy Location Gallery">
    <meta property="og:description"
        content="View photos of Buddy Location coworking space in Ahmedabad, including dedicated desks, team offices, meeting rooms, conference rooms and reception. Book a tour.">
        <meta property="og:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta property="og:url" content="https://buddylocation.com/gallery">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Coworking Space Photos in Ahmedabad | Buddy Location Gallery">
    <meta name="twitter:description"
        content="View photos of Buddy Location coworking space in Ahmedabad, including dedicated desks, team offices, meeting rooms, conference rooms and reception. Book a tour.">
        <meta name="twitter:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta name="google-site-verification" content="Csea15DZ1qVkOX2OEl9kTGmkJfY2i28IWuuWRlOQrOw" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W7NHMH4H"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date()); </script>
    <?php
include __DIR__ . '/../include/google.php';

 include __DIR__ . '/../include/schema-gallery.php';


?>
   <link rel="canonical" href="https://buddylocation.com/gallery">
   <link rel="shortcut icon" href="<?= $base ?>/assets/images/logo/logos.svg" type="image/x-icon">
   <link rel="stylesheet" href="<?= $base ?>/assets/libraries/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/fontawesome/css/all.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= $base ?>/css/style.css?v=9">
<link rel="stylesheet" href="<?= $base ?>/css/responsive.css?v=9">

   
</head>

<body>
<?php $current = 'gallery'; include __DIR__ . '/../include/header-menu.php' ?>


    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="mobile-menu__header">
        <a href="/" class="header__logo">
    <img src="<?= $base ?>/assets/images/logo/budy_location.svg" alt="logo-dark" class="w-100" />
</a>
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
            <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline btn--md w-full">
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
                        A visual tour of Buddy Location: reception, cafeteria, meeting rooms, team area, and every corner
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/reception2.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/desk2.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/desk3.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/desk4.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/conference1.webp"
                                alt="Private cabin office with glass partition" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="conference-rooms">
                        <div class="gallery-page-item__img-wrap">
                            <img 	src="<?= $base ?>/assets/images/buddylocation/conference2.webp"
                                alt="Executive cabin with client seating" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="conference-rooms">
                        <div class="gallery-page-item__img-wrap">
                            <img 	src="<?= $base ?>/assets/images/buddylocation/conference3.webp"
                                alt="Executive cabin with client seating" class="gallery-page-item__img" loading="lazy"
                                width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Conference Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="team-area">
                        <div class="gallery-page-item__img-wrap">
                            <img 	src="<?= $base ?>/assets/images/buddylocation/team.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/team1.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/meeting1.webp"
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
                            <img 	src="<?= $base ?>/assets/images/buddylocation/meeting2.webp"
                                alt="Boardroom with large table and AV setup" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Meeting Rooms</span>
                            </div>
                        </div>
                    </div>

                    <div class="gallery-page-item fade-up" data-category="cafeteria">
                        <div class="gallery-page-item__img-wrap">
                            <img 	src="<?= $base ?>/assets/images/buddylocation/pantry1.webp"
                                alt="Modern pantry with coffee and beverage station" class="gallery-page-item__img"
                                loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Cafeteria</span>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            <img src="../assets/images/buddylocation/building1.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div> -->

                    <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            <img 	src="<?= $base ?>/assets/images/buddylocation/building2.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="gallery-page-item fade-up" data-category="building-exterior">
                        <div class="gallery-page-item__img-wrap">
                            <img src="../assets/images/building exterior/Anam-2-03.webp"
                                alt="Buddy Location building exterior with professional business address"
                                class="gallery-page-item__img" loading="lazy" width="600" height="400">
                            <div class="gallery-page-item__overlay" aria-hidden="true">
                                <span class="gallery-page-item__plus"><i class="fa-solid fa-plus"></i></span>
                                <span class="gallery-page-item__label">Building Exterior</span>
                            </div>
                        </div>
                    </div> -->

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
<?php include __DIR__ . '/../include/footer-menu.php';?>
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
            <form class="contact-enquiry__form modal-form" name="modal-contact-form" action="https://admin.delightcowork.com/api/v1/contact"
    method="POST" novalidate>
    <div class="form-grid-2col">
        <div class="form-field">
            <label class="form-label" for="m-full-name">Full Name <span class="required">*</span></label>
            <input class="form-input" type="text" id="m-full-name" name="full_name"
                placeholder="e.g. Rajesh Kumar" required autocomplete="name">
            <span class="form-field__error" id="m-name-error"></span>
        </div>
        <div class="form-field">
            <label class="form-label" for="m-email">Email Address <span class="required">*</span></label>
            <input class="form-input" type="email" id="m-email" name="email"
                placeholder="you@company.com" required autocomplete="email">
            <span class="form-field__error" id="m-email-error"></span>
        </div>
        <div class="form-field">
            <label class="form-label" for="m-phone">Phone Number <span class="required">*</span></label>
            <input class="form-input" type="tel" id="m-phone" name="phone"
                placeholder="+91 12345 67890" required autocomplete="tel">
            <span class="form-field__error" id="m-phone-error"></span>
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
            <span class="form-field__error" id="m-team-error"></span>
        </div>
        <div class="form-field">
            <label class="form-label" for="m-industry">Industry You Work In <span class="required">*</span></label>
            <input class="form-input" type="text" id="m-industry" name="industry"
                placeholder="e.g. Information Technology" required>
            <span class="form-field__error" id="m-industry-error"></span>
        </div>
        <div class="form-field">
            <label class="form-label" for="m-source">How Did You Hear About Us? <span class="required">*</span></label>
            <select class="form-input" id="m-source" name="source" required>
                <option value="" disabled selected>Select…</option>
                <option value="google">Google Search</option>
                <option value="social-media">Social Media</option>
                <option value="referral">Referral</option>
                <option value="signage">Signage</option>
                <option value="other">Other</option>
            </select>
            <span class="form-field__error" id="m-source-error"></span>
        </div>
        <div class="form-field form-field--full" style="grid-column:1 / -1;">
            <label class="form-label" for="m-message">Anything We Should Know? <span class="required">*</span></label>
            <textarea class="form-textarea" id="m-message" name="description" rows="3"
                placeholder="Preferred move-in date, number of desks or cabins, parking needed…" required></textarea>
            <span class="form-field__error" id="m-message-error"></span>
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

    <script src="<?= $base ?>/assets/libraries/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/libraries/swiper/swiper-bundle.min.js"></script>
<script src="<?= $base ?>/js/config.js"></script>
<script src="<?= $base ?>/js/recaptcha.js"></script>
<script src="<?= $base ?>/js/main.js"></script>
<script src="<?= $base ?>/js/swiper-init.js"></script>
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
