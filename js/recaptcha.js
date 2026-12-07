(function () {
    var scriptPromise = null;
    var configPromise = null;

    function apiBase() {
        return (window.DC_API_BASE || '').replace(/\/$/, '');
    }

    function fetchConfig() {
        if (configPromise) return configPromise;

        configPromise = fetch(apiBase() + '/api/v1/public-config', {
            method: 'GET',
            credentials: 'omit',
            headers: { Accept: 'application/json' },
        })
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Failed to load public config');
                }
                return res.json();
            })
            .then(function (data) {
                return {
                    enabled: !(data && data.recaptcha_enabled === false),
                    siteKey: (data && data.recaptcha_site_key) || '',
                };
            })
            .catch(function (err) {
                configPromise = null;
                throw err;
            });

        return configPromise;
    }

    function loadScript(siteKey) {
        if (window.grecaptcha && typeof window.grecaptcha.execute === 'function') {
            return Promise.resolve(siteKey);
        }
        if (scriptPromise) return scriptPromise;

        scriptPromise = new Promise(function (resolve, reject) {
            var existing = document.querySelector('script[data-dc-recaptcha]');
            if (existing) {
                existing.addEventListener('load', function () {
                    resolve(siteKey);
                });
                existing.addEventListener('error', function () {
                    scriptPromise = null;
                    reject(new Error('Failed to load reCAPTCHA script'));
                });
                return;
            }

            var script = document.createElement('script');
            script.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(siteKey);
            script.async = true;
            script.defer = true;
            script.setAttribute('data-dc-recaptcha', '1');
            script.onload = function () {
                resolve(siteKey);
            };
            script.onerror = function () {
                scriptPromise = null;
                reject(new Error('Failed to load reCAPTCHA script'));
            };
            document.head.appendChild(script);
        });

        return scriptPromise;
    }

    function waitForGrecaptcha() {
        return new Promise(function (resolve, reject) {
            if (!window.grecaptcha || typeof window.grecaptcha.ready !== 'function') {
                reject(new Error('reCAPTCHA is unavailable'));
                return;
            }
            window.grecaptcha.ready(function () {
                resolve();
            });
        });
    }

    window.DCRecaptcha = {
        getToken: function (action) {
            var act = action || 'contact';

            return fetchConfig().then(function (cfg) {
                // Local bypass: skip Google (no badge / no Invalid site key).
                if (!cfg.enabled) {
                    return 'local-bypass';
                }

                if (!cfg.siteKey) {
                    throw new Error('reCAPTCHA site key is not configured');
                }

                return loadScript(cfg.siteKey)
                    .then(function () {
                        return waitForGrecaptcha();
                    })
                    .then(function () {
                        return window.grecaptcha.execute(cfg.siteKey, { action: act });
                    });
            });
        },
    };
})();
