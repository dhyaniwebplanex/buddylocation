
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
<?php
// ======================================================================
// Testimonials: loaded from the admin API
// ======================================================================

/**
 * Fetch all active testimonials from the admin API.
 * Cache testimonials for 5 minutes.
 * Return an empty array on failure if no cache is available.
 */
function tmGetTestimonials(): array
{
    $url = 'https://buddylocation.com/admin/api/v1/testimonials';
    $cache = sys_get_temp_dir() . '/buddy_testimonials.json';
    $ttl = 300;

    // Use fresh cache if available.
    if (is_readable($cache) && (time() - filemtime($cache)) < $ttl) {
        $rows = json_decode((string) file_get_contents($cache), true);

        if (is_array($rows)) {
            return $rows;
        }
    }

    try {
        $ch = curl_init($url);

        if ($ch === false) {
            throw new RuntimeException('Unable to initialize cURL.');
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 4,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);

        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        unset($ch);

        if ($body === false || $code !== 200) {
            throw new RuntimeException(
                'Testimonials API returned HTTP ' . $code . ' ' . $error
            );
        }

        $json = json_decode($body, true);

        // Accept {"data": [...]} or a plain list.
        $list = $json['data'] ?? $json;

        if (!is_array($list)) {
            throw new RuntimeException('Unexpected testimonials response.');
        }

        $rows = [];

        foreach ($list as $item) {

            if (!is_array($item)) {
                continue;
            }

            // Skip inactive and deleted testimonials.
            if (
                !filter_var(
                    $item['is_active'] ?? true,
                    FILTER_VALIDATE_BOOLEAN
                ) ||
                !empty($item['deleted_at'])
            ) {
                continue;
            }

            $name = trim((string) ($item['name'] ?? ''));

            $message = trim(
                (string) ($item['text'] ?? $item['message'] ?? '')
            );

            if ($name !== '' && $message !== '') {
                $rows[] = [
                    'name'    => $name,
                    'message' => $message,
                ];
            }
        }

        // Save testimonials to cache.
        @file_put_contents(
            $cache,
            json_encode($rows),
            LOCK_EX
        );

        return $rows;

    } catch (Throwable $e) {

        error_log(
            'Testimonials could not be loaded: ' . $e->getMessage()
        );

        // Fall back to old cache if the API fails.
        if (is_readable($cache)) {
            $rows = json_decode(
                (string) file_get_contents($cache),
                true
            );

            if (is_array($rows)) {
                return $rows;
            }
        }

        return [];
    }
}

/**
 * Safe HTML output.
 */
function tmEsc(?string $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * First letter of a name for the round avatar.
 */
function tmInitial(string $name): string
{
    $name = trim($name);

    return $name === ''
        ? '?'
        : mb_strtoupper(
            mb_substr($name, 0, 1, 'UTF-8'),
            'UTF-8'
        );
}

// Fetch all available testimonials.
$testimonials = tmGetTestimonials();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://buddylocation.com/js/config.js"></script>
    <title>Coworking Space in Ahmedabad | Buddy Location, Bodakdev</title>
    <meta name="description"
        content="Find coworking space in Ahmedabad at Buddy Location on SG Highway, Bodakdev. dedicated desks, team offices, meeting rooms and conference rooms. Book a tour">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Coworking Space in Ahmedabad | Buddy Location, Bodakdev">
    <meta property="og:description"
        content="Find coworking space in Ahmedabad at Buddy Location on SG Highway, Bodakdev. dedicated desks, team offices, meeting rooms and conference rooms. Book a tour">
        <meta property="og:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta property="og:url" content="https://buddylocation.com/"> 
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Coworking Space in Ahmedabad | Buddy Location, Bodakdev">
    <meta name="twitter:description"
        content="Find coworking space in Ahmedabad at Buddy Location on SG Highway, Bodakdev. dedicated desks, team offices, meeting rooms and conference rooms. Book a tour">
        <meta name="twitter:image" content="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <meta name="google-site-verification" content="Csea15DZ1qVkOX2OEl9kTGmkJfY2i28IWuuWRlOQrOw" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W7NHMH4H"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date()); </script>
    <?php
 include __DIR__ . '/include/google.php';
 include __DIR__ . '/include/schema-home.php';


