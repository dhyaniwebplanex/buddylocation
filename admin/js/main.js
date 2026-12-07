'use strict';

(function () {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const onScroll = () => {
        if (window.scrollY > 10) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

(function () {
    const openBtns = document.querySelectorAll('[data-mobile-open]');
    const openBtn = openBtns[0];
    const closeBtn = document.querySelector('[data-mobile-close]');
    const menu = document.querySelector('.mobile-menu');
    if (!menu) return;

    const open = () => {
        menu.classList.add('open');
        document.body.style.overflow = 'hidden';
        closeBtn && closeBtn.focus();
    };

    const close = () => {
        menu.classList.remove('open');
        document.body.style.overflow = '';
        openBtn && openBtn.focus();
    };

    openBtns.forEach(btn => btn.addEventListener('click', open));
    closeBtn && closeBtn.addEventListener('click', close);

    menu.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });

    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', close);
    });
})();

(function () {
    const items = document.querySelectorAll('.faq-item');

    items.forEach((item) => {
        const btn = item.querySelector('.faq-item__btn');
        if (!btn) return;

        btn.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');

            items.forEach(i => {
                i.classList.remove('open');
                const b = i.querySelector('.faq-item__btn');
                if (b) b.setAttribute('aria-expanded', 'false');
            });

            if (!isOpen) {
                item.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });

    if (items.length > 0) {
        items[0].classList.add('open');
        const firstBtn = items[0].querySelector('.faq-item__btn');
        if (firstBtn) firstBtn.setAttribute('aria-expanded', 'true');
    }
})();

(function () {
    const els = document.querySelectorAll('.fade-up, .fade-in');
    if (!els.length) return;

    if (!('IntersectionObserver' in window)) {
        els.forEach(el => {
            el.classList.add('visible');
        });
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    els.forEach(el => observer.observe(el));
})();

(function () {
    const path = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href === path || (path === '/' && href === 'index.html')) {
            link.classList.add('active');
        }
    });
})();

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
        const href = anchor.getAttribute('href');
        if (!href || href === '#') return;
        const target = document.querySelector(href);
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

(function () {
    const overlay = document.getElementById('modal-enquiry');
    if (!overlay) return;

    const box = overlay.querySelector('.modal-box');
    const closeBtn = overlay.querySelector('.modal-close');
    let lastFocused;

    const openModal = () => {
        lastFocused = document.activeElement;
        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        closeBtn && closeBtn.focus();
    };

    const closeModal = () => {
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
        lastFocused && lastFocused.focus();
    };

    document.querySelectorAll('[data-modal-open]').forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });
    });

    closeBtn && closeBtn.addEventListener('click', closeModal);

    overlay.addEventListener('click', (e) => {
        if (box && !box.contains(e.target)) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && overlay.classList.contains('is-open')) closeModal();
    });
}());

(function () {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', function () {
        btn.classList.toggle('visible', window.scrollY > 300);
    }, { passive: true });

    btn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}());

/* --- Modal Enquiry Form: AJAX Submit to Laravel API --- */
(function () {
    var modalForm = document.querySelector('#modal-enquiry form');
    if (!modalForm) return;

    var apiEndpoint = 'http://127.0.0.1:8000/api/v1/contact';

    // Intercept form submit → AJAX POST JSON
    modalForm.addEventListener('submit', function (e) {
        e.preventDefault();

        var btn = modalForm.querySelector('[type="submit"]');
        var origHTML = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Sending... <i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>';

        // Remove old status message
        var oldMsg = modalForm.querySelector('.form-status-msg');
        if (oldMsg) oldMsg.remove();

        var formData = new FormData(modalForm);
        var payload = {};
        formData.forEach(function (value, key) {
            if (key !== 'csrf_token') {
                payload[key] = value;
            }
        });

        var xhr = new XMLHttpRequest();
        xhr.open('POST', apiEndpoint, true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.timeout = 15000;

        xhr.onload = function () {
            var data;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (e) {
                showModalStatus('Server returned invalid response.', false);
                btn.disabled = false;
                btn.innerHTML = origHTML;
                return;
            }

            if (xhr.status === 201 || data.success) {
                showModalStatus(
                    data.message || 'Thank you! Your enquiry has been received. We will get back to you shortly.',
                    true
                );
                modalForm.reset();
                btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Enquiry Sent!';
            } else {
                var errorMsg = data.message || 'Something went wrong. Please try again.';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('<br>');
                }
                showModalStatus(errorMsg, false);
                btn.disabled = false;
                btn.innerHTML = origHTML;
            }
        };

        xhr.onerror = function () {
            showModalStatus('Network error. Please try again.', false);
            btn.disabled = false;
            btn.innerHTML = origHTML;
        };

        xhr.ontimeout = function () {
            showModalStatus('Request timed out. Please try again.', false);
            btn.disabled = false;
            btn.innerHTML = origHTML;
        };

        xhr.send(JSON.stringify(payload));
    });

    function showModalStatus(message, isSuccess) {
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
        }

        msg.innerHTML = '<i class="fa-solid fa-' + (isSuccess ? 'check-circle' : 'exclamation-circle') + '" aria-hidden="true"></i> ' + message;
        modalForm.appendChild(msg);
        msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}());
