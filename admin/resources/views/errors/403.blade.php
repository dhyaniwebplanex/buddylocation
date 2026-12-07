<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Access Forbidden | Buddy Location</title>
  <link rel="shortcut icon" href="{{ $appBase }}/assets/images/logo/favicon.svg" type="image/x-icon">
  <style>
    :root {
      --navy: #091123;
      --gold: #c4975a;
      --muted: #737680;
      --bg: #f8f9fb;
      --white: #ffffff;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      font-family: Inter, ui-sans-serif, system-ui, sans-serif;
      color: var(--navy);
      background:
        radial-gradient(ellipse at top, rgba(196, 151, 90, 0.12), transparent 55%),
        linear-gradient(180deg, var(--bg) 0%, var(--white) 100%);
    }

    .error {
      width: 100%;
      max-width: 480px;
      text-align: center;
    }

    .brand {
      margin: 0 0 28px;
      font-size: 0.8125rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--gold);
    }

    .code {
      margin: 0;
      font-size: clamp(4rem, 14vw, 6rem);
      font-weight: 700;
      line-height: 1;
      color: var(--navy);
    }

    h1 {
      margin: 16px 0 8px;
      font-size: 1.5rem;
      font-weight: 600;
      line-height: 1.3;
    }

    p {
      margin: 0 0 28px;
      font-size: 1rem;
      line-height: 1.6;
      color: var(--muted);
    }

    a {
      display: inline-block;
      padding: 12px 22px;
      font-size: 0.9375rem;
      font-weight: 600;
      text-decoration: none;
      color: var(--navy);
      background: var(--gold);
      border-radius: 0.5rem;
    }

    a:hover,
    a:focus-visible {
      filter: brightness(0.95);
    }
  </style>
</head>
<body>
  <main class="error">
    <p class="brand">Buddy Location</p>
    <p class="code" aria-hidden="true">403</p>
    <h1>Access forbidden</h1>
    <p>{{ $exception->getMessage() ?: 'You do not have permission to access this resource.' }}</p>
    <a href="{{ $appBase ?? '' }}/login">Go to login page</a>
  </main>
</body>
</html>