?>
<link rel="canonical" href="https://buddylocation.com/">

    <link rel="shortcut icon" href="assets/images/logo/logos.svg" type="image/x-icon">


    <link rel="preload" as="image" href="https://buddylocation.com/assets/images/buddylocation/desk3.webp">
    <link rel="preload" as="font" type="font/woff2" href="assets/fonts/Inter-Regular.woff2" crossorigin>

    <link rel="stylesheet" href="assets/libraries/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/libraries/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/libraries/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>
<?php
$current = 'home';
include __DIR__ . '/include/header-menu.php';
?>


    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="mobile-menu__header">
            <a href="/" class="header__logo" aria-label="Buddy Location Home">
                <img src="assets/images/logo/budy_location.svg" alt="logo-dark" class="w-100" />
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


    <div class="header-spacer" aria-hidden="true"></div>


    <main id="main-content">


        <section class="hero" aria-label="Hero">
            <img src="assets/images/buddylocation/desk3.webp" alt="Premium office interior with natural light"
                class="hero__bg" width="2000" height="1333" fetchpriority="high">
            <!-- <video src="assets/images/delightcowork_banner.mp4" class="hero__bg" autoplay loop muted playsinline></video> -->
            <div class="hero__overlay" aria-hidden="true"></div>

            <div class="container-pw">
                <div class="hero__content">
                    <span class="hero__overline fade-up">Buddy Location</span>

                    <h1 class="hero__title fade-up">
                        Coworking Workspaces for 
                        <span class="italic">Ambitious</span> Teams & Professionals
                    </h1>

                    <p class="hero__subtitle fade-up">
                        Flexible coworking solutions for freelancers, consultants, startups, and growing businesses. Find a professional workspace that supports your daily business needs. Book your visit today.


                    </p>

                    <ul class="hero__features fade-up" aria-label="Key features">
                        <li>
                            <i class="fa-solid fa-building" aria-hidden="true"></i>
                            <span>20+ Premium Seats</span>
                        </li>
                        <li>
                            <span class="dot" aria-hidden="true"></span>
                        </li>
                        <li>
                            <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                            <span>Professional Office Infrastructure
                            </span>
                        </li>
                        <li>
                            <span class="dot" aria-hidden="true"></span>
                        </li>
                        <li>
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span>Prime SG Highway Location</span>
                        </li>
                       
                       
                    </ul>

                    <div class="hero__cta fade-up">
                        <a href="#" data-modal-open class="btn btn--gold btn--lg">
                            Book a Private Tour
                        </a>
                        <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline-white btn--lg">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            Speak to Our Team
                        </a>
                        <a href="https://wa.me/919106752838" class="btn btn--outline-white btn--lg btn--whatsapp-mobile"
                            target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Us">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <section class="solutions section-pad" aria-labelledby="solutions-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Office & Workspace Options</span>
                    <h2 class="section-title" id="solutions-title">
                        Office & Workspace <span class="italic">Solutions</span>
                    </h2>
                    <p class="section-subtitle">
                        Adaptable setups built to match every phase of your company's journey. Choose a space below to learn more.

                    </p>
                </div>

                <div class="solutions__grid stagger" role="list">

                    <a href="#" data-modal-open class="solution-card fade-up" role="listitem">
                        <div class="solution-card__img-wrap">
                            <img src="assets/images/buddylocation/desk4.webp" alt="Dedicated Desks"
                                class="solution-card__img" width="800" height="500" loading="lazy">
                        </div>
                        <div class="solution-card__body">
                            <h3 class="solution-card__title">Dedicated Desks</h3>
                            <p class="solution-card__desc">
                                Buddy Location offers you a dedicated desk in a professional workspace, with access to key office utilities.
                            </p>
                            <span class="solution-card__link">
                                Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </span>
                        </div>
                    </a>

                    <a href="#" data-modal-open class="solution-card fade-up" role="listitem">
                        <div class="solution-card__img-wrap">
                            <img src="assets/images/buddylocation/team.webp" alt="Team Offices"
                                class="solution-card__img" width="800" height="500" loading="lazy">
                        </div>
                        <div class="solution-card__body">
                            <h3 class="solution-card__title">Team Offices</h3>
                            <p class="solution-card__desc">
                                Enclosed private suites tailored for groups of 4 to 20, offering configurable floor plans that expand as you hire.
                            </p>
                            <span class="solution-card__link">
                                Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </span>
                        </div>
                    </a>

                    <a href="#" data-modal-open class="solution-card fade-up" role="listitem">
                        <div class="solution-card__img-wrap">
                            <img src="assets/images/buddylocation/meeting1.webp" alt="Meeting Rooms"
                                class="solution-card__img" width="800" height="500" loading="lazy">
                        </div>
                        <div class="solution-card__body">
                            <h3 class="solution-card__title">Meeting Rooms / Hour</h3>
                            <p class="solution-card__desc">
                                Modern, client-ready environments perfect for pitches, candidate interviews, and collaborative team gatherings.

                            </p>
                            <span class="solution-card__link">
                                Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </span>
                        </div>
                    </a> 

                    <a href="#" data-modal-open class="solution-card fade-up" role="listitem">
                        <div class="solution-card__img-wrap">
                            <img src="assets/images/buddylocation/conference1.webp" alt="Managed Offices"
                                class="solution-card__img" width="800" height="500" loading="lazy">
                        </div>
                        <div class="solution-card__body">
                            <h3 class="solution-card__title">Conference room / Hour</h3>
                            <p class="solution-card__desc">
                                Use a conference room for important business meetings. It provides a suitable setting for presentations and group discussions.

                            </p>
                            <span class="solution-card__link">
                                Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </span>
                        </div>
                    </a>

                </div>

                <div class="solutions__cta fade-up">
                    <p>Not sure what you need?</p>
                    <a href="#" data-modal-open class="btn btn--outline btn--md">
                        Talk to Our Workspace Consultant
                    </a>
                </div>

            </div>
        </section>


        <section class="why-us section-pad" aria-labelledby="why-us-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Why Choose Us</span>
                    <h2 class="section-title" id="why-us-title">
                        More Than a Desk. A 
                        <span class="italic">Complete Work Environment.</span>
                    </h2>
                    <p class="section-subtitle">
                        Our facilities and services help you manage your business-related needs.
                    </p>
                </div>

                <div class="why-us__grid stagger">

                    <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h3 class="why-card__title">  Professional Work Environment</h3>
                        <p class="why-card__desc">
                            Work with freelancers, consultants, entrepreneurs and emerging enterprises in a well-maintained workplace. Engage with professionals in a collaborative work setting.
                            
                        </p>
                    </div>

                    <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h3 class="why-card__title">Modern Office Infrastructure</h3>
                        <p class="why-card__desc">
                            Get access to all the modern office infrastructure required for hassle-free operations. High-speed internet, power backup and security assistance are available.  
                        </p>
                    </div>

                    <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h3 class="why-card__title">Convenient Business Location</h3>
                        <p class="why-card__desc">
                            We are located on the Sarkhej-Gandhinagar Highway and are easily reachable from all important parts of Ahmedabad. The location is convenient for employees, clients and business visitors.  
                        </p>
                    </div>

                    <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-concierge-bell"></i>
                        </div>
                        <h3 class="why-card__title">Managed Office Support</h3>
                        <p class="why-card__desc">
                            Leave everything to us and focus on your work while we handle the routine office requirements.
                        </p>
                    </div>

                    <!-- <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-square-parking"></i>
                        </div>
                        <h3 class="why-card__title">Parking facilities</h3>
                        <p class="why-card__desc">
                            Free two-wheeler parking on-site. Four-wheeler parking available at nominal charges.
                        </p>
                    </div> -->

                    <div class="why-card fade-up">
                        <div class="why-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <h3 class="why-card__title">Meeting Rooms and Conference Facilities</h3>
                        <p class="why-card__desc">              
