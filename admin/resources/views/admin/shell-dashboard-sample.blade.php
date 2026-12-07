<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Shell Sample | Buddy Location</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ $appBase }}/admin-shell-design/css/sample-theme.css">
    <link rel="stylesheet" href="{{ $appBase }}/admin-shell-design/css/sample-components.css">
    <link rel="stylesheet" href="{{ $appBase }}/admin-shell-design/css/sample-shell.css">
    <meta name="admin-shell-design-brand" content="--brand:#4F46E5">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('admin_theme') || 'light';
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
    {{-- Accent FOUC boot: apply stored ramp before first paint when possible --}}
    <script src="{{ $appBase }}/admin-shell-design/js/sample-accent.js"></script>
    <script>
        (function () {
            try {
                if (window.SampleAccent) {
                    document.addEventListener('DOMContentLoaded', function () {
                        SampleAccent.bootFromStorage();
                    });
                    // Also try immediately if body already parsed (deferred body)
                }
            } catch (e) {}
        })();
    </script>
</head>
<body class="admin-app admin-shell-sample" data-theme="light" data-accent="#4F46E5">
<script>
    try {
        document.body.setAttribute('data-theme', localStorage.getItem('admin_theme') || 'light');
        if (window.SampleAccent) SampleAccent.bootFromStorage();
    } catch (e) {}
</script>

@include('admin-shell-design.dashboard')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js" defer></script>
<script src="{{ $appBase }}/admin-shell-design/js/sample-charts.js" defer></script>
<script src="{{ $appBase }}/admin-shell-design/js/sample-shell.js" defer></script>
</body>
</html>

