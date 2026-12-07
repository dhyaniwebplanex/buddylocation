{{--
  REMOVE LATER: Form Size Lab sample only.
  Delete this file + the "REMOVE LATER — Form Size Lab" block in admin/routes/web.php
--}}
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Form Size Lab | Buddy Location Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/app-tokens.css">
    <style>
        /* =====================================================================
           Form Size Lab — sample only. Does NOT change production forms.
           Each .size-variant sets --lab-* tokens; later global apply can copy
           the winning token set into app-shell.css (.modal-field rules).
           ===================================================================== */

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-primary);
            background: var(--surface);
            color: var(--foreground);
            min-height: 100vh;
        }

        .lab-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: var(--navy);
            border-bottom: 1px solid rgba(197, 160, 89, 0.25);
            padding: 14px 24px 12px;
        }

        .lab-header-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .lab-brand {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .lab-brand h1 {
            font-size: 18px;
            font-weight: 700;
            color: #f9fafb;
            letter-spacing: -0.01em;
        }

        .lab-brand p {
            font-size: 12px;
            color: #9ca3af;
            max-width: 640px;
            line-height: 1.45;
        }

        .lab-brand strong { color: var(--gold); }

        .lab-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .lab-chip {
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 999px;
            background: rgba(197, 160, 89, 0.15);
            color: #e8d5a8;
            border: 1px solid rgba(197, 160, 89, 0.35);
        }

        .lab-chip--muted {
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            border-color: #374151;
        }

        .lab-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .lab-tab {
            appearance: none;
            border: 1px solid #374151;
            background: #111827;
            color: #d1d5db;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s, color 0.15s;
        }

        .lab-tab:hover {
            border-color: var(--gold);
            color: #f9fafb;
        }

        .lab-tab.is-active {
            background: rgba(197, 160, 89, 0.18);
            border-color: var(--gold);
            color: #fbbf24;
        }

        .lab-tab small {
            display: block;
            font-size: 10px;
            font-weight: 500;
            opacity: 0.75;
            margin-top: 2px;
        }

        /* Match real admin shell: .admin-content { padding: 24px 28px 60px; max-width: 100% }
           — no artificial max-width so form width matches Edit Member on the same viewport. */
        .lab-main {
            width: 100%;
            max-width: 100%;
            padding: 24px 28px 60px;
            margin: 0;
            box-sizing: border-box;
        }

        .lab-shell-note {
            font-size: 11px;
            color: var(--muted-foreground);
            margin: -6px 0 14px;
            line-height: 1.4;
        }

        .lab-shell-note code {
            font-size: 10px;
            color: var(--gold);
            background: rgba(197, 160, 89, 0.12);
            padding: 1px 6px;
            border-radius: 4px;
        }

        /* Same chrome as #memberFormPage */
        .lab-form-toolbar {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .lab-form-back {
            height: 38px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--background);
            color: var(--foreground);
            font-size: 13px;
            font-weight: 600;
            cursor: default;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .lab-page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--foreground);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .lab-page-title i { color: var(--gold); }

        .lab-research {
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 12px;
            color: var(--muted-foreground);
            line-height: 1.55;
        }

        .lab-research h2 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gold);
            margin-bottom: 6px;
        }

        .lab-research ul {
            margin-left: 18px;
        }

        .lab-panels {
            display: grid;
            gap: 18px;
        }

        .lab-panels[data-mode="single"] .size-variant:not(.is-visible) {
            display: none;
        }

        .lab-panels[data-mode="compare"] {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        @media (max-width: 1100px) {
            .lab-panels[data-mode="compare"] {
                grid-template-columns: 1fr;
            }
        }

        /* ----- Size tokens per variant ----- */
        .size-variant {
            --lab-label-size: 12px;
            --lab-label-mb: 5px;
            --lab-input-h: 40px;
            --lab-input-fs: 13px;
            --lab-input-px: 12px;
            --lab-icon-size: 13px;
            --lab-icon-left: 12px;
            --lab-icon-pad: 36px;
            --lab-textarea-min-h: 80px;
            --lab-textarea-py: 10px;
            --lab-field-gap: 14px;
            --lab-section-fs: 13px;
            --lab-section-mb: 12px;
            --lab-btn-h: 38px;
            --lab-btn-fs: 13px;
            --lab-btn-px: 20px;
            --lab-hint-fs: 11px;
            --lab-radius: 6px;

            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.25);
        }

        .size-variant[data-style="a"] {
            /* Current Delight baseline */
            --lab-label-size: 12px;
            --lab-input-h: 40px;
            --lab-input-fs: 13px;
            --lab-icon-size: 13px;
            --lab-btn-h: 38px;
            --lab-btn-fs: 13px;
        }

        .size-variant[data-style="b"] {
            /* Comfort — WCAG AAA / Apple 44px floor */
            --lab-label-size: 13px;
            --lab-label-mb: 6px;
            --lab-input-h: 46px;
            --lab-input-fs: 14px;
            --lab-input-px: 14px;
            --lab-icon-size: 14px;
            --lab-icon-left: 14px;
            --lab-icon-pad: 40px;
            --lab-textarea-min-h: 92px;
            --lab-textarea-py: 12px;
            --lab-field-gap: 16px;
            --lab-section-fs: 13px;
            --lab-btn-h: 44px;
            --lab-btn-fs: 14px;
            --lab-btn-px: 22px;
            --lab-hint-fs: 12px;
        }

        .size-variant[data-style="c"] {
            /* Rainstream-like — Material default / SaaS friendly */
            --lab-label-size: 13px;
            --lab-label-mb: 7px;
            --lab-input-h: 54px;
            --lab-input-fs: 15px;
            --lab-input-px: 16px;
            --lab-icon-size: 15px;
            --lab-icon-left: 16px;
            --lab-icon-pad: 44px;
            --lab-textarea-min-h: 104px;
            --lab-textarea-py: 14px;
            --lab-field-gap: 18px;
            --lab-section-fs: 14px;
            --lab-section-mb: 14px;
            --lab-btn-h: 48px;
            --lab-btn-fs: 15px;
            --lab-btn-px: 24px;
            --lab-hint-fs: 12px;
            --lab-radius: 8px;
        }

        .size-variant[data-style="d"] {
            /* XL — spacious / touch-first */
            --lab-label-size: 14px;
            --lab-label-mb: 8px;
            --lab-input-h: 60px;
            --lab-input-fs: 16px;
            --lab-input-px: 18px;
            --lab-icon-size: 16px;
            --lab-icon-left: 18px;
            --lab-icon-pad: 48px;
            --lab-textarea-min-h: 120px;
            --lab-textarea-py: 16px;
            --lab-field-gap: 20px;
            --lab-section-fs: 14px;
            --lab-section-mb: 16px;
            --lab-btn-h: 52px;
            --lab-btn-fs: 16px;
            --lab-btn-px: 26px;
            --lab-hint-fs: 13px;
            --lab-radius: 8px;
        }

        .variant-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 18px;
            background: #111827;
            border-bottom: 1px solid var(--border);
        }

        .variant-banner h3 {
            font-size: 14px;
            font-weight: 700;
            color: #f9fafb;
        }

        .variant-banner .specs {
            font-size: 11px;
            color: #9ca3af;
            font-variant-numeric: tabular-nums;
        }

        .variant-banner .recommend {
            font-size: 11px;
            font-weight: 700;
            color: #091123;
            background: var(--gold);
            padding: 3px 8px;
            border-radius: 4px;
        }

        /* Match .booking-form-card padding on real Edit Member page */
        .variant-body {
            padding: 22px 24px 24px;
        }

        .admin-form-section-title {
            font-weight: 700;
            font-size: var(--lab-section-fs);
            color: #f3f4f6;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: var(--lab-section-mb);
            border-bottom: 1px solid var(--border);
            padding-bottom: 6px;
        }

        .admin-form-section-title i {
            color: var(--gold);
            margin-right: 6px;
        }

        /* Same as .admin-form-page .modal-form-grid on production */
        .modal-form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: var(--lab-field-gap);
            margin-bottom: 20px;
        }

        .modal-form-grid .full-width {
            grid-column: 1 / -1;
        }

        @media (max-width: 1100px) {
            .modal-form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .modal-form-grid {
                grid-template-columns: 1fr;
            }
        }

        .modal-field label:not(.sr-only) {
            display: block;
            font-size: var(--lab-label-size);
            font-weight: 600;
            color: var(--foreground);
            margin-bottom: var(--lab-label-mb);
        }

        .sr-only {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip: rect(0, 0, 0, 0) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap > .input-icon {
            position: absolute;
            left: var(--lab-icon-left);
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-foreground);
            font-size: var(--lab-icon-size);
            pointer-events: none;
            z-index: 1;
        }

        .input-icon-wrap--textarea > .input-icon {
            top: var(--lab-textarea-py);
            transform: none;
        }

        .modal-field input,
        .modal-field select,
        .modal-field textarea {
            width: 100%;
            padding: 0 var(--lab-input-px);
            border: 1px solid var(--border);
            border-radius: var(--lab-radius);
            font-size: var(--lab-input-fs);
            color: var(--foreground);
            background: var(--background);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }

        .modal-field input,
        .modal-field select {
            height: var(--lab-input-h);
        }

        .modal-field textarea {
            padding: var(--lab-textarea-py) var(--lab-input-px);
            min-height: var(--lab-textarea-min-h);
            resize: vertical;
        }

        .input-icon-wrap input,
        .input-icon-wrap select,
        .input-icon-wrap textarea {
            padding-left: var(--lab-icon-pad);
        }

        .input-icon-wrap select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: calc(var(--lab-icon-pad) - 4px);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12' fill='none'%3E%3Cpath d='M2.5 4.5L6 8L9.5 4.5' stroke='%239ca3af' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 12px 12px;
            color: var(--foreground);
            cursor: pointer;
        }

        .modal-field input:focus,
        .modal-field select:focus,
        .modal-field textarea:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(196, 151, 90, 0.25);
        }

        .modal-field input[type="file"] {
            height: auto;
            min-height: var(--lab-input-h);
            padding: 10px var(--lab-input-px);
            cursor: pointer;
            color: var(--muted-foreground);
        }

        .modal-field input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #111827;
            color: var(--foreground);
            font-size: var(--lab-hint-fs);
            font-weight: 600;
            cursor: pointer;
        }

        .field-hint {
            display: block;
            margin-top: 6px;
            font-size: var(--lab-hint-fs);
            color: var(--muted-foreground);
            line-height: 1.4;
        }

        .booking-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .btn-modal-cancel {
            padding: 0 var(--lab-btn-px);
            height: var(--lab-btn-h);
            border: 1px solid #374151;
            border-radius: var(--lab-radius);
            background: #1f2937;
            color: #cbd5e1;
            font-size: var(--lab-btn-fs);
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-modal-cancel:hover {
            background: #374151;
            color: #f9fafc;
        }

        .btn-modal-submit {
            padding: 0 var(--lab-btn-px);
            height: var(--lab-btn-h);
            border: none;
            border-radius: var(--lab-radius);
            background: #c5a059;
            color: #091123;
            font-size: var(--lab-btn-fs);
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-modal-submit:hover {
            background: #d4b06a;
        }

        .token-dump {
            margin-top: 14px;
            padding: 10px 12px;
            background: #0b0f19;
            border: 1px dashed #374151;
            border-radius: 8px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            color: #9ca3af;
            line-height: 1.5;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <header class="lab-header">
        <div class="lab-header-top">
            <div class="lab-brand">
                <h1>Form Size Lab</h1>
                <p>
                    Visual approval page for admin form control sizing.
                    Same Member-like form, four density scales — <strong>production forms are unchanged</strong>.
                    Pick a style, then we can apply its CSS variables site-wide.
                </p>
            </div>
            <div class="lab-meta">
                <span class="lab-chip">Sample only</span>
                <span class="lab-chip lab-chip--muted">No auth required</span>
                <span class="lab-chip lab-chip--muted">Dark theme</span>
            </div>
        </div>
        <nav class="lab-tabs" role="tablist" aria-label="Form size variants">
            <button type="button" class="lab-tab is-active" data-view="a" role="tab" aria-selected="true">
                A – Current<small>40px · 13px</small>
            </button>
            <button type="button" class="lab-tab" data-view="b" role="tab" aria-selected="false">
                B – Comfort<small>46px · 14px</small>
            </button>
            <button type="button" class="lab-tab" data-view="c" role="tab" aria-selected="false">
                C – Rainstream-like<small>54px · 15px</small>
            </button>
            <button type="button" class="lab-tab" data-view="d" role="tab" aria-selected="false">
                D – XL<small>60px · 16px</small>
            </button>
            <button type="button" class="lab-tab" data-view="compare" role="tab" aria-selected="false">
                Compare all<small>2×2 grid</small>
            </button>
        </nav>
    </header>

    <main class="lab-main">
        <p class="lab-shell-note">
            Form width matches live admin: <code>.admin-content</code> padding <code>24px 28px</code>, full viewport width (no max-width). Same 3-column grid as Edit Member.
        </p>

        <aside class="lab-research">
            <h2>Sizing research (why these numbers)</h2>
            <ul>
                <li><strong>WCAG 2.5.5 (AAA)</strong> / Apple HIG: interactive targets ≈ <strong>44×44px</strong>. WCAG 2.5.8 AA floor is only 24px — too small for comfortable admin UX.</li>
                <li><strong>Material Design</strong>: default touch targets <strong>48×48dp</strong>; density tools step height by 4dp. Focused forms should not use “compact” density.</li>
                <li><strong>Modern web guidance</strong>: inputs ≥ <strong>48px</strong> height; field text ≥ <strong>16px</strong> on touch devices (prevents iOS Safari zoom). Desktop SaaS often lands at <strong>44–56px / 14–16px</strong>.</li>
                <li><strong>Recommended default for Buddy:</strong> Style <strong>C (54px / 15px)</strong> — closest to Webplanex's friendlier feel, meets Material/WCAG comfort without XL sprawl on dense admin screens. Style B is the safe mid fallback.</li>
            </ul>
        </aside>

        <div class="lab-panels" data-mode="single" id="labPanels">
            @php
                $variants = [
                    'a' => [
                        'title' => 'A – Current (baseline)',
                        'specs' => 'height 40px · font 13px · label 12px · icon 13px · btn 38px',
                        'tokens' => "--lab-input-h: 40px;\n--lab-input-fs: 13px;\n--lab-label-size: 12px;\n--lab-icon-size: 13px;\n--lab-btn-h: 38px;",
                        'recommend' => false,
                    ],
                    'b' => [
                        'title' => 'B – Comfort',
                        'specs' => 'height 46px · font 14px · label 13px · icon 14px · btn 44px',
                        'tokens' => "--lab-input-h: 46px;\n--lab-input-fs: 14px;\n--lab-label-size: 13px;\n--lab-icon-size: 14px;\n--lab-btn-h: 44px;",
                        'recommend' => false,
                    ],
                    'c' => [
                        'title' => 'C – Rainstream-like',
                        'specs' => 'height 54px · font 15px · label 13px · icon 15px · btn 48px',
                        'tokens' => "--lab-input-h: 54px;\n--lab-input-fs: 15px;\n--lab-label-size: 13px;\n--lab-icon-size: 15px;\n--lab-btn-h: 48px;",
                        'recommend' => true,
                    ],
                    'd' => [
                        'title' => 'D – XL',
                        'specs' => 'height 60px · font 16px · label 14px · icon 16px · btn 52px',
                        'tokens' => "--lab-input-h: 60px;\n--lab-input-fs: 16px;\n--lab-label-size: 14px;\n--lab-icon-size: 16px;\n--lab-btn-h: 52px;",
                        'recommend' => false,
                    ],
                ];
            @endphp

            @foreach ($variants as $key => $meta)
                <section
                    class="size-variant {{ $key === 'a' ? 'is-visible' : '' }}"
                    data-style="{{ $key }}"
                    data-variant="{{ $key }}"
                    aria-label="{{ $meta['title'] }}"
                >
                    <div class="variant-banner">
                        <div>
                            <h3>{{ $meta['title'] }}</h3>
                            <div class="specs">{{ $meta['specs'] }}</div>
                        </div>
                        @if ($meta['recommend'])
                            <span class="recommend">Recommended</span>
                        @endif
                    </div>

                    <div class="variant-body admin-form-page">
                        <div class="lab-form-toolbar">
                            <button type="button" class="lab-form-back" tabindex="-1">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </button>
                            <h2 class="lab-page-title"><i class="fa-solid fa-user-pen"></i> Edit Member Details</h2>
                        </div>

                        <form onsubmit="event.preventDefault(); alert('Sample only — Style {{ strtoupper($key) }} not submitted.');">
                            <div class="admin-form-section-title">
                                <i class="fa-solid fa-id-card"></i> Member Contact Details
                            </div>
                            <div class="modal-form-grid">
                                <div class="modal-field full-width">
                                    <label class="sr-only" for="lab-{{ $key }}-name">Full / Business Name</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-user input-icon" aria-hidden="true"></i>
                                        <input type="text" id="lab-{{ $key }}-name" placeholder="Full / Business Name" value="Rain Test" autocomplete="off">
                                    </div>
                                </div>
                                <div class="modal-field">
                                    <label class="sr-only" for="lab-{{ $key }}-email">Email Address</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-envelope input-icon" aria-hidden="true"></i>
                                        <input type="email" id="lab-{{ $key }}-email" placeholder="Email Address" value="sagartest1@rainstreamweb.com" autocomplete="off">
                                    </div>
                                </div>
                                <div class="modal-field">
                                    <label class="sr-only" for="lab-{{ $key }}-phone">Phone Number</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-phone input-icon" aria-hidden="true"></i>
                                        <input type="tel" id="lab-{{ $key }}-phone" placeholder="Phone Number" value="1234567891" autocomplete="off">
                                    </div>
                                </div>
                                <div class="modal-field">
                                    <label class="sr-only" for="lab-{{ $key }}-gstin">GSTIN</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-receipt input-icon" aria-hidden="true"></i>
                                        <input type="text" id="lab-{{ $key }}-gstin" maxlength="15" placeholder="GSTIN (optional)" style="text-transform:uppercase;" autocomplete="off">
                                    </div>
                                </div>
                                <div class="modal-field full-width">
                                    <label class="sr-only" for="lab-{{ $key }}-address">Billing address</label>
                                    <div class="input-icon-wrap input-icon-wrap--textarea">
                                        <i class="fa-solid fa-location-dot input-icon" aria-hidden="true"></i>
                                        <textarea id="lab-{{ $key }}-address" rows="2" placeholder="Billing address (for rent invoices)">Billing address</textarea>
                                    </div>
                                </div>
                                <div class="modal-field full-width">
                                    <label class="sr-only" for="lab-{{ $key }}-type">User Type</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-building-user input-icon" aria-hidden="true"></i>
                                        <select id="lab-{{ $key }}-type" aria-label="User Type">
                                            <option value="individual" selected>Individual User</option>
                                            <option value="business">Business Account</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-form-section-title">
                                <i class="fa-solid fa-chair"></i> Desk Assignment &amp; ID Verification
                            </div>
                            <div class="modal-form-grid">
                                <div class="modal-field full-width">
                                    <label class="sr-only" for="lab-{{ $key }}-desk">Desk Number</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-chair input-icon" aria-hidden="true"></i>
                                        <input type="text" id="lab-{{ $key }}-desk" placeholder="Desk Number" value="" autocomplete="off">
                                    </div>
                                </div>
                                <div class="modal-field">
                                    <label class="sr-only" for="lab-{{ $key }}-aadhar">Aadhar Card</label>
                                    <input type="file" id="lab-{{ $key }}-aadhar" accept=".pdf,.png,.jpg,.jpeg" aria-label="Upload Aadhar Card">
                                    <span class="field-hint">Aadhar Card</span>
                                </div>
                                <div class="modal-field">
                                    <label class="sr-only" for="lab-{{ $key }}-pan">PAN Card</label>
                                    <input type="file" id="lab-{{ $key }}-pan" accept=".pdf,.png,.jpg,.jpeg" aria-label="Upload PAN Card">
                                    <span class="field-hint">PAN Card</span>
                                </div>
                            </div>

                            <div class="booking-form-actions">
                                <button class="btn-modal-cancel" type="button">Cancel</button>
                                <button type="submit" class="btn-modal-submit">
                                    <i class="fa-solid fa-lock"></i> Save Member Changes
                                </button>
                            </div>
                        </form>

                        <div class="token-dump">/* Copy if approved — Style {{ strtoupper($key) }} */
{{ $meta['tokens'] }}</div>
                    </div>
                </section>
            @endforeach
        </div>
    </main>

    <script>
        (function () {
            const panels = document.getElementById('labPanels');
            const tabs = document.querySelectorAll('.lab-tab');
            const variants = document.querySelectorAll('.size-variant');

            function show(view) {
                tabs.forEach(function (tab) {
                    const active = tab.getAttribute('data-view') === view;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                if (view === 'compare') {
                    panels.setAttribute('data-mode', 'compare');
                    variants.forEach(function (v) { v.classList.add('is-visible'); });
                    return;
                }

                panels.setAttribute('data-mode', 'single');
                variants.forEach(function (v) {
                    v.classList.toggle('is-visible', v.getAttribute('data-variant') === view);
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    show(tab.getAttribute('data-view'));
                });
            });
        })();
    </script>
</body>
</html>