Meet with clients, hold team talks and deliver company presentations in professional settings. Meeting rooms as well as conference facilities can be booked by the hour.

                        </p>
                    </div>

                </div>

                <div class="why-us__cta fade-up">
                    <a href="#" data-modal-open class="btn btn--primary btn--md">
                        Schedule a Visit to Experience the Difference
                    </a>
                </div>

            </div>
        </section>


        <section class="benefits section-pad" aria-labelledby="benefits-title">
            <div class="container-pw">
                <div class="benefits__grid">

                    <div class="benefits__image-wrap fade-up">
                        <img src="assets/images/buddylocation/team1.webp"
                            alt="Professional team meeting in a premium office" class="benefits__img" width="800"
                            height="560" loading="lazy">
                        <div class="benefits__img-border" aria-hidden="true"></div>
                    </div>

                    <div class="benefits__content fade-up">
                        <div class="section-header">
                            <span class="section-label">Business Benefits</span>
                            <h3 class="section-title" id="benefits-title">
                                Workspace That  <span class="italic"> Supports </span> Your Business Growth
                            </h3>
                        </div>

                        <ul class="benefits__list" aria-label="Business benefits">

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Professional Business Address</h4>
                                    <p class="benefit-item__desc">
                                       
Having a professional company location in Ahmedabad might help you build the confidence of your customers.

                                    </p>
                                </div>
                            </li>

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Cost Efficiency</h4>
                                    <p class="benefit-item__desc">
                                        Get ready-to-use workspace facilities to cut down on the costs of setting up your office.

                                    </p>
                                </div>
                            </li>

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Operational Support</h4>
                                    <p class="benefit-item__desc">
                                        Get reception and facility assistance for everyday office needs.

                                    </p>
                                </div>
                            </li>

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Client-Ready Environment</h4>
                                    <p class="benefit-item__desc">
                                        Welcome clients in professional meeting and conference rooms.

                                    </p>
                                </div>
                            </li>

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Focus &amp; Productivity</h4>
                                    <p class="benefit-item__desc">
                                        An atmosphere free of distractions that is intended for concentrated work and professional productivity.

                                    </p>
                                </div>
                            </li>

                            <li class="benefit-item">
                                <span class="benefit-item__check" aria-hidden="true">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="benefit-item__title">Business Flexibility</h4>
                                    <p class="benefit-item__desc">
                                        Choose workspace options that match your team's changing requirements.

                                    </p>
                                </div>
                            </li>

                        </ul>

                        <div class="benefits__cta">
                            <a href="#" data-modal-open class="btn btn--primary btn--md">
                                Get a Custom Workspace Consultation
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <section class="amenities section-pad" aria-labelledby="amenities-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Amenities at Buddy Location
                    </span>
                    <h2 class="section-title" id="amenities-title">
                        Everything Your Business Needs for 
 <span class="italic text-gold">Daily Operations</span>
                    </h2>
                    <p class="section-subtitle">
                      
