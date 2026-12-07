<?php
// Folder the site lives in, worked out automatically:
//   ''         on website.test and on the live site (site is at the web root)
//   '/website' on localhost/website/
$docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$project = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$base    = ($docRoot !== '' && strpos($project, $docRoot) === 0)
    ? rtrim(substr($project, strlen($docRoot)), '/')
    : '';

// Each page sets $current before including this file, e.g. $current = 'amenities';
$current = $current ?? '';
?>
<header class="site-header" role="banner">
    <div class="container-pw header__inner">

        <a href="<?= $base ?>/" class="header__logo" aria-label="Buddy Location Home">
            <img src="<?= $base ?>/assets/images/logo/budy_location.svg" alt="logo-dark" class="w-100" />
        </a>

        <nav class="header__nav" role="navigation" aria-label="Main navigation">
            <a href="<?= $base ?>/" class="nav-link<?= $current === 'home' ? ' active' : '' ?>"<?= $current === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
            <a href="<?= $base ?>/amenities" class="nav-link<?= $current === 'amenities' ? ' active' : '' ?>"<?= $current === 'amenities' ? ' aria-current="page"' : '' ?>>Amenities</a>
            <a href="<?= $base ?>/gallery" class="nav-link<?= $current === 'gallery' ? ' active' : '' ?>"<?= $current === 'gallery' ? ' aria-current="page"' : '' ?>>Gallery</a>
            <a href="<?= $base ?>/contact" class="nav-link<?= $current === 'contact' ? ' active' : '' ?>"<?= $current === 'contact' ? ' aria-current="page"' : '' ?>>Contact</a>
        </nav>

       

            <div class="header__actions">
                <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline btn--sm" aria-label="Call Us">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    +91 9106752838
                </a>
                <a href="#" data-modal-open class="btn btn--primary btn--sm">
                    Book a Tour
                </a>
                <button class="header__hamburger" data-mobile-open aria-label="Open menu" aria-expanded="false"
                    aria-controls="mobile-menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
            </div>


            <div class="header__mobile-actions">
                <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline btn--icon" aria-label="Call us">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                </a>
                <a href="#" data-modal-open class="btn btn--primary btn--xs">
                    Book a Tour
                </a>
                <button class="header__hamburger" data-mobile-open aria-label="Open menu" aria-expanded="false"
                    aria-controls="mobile-menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
            </div>

        </div>
    </header>