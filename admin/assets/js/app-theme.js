/**
 * Shared theme + live clock for admin and client portals.
 * Admin and member portals may force light-only (forceLight) for indigo kit parity.
 * Member uses member_theme + forceLight; portals are not mirrored unless writeKeys includes both.
 */
(function (global) {
    'use strict';

    const AppTheme = {
        storageKey: 'admin_theme',
        toggleBtnId: 'themeToggleBtn',
        forceLight: false,
        writeKeys: null,

        init(opts) {
            opts = opts || {};
            if (opts.storageKey) this.storageKey = opts.storageKey;
            if (opts.toggleBtnId) this.toggleBtnId = opts.toggleBtnId;
            this.forceLight = !!opts.forceLight;
            if (Array.isArray(opts.writeKeys) && opts.writeKeys.length) {
                this.writeKeys = opts.writeKeys.slice();
            } else if (this.forceLight) {
                this.writeKeys = [this.storageKey || 'admin_theme'];
            } else {
                // Legacy default: keep both keys in sync for client portal toggles
                this.writeKeys = ['admin_theme', 'member_theme'];
            }

            const saved = this.forceLight ? 'light' : this.getStoredTheme();
            this.applyTheme(saved, { skipStore: !this.forceLight });
            if (this.forceLight) {
                this.persist('light');
            }

            global.toggleTheme = () => this.toggle();
            global.updateThemeUI = (theme) => this.updateThemeUI(theme);

            return this;
        },

        getStoredTheme() {
            try {
                return localStorage.getItem(this.storageKey) || 'light';
            } catch (e) {
                return 'light';
            }
        },

        persist(theme) {
            try {
                const keys = this.writeKeys || [this.storageKey];
                keys.forEach((k) => localStorage.setItem(k, theme));
            } catch (e) { /* ignore */ }
        },

        applyTheme(theme, opts) {
            opts = opts || {};
            let next = theme === 'dark' ? 'dark' : 'light';
            if (this.forceLight) next = 'light';
            if (document.body) {
                document.body.setAttribute('data-theme', next);
            }
            document.documentElement.setAttribute('data-theme', next);
            if (!opts.skipStore) {
                this.persist(next);
            }
            this.updateThemeUI(next);
            return next;
        },

        toggle() {
            if (this.forceLight) {
                return this.applyTheme('light');
            }
            const current = (document.body && document.body.getAttribute('data-theme'))
                || document.documentElement.getAttribute('data-theme')
                || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            return this.applyTheme(next);
        },

        updateThemeUI(theme) {
            const btn = document.getElementById(this.toggleBtnId);
            if (!btn) return;
            if (theme === 'dark') {
                btn.innerHTML = '<i class="fa-solid fa-sun"></i> <span>Light Mode</span>';
            } else {
                btn.innerHTML = '<i class="fa-solid fa-moon"></i> <span>Dark Mode</span>';
            }
        },

        startLiveClock(elId) {
            const id = elId || 'liveClock';
            const tick = () => {
                const el = document.getElementById(id);
                if (!el) return;
                const now = new Date();
                const datePart = now.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
                const timePart = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                el.innerText = `${datePart}, ${timePart}`;
            };
            tick();
            setInterval(tick, 1000);
            return tick;
        }
    };

    global.AppTheme = AppTheme;
})(typeof window !== 'undefined' ? window : this);