Buddy Location provides all the necessary amenities of an office space along with professional support. This facility assists people in managing their day-to-day office work.


                    </p>
                </div>

                <div class="amenities__grid stagger">

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                        <h3 class="amenity-card__title">High-Speed Internet</h3>
                        <p class="amenity-card__desc">
                            Keep yourself connected through high-speed internet for your daily office tasks. Stay connected through this service for meetings, communication, and work.

                        </p>
                    </div>

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>
                        <h3 class="amenity-card__title">Complimentary Tea and Coffee Twice a Day
                        </h3>
                        <p class="amenity-card__desc">
                            Enjoy complimentary tea and coffee twice a day to refresh yourself at work.

                        </p>
                    </div>

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <h3 class="amenity-card__title">Meeting Rooms</h3>
                        <p class="amenity-card__desc">
                          
Make use of professional meeting rooms whenever necessary. This facilitates your meetings with clients, interviews, presentations, and discussions.

                        </p>
                    </div>

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-concierge-bell"></i>
                        </div>
                        <h3 class="amenity-card__title">Reception Management</h3>
                        <p class="amenity-card__desc">
                            Provide a professional reception to your clients and visitors. Professional reception support will take care of your visitors.

                        </p>
                    </div>

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>
                        <h3 class="amenity-card__title">Fully Equipped Pantry</h3>
                        <p class="amenity-card__desc">
                          
