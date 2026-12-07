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
    <script src="/js/config.js"></script>
    <title>Contact Buddy Location | Coworking Space in Bodakdev</title>
    <meta name="description"
        content="Contact Buddy Location coworking space in Bodakdev, Ahmedabad, on SG Highway near Rajpath Club. Ask about desk rentals, room bookings, pricing and availability.">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Contact Buddy Location | Coworking Space in Bodakdev">
    <meta property="og:description"
        content="Contact Buddy Location coworking space in Bodakdev, Ahmedabad, on SG Highway near Rajpath Club. Ask about desk rentals, room bookings, pricing and availability.">
    <meta property="og:image" content="../assets/images/buddylocation/desk3.webp">
    <meta property="og:url" content="https://buddylocation.com/contact">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Buddy Location | Coworking Space in Bodakdev">
    <meta name="twitter:description"
        content="Contact Buddy Location coworking space in Bodakdev, Ahmedabad, on SG Highway near Rajpath Club. Ask about desk rentals, room bookings, pricing and availability.">
    <meta name="twitter:image" content="../assets/images/buddylocation/desk3.webp">
    <meta name="google-site-verification" content="Csea15DZ1qVkOX2OEl9kTGmkJfY2i28IWuuWRlOQrOw" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W7NHMH4H"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date()); </script>
    <?php
include __DIR__ . '/../include/google.php';
include __DIR__ . '/../include/schema-contact.php';
?>

<link rel="canonical" href="https://buddylocation.com/contact">

    <link rel="shortcut icon" href="../assets/images/logo/logos.svg" type="image/x-icon">

    <link rel="stylesheet" href="<?= $base ?>/assets/libraries/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/fontawesome/css/all.min.css">
<link rel="stylesheet" href="<?= $base ?>/assets/libraries/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= $base ?>/css/style.css?v=9">
<link rel="stylesheet" href="<?= $base ?>/css/responsive.css?v=9">

</head>

<body>


