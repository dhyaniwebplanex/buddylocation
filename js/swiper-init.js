'use strict';

(function () {
    function escapeHtml(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function starsHtml(rating) {
        var w = (rating / 5 * 100);
        return '<span class="stars">'
            + '<span class="stars-filled" style="width:' + w + '%">★★★★★</span>'
            + '<span class="stars-empty">★★★★★</span>'
            + '</span>';
    }

    function initialAvatar(name) {
        var letter = name ? escapeHtml(name.charAt(0).toUpperCase()) : '?';
        return '<div class="testimonial-card__avatar avatar-initial">' + letter + '</div>';
    }

    function buildSlide(t) {
        var slide = document.createElement('div');
        slide.className = 'swiper-slide';
        var roleHtml = '';
        if (t.role) {
            roleHtml = ' <span>' + escapeHtml(t.role) + '</span>';
        }
        slide.innerHTML =
            '<article class="testimonial-card">'
            + '  <div>'
            + '    <span class="testimonial-card__quote" aria-hidden="true">"</span>'
            + '    <p class="testimonial-card__text">' + escapeHtml(t.text) + '</p>'
            + '  </div>'
            + '  <footer class="testimonial-card__footer">'
            +      initialAvatar(t.name)
            + '    <div>'
            + '      <div class="testimonial-card__name">' + escapeHtml(t.name) + '</div>'
            + '      <div class="testimonial-card__role">'
            +          starsHtml(t.rating) + roleHtml
            + '      </div>'
            + '    </div>'
            + '  </footer>'
            + '</article>';
        return slide;
    }

    function initSwiper() {
        new Swiper('.swiper-testimonials', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            keyboard: { enabled: true },
            grabCursor: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var testimonialEl = document.querySelector('.swiper-testimonials');
        if (!testimonialEl || typeof Swiper === 'undefined') return;

        var wrapper = testimonialEl.querySelector('.swiper-wrapper');
        if (!wrapper) return;

        if (!window.DC_API_BASE) {
            initSwiper();
            return;
        }

        var xhr = new XMLHttpRequest();
        xhr.open('GET', window.DC_API_BASE + '/api/v1/testimonials', true);
        xhr.timeout = 8000;

        xhr.onload = function () {
            if (xhr.status !== 200) {
                initSwiper();
                return;
            }
            try {
                var data = JSON.parse(xhr.responseText);
                var list = data.data || data.testimonials;
                if (list && list.length > 0) {
                    wrapper.innerHTML = '';
                    for (var i = 0; i < list.length; i++) {
                        wrapper.appendChild(buildSlide(list[i]));
                    }
                }
            } catch (e) {
                console.warn('Testimonials parse error', e);
            }
            initSwiper();
        };

        xhr.onerror = xhr.ontimeout = function () {
            initSwiper();
        };

        xhr.send();
    });
})();