Utilize the pantry facilities during your working time. The pantry provides a convenient space for refreshments and daily needs.

                        </p>
                    </div>

                    <div class="amenity-card fade-up">
                        <div class="amenity-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h3 class="amenity-card__title">Office Boy Assistance</h3>
                        <p class="amenity-card__desc">
                            Obtain assistance with the demands of ordinary office operations. The management of day-to-day workspace requirements is made easier with the assistance of on-site support.

                        </p>
                    </div>

                </div>

                <div class="amenities__cta fade-up">
                <a href="/amenities" class="btn btn--outline-white btn--md">
                        View All Amenities
                    </a>
                    <a href="#" data-modal-open class="btn btn--gold btn--md">
                        Book a Tour to See Facilities
                    </a>
                </div>

            </div>
        </section>


        <section class="gallery section-pad" aria-labelledby="gallery-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Gallery</span>
                    <h2 class="section-title" id="gallery-title">
                        Explore the Buddy Location <span class="italic">Workspace</span>
                    </h2>
                    <p class="section-subtitle">
                        Professionally designed interiors that reflect your business standards.
                    </p>
                </div>

                <div class="gallery__grid" role="list">

                    <a href="/gallery" class="gallery-item fade-up" role="listitem"
                        aria-label="Reception area">
                        <img src="assets/images/buddylocation/team.webp" alt="Reception" class="gallery-item__img"
                            width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                    <a href="/gallery" class="gallery-item fade-up" role="listitem"
                        aria-label="Workstations area">
                        <img src="assets/images/buddylocation/conference1.webp" alt="Workstations"
                            class="gallery-item__img" width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                    <a href="/gallery" class="gallery-item fade-up" role="listitem"
                        aria-label="Private cabin">
                        <img src="assets/images/buddylocation/meeting1.webp" alt="Private Cabin"
                            class="gallery-item__img" width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                    <a href="/gallery" class="gallery-item fade-up" role="listitem" aria-label="Meeting room">
                        <img src="assets/images/buddylocation/pantry1.webp" alt="Meeting Room" class="gallery-item__img"
                            width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                    <a href="/gallery" class="gallery-item fade-up" role="listitem" aria-label="Team office">
                        <img src="assets/images/buddylocation/desk2.webp" alt="Team Office"
                            class="gallery-item__img" width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                    <a href="/gallery" class="gallery-item fade-up" role="listitem" aria-label="Lounge area">
                        <img src="assets/images/buddylocation/reception2.webp" alt="Lounge" class="gallery-item__img"
                            width="800" height="600" loading="lazy">
                        <div class="gallery-item__overlay" aria-hidden="true">
                            <span class="gallery-item__plus">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </a>

                </div>

                <div class="gallery__cta fade-up">
                    <a href="/gallery" class="btn btn--outline btn--md">
                        View Full Gallery
                    </a>
                    <a href="#" data-modal-open class="btn btn--primary btn--md">
                        Schedule a Private Tour
                    </a>
                </div>

            </div>
        </section>

        <section class="vs section-pad" aria-labelledby="vs-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Compare</span>
                    <h2 class="section-title" id="vs-title">
                        Why Choose Buddy Location <span class="italic">Over a Traditional Office?</span>
                    </h2>
                    <h3 class="vs__subheading">A Better Way to Manage Your Workspace</h3>
                    <p class="section-subtitle">
                        Setting up a traditional office takes time and money. Buddy Location offers ready-to-use workspaces with essential facilities. Compare both options before making your decision.
                    </p>
                </div>

                <div class="vs__wrap fade-up">
                    <table class="vs__table">
                        <caption class="visually-hidden">Buddy Location compared with a traditional office</caption>
                        <thead>
                            <tr>
                                <th scope="col">Features</th>
                                <th scope="col" class="vs__brand">
                                    <span class="vs__badge">Best choice</span>
                                    Buddy Location
                                </th>
                                <th scope="col">Traditional Office</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-building" aria-hidden="true"></i>Office Setup</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Ready-to-use workspace</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Requires initial setup</span></td>
                            </tr>

                            <!-- <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-couch" aria-hidden="true"></i>Furniture</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Available</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Must be purchased</span></td>
                            </tr> -->

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-wifi" aria-hidden="true"></i>Internet</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>High-speed internet</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Separate arrangement</span></td>
                            </tr>

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-people-group" aria-hidden="true"></i>Meeting Rooms</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Hourly booking available</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Requires separate space</span></td>
                            </tr>

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i>Pantry Facilities</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Available</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Requires setup</span></td>
                            </tr>

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-concierge-bell" aria-hidden="true"></i>Reception Support</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Available</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Requires staff</span></td>
                            </tr>

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-user-tie" aria-hidden="true"></i>Office Assistance</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>On-site support</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Separate staff required</span></td>
                            </tr>

                            <!-- <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-square-parking" aria-hidden="true"></i>Parking</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Available for two-wheelers. Four-wheeler parking is available at applicable charges.</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Depends on lease</span></td>
                            </tr> -->

                            <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-sliders" aria-hidden="true"></i>Workspace Options</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Flexible choices</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Depends on lease</span></td>
                            </tr>

                            <!-- <tr>
                                <th scope="row" data-label="Features"><span class="vs__feat"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>Maintenance</span></th>
                                <td class="vs__brand" data-label="Buddy Location"><span class="vs__cell"><i class="fa-solid fa-check vs__yes" aria-hidden="true"></i>Managed workspace facilities</span></td>
                                <td data-label="Traditional Office"><span class="vs__cell"><i class="fa-solid fa-minus vs__no" aria-hidden="true"></i>Owner or tenant responsibility</span></td>
                            </tr> -->

                        </tbody>
                    </table>
                </div>

                <div class="vs__closing fade-up">
                    <h3 class="vs__closing-title">Choose a Workspace That Fits Your Business</h3>
                    <p class="vs__closing-text">
                        Spend less time managing office arrangements. Focus more on your work and business goals. Explore the workspace options available at Buddy Location.
                    </p>
                    <a href="#" data-modal-open class="btn btn--primary btn--md">
                        Contact Us Today to Find Your Ideal Workspace
                    </a>
                </div>

            </div>
        </section>
        
        <section class="location section-pad" aria-labelledby="location-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Location</span>
                    <h3 class="section-title" id="location-title">
                        Strategically Located on 
                        <span class="italic">SG Highway, Ahmedabad</span>
                    </h3>
                    <p class="section-subtitle">
                        Buddy Location offers a well connected address for businesses and professionals. Its convenient location makes commuting easier for employees as well as visiting clients.


                    </p>
                </div>

                <div class="location__grid">

                    <ul class="location__list" aria-label="Location benefits">

                        <li class="location-item fade-up">
                            <span class="location-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-building"></i>
                            </span>
                            <div>
                                <h4 class="location-item__title">Premium Business Address</h4>
                                <p class="location-item__desc">
                                    Buddy Location is conveniently located at Shapath-2, opposite Rajpath Club, near Gordhan Thal, Ahmedabad.

                                </p>
                            </div>
                        </li>

                        <li class="location-item fade-up">
                            <span class="location-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-train-subway"></i>
                            </span>
                            <div>
                                <h4 class="location-item__title">Excellent Connectivity</h4>
                                <p class="location-item__desc">
                                   