<?php $current = 'contact'; include __DIR__ . '/../include/header-menu.php';?>


    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="mobile-menu__header">
            <a href="/" class="header__logo">
                <img src="../assets/images/logo/budy_location.svg" alt="logo-dark" class="w-100" /></a>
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
            <a href="mailto:buddy.coworking@gmail.com" class="btn btn--primary btn--md w-full">
                <i class="fa-solid fa-envelope"></i>
                Email
            </a>
        </div>
    </div>

    <main id="main-content">


        <section class="page-hero--navy" aria-label="Contact hero">
            <div class="container-pw">
                <div class="contact-page-hero__inner">
                    <span class="section-label text-center">How to Reach Us</span>
                    <h1 class="page-hero__title page-hero__title--white text-center">
                        Choose How You'd Like to <span class="italic text-gold">Connect</span>
                    </h1>

                </div>
            </div>
        </section>


        <section class="contact-enquiry" id="enquiry" aria-labelledby="enquiry-title">
            <div class="container-pw">

                <div class="row">
                    <div class="col-lg-4 d-none d-lg-block">

                        <div class="contact-methods-wrapper stagger">


                            <div class="contact-method-card fade-up">
                                <div class="contact-method-card__icon" aria-hidden="true">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <h3 class="contact-method-card__title">Call Us Directly</h3>
                                <p class="contact-method-card__desc">
                                    Speak with our team for immediate answers on availability, pricing, and walk-in
                                    visits.
                                </p>
                                <a href="tel:+919106752838" onclick="return gtag_report_conversion('tel:+919106752838');" class="btn btn--outline btn--sm">
                                    <i class="fa-solid fa-phone" aria-hidden="true"></i> +91 91067 52838
                                </a>
                            </div>


                            <div class="contact-method-card fade-up">
                                <div class="contact-method-card__icon contact-method-card__icon--wa" aria-hidden="true">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <h3 class="contact-method-card__title">WhatsApp</h3>
                                <p class="contact-method-card__desc">
                                    Send a message anytime. We respond within minutes during business hours, and within
                                    hours
                                    outside.
                                </p>
                                <a href="https://wa.me/919106752838" class="btn btn--whatsapp btn--md" target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Chat on WhatsApp
                                </a>
                            </div>


                            <div class="contact-method-card fade-up">
                                <div class="contact-method-card__icon" aria-hidden="true">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <h3 class="contact-method-card__title">Email Enquiry</h3>
                                <p class="contact-method-card__desc">
                                    For detailed questions, proposals, or documentation. We respond to all emails within
                                    one
                                    business day.
                                </p>
                                <a href="mailto:buddy.coworking@gmail.com" class="btn btn--outline btn--sm">Send an
                                    Enquiry</a>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-8 sticky-form">
                        <div class="text-center fade-up mb-40">
                            <span class="section-label section-label--center">Enquiry Form</span>
                            <h2 class="section-title text-navy mt-8" id="enquiry-title">
                                Share Your Workspace <span class="italic text-gold">Requirements</span>
                            </h2>
                            <p class="section-subtitle">
                                Fill out the form, and our team will contact you shortly.

                            </p>
                        </div>

                        <div class="contact-enquiry__card fade-up contact-enquiry__card--lg">
                            <form class="contact-enquiry__form" name="contact-form" action="https://admin.delightcowork.com/api/v1/contact"
                                method="POST" novalidate>

                                <div class="contact-form-grid contact-form-grid--single">

                                    <div class="contact-form-grid form-2col">

                                    <div class="form-field">
                                        <label class="form-label" for="f-full-name">Full Name <span class="required">*</span></label>
                                        <input class="form-input" type="text" id="f-full-name" name="full_name"
                                            placeholder="e.g. Rajesh Kumar" required autocomplete="name">
                                        <span class="form-field__error" id="name-error"></span>
                                    </div>

                                    <div class="form-field">
                                        <label class="form-label" for="f-email">Email Address <span class="required">*</span></label>
                                        <input class="form-input" type="email" id="f-email" name="email"
                                            placeholder="you@company.com" required autocomplete="email">
                                        <span class="form-field__error" id="email-error"></span>
                                    </div>

                                    <div class="form-field">
                                        <label class="form-label" for="f-phone">Phone Number <span class="required">*</span></label>
                                        <input class="form-input" type="tel" id="f-phone" name="phone"
                                            placeholder="+91 12345 67890" required autocomplete="tel">
                                        <span class="form-field__error" id="phone-error"></span>
                                    </div>

                                    <div class="form-field">
                                        <label class="form-label" for="f-team-size">Team Size <span class="required">*</span></label>
                                        <select class="form-input" id="f-team-size" name="team_size" required>
                                            <option value="" disabled selected>Select…</option>
                                            <option value="solo">Solo / Freelancer</option>
                                            <option value="2-5">2–5 members</option>
                                            <option value="6-10">6–10 members</option>
                                            <option value="11-20">11–20 members</option>
                                            <option value="20+">20+ members</option>
                                        </select>
                                        <span class="form-field__error" id="team-error"></span>
                                    </div>

                                    <div class="form-field">
                                        <label class="form-label" for="f-industry">Industry You Work In <span class="required">*</span></label>
                                        <input class="form-input" type="text" id="f-industry" name="industry"
                                            placeholder="e.g. Information Technology" required>
                                        <span class="form-field__error" id="industry-error"></span>
                                    </div>

                                    <div class="form-field">
                                        <label class="form-label" for="f-source">How Did You Hear About Us? <span class="required">*</span></label>
                                        <select class="form-input" id="f-source" name="source" required>
                                            <option value="" disabled selected>Select…</option>
                                            <option value="google">Google Search</option>
                                            <option value="social-media">Social Media</option>
                                            <option value="referral">Referral</option>
                                            <option value="signage">Signage</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <span class="form-field__error" id="source-error"></span>
                                    </div>

                                    <div class="form-field form-field--full" style="grid-column:1 / -1;">
                                        <label class="form-label" for="f-message">Anything We Should Know? <span class="required">*</span></label>
                                        <textarea class="form-textarea" id="f-message" name="description" rows="4"
                                            placeholder="Preferred move-in date, number of desks or cabins, parking needed…" required></textarea>
                                        <span class="form-field__error" id="message-error"></span>
                                    </div>

                                    </div>
                                </div>

                                <p class="form-privacy form-field--full">
                                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                                    Your information is secure. We respect your privacy and will never share your
                                    details.
                                </p>

                                <button type="submit" class="btn btn--gold btn--lg w-full">
                                    Request Workspace Consultation <i class="fa-solid fa-arrow-right"
                                        aria-hidden="true"></i>
                                </button>

                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <section class="section-pad bg-surface pt-5" aria-labelledby="visit-title">
            <div class="container-pw">
                <div class="contact-visit__grid">

                    <div class="contact-visit__text fade-up">
                        <span class="section-label">Visit Us</span>
                        <h2 class="contact-visit__title mt-12" id="visit-title">
                           Find Buddy Location with  <span class="italic text-gold">Ease</span>
                        </h2>
                        <p class="contact-visit__desc">
                            Located in Bodakdev, Ahmedabad, Buddy Location is easy to reach
                             by road and public transport. 

                        </p>

                        <div class="visit-details">
                            <div class="visit-detail-item">
                                <span class="visit-detail-item__icon" aria-hidden="true">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div>
                                    <strong class="visit-detail-item__label">Address</strong>
                                    <span class="visit-detail-item__value">  Shapath-2, 506, Sarkhej - Gandhinagar Hwy, 
                                        opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015 </span>
                                </div>
                            </div>
                            <div class="visit-detail-item">
                                <span class="visit-detail-item__icon" aria-hidden="true">
                                    <i class="fa-solid fa-clock"></i>
                                </span>
                                <div>
                                    <strong class="visit-detail-item__label">Working Hours</strong>
                                    <span class="visit-detail-item__value">Monday -
                                        Friday, 9:00 AM - 6:30 PM</span>
                                </div>
                            </div>
                            <!-- <div class="visit-detail-item">
                                <span class="visit-detail-item__icon" aria-hidden="true">
                                    <i class="fa-solid fa-car"></i>
                                </span>
                                <div>
                                    <strong class="visit-detail-item__label">Parking</strong>
                                    <span class="visit-detail-item__value">Complimentary
                                        dedicated parking for members.</span>
                                </div>
                            </div> -->
                        </div>

                        <div class="contact-visit__book-btn">
                            <a href="#enquiry" class="btn btn--primary btn--md">Book a Guided Tour</a>
                        </div>
                    </div>

                    <div class="contact-visit__img-wrap fade-up">
                    <img src="<?= $base ?>/assets/images/buddylocation/building2.webp" alt="...">
                            alt="Buddy Location building serving as a professional business address in the city centre"
                            class="contact-visit__img" loading="lazy" width="800" height="600">
                    </div>

                </div>
            </div>
        </section>

    </main>

