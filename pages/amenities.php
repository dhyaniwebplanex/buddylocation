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
    <title>Coworking Space Amenities in Ahmedabad | Buddy Location</title>
    <meta name="description"
        content="Buddy Location offers coworking space in Ahmedabad with high-speed Wi-Fi, power backup, AC, meeting rooms, reception support and pantry facilities.">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Coworking Space Amenities in Ahmedabad | Buddy Location">
    <meta property="og:description"
        content="Buddy Location offers coworking space in Ahmedabad with high-speed Wi-Fi, power backup, AC, meeting rooms, reception support and pantry facilities.">
        <meta property="og:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta property="og:url" content="https://buddylocation.com/amenities">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Coworking Space Amenities in Ahmedabad | Buddy Location">
    <meta name="twitter:description"
        content="Buddy Location offers coworking space in Ahmedabad with high-speed Wi-Fi, power backup, AC, meeting rooms, reception support and pantry facilities.">
        <meta name="twitter:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta name="google-site-verification" content="Csea15DZ1qVkOX2OEl9kTGmkJfY2i28IWuuWRlOQrOw" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W7NHMH4H"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date()); </script>
    <?php
 include __DIR__ . '/../include/google.php';
 include __DIR__ . '/../include/schema-amenities.php';
?>
   <link rel="canonical" href="https://buddylocation.com/amenities">

   <link rel="shortcut icon" href="<?= $base ?>/assets/images/logo/logos.svg" type="image/x-icon">
   <link rel="stylesheet" href="<?= $base ?>/assets/libraries/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/fontawesome/css/all.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= $base ?>/css/style.css?v=9">
<link rel="stylesheet" href="<?= $base ?>/css/responsive.css?v=9">

</head>

<body>

<?php
$current = 'amenities';
include __DIR__ . '/../include/header-menu.php';
?>


    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="mobile-menu__header">
            <a href="<?= $base ?>/" class="header__logo">
            <img src="<?= $base ?>/assets/images/logo/budy_location.svg" alt="logo-dark" class="w-100" /></a>
            <button class="mobile-menu__close" data-mobile-close aria-label="Close menu">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="mobile-menu__nav" aria-label="Mobile navigation">
            <a href="<?= $base ?>/">Home</a>
            <a href="<?= $base ?>/amenities">Amenities</a>
            <a href="<?= $base ?>/gallery">Gallery</a>
            <a href="<?= $base ?>/contact">Contact</a>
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


        <section class="page-hero--navy-img" aria-label="Amenities hero">
            <div class="page-hero__bg-wrap" aria-hidden="true">
            <img src="<?= $base ?>/assets/images/dedicated-desks/dedicated_03.webp"
    alt="" class="page-hero__bg-img"
    width="1600" height="900" fetchpriority="high">
                <div class="page-hero__bg-overlay"></div>
            </div>

            <div class="container-pw">
                <div class="page-hero__inner">
                    <span class="section-label">Amenities</span>
                    <h1 class="page-hero__title page-hero__title--white page-hero__title--sm">
                        Essential Office Facilities for 
 <span class="italic text-gold">Your Daily Business Needs</span>
                    </h1>
                    <p class="page-hero__subtitle page-hero__subtitle--white">
                        Buddy Location offers basic amenities. The facilities accommodate daily work, team needs, and client meetings. Take pleasure in a cosy working environment that provides the services your business needs.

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
                    <h2 class="amenity-group__title">Essential Infrastructure for Your Business
                    </h2>
                    <p class="amenity-group__subtitle">Buddy Location provides essential facilities for daily business operations. These amenities help professionals work comfortably and efficiently. 
                    </p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-wifi"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">High-Speed Internet</h3>
                            <p class="amenity-row__desc">
                                The facility offers a 100 Mbps enterprise fiber internet connection. The backup facilities also ensure that your internet connection is maintained even when there is a problem in the network. Separate networks are provided for performing business tasks and normal internet activities.

                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Complimentary Tea & Coffee Twice a Day
                            </h3>
                            <p class="amenity-row__desc">
                                You get complimentary tea and coffee twice each working day. It is one of the facilities that are available in your membership package. Members can enjoy some break times without having to step out of their office.

                            </p>
                        </div>
                    </div>

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Secure Access Control
                            </h3>
                            <p class="amenity-row__desc">
                                In order to manage access, biometric fingerprint and smart card capabilities are utilized. These facilities restrict access to only those individuals who have been authorized to do so. The reception staff keep a record of visitors and monitor their behaviour. By doing so, a secure environment in the office may be maintained.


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
                                You get assistance from an office boy for performing various tasks in the office. This includes courier services, printing facilities, and other office requirements.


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
                                Lunch and snacks can be enjoyed in a separate space made available by Buddy Location. It is possible for members to eat their meals away from their desks. All of this contributes to the upkeep of a tidy and well-organized working environment.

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
                    <h2 class="amenity-group__title">Meeting and Productivity Spaces
                    </h2>
                    <p class="amenity-group__subtitle">Tools and spaces that enable professional output and client
                        engagement.</p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-people-group"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Meeting Rooms / Hour</h3>
                            <p class="amenity-row__desc">
                                Book professional business conference rooms. Different seating arrangements are offered for small and large parties. To book meeting rooms, hourly fees apply.

                            </p>
                        </div>
                    </div>

                   

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                            <i class="fa-solid fa-display"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Conference Room / Hour</h3>
                            <p class="amenity-row__desc">
                                When conducting important business meetings, make use of the conference room. In addition to a presentation display, it is equipped with video conferencing capabilities. More than twelve individuals can be accommodated in the room. Hourly reservations are available for members, and reservations must be made in advance.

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
                    <h2 class="amenity-group__title">Comfort and Convenience
                    </h2>
                    <p class="amenity-group__subtitle">A professional environment that supports wellbeing without
                        sacrificing business focus.</p>
                </div>

                <div class="amenity-group__list stagger">

                    <div class="amenity-row fade-up">
                        <span class="amenity-row__icon" aria-hidden="true">
                        <i class="fa-solid fa-print"></i>
                        </span>
                        <div>
                            <h3 class="amenity-row__title">Printing & Scanning Facilities</h3>
                            <p class="amenity-row__desc">
                            Enjoy convenient printing and scanning services to manage your important documents with ease. Get quick, reliable assistance for all your document printing and scanning needs.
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
                                At Buddy Location, every room is equipped with air conditioning, which helps to keep the temperature at a pleasant level. Work in a comfortable and cool working environment throughout the year.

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
                        A Workspace That Meets Your <span class="italic"> Business Requirements</span>
                    </h2>
                    <p class="amenities-bottom-cta__subtitle">
                        Buddy Location offers facilities that are necessary for a productive and trouble-free workday. From high-speed internet to comfortable office spaces, every facility supports your daily operations.
                        Select a workspace that meets your business needs. Book an appointment with us today.


                    </p>
                    <div class="amenities-bottom-cta__btn">
                        <a href="#" data-modal-open class="btn btn--gold btn--lg">Get a Workspace Consultation</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php include __DIR__ . '/../include/footer-menu.php'; ?>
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
</body>

</html>
