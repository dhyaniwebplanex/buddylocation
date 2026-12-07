<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    @include('partials.app-base')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login | Buddy Location</title>
    <meta name="description" content="Sign in or create your Buddy Location member account to manage your workspace enquiries and bookings.">
    <link rel="shortcut icon" href="{{ $appBase }}/assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="{{ $appBase }}/assets/libraries/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-tokens.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/client-ds.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function() {
            try { localStorage.getItem('member_theme'); } catch (e) {}
            document.documentElement.setAttribute('data-theme', 'light');
        })();
    </script>
    <script>
        (function() {
            try {
                const adminToken = localStorage.getItem('admin_token');
                const adminUserRaw = localStorage.getItem('admin_user');
                if (adminToken && adminUserRaw) {
                    const adminUser = JSON.parse(adminUserRaw);
                    if (adminUser && (adminUser.role === 'admin' || adminUser.role === 'superadmin')) {
                        const params = new URLSearchParams(window.location.search);
                        const redirect = params.get('redirect');
                        const pathname = redirect ? redirect.split('?')[0] : '';
                        const validTabs = ['/', '/enquiries', '/members', '/testimonials', '/bookings', '/transactions'];
                        const isAdminForm = /^(?:\/(?:bookings|enquiries|members|transactions)\/new|\/(?:bookings|enquiries|members|transactions)\/\d+\/edit|\/enquiries\/\d+\/create-user|\/members\/\d+\/team-members\/new|\/members\/\d+\/team-members\/\d+\/edit)$/.test(pathname);
                        const target = (redirect && (validTabs.includes(pathname) || isAdminForm)) ? redirect : '/enquiries';
                        window.location.replace(appUrl(target));
                    }
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="auth-page" data-theme="light">
    <script>
        (function() {
            try { localStorage.getItem('member_theme'); } catch (e) {}
            document.documentElement.setAttribute('data-theme', 'light');
            document.body.setAttribute('data-theme', 'light');
        })();
    </script>

    <!-- Auth Main -->
    <main class="auth-main" id="main-content">
        <div class="auth-container">
            <div class="auth-card">

                <!-- Logo -->
                <div class="auth-logo">
                    <img class="logo-light" src="{{ $appBase }}/assets/images/logo/Navbar_logo.svg" alt="Buddy Location Logo">
                    <img class="logo-dark" src="{{ $appBase }}/assets/images/logo/buddy-location-logo.svg" alt="Buddy Location Logo">
                </div>

                <!-- Alert Banner -->
                <div class="auth-alert" id="authAlert" role="alert">
                    <i class="fa-solid fa-circle-info"></i>
                    <span id="authAlertText"></span>
                </div>

                <!-- Tab Switcher (Disabled for public self-registration) -->
                <!--
                <div class="auth-tabs" role="tablist">
                    <button class="auth-tab active" role="tab" aria-selected="true" data-tab="login" id="tab-login">Sign In</button>
                    <button class="auth-tab" role="tab" aria-selected="false" data-tab="register" id="tab-register">Create Account</button>
                </div>
                -->

                <!-- Login Form -->
                <form class="auth-form active" id="loginForm" novalidate>
                    <div class="form-group">
                        <label for="login-email">Email Address</label>
                        <input type="email" class="form-input" id="login-email" placeholder="your@email.com" required autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <div class="password-wrap">
                            <input type="password" class="form-input" id="login-password" placeholder="Enter your password" required autocomplete="current-password">
                            <button type="button" class="password-toggle" data-target="login-password" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-auth" id="btnLogin">
                        <span class="spinner"></span>
                        <span class="btn-text">Sign In</span>
                    </button>
                    <p class="auth-muted auth-helper">
                        Forgot password or haven't set one yet?
                        <a href="#" id="showForgotLink" class="auth-link">Request a link</a>
                    </p>
                </form>

                <!-- Forgot / Request Password Panel -->
                <div id="forgotPanel" class="auth-panel is-hidden">
                    <h2 class="auth-forgot-title">Request Password Link</h2>
                    <p class="auth-muted auth-forgot-copy">Enter your registered email and we'll send you a link to set or reset your password.</p>
                    <div class="form-group">
                        <label for="forgot-email">Email Address</label>
                        <input type="email" class="form-input" id="forgot-email" placeholder="your@email.com" autocomplete="email">
                    </div>
                    <button type="button" class="btn-auth" id="btnForgot">
                        <span class="spinner"></span>
                        <span class="btn-text"><i class="fa-solid fa-paper-plane"></i> Send Reset Link</span>
                    </button>
                    <p class="auth-helper">
                        <a href="#" id="backToLoginLink" class="auth-link">← Back to Sign In</a>
                    </p>
                </div>


            <div class="back-to-site">
                <a href="https://buddylocation.com">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Buddy Location
                </a>
            </div>
        </div>
    </main>

    <script>
        const API_BASE = `${window.location.origin}${window.APP_BASE}/api/v1`;

        function getSafeAdminRedirectPath(path) {
            if (!path || typeof path !== 'string') return null;
            const pathname = path.split('?')[0];
            if (pathname.startsWith('//') || pathname.includes('://') || pathname.includes('\\')) return null;
            const validTabs = ['/', '/enquiries', '/members', '/testimonials', '/bookings', '/transactions', '/agreements'];
            const isAdminForm = /^(?:\/(?:bookings|enquiries|members|transactions)\/new|\/(?:bookings|enquiries|members|transactions)\/\d+\/edit|\/enquiries\/\d+\/create-user|\/members\/\d+\/team-members\/new|\/members\/\d+\/team-members\/\d+\/edit)$/.test(pathname);
            if (!validTabs.includes(pathname) && !isAdminForm) return null;
            return path;
        }

        function getRedirectParam() {
            const params = new URLSearchParams(window.location.search);
            return getSafeAdminRedirectPath(params.get('redirect'));
        }

        function getAdminLandingUrl() {
            return getRedirectParam() || '/';
        }

        const loginForm = document.getElementById('loginForm');
        const forgotPanel = document.getElementById('forgotPanel');

        // ===== Alert Banner =====
        function showAlert(message, type = 'error') {
            const alert = document.getElementById('authAlert');
            const text = document.getElementById('authAlertText');
            alert.className = `auth-alert show ${type}`;
            alert.querySelector('i').className = type === 'success'
                ? 'fa-solid fa-circle-check'
                : 'fa-solid fa-circle-exclamation';
            text.textContent = message;
        }
        function hideAlert() { document.getElementById('authAlert').classList.remove('show'); }

        // ===== Toggle forgot panel =====
        document.getElementById('showForgotLink').addEventListener('click', e => {
            e.preventDefault();
            loginForm.classList.add('is-hidden');
            loginForm.classList.remove('active');
            forgotPanel.classList.remove('is-hidden');
            hideAlert();
        });
        document.getElementById('backToLoginLink').addEventListener('click', e => {
            e.preventDefault();
            forgotPanel.classList.add('is-hidden');
            loginForm.classList.remove('is-hidden');
            loginForm.classList.add('active');
            hideAlert();
        });

        // ===== Password Toggle =====
        document.querySelectorAll('.password-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.querySelector('i').className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            });
        });

        // ===== Login =====
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;

            if (!email || !password) { showAlert('Please fill in all fields.'); return; }

            const btn = document.getElementById('btnLogin');
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                const res = await fetch(`${API_BASE}/auth/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();

                if (!res.ok) {
                    showAlert(data.message || 'Invalid credentials. Please try again.');
                    return;
                }

                if (data.user.role === 'admin' || data.user.role === 'superadmin') {
                    localStorage.setItem('admin_token', data.token);
                    localStorage.setItem('admin_user', JSON.stringify(data.user));
                    localStorage.removeItem('member_token');
                    localStorage.removeItem('member_user');
                    window.location.href = appUrl(getAdminLandingUrl());
                } else {
                    localStorage.setItem('member_token', data.token);
                    localStorage.setItem('member_user', JSON.stringify(data.user));
                    localStorage.removeItem('admin_token');
                    localStorage.removeItem('admin_user');
                    window.location.href = appUrl('/dashboard');
                }
            } catch (err) {
                showAlert('Network error. Please check your connection and try again.');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        });

        // ===== Forgot / Request Password =====
        document.getElementById('btnForgot').addEventListener('click', async () => {
            const email = document.getElementById('forgot-email').value.trim();
            if (!email) { showAlert('Please enter your email address.'); return; }

            const btn = document.getElementById('btnForgot');
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                await fetch(`${API_BASE}/auth/request-password-reset`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email })
                });
                showAlert('If an account exists with that email, a password setup link has been sent.', 'success');
                document.getElementById('forgot-email').value = '';
            } catch {
                showAlert('Network error. Please try again.');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        });

        // ===== Auto-redirect if already logged in =====
        document.addEventListener('DOMContentLoaded', () => {
            const adminToken = localStorage.getItem('admin_token');
            const adminUserRaw = localStorage.getItem('admin_user');
            const memberToken = localStorage.getItem('member_token');
            const memberUserRaw = localStorage.getItem('member_user');

            if (adminToken) {
                try {
                    const adminUser = adminUserRaw ? JSON.parse(adminUserRaw) : null;
                    if (adminUser && (adminUser.role === 'admin' || adminUser.role === 'superadmin')) {
                        window.location.href = appUrl(getAdminLandingUrl());
                        return;
                    }
                } catch { /* fall through to clear */ }
                localStorage.removeItem('admin_token');
                localStorage.removeItem('admin_user');
            }

            if (memberToken && memberUserRaw) {
                try {
                    const memberUser = JSON.parse(memberUserRaw);
                    if (memberUser.role === 'member') {
                        window.location.href = appUrl('/dashboard');
                        return;
                    }
                } catch { /* fall through to clear */ }
            }

            // Clear inconsistent / stale auth keys; stay on login
            localStorage.removeItem('member_token');
            localStorage.removeItem('member_user');
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
        });
    </script>
</body>
</html>