<?php 
include __DIR__ . '/../include/footer-menu.php'; ?>
    <a href="https://wa.me/919106752838" class="fab-whatsapp" target="_blank" rel="noopener noreferrer"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>

    <button class="back-to-top" id="back-to-top" aria-label="Back to top">
        <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
    </button>
    <script src="<?= $base ?>/assets/libraries/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/libraries/swiper/swiper-bundle.min.js"></script>
<script src="<?= $base ?>/js/config.js"></script>
<script src="<?= $base ?>/js/recaptcha.js"></script>
<script src="<?= $base ?>/js/main.js"></script>
<script src="<?= $base ?>/js/swiper-init.js"></script>

    <script>
    (function () {
        var form = document.querySelector('.contact-enquiry__form');
        if (!form) return;

        if (window.DC_API_BASE) {
            form.setAttribute('action', window.DC_API_BASE + '/api/v1/contact');
        }

        // ----- Every field is required -----
        function field(id, errId, check) {
            return { el: document.getElementById(id), err: document.getElementById(errId), check: check };
        }

        var fields = [
            field('f-full-name', 'name-error', function (v) {
                return v.trim().length >= 2 ? '' : 'Please enter your full name.';
            }),
            field('f-email', 'email-error', function (v) {
                if (v.trim() === '') return 'Email address is required.';
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Please enter a valid email address.';
            }),
            field('f-phone', 'phone-error', function (v) {
                if (v.trim() === '') return 'Phone number is required.';
                var digits = v.replace(/[^\d]/g, '');
                return (digits.length >= 7 && digits.length <= 15) ? '' : 'Please enter a valid phone number (7-15 digits).';
            }),
            field('f-team-size', 'team-error', function (v) {
                return v ? '' : 'Please select your team size.';
            }),
            field('f-industry', 'industry-error', function (v) {
                return v.trim() ? '' : 'Please enter the industry you work in.';
            }),
            field('f-source', 'source-error', function (v) {
                return v ? '' : 'Please select how you heard about us.';
            }),
            field('f-message', 'message-error', function (v) {
                return v.trim() ? '' : 'Please tell us a little about your requirements.';
            })
        ].filter(function (f) { return f.el && f.err; });

        function runCheck(f) {
            var msg = f.check(f.el.value);
            if (msg) {
                f.el.classList.remove('valid');
                f.el.classList.add('error');
                f.err.textContent = msg;
                f.err.classList.add('visible');
            } else {
                f.el.classList.remove('error');
                f.el.classList.add('valid');
                f.err.textContent = '';
                f.err.classList.remove('visible');
            }
            return !msg;
        }

        function clearStates() {
            fields.forEach(function (f) {
                f.el.classList.remove('error', 'valid');
                f.err.textContent = '';
                f.err.classList.remove('visible');
            });
        }

        fields.forEach(function (f) {
            f.el.addEventListener('blur', function () { runCheck(f); });
            f.el.addEventListener('change', function () { runCheck(f); });
            f.el.addEventListener('input', function () {
                if (f.el.classList.contains('error')) runCheck(f);
            });
        });

        // ----- Form submission -----
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var firstBad = null;
            fields.forEach(function (f) {
                if (!runCheck(f) && !firstBad) firstBad = f.el;
            });
            if (firstBad) {
                firstBad.focus();
                return;
            }

            var btn = form.querySelector('[type="submit"]');
            var origBtnHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Sending Enquiry... <i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>';

            var existingMsg = form.querySelector('.form-status-msg');
            if (existingMsg) existingMsg.remove();

            function firstErrorMessage(data) {
                if (!data) return 'Something went wrong. Please try again.';
                if (data.message) return data.message;
                if (data.error) return data.error;
                if (data.errors) {
                    var keys = Object.keys(data.errors);
                    if (keys.length && data.errors[keys[0]] && data.errors[keys[0]][0]) {
                        return data.errors[keys[0]][0];
                    }
                }
                return 'Something went wrong. Please try again.';
            }

            function sendWithToken(token) {
                var formData = new FormData(form);
                if (token) {
                    formData.append('g-recaptcha-response', token);
                }
                var actionUrl = form.getAttribute('action');

                var xhr = new XMLHttpRequest();
                xhr.open('POST', actionUrl, true);
                xhr.timeout = 15000;

                xhr.onload = function () {
                    var data;
                    try {
                        data = JSON.parse(xhr.responseText);
                    } catch (err) {
                        showStatus(form, btn, origBtnHTML, 'Server returned an invalid response. Please try again.', false);
                        return;
                    }

                    if (xhr.status === 422) {
                        showStatus(form, btn, origBtnHTML, firstErrorMessage(data), false);
                        return;
                    }

                    if (data.success) {
                        showStatus(form, btn, origBtnHTML, 'Thank you, ' + form.querySelector('[name="full_name"]').value + '! Your enquiry has been received. We will get back to you shortly.', true);
                        form.reset();
                        clearStates();
                        btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Enquiry Sent!';
                    } else {
                        showStatus(form, btn, origBtnHTML, firstErrorMessage(data), false);
                    }
                };

                xhr.onerror = function () {
                    showStatus(form, btn, origBtnHTML, 'Network error. Please check your connection and try again.', false);
                };

                xhr.ontimeout = function () {
                    showStatus(form, btn, origBtnHTML, 'Request timed out. Please try again.', false);
                };

                xhr.send(formData);
            }

            if (!window.DCRecaptcha || typeof window.DCRecaptcha.getToken !== 'function') {
                showStatus(form, btn, origBtnHTML, 'Security check is unavailable. Please refresh and try again.', false);
                return;
            }

            window.DCRecaptcha.getToken('contact')
                .then(function (token) { sendWithToken(token); })
                .catch(function () {
                    showStatus(form, btn, origBtnHTML, 'Security check failed. Please try again.', false);
                });
        });

        function showStatus(form, btn, origBtnHTML, message, isSuccess) {
            var msg = document.createElement('div');
            msg.className = 'form-status-msg';
            msg.style.cssText = 'padding:16px 20px;border-radius:4px;margin-top:16px;font-size:15px;font-weight:500;text-align:center;';

            if (isSuccess) {
                msg.style.background = '#d4edda';
                msg.style.color = '#155724';
                msg.style.border = '1px solid #c3e6cb';
            } else {
                msg.style.background = '#f8d7da';
                msg.style.color = '#721c24';
                msg.style.border = '1px solid #f5c6cb';
                btn.disabled = false;
                btn.innerHTML = origBtnHTML;
            }

            msg.innerHTML = '<i class="fa-solid fa-' + (isSuccess ? 'check-circle' : 'exclamation-circle') + '" aria-hidden="true"></i> ';
            msg.appendChild(document.createTextNode(message));
            form.appendChild(msg);
            msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }());
</script>

</body>

</html>
