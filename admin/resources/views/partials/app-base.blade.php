{{--
    Base-path shim.  Include in <head> BEFORE any other script.

    The app is mounted under a sub-folder (https://buddylocation.com/admin), so a
    root-relative URL such as "/login" must become "/admin/login" in the browser.
    All page-level routing code (SPA tabs, redirects) keeps using APP-RELATIVE paths
    ("/enquiries", "/dashboard") and goes through these helpers:

        APP_BASE         "/admin"   (empty string when served from a domain root, e.g. `artisan serve`)
        appUrl('/x')     "/admin/x" - app path  -> browser URL (use for hrefs, redirects, window.open)
        appPath()        location.pathname with the base removed ("/", "/enquiries", "/members/3/edit")
        history.pushState / replaceState accept app-relative URLs and add the base automatically.
--}}
<script>
    (function (w) {
        var base = @json($appBase ?? '');
        base = String(base || '').replace(/\/+$/, '');
        w.APP_BASE = base;

        w.appUrl = function (p) {
            p = String(p == null ? '' : p);
            if (!base) return p;
            if (p === '') return base + '/';
            if (/^[a-z][a-z0-9+.\-]*:/i.test(p) || p.indexOf('//') === 0 || p.charAt(0) !== '/') return p;
            if (p === base || p.indexOf(base + '/') === 0 || p.indexOf(base + '?') === 0) return p; // already prefixed
            return base + p;
        };

        w.appPath = function () {
            var p = w.location.pathname;
            if (base && (p === base || p.indexOf(base + '/') === 0)) p = p.slice(base.length);
            return p === '' ? '/' : p;
        };

        ['pushState', 'replaceState'].forEach(function (m) {
            var orig = w.history[m];
            if (typeof orig !== 'function') return;
            w.history[m] = function (state, title, url) {
                if (typeof url === 'string' && url.charAt(0) === '/' && url.indexOf('//') !== 0) url = w.appUrl(url);
                return orig.call(this, state, title, url);
            };
        });
    })(window);
</script>