Situated on Sarkhej-Gandhinagar Highway, with easy access to major roads and business areas.

                                </p>
                            </div>
                        </li>

                        <li class="location-item fade-up">
                            <span class="location-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-utensils"></i>
                            </span>
                            <div>
                                <h4 class="location-item__title">Nearby Business Facilities</h4>
                                <p class="location-item__desc">
                                    Banks, hotels, restaurants, cafes and other essential services are available nearby.


                                </p>
                            </div>
                        </li>
<!-- 
                        <li class="location-item fade-up">
                            <span class="location-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-car"></i>
                            </span>
                            <div>
                                <h4 class="location-item__title">Ample Parking</h4>
                                <p class="location-item__desc">
                                    Dedicated parking for members and visitor parking managed by reception.
                                </p>
                            </div>
                        </li> -->

                        <li class="location__actions fade-up">
                            <a href="#" data-modal-open class="btn btn--primary btn--sm">
                                Explore Location Details
                            </a>
                            <a href="#" data-modal-open class="btn btn--outline btn--sm">
                                Book a Visit
                            </a>
                        </li>

                    </ul>

                    <div class="location__map fade-up">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3671.6612125933!2d72.5114336!3d23.0362083!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9b7fadee5e55%3A0x1333e74ecd483214!2sBuddy%20Location%20-%20Coworking!5e0!3m2!1sen!2sin!4v1795433156051!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>

                </div>
            </div>
        </section>


        <section class="stats" aria-label="Key statistics">
            <div class="container-pw">
                <div class="stats__grid" role="list">

                    <div class="stat-item fade-up" role="listitem">
                        <div class="stat-item__number" aria-label="100 plus">20+</div>
                        <div class="stat-item__label">Premium Seats</div>
                    </div>

                    <div class="stat-item fade-up" role="listitem">
                        <div class="stat-item__number" aria-label="30 plus">05+</div>
                        <div class="stat-item__label">Active Professionals</div>
                    </div>

                    <div class="stat-item fade-up" role="listitem">
                        <div class="stat-item__number">04</div>
                        <div class="stat-item__label">Workspace Categories</div>
                    </div>
