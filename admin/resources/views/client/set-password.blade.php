<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    @include('partials.app-base')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Set Your Password | Buddy Location</title>
    <meta name="description" content="Set your Buddy Location member account password.">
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
</head>
<body class="auth-page" data-theme="light">
<script>
    (function() {
        try { localStorage.getItem('member_theme'); } catch (e) {}
        document.documentElement.setAttribute('data-theme', 'light');
        document.body.setAttribute('data-theme', 'light');
    })();
</script>

<main class="auth-main" id="main-content">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <img class="logo-light" src="{{ $appBase }}/assets/images/logo/Navbar_logo.svg" alt="Buddy Location Logo">
                <img class="logo-dark" src="{{ $appBase }}/assets/images/logo/buddy-location-logo.svg" alt="Buddy Location Logo">
            </div>

            <div class="auth-alert" id="authAlert" role="alert">
                <i class="fa-solid fa-circle-info"></i>
                <span id="authAlertText"></span>
            </div>

            <div id="checkingSection">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Checking your link…
            </div>

            <div id="formSection" class="auth-section is-hidden">
                <h1 class="auth-title">Set Your Password</h1>
                <p class="auth-subtitle">Create a secure password to access your Buddy Location dashboard.</p>

                <form id="setPasswordForm" novalidate>
                    <div class="form-group">
                        <label for="spEmail">Email Address</label>
                        <input type="email" class="form-input" id="spEmail" placeholder="your@email.com" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="spPassword">New Password</label>
                        <div class="password-wrap">
                            <input type="password" class="form-input" id="spPassword" placeholder="Minimum 8 characters" autocomplete="new-password" required>
                            <button type="button" class="password-toggle" data-target="spPassword" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <div class="strength-label" id="strengthLabel"></div>
                    </div>

                    <div class="form-group">
                        <label for="spConfirm">Confirm Password</label>
                        <div class="password-wrap">
                            <input type="password" class="form-input" id="spConfirm" placeholder="Repeat your password" autocomplete="new-password" required>
                            <button type="button" class="password-toggle" data-target="spConfirm" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-auth" id="submitBtn">
                        <span class="spinner"></span>
                        <span class="btn-text"><i class="fa-solid fa-lock"></i> Set Password & Login</span>
                    </button>
                </form>
                <div class="auth-footer">
                    <a href="{{ $appBase }}/login">← Back to Login</a>
                </div>
            </div>

            <div id="expiredSection" class="auth-section is-hidden">
                <div class="state-panel">
                    <i class="fa-solid fa-link-slash state-icon danger"></i>
                    <h1 class="auth-title">Link Expired</h1>
                    <p class="auth-subtitle">This password setup link has expired (1 hour). Enter your email to receive a new link.</p>
                    <div class="form-group align-start">
                        <label for="resendEmail">Email Address</label>
                        <input type="email" class="form-input" id="resendEmail" placeholder="your@email.com" autocomplete="email">
                    </div>
                    <button type="button" class="btn-auth" id="btnResend">
                        <span class="spinner"></span>
                        <span class="btn-text"><i class="fa-solid fa-paper-plane"></i> Send New Link</span>
                    </button>
                    <div class="auth-footer">
                        <a href="{{ $appBase }}/login">← Back to Login</a>
                    </div>
                </div>
            </div>

            <div id="usedSection" class="auth-section is-hidden">
                <div class="state-panel">
                    <i class="fa-solid fa-circle-exclamation state-icon warn"></i>
                    <h1 class="auth-title">Link Already Used</h1>
                    <p class="auth-subtitle">This password setup link is invalid or has already been used. If you already set a password, sign in below. Otherwise request a new link from the login page.</p>
                    <a href="{{ $appBase }}/login" class="btn-auth">
                        <span class="btn-text">Go to Login</span>
                    </a>
                </div>
            </div>

            <div id="invalidSection" class="auth-section is-hidden">
                <div class="state-panel">
                    <i class="fa-solid fa-triangle-exclamation state-icon muted"></i>
                    <h1 class="auth-title">Invalid Link</h1>
                    <p class="auth-subtitle">This page needs a valid set-password link from your welcome email. Open the link from your email, or request a new one from the login page.</p>
                    <a href="{{ $appBase }}/login" class="btn-auth">
                        <span class="btn-text">Go to Login</span>
                    </a>
                </div>
            </div>

            <div id="successSection" class="auth-section is-hidden">
                <div class="state-panel">
                    <i class="fa-solid fa-circle-check state-icon success"></i>
                    <h1 class="auth-title">Password Set!</h1>
                    <p class="auth-subtitle">You are now logged in. Redirecting to your dashboard…</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const API_BASE = `${window.location.origin}${window.APP_BASE}/api/v1`;

    const params = new URLSearchParams(window.location.search);
    const TOKEN = params.get('token') || '';
    const EMAIL = params.get('email') || '';

    const sections = {
        checking: document.getElementById('checkingSection'),
        form: document.getElementById('formSection'),
        expired: document.getElementById('expiredSection'),
        used: document.getElementById('usedSection'),
        invalid: document.getElementById('invalidSection'),
        success: document.getElementById('successSection'),
    };

    function showSection(name) {
        Object.keys(sections).forEach((key) => {
            if (!sections[key]) return;
            sections[key].classList.toggle('is-hidden', key !== name);
        });
    }

    function showAlert(msg, type = 'error') {
        const box = document.getElementById('authAlert');
        const text = document.getElementById('authAlertText');
        box.className = `auth-alert show ${type}`;
        box.querySelector('i').className = type === 'success'
            ? 'fa-solid fa-circle-check'
            : 'fa-solid fa-circle-exclamation';
        text.textContent = msg;
    }

    function hideAlert() {
        document.getElementById('authAlert').classList.remove('show');
    }

    if (EMAIL) {
        const decoded = decodeURIComponent(EMAIL);
        document.getElementById('spEmail').value = decoded;
        document.getElementById('resendEmail').value = decoded;
    }

    document.querySelectorAll('.password-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.querySelector('i').className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });
    });

    document.getElementById('spPassword').addEventListener('input', function () {
        const val = this.value;
        const fill = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { w: '0%', c: '', t: '' },
            { w: '25%', c: '#ef4444', t: 'Weak' },
            { w: '50%', c: '#f59e0b', t: 'Fair' },
            { w: '75%', c: '#c4975a', t: 'Good' },
            { w: '100%', c: '#22c55e', t: 'Strong' },
        ];
        fill.style.width = levels[score].w;
        fill.style.background = levels[score].c;
        label.textContent = levels[score].t ? `Password strength: ${levels[score].t}` : '';
    });

    async function validateTokenOnLoad() {
        if (!TOKEN || !EMAIL) {
            showSection('invalid');
            return;
        }

        showSection('checking');

        try {
            const qs = new URLSearchParams({ email: EMAIL, token: TOKEN });
            const res = await fetch(`${API_BASE}/auth/validate-set-password?${qs.toString()}`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (!res.ok) {
                showSection('invalid');
                return;
            }

            if (data.valid) {
                showSection('form');
                return;
            }

            if (data.reason === 'expired') {
                showSection('expired');
            } else {
                showSection('used');
            }
        } catch {
            showAlert('Could not verify your link. Please try again.');
            showSection('invalid');
        }
    }

    document.getElementById('setPasswordForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert();

        const email = document.getElementById('spEmail').value.trim();
        const password = document.getElementById('spPassword').value;
        const password_confirmation = document.getElementById('spConfirm').value;
        const btn = document.getElementById('submitBtn');

        if (!TOKEN || !EMAIL) {
            showSection('invalid');
            return;
        }
        if (!email || !password || !password_confirmation) {
            showAlert('Please fill in all fields.');
            return;
        }
        if (password.length < 8) {
            showAlert('Password must be at least 8 characters.');
            return;
        }
        if (password !== password_confirmation) {
            showAlert('Passwords do not match.');
            return;
        }

        btn.classList.add('loading');
        btn.disabled = true;

        try {
            const res = await fetch(`${API_BASE}/auth/set-password`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email, token: TOKEN, password, password_confirmation }),
            });
            const data = await res.json();

            if (!res.ok) {
                const msg = (data.message || '').toLowerCase();
                if (res.status === 422 && msg.includes('expired')) {
                    document.getElementById('resendEmail').value = email;
                    showSection('expired');
                } else if (res.status === 422) {
                    showSection('used');
                } else {
                    showAlert(data.message || 'Something went wrong. Please try again.');
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }
                return;
            }

            localStorage.setItem('member_token', data.token);
            localStorage.setItem('member_user', JSON.stringify(data.user));
            showSection('success');
            setTimeout(() => { window.location.href = appUrl('/dashboard'); }, 1800);
        } catch {
            showAlert('Network error. Please check your connection.');
            btn.classList.remove('loading');
            btn.disabled = false;
        }
    });

    document.getElementById('btnResend').addEventListener('click', async () => {
        hideAlert();
        const email = document.getElementById('resendEmail').value.trim();
        if (!email) {
            showAlert('Please enter your email address.');
            return;
        }

        const btn = document.getElementById('btnResend');
        btn.classList.add('loading');
        btn.disabled = true;

        try {
            await fetch(`${API_BASE}/auth/request-password-reset`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email }),
            });
            showAlert('If an account exists, a new password link has been sent to your email.', 'success');
        } catch {
            showAlert('Failed to send. Please contact admin.');
        } finally {
            btn.classList.remove('loading');
            btn.disabled = false;
        }
    });

    validateTokenOnLoad();
</script>
</body>
</html>