<!-- 
                    <div class="stat-item fade-up" role="listitem">
                        <div class="stat-item__number">24/7</div>
                        <div class="stat-item__label">Infrastructure &amp; Security</div>
                    </div> -->

                    <div class="stat-item fade-up" role="listitem">
                        <div class="stat-item__number">100%</div>
                        <div class="stat-item__label">Power Backup</div>
                    </div>

                </div>
            </div>
        </section>


        <?php if ($testimonials): ?>
        <section class="testimonials section-pad" aria-labelledby="testimonials-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">Testimonials</span>
                    <h2 class="section-title" id="testimonials-title">
                        What <span class="italic">Professionals</span> Say
                    </h2>
                    <p class="section-subtitle">
                        Trusted by consultants, agencies, and professional firms.
                    </p>
                </div>

                <div class="swiper swiper-testimonials">
                    <div class="swiper-wrapper">

                        <?php foreach ($testimonials as $t): ?>
                        <div class="swiper-slide">
                            <article class="testimonial-card">
                                <div class="">
                                    <span class="testimonial-card__quote" aria-hidden="true">"</span>
                                    <p class="testimonial-card__text"><?= tmEsc($t['message']) ?></p>
                                </div>
                                <footer class="testimonial-card__footer">
                                    <div class="testimonial-card__avatar avatar-initial"><?= tmEsc(tmInitial($t['name'])) ?></div>
                                    <div>
                                        <div class="testimonial-card__name"><?= tmEsc($t['name']) ?></div>
                                    </div>
                                </footer>
                            </article>
                        </div>
                        <?php endforeach; ?>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <div class="testimonials__cta fade-up">
                    <a href="#" data-modal-open class="btn btn--primary btn--md">
                        Experience It Yourself | Book a Tour
                    </a>
                </div>

            </div>
        </section>
        <?php endif; ?>




        <section class="faq section-pad" aria-labelledby="faq-title">
            <div class="container-pw">

                <div class="section-header fade-up">
                    <span class="section-label">FAQ</span>
                    <h2 class="section-title" id="faq-title">
                        Common <span class="italic">Questions</span>
                    </h2>
                    <p class="section-subtitle">
                        Learn more about Buddy Location.
                    </p>
                </div>

                <div class="faq__list fade-up" role="list">

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="true" aria-controls="faq-1">
                            <span class="faq-item__question">What types of office spaces are available at Buddy Location?
                            </span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-1" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                    Buddy Location offers flexible workspace options, including dedicated desks, private team offices, meeting rooms and conference rooms. These are great solutions for individuals, small teams, and growing organizations.

                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-2">
                            <span class="faq-item__question">Where is Buddy Location located in Ahmedabad? </span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-2" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                  
Buddy Location is located at Shapath-2, 506, Sarkhej-Gandhinagar Highway, opposite Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat – 380015.


                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-3">
                            <span class="faq-item__question">What facilities are included in the coworking membership?</span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-3" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                   
Buddy Location provides basic office amenities. These include: high-speed internet, access to a pantry, complimentary tea and coffee twice a day, reception support, and office help. Please get in touch with our team for details of what is included in each membership.

                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-4">
                            <span class="faq-item__question">Is there a minimum rental period?</span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-4" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                   
Rental terms differ depending on the workspace option picked. Contact Buddy Location for information on various plans, rental periods and pricing.

                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-5">
                            <span class="faq-item__question">Is parking available at Buddy Location?</span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-5" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                    Yes, parking facilities are available for members and visitors, subject to
                                    availability.
                                </p>
                            </div>
                        </div>
                    </div> -->

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-6">
                            <span class="faq-item__question">Is Buddy Location suitable for startups and small businesses?
                            </span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-6" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                    Yes. Buddy Location offers workspace options for startups and small businesses. Professionals can access office facilities without managing an entire office independently.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-7">
                            <span class="faq-item__question">How can I schedule a visit or check workspace availability?
                            </span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-7" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                    You can reach out to the Buddy Location team to discuss your requirements. Book a tour to see the workplaces and facilities.

                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item" role="listitem">
                        <button class="faq-item__btn" aria-expanded="false" aria-controls="faq-8">
                            <span class="faq-item__question">Who can use the co-working spaces at Buddy Location?</span>
                            <span class="faq-item__icon" aria-hidden="true">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-item__body" id="faq-8" role="region">
                            <div class="faq-item__body-inner">
                                <p class="faq-item__answer">
                                    Buddy Location is ideal for freelancers, remote employees, consultants, entrepreneurs, startups and established organizations. 

                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="faq__footer fade-up">
                    <p>Still have questions?</p>
                    <div class="faq__footer-btns">
                        <a href="https://wa.me/919106752838" class="btn btn--outline btn--md" target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            WhatsApp Us
                        </a>
                        <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--primary btn--md">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            Call Our Team
                        </a>
                    </div>
                </div>

            </div>
        </section>


        <section class="cta-section" aria-labelledby="cta-title">
            <div class="container-pw">
                <div class="cta-section__inner fade-up">

                    <div class="cta-section__icon" aria-hidden="true">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <h2 class="cta-section__title" id="cta-title">
                        Ready to Elevate Your <span class="italic">Workspace?</span>
                    </h2>

                    <p class="cta-section__text">
                        Schedule a private tour and discover how our professional environment can support your
                        business growth. No obligation. Personalized consultation. Immediate availability check.
                    </p>

                    <div class="cta-section__buttons">
                        <a href="#" data-modal-open class="btn btn--gold btn--lg">
                            Book Your Private Tour
                        </a>
                        <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline-white btn--lg">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            Call Us Now
                        </a>
                    </div>

                    <p class="cta-section__note">
                        Response within 24 hours &middot; Professional consultation &middot; Custom workspace planning
                    </p>

                </div>
            </div>
        </section>

    </main>


    <?php include __DIR__ . '/include/footer-menu.php'; ?>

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

    <script src="assets/libraries/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="assets/libraries/swiper/swiper-bundle.min.js"></script>
    <script src="js/config.js"></script>
    <script src="js/recaptcha.js"></script>
    <script src="js/main.js"></script>
    <script src="js/swiper-init.js"></script>

</body>

</html>
