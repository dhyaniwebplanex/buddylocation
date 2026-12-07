<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.app-base')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Dashboard | Buddy Location</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-tokens.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-shell.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-data-table.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/ui-select.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/booking-calendar.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/admin-ds.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/admin-shell.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/ui-date-picker.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/ui-time-picker.css">
    <script>
        (function() {
            /* Admin DS is light-only — never boot dark (keeps shared client dark CSS inert here). */
            try {
                localStorage.setItem('admin_theme', 'light');
            } catch (e) {}
            document.documentElement.setAttribute('data-theme', 'light');
        })();
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background: var(--surface);
            color: var(--foreground);
            min-height: 100vh;
        }

        /* ===== LOGIN SCREEN ===== */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 100%);
            position: relative;
            overflow: hidden;
        }

        .login-page::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--brand-600, #4F46E5) 12%, transparent) 0%, transparent 70%);
            top: -200px;
            right: -200px;
        }

        .login-card {
            background: var(--background);
            border-radius: 14px;
            padding: 48px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .login-logo img {
            max-width: 180px;
            height: auto;
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 13px;
            color: var(--muted-foreground);
            margin-bottom: 32px;
        }

        .login-card .lock-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--brand-soft, rgba(79, 70, 229, 0.10));
            color: var(--brand-600, var(--gold));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 22px;
        }

        .login-card label {
            display: block;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--ink-800, var(--navy));
            margin-bottom: 6px;
        }

        .login-card input[type="password"],
        .login-card input[type="email"] {
            width: 100%;
            height: 48px;
            padding: 0 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 14px;
            outline: none;
            margin-bottom: 18px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-card input:focus {
            border-color: var(--brand-600, var(--navy));
            box-shadow: 0 0 0 2px color-mix(in srgb, var(--brand-600, #4F46E5) 30%, transparent);
        }

        .login-card .btn-login {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: var(--radius-sm);
            background: var(--brand-600, var(--navy));
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .login-card .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            background: var(--brand-700, var(--navy-2));
        }

        .login-card .btn-login:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--brand-600, #4F46E5) 35%, transparent);
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            margin-bottom: 16px;
            text-align: left;
            display: none;
        }


        /* ===== DASHBOARD WRAPPER ===== */
        .dashboard-wrapper {
            display: none;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
        }

        /* Header / page-title / btn-add / booking-form shell: /assets/css/app-shell.css */

        /* ===== METRIC STATS CARDS ===== */
        .stats-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 24px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            gap: 6px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-card .label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted-foreground);
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: 700;
            color: var(--navy);
        }

        .stat-card.new .value {
            color: #2563eb;
        }

        .stat-card.progress .value {
            color: #d97706;
        }

        .stat-card.converted .value {
            color: #16a34a;
        }

        /* TABS */
        .tabs-header {
            display: flex;
            gap: 24px;
            border-bottom: 2px solid var(--border);
            margin-bottom: 24px;
        }

        .tab-item {
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 600;
            color: var(--muted-foreground);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-item.active {
            color: var(--navy);
            border-bottom-color: var(--navy);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        .toolbar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .entries-badge {
            background: rgba(9, 17, 35, 0.06);
            color: var(--navy);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .toolbar-controls-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: var(--background);
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .filters-group {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-boxes {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            background: rgba(9, 17, 35, 0.03);
            padding: 8px 14px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .filter-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted-foreground);
        }

        select,
        input[type="date"],
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="password"] {
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            background: var(--background);
            color: var(--foreground);
            outline: none;
            transition: all 0.2s;
        }

        select:hover,
        input:hover {
            border-color: var(--gold);
        }

        select:focus,
        input:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(9, 17, 35, 0.1);
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-foreground);
            font-size: 13px;
        }

        .search-box input {
            width: 200px;
            padding-left: 36px;
        }

        /* .btn-add / primary CTAs: admin-ds.css (body.admin-app) */
        .btn-secondary-outline {
            /* sizing/hover: admin-ds.css; keep colour fallback for non-ds contexts */
            height: 38px;
            padding: 0 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--background);
            color: var(--foreground);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-secondary-outline:hover {
            border-color: var(--navy);
            color: var(--navy);
        }

        
        /* Transaction GST — single cohesive card (checkbox + GSTIN + preview) */
        .transaction-gst-block,
        .transaction-gst-card {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            gap: 0;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            overflow: hidden;
        }

        
        .transaction-gst-card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            padding: 8px 12px;
        }

        .transaction-gst-card-header label {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            cursor: pointer;
            font-weight: 500;
            margin: 0;
            color: var(--foreground);
        }

        .transaction-gst-card-body {
            display: none;
            flex-direction: column;
            gap: 6px;
            padding: 8px 12px 10px;
            border-top: 1px solid var(--border);
        }

        .transaction-gst-card-body.is-open {
            display: flex;
        }

        .transaction-gst-card-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 8px 12px;
        }

        .transaction-gst-card-row .modal-field {
            flex: 0 0 auto;
            width: 100%;
            max-width: 16rem;
            min-width: 0;
            margin: 0;
        }

        #transactionBuyerGstinField {
            flex: 0 0 calc((100% - 24px) / 3);
            width: auto;
            max-width: none;
            min-width: 0;
        }

        #transactionBuyerGstinField .input-icon-wrap input {
            padding-left: 18px;
        }

        .gst-preview-box {
            display: none;
            flex: 1 1 0;
            min-width: 0;
            padding: 8px 12px;
            margin: 0;
            border-radius: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            color: var(--muted-foreground);
            font-size: 12px;
            line-height: 1.45;
        }

        
        .gst-preview-box > strong {
            color: var(--foreground);
            font-weight: 600;
        }

        
        .gst-preview-box .gst-preview-billto {
            display: block;
            margin-top: 2px;
            font-size: 11px;
            color: var(--muted-foreground);
        }

        .gst-preview-box .gst-preview-metrics {
            display: block;
            margin-top: 2px;
            color: var(--muted-foreground);
        }

        .gst-preview-box .gst-preview-metrics .gst-preview-total {
            color: var(--gold);
            font-weight: 600;
        }

        .tx-amount-cell {
            display: inline-flex;
            flex-direction: column;
            align-items: flex-start;
            line-height: 1.35;
        }

        .tx-amount-base {
            font-weight: 500;
            color: var(--foreground);
            white-space: nowrap;
        }

        .tx-gst-breakdown {
            display: flex;
            flex-direction: column;
            margin-top: 3px;
            font-size: 11px;
            line-height: 1.35;
        }

        .tx-gst-amount {
            color: var(--muted-foreground);
            white-space: nowrap;
        }

        .tx-gst-total {
            font-weight: 600;
            color: var(--gold-dark);
            white-space: nowrap;
        }

        
        @media (max-width: 640px) {
            .transaction-gst-card-row {
                flex-direction: column;
                gap: 6px;
            }

            .transaction-gst-card-row .modal-field,
            #transactionBuyerGstinField,
            .gst-preview-box {
                flex: 1 1 auto;
                width: 100%;
                max-width: none;
            }
        }

        #transactionFormPage .modal-field {
            align-self: start;
        }

        #transactionFormPage .modal-field .field-error {
            display: block;
            min-height: 1.1em;
            visibility: hidden;
        }

        #transactionFormPage .modal-field.is-invalid .field-error {
            visibility: visible;
        }

        /* Empty date overlays + .member-gst-check: admin-ds.css (.ds-form-page system) */
        .member-gst-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .member-gst-check input[type="checkbox"] {
            width: auto;
            margin: 0;
        }

        /* ===== FULL-PAGE BOOKING FORM ===== */
        .booking-form-page,
        .admin-form-page {
            display: none;
        }

        .booking-form-page.is-open,
        .admin-form-page.is-open {
            display: block;
        }

        .booking-form-page .modal-form-grid,
        .admin-form-page .modal-form-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        @media (max-width: 1100px) {
            .booking-form-page .modal-form-grid,
            .admin-form-page .modal-form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .booking-form-page .modal-form-grid,
            .admin-form-page .modal-form-grid {
                grid-template-columns: 1fr;
            }
        }

        .admin-form-page .modal-body {
            max-height: none;
            overflow: visible;
            padding: 0;
        }

        .admin-form-page .account-type-grid {
            margin-top: 4px;
        }

        .admin-form-toolbar-extra {
            margin-left: auto;
        }

        .booking-form-toolbar {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        /* .booking-form-card kit chrome: admin-ds.css (.ds-form-page .booking-form-card) */
        .booking-form-card {
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: var(--radius-card, 16px);
            box-shadow: var(--shadow-card, var(--shadow-sm));
            padding: 24px;
        }

        .booking-form-page .cal-picker-container {
            width: 100%;
            max-width: none;
        }

        .booking-form-error {
            display: none;
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            font-size: 13px;
        }


        .booking-availability-hint {
            display: none;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fffbeb;
            border: 1px solid #fef08a;
            font-size: 12px;
            color: #b45309;
        }


        /* Icon field sizing + validation chrome live in app-shell.css (D–XL tokens). */

        /* Footer actions kit dashed rule: admin-ds.css (.ds-form-page .booking-form-actions) */
        .booking-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px dashed rgba(145, 158, 171, 0.32);
        }

        
        
        
        /* Inside-label fields + shared date field */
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

        .booking-form-page .modal-field > label.booking-cal-section-title {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted-foreground);
            margin-bottom: 10px;
        }

        .booking-form-page .input-icon-wrap select.is-empty,
        .admin-form-page .input-icon-wrap select.is-empty {
            color: var(--muted-foreground);
        }

        .booking-form-page .input-icon-wrap select:not(.is-empty),
        .admin-form-page .input-icon-wrap select:not(.is-empty) {
            color: var(--foreground);
        }

        /* Date-field chrome + 56px list heights live in admin-ds.css (.ds-list-shell / .ds-float-field).
           Do not pin filter dates to 36px here — that fights Design Kit parity. */

        /* .btn-danger sizing/hover: admin-ds.css (body.admin-app) */

        /* TABLE */
        .table-wrap {
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: visible;
            box-shadow: var(--shadow-sm);
            position: relative;
        }

        .table-wrap.has-open-select,
        .table-wrap:has(.ui-select.is-open) {
            overflow: visible !important;
        }

        .table-wrap tr:has(.ui-select.is-open) {
            position: relative;
            z-index: 30;
        }

        @media (max-width: 900px) {
            .table-wrap:not(.has-open-select):not(:has(.ui-select.is-open)) {
                overflow-x: auto;
            }
        }

        .table-wrap th:first-child { border-top-left-radius: 9px; }
        .table-wrap th:last-child { border-top-right-radius: 9px; }
        .table-wrap tr:last-child td:first-child { border-bottom-left-radius: 9px; }
        .table-wrap tr:last-child td:last-child { border-bottom-right-radius: 9px; }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }

        th {
            background: rgba(9, 17, 35, 0.02);
            color: var(--navy);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            white-space: nowrap;
        }

        th i {
            font-size: 11px;
            color: var(--muted-foreground);
            margin-left: 4px;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Status select (.select-status-dropdown / .ui-select--status): sizing + tones live in
           ui-select.css + admin-ds.css (Design Kit StatusSelect parity). */

        .filter-today-btn {
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--border);
            color: var(--foreground);
            background: var(--background);
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .filter-today-btn:hover {
            border-color: var(--navy);
            color: var(--navy);
            background: rgba(9, 17, 35, 0.04);
        }
        
        .desc-box {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 100%;
            min-width: 140px;
        }

        .desc-box textarea {
            width: 100%;
            height: 40px;
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 13px;
            resize: vertical;
        }

        .action-btns {
            display: inline-flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        #transactionsTableBody td:last-child,
        #bookingsTableBody td:last-child,
        #membersTableBody td:last-child {
            white-space: nowrap;
            vertical-align: middle;
            min-width: 140px;
        }

        /* PAGINATION */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            background: var(--background);
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--muted-foreground);
        }

        .page-btns {
            display: flex;
            gap: 6px;
        }

        .page-btn {
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--background);
            color: var(--navy);
            cursor: pointer;
            font-size: 13px;
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-btn.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        /* ===== LEGACY MATCHED MODALS ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(9, 17, 35, 0.65);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: var(--background);
            border-radius: 12px;
            width: 100%;
            max-width: 640px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalIn 0.22s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .modal-footer {
            flex-shrink: 0;
        }

        .modal-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .modal-header h2 i {
            color: var(--gold);
        }

        /* Baseline; kit chrome in admin-ds.css (SVG X, transparent until hover). */
        .modal-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            box-shadow: none;
            color: var(--muted-foreground);
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: color 0.15s, background 0.15s;
            line-height: 0;
            appearance: none;
            -webkit-appearance: none;
        }

        .modal-close svg {
            display: block;
            width: 18px;
            height: 18px;
            pointer-events: none;
        }

        .modal-close:hover {
            color: var(--foreground);
            background: var(--surface);
        }

        .modal-body {
            padding: 22px 24px 24px;
        }

        .modal-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .modal-form-grid .full-width {
            grid-column: 1 / -1;
        }

        .modal-field label:not(.ds-label-float):not(.modal-checkbox-label):not(.member-gst-check):not(.agr-checkbox-label) {
            display: block;
            font-weight: 600;
            color: var(--navy);
            /* size: app-shell D–XL under form/modal scopes; compact baseline elsewhere */
            font-size: 12px;
            margin-bottom: 5px;
        }

        .modal-field label .req {
            color: var(--danger);
            margin-left: 2px;
        }

        /* Colour/layout only — heights/fonts for forms come from app-shell D–XL / admin-ds float scopes.
           Exclude checkbox/radio: same (0,3,1) specificity as kit `.ds-table-check` would stretch them
           to 100% width and the `background` shorthand resets repeat/size → purple check spam. */
        .modal-field input:not(.cal-helper-count):not(.ds-input):not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .modal-field select:not(.cal-helper-select):not(.cal-step-select):not(.ds-input),
        .modal-field textarea:not(.ds-textarea) {
            width: 100%;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--foreground);
            background: var(--background);
            outline: none;
            transition: border-color 0.2s;
        }

        /* Must follow the rule above and beat app-shell D–XL
           `.modal-field select:not(.cal-step-select):not(.cal-helper-select)` (0,4,1)
           which was wiping icon padding (Room/Mode text under icons). */
        .booking-form-page .modal-field .input-icon-wrap select:not(.cal-step-select):not(.cal-helper-select),
        .booking-form-page .modal-field .input-icon-wrap input:not([type="checkbox"]):not([type="radio"]):not(.cal-helper-count),
        .booking-form-page .modal-field .input-icon-wrap textarea,
        .admin-form-page .modal-field .input-icon-wrap select:not(.cal-step-select):not(.cal-helper-select),
        .admin-form-page .modal-field .input-icon-wrap input:not([type="checkbox"]):not([type="radio"]):not(.cal-helper-count),
        .admin-form-page .modal-field .input-icon-wrap textarea {
            padding-left: var(--form-icon-pad);
        }

        .booking-form-page .modal-field .input-icon-wrap select:not(.cal-step-select):not(.cal-helper-select),
        .admin-form-page .modal-field .input-icon-wrap select:not(.cal-step-select):not(.cal-helper-select) {
            padding-right: 36px;
        }

        .modal-field textarea {
            font-family: inherit;
            resize: vertical;
        }

        .modal-field input:not(.cal-helper-count):not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .modal-field select:not(.cal-helper-select):not(.cal-step-select):focus,
        .modal-field textarea:focus {
            border-color: var(--brand-600, var(--navy));
            box-shadow: 0 0 0 1px var(--brand-600, var(--navy));
        }

        .modal-field input[type="checkbox"],
        .modal-field input[type="radio"] {
            width: auto;
            height: auto;
            min-height: 0;
            padding: 0;
            border: none;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            accent-color: var(--navy);
        }

        .modal-field input[type="checkbox"]:focus,
        .modal-field input[type="radio"]:focus {
            border-color: transparent;
            box-shadow: none;
            outline: 2px solid var(--brand-600, var(--navy));
            outline-offset: 2px;
        }

        .modal-field--checkbox {
            grid-column: 1 / -1;
        }

        .modal-field label.modal-checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--foreground);
            cursor: pointer;
            margin-bottom: 0;
        }

        .modal-checkbox-label input[type="checkbox"],
        .modal-checkbox-label input[type="radio"] {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin: 0;
            cursor: pointer;
        }

        .modal-field-hint {
            font-size: 12px;
            color: var(--muted-foreground);
            margin-top: 6px;
            line-height: 1.4;
        }

        /* 2-STEP ACCOUNT MODAL CARDS */
        .account-type-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin: 12px 0 8px;
        }

        .account-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 22px 20px;
            cursor: pointer;
            transition: all 0.22s ease;
            background: var(--background);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            position: relative;
        }

        .account-card:hover {
            border-color: var(--navy);
            background: rgba(9, 17, 35, 0.02);
            box-shadow: 0 4px 12px rgba(9, 17, 35, 0.08);
            transform: translateY(-2px);
        }

        .account-card.selected {
            border-color: var(--navy);
            background: rgba(9, 17, 35, 0.04);
            box-shadow: 0 0 0 2px var(--navy);
        }

        .account-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: rgba(9, 17, 35, 0.06);
            color: var(--foreground);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            transition: all 0.2s;
        }

        .account-card:hover .account-card-icon {
            background: var(--navy);
            color: #fff;
        }

        .account-card-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            background: rgba(9, 17, 35, 0.08);
            color: var(--foreground);
            text-transform: uppercase;
        }

        .account-card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--foreground);
            margin: 0;
        }

        .account-card-desc {
            font-size: 12px;
            color: var(--muted-foreground);
            line-height: 1.45;
            margin: 0;
        }

        .account-type-intro {
            font-size: 13px;
            color: var(--muted-foreground);
            margin-top: 0;
            margin-bottom: 16px;
        }

        .account-type-intro strong {
            color: var(--foreground);
            font-weight: 700;
        }

        .admin-form-section-title {
            font-weight: 700;
            font-size: 13px;
            color: var(--foreground);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 6px;
        }

        .btn-back-step {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            color: var(--foreground);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-back-step:hover {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        .additional-member-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 40px;
            gap: 12px;
            align-items: start;
            margin-bottom: 12px;
        }

        .additional-member-row > .ds-field-float {
            min-width: 0;
        }

        @media (max-width: 720px) {
            .additional-member-row {
                grid-template-columns: 1fr 40px;
            }

            .additional-member-row .btn-remove-row {
                grid-row: 1 / span 3;
                align-self: start;
            }
        }
        .name-with-prefix { display:flex; gap:12px; align-items:flex-start; min-width:0; }
.name-with-prefix > .name-prefix-select { flex:0 0 104px; min-width:0; }
.name-with-prefix > .name-prefix-input { flex:1 1 auto; min-width:0; }
#memberFormPage .member-contact-grid > .name-with-prefix { grid-column: span 4; }
#createUserFormPage .modal-form-grid > .name-with-prefix { grid-column: 1 / -1; }
@media (max-width:1100px){ #memberFormPage .member-contact-grid > .name-with-prefix { grid-column: span 1; } }
@media (max-width:640px){ #memberFormPage .member-contact-grid > .name-with-prefix { grid-column: 1 / -1; } }
#agreementInlineForm .modal-form-grid > .name-with-prefix { grid-column: 1 / -1; }
#editUserForm .member-contact-grid > .name-with-prefix { grid-column: span 4; }
@media (max-width:1100px){ #editUserForm .member-contact-grid > .name-with-prefix { grid-column: span 1; } }
@media (max-width:640px){ #editUserForm .member-contact-grid > .name-with-prefix { grid-column: 1 / -1; } }
        .btn-remove-row {
            height: 56px;
            width: 36px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #fef2f2;
            color: var(--danger);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .btn-remove-row:hover {
            background: var(--danger);
            color: #fff;
        }

        /* Size/look from kit .ds-btn.ds-btn-outline.ds-btn-lg; hook keeps seat-full state */
        .btn-add-member-row {
            margin-top: 8px;
        }

        .btn-add-member-row.is-at-capacity {
            opacity: 0.55;
            cursor: not-allowed;
            box-shadow: none;
            border-color: var(--border);
            color: var(--muted-foreground);
            background: var(--surface);
        }

        .btn-add-member-row.is-at-capacity:hover,
        .btn-add-member-row.is-at-capacity:focus-visible {
            border-color: var(--border);
            color: var(--muted-foreground);
            background: var(--surface);
            box-shadow: none;
        }

        
        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 24px 20px;
            border-top: 1px solid var(--border);
        }

        /* btn-modal sizing/hover: admin-ds.css + app-shell form scopes */

        /* ===== TESTIMONIALS TABLE ===== */
        /* Form card = kit .admin-form-page chrome; avatar / pills / rating live in admin-ds.css (.ds-avatar, .ds-pill, .ds-rating). */
        .testimonial-text-preview {
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.4;
            font-size: 13px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--muted-foreground);
            margin-top: 2px;
        }

        /* Calendar styles: /assets/css/booking-calendar.css */

        /* ===== AGREEMENT PAGE ===== */
        .placeholder-helper-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 12px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .placeholder-btn {
            padding: 4px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--background);
            color: var(--brand-600, var(--navy));
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            font-family: monospace;
            transition: all 0.15s;
        }
        .placeholder-btn:hover {
            background: var(--brand-600, var(--navy));
            color: #fff;
            border-color: var(--brand-600, var(--navy));
        }
                        .agreement-optional-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            border: none;
            background: none;
            user-select: none;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
                .agreement-optional-section { display: none; }
        .agreement-optional-section.is-open { display: contents; }
        
        /* ===== AGREEMENT INLINE FORM ===== */
        /* Agreement action row + inline form chrome: admin-ds.css (.ds-page-actions, .ds-inline-form-page) */

        /* Agreement signature checkbox chrome lives in admin-ds.css (.ds-agreements-page). */
        .agr-checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            color: var(--ink-800, var(--foreground));
        }
        .agr-checkbox-label input[type="checkbox"] {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
            accent-color: var(--brand-600, var(--navy));
        }

        /* Date field empty-state label for inline agreement form */
        #tab-agreements .input-icon-wrap.date-field.is-empty::after {
            content: attr(data-empty-label);
            position: absolute;
            left: var(--form-icon-pad);
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-foreground);
            font-size: var(--form-input-fs);
            pointer-events: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            z-index: 2;
        }
        #tab-agreements .input-icon-wrap.date-field.is-empty input[type="date"] { color: transparent; }
        #tab-agreements .input-icon-wrap.date-field.is-empty input[type="date"]::-webkit-datetime-edit { color: transparent; }

        .enquiry-repeat-count { font-weight: 600; opacity: .75; }
        /* Members: expand arrow is a small badge on the avatar's bottom-right corner (no layout shift) */
/* Members: dedicated expand/collapse column (same position on every row) */
/* ID + repeated classes = strong enough to beat the stylesheet's first-column rules without !important */
#membersTable.ds-table.ds-table-members.ds-table-members > thead > tr > th.ds-col-toggle.ds-col-toggle,
#membersTable.ds-table.ds-table-members.ds-table-members > tbody > tr > td.ds-col-toggle.ds-col-toggle {
    width: 52px; min-width: 52px; max-width: 52px;
    padding-left: 14px; padding-right: 0; box-sizing: border-box; white-space: nowrap;
}
.ds-expand-btn {
    width: 28px; height: 28px; padding: 0; border: 0; border-radius: 8px; cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center;
    background: #ede9fe; color: #5b3df5; font-size: 12px; line-height: 1;
    transition: background .15s ease;
}
.ds-expand-btn:disabled { background: #f1f5f9; color: #cbd5e1; cursor: not-allowed; }
.ds-expand-btn:disabled:hover { background: #f1f5f9; }
.ds-expand-btn:hover { background: #ddd6fe; }
.ds-expand-btn:focus-visible { outline: 2px solid #4f46e5; outline-offset: 2px; }
.ds-expand-btn i { transition: transform .15s ease; }
.biz-main-row.biz-row-expanded .ds-expand-btn i { transform: rotate(90deg); }
.biz-main-row.biz-row-expanded > td { background: #f6f4ff; }
        /* #enquiryRelatedCard { margin-top: 20px; }
#enquiryRelatedCard .enq-related-head { padding: 18px 20px 6px; }
#enquiryRelatedCard .enq-related-head h3 { margin: 0; font-size: 16px; font-weight: 700; }
#enquiryRelatedCard .enq-related-head p { margin: 4px 0 0; font-size: 13px; opacity: .7; }
.enq-status-pill { display: inline-block; padding: 4px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600; }
.enq-status-pill.is-New { background: #dbeafe; color: #1e40af; }
.enq-status-pill.is-Active { background: #dcfce7; color: #166534; }
.enq-status-pill.is-Closed { background: #fee2e2; color: #991b1b; } */

/* related table: keep columns from collapsing (scrolls sideways on small screens) */
#enquiryRelatedCard .ds-table { min-width: 1180px; }
#enquiryRelatedCard .ds-inline-date { min-width: 150px; }
#enquiryRelatedCard .ds-inline-date input[type="date"] { width: 100%; min-width: 150px; }
#enquiryRelatedCard .desc-box { min-width: 190px; }
#enquiryRelatedCard .desc-preview {
    display: block; width: 100%; min-height: 56px; padding: 10px 12px;
    text-align: left; font: inherit; font-size: 13px; line-height: 1.4; color: #1e293b;
    background: #fff; border: 1px solid #dfe3ea; border-radius: 10px; cursor: pointer;
    overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
}
#enquiryRelatedCard .desc-preview.is-empty { color: #94a3b8; font-style: italic; }
#enquiryRelatedCard .desc-preview:hover { border-color: #b8bfcc; }
#enquiryRelatedCard .desc-preview:focus-visible { outline: 2px solid #4f46e5; outline-offset: 1px; }
    </style>
    <script>
        (function() {
            try {
                const token = localStorage.getItem('admin_token');
                if (!token) {
                    const current = appPath() + window.location.search;
                    const pathname = current.split('?')[0];
                    const validTabs = ['/', '/enquiries', '/members', '/testimonials', '/bookings', '/transactions', '/agreements'];
                    const isAdminForm = /^(?:\/(?:bookings|enquiries|members|transactions)\/new|\/(?:bookings|enquiries|members|transactions)\/\d+\/edit)$/.test(pathname);
                    const safe = (validTabs.includes(pathname) || isAdminForm) ? current : null;
                    const target = appUrl(safe ? '/login?redirect=' + encodeURIComponent(safe) : '/login');
                    window.location.replace(target);
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="admin-app">

    <!-- DASHBOARD WRAPPER -->
    <div id="dashboardSection" class="dashboard-wrapper">
        @include('partials.admin-shell-open', [
            'badge' => 'Admin',
            'logoHref' => ($appBase ?? '') . '/',
            'logoOnclick' => "event.preventDefault(); switchTab('dashboard')",
            'logoutId' => 'logoutBtn',
            'showSettings' => true,
            'showTheme' => false,
            'topbarTitle' => 'Dashboard',
            'topbarSubtitle' => '',
            'topbarBadgeId' => 'totalBadge',
            'navItems' => [
                ['tab' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'onclick' => "switchTab('dashboard', this)", 'active' => true],
                ['tab' => 'enquiries', 'label' => 'Enquiries', 'icon' => 'briefcase', 'badge' => 'enquiries', 'onclick' => "switchTab('enquiries', this)"],
                ['tab' => 'members', 'label' => 'Members', 'icon' => 'users', 'badge' => 'members', 'onclick' => "switchTab('members', this)"],
                ['tab' => 'bookings', 'label' => 'Booking', 'icon' => 'calendar-check', 'badge' => 'bookings', 'onclick' => "switchTab('bookings', this)"],
                ['tab' => 'transactions', 'label' => 'Transactions', 'icon' => 'wallet', 'onclick' => "switchTab('transactions', this)"],
                ['tab' => 'agreements', 'label' => 'Agreement', 'icon' => 'file-text', 'onclick' => "switchTab('agreements', this)"],
                ['tab' => 'testimonials', 'label' => 'Testimonials', 'icon' => 'star', 'onclick' => "switchTab('testimonials', this)", 'dividerBefore' => true],
            ],
        ])

            <div id="topAlertArea"></div>

            <!-- TAB 0: DASHBOARD (title from topbar only) -->
            <div id="tab-dashboard" class="tab-content active admin-shell-dash">
                <div class="dash-toolbar">
                    <div class="dash-actions">
                        <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" onclick="openEnquiryFormPage()"><i class="fa-solid fa-plus"></i> Add Enquiry</button>
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="openBookingFormPage()"><i class="fa-solid fa-calendar-plus"></i> New Booking</button>
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="openTransactionFormPage()"><i class="fa-solid fa-wallet"></i> New Transaction</button>
                    </div>
                    <div class="dash-period" id="dashPeriodTabs" role="tablist" aria-label="Dashboard period">
                        <button type="button" class="dash-period-tab" role="tab" data-period="today" aria-selected="false" tabindex="-1">Today</button>
                        <button type="button" class="dash-period-tab is-active" role="tab" data-period="week" aria-selected="true" tabindex="0">Week</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="month" aria-selected="false" tabindex="-1">Month</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="year" aria-selected="false" tabindex="-1">Year</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="all" aria-selected="false" tabindex="-1">All</button>
                    </div>
                </div>

                <div class="dash-kpi-grid" id="dashKpiGrid">
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" data-kpi="enquiries" onclick="openDashKpi('enquiries')" title="View these enquiries">
                        <span class="kpi-card-top">
                            <span class="label kpi-label" id="dashKpiEnquiriesLabel">Enquiries this week</span>
                            <span class="dash-kpi-icon tone-navy"><i class="fa-solid fa-briefcase"></i></span>
                        </span>
                        <span class="value kpi-value" id="dashKpiEnquiries">0</span>
                        <span class="sr-only">Opens the Enquiries list filtered to this period</span>
                    </button>
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" data-kpi="members" onclick="openDashKpi('members')" title="View members">
                        <span class="kpi-card-top">
                            <span class="label kpi-label">Active Members</span>
                            <span class="dash-kpi-icon tone-success"><i class="fa-solid fa-users"></i></span>
                        </span>
                        <span class="value kpi-value" id="dashKpiMembers">0</span>
                        <span class="dash-kpi-scope">All time</span>
                        <span class="sr-only">Opens the Members list</span>
                    </button>
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" data-kpi="bookings" onclick="openDashKpi('bookings')" title="View these bookings">
                        <span class="kpi-card-top">
                            <span class="label kpi-label" id="dashKpiBookingsLabel">Bookings this week</span>
                            <span class="dash-kpi-icon tone-info"><i class="fa-solid fa-calendar-check"></i></span>
                        </span>
                        <span class="value kpi-value" id="dashKpiBookingsToday">0</span>
                        <span class="sr-only">Opens the Bookings list filtered to this period</span>
                    </button>
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" data-kpi="payments" onclick="openDashKpi('payments')" title="View pending payments">
                        <span class="kpi-card-top">
                            <span class="label kpi-label">Pending Payments</span>
                            <span class="dash-kpi-icon tone-warning"><i class="fa-solid fa-wallet"></i></span>
                        </span>
                        <span class="value kpi-value" id="dashKpiPendingPayments">0</span>
                        <span class="dash-kpi-scope">All time</span>
                        <span class="sr-only">Opens Transactions filtered to pending</span>
                    </button>
                </div>

                <div class="dash-charts-grid">
                    <div class="dash-card chart-card">
                        <div class="chart-card-header">
                            <div class="chart-card-icon"><i class="fa-solid fa-chart-area"></i></div>
                            <div>
                                <h3 class="chart-card-title" id="dashActivityTitle">Weekly activity</h3>
                                <p class="chart-card-sub" id="dashActivitySub">Enquiries and bookings opened this week</p>
                            </div>
                        </div>
                        <div class="dash-chart-canvas-wrap" data-chart-card="area">
                            <canvas id="dashWeekChart" class="dash-chart-canvas" data-chart="area"
                                data-labels='["Mon","Tue","Wed","Thu","Fri","Sat","Sun"]'
                                data-primary='[0,0,0,0,0,0,0]'
                                data-secondary='[0,0,0,0,0,0,0]'
                                data-primary-label="Enquiries"
                                data-secondary-label="Bookings"
                                role="img" aria-label="Weekly activity area chart"></canvas>
                        </div>
                    </div>
                    <div class="dash-card chart-card">
                        <div class="chart-card-header">
                            <div class="chart-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                            <div>
                                <h3 class="chart-card-title">Enquiry Pipeline</h3>
                                <p class="chart-card-sub" id="dashPipelineSub">New, active, and closed · this week</p>
                            </div>
                        </div>
                        <div class="dash-chart-canvas-wrap dash-donut-wrap" data-chart-card="donut">
                            <canvas id="dashPipelineDonut" class="dash-chart-canvas" data-chart="donut"
                                data-labels='["New","Active","Closed"]'
                                data-values='[0,0,0]'
                                role="img" aria-label="Enquiry pipeline donut chart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="dash-card" style="margin-bottom:16px;">
                    <div class="dash-section-head">
                        <h3 id="dashRecentEnquiriesTitle">Recent Enquiries</h3>
                        <a href="{{ $appBase }}/enquiries" class="dash-link" onclick="event.preventDefault(); switchTab('enquiries')">View all</a>
                    </div>
                    <div class="dash-table-wrap">
                        <table class="dash-table dash-table-enquiries">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Team size</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="dashRecentEnquiries"></tbody>
                        </table>
                    </div>
                </div>

                <div class="dash-card">
                    <div class="dash-section-head">
                        <h3 id="dashRecentBookingsTitle">Upcoming Bookings</h3>
                        <a href="{{ $appBase }}/bookings" class="dash-link" onclick="event.preventDefault(); switchTab('bookings')">View all</a>
                    </div>
                    <div class="dash-table-wrap">
                        <table class="dash-table">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>When</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="dashRecentBookings"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 1: ENQUIRIES -->
            <div id="tab-enquiries" class="tab-content ds-list-shell">
                <div class="toolbar">
                    <div class="toolbar-header ds-list-tabs-row">
                        <!-- Design Kit text tabs (underline + count pill); drives hidden #filterStatus -->
                        <nav class="ds-tabs ds-table-tabs" id="enquiryStatusTabs" role="tablist" aria-label="Filter enquiries by status">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-status="" onclick="setEnquiryStatusTab('')">All <span class="ds-tab-count" data-count-for="">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="New" onclick="setEnquiryStatusTab('New')">New <span class="ds-tab-count" data-count-for="New">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="Active" onclick="setEnquiryStatusTab('Active')">Active <span class="ds-tab-count" data-count-for="Active">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="Closed" onclick="setEnquiryStatusTab('Closed')">Closed <span class="ds-tab-count" data-count-for="Closed">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="__deleted" onclick="setEnquiryStatusTab('__deleted')">Deleted <span class="ds-tab-count" data-count-for="deleted">0</span></button>
                        </nav>
                        <select id="filterStatus" class="ds-status-sync" hidden tabindex="-1" aria-hidden="true" onchange="applyFilters()">
                            <option value="">All Status</option>
                            <option value="New">New</option>
                            <option value="Active">Active</option>
                            <option value="Closed">Closed</option>
                            <option value="__deleted">Deleted</option>
                        </select>
                        <div class="toolbar-header-actions">
                            <button type="button" class="btn-add" onclick="openEnquiryFormPage()"><i class="fa-solid fa-plus"></i> Add Enquiry</button>
                        </div>
                    </div>

                    <!-- Bulk selection bar (Design Kit list template): appears when rows are checked -->
                    <div id="enquiryBulkBar" class="ds-bulk-bar" role="region" aria-label="Bulk actions" aria-live="polite" hidden>
                        <span class="ds-bulk-count"><span id="selectedCount">0</span> Selected</span>
                        <button id="bulkDeleteBtn" type="button" class="btn-danger ds-bulk-btn" onclick="deleteSelectedEnquiries(event)"><i class="fa-solid fa-trash"></i> Delete Selected</button>
                        <button id="bulkClearBtn" type="button" class="ds-bulk-clear" onclick="clearEnquirySelection()"><i class="fa-solid fa-xmark"></i> Clear</button>
                    </div>

                    <!-- DATA TABLE TOOLBAR (Design Kit .ds-table-toolbar): ONE row inside the table card — Show (left) · Team size, Source, Follow-up date, Search (right) -->
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="perPageSelect">Show</label>
                                <select id="perPageSelect" class="js-ui-select" aria-label="Entries per page" onchange="applyFilters()">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="ds-table-toolbar-filters" role="group" aria-label="Enquiry filters and search">
                                <!-- Design Kit Filters: float label on the top border; selects keep the label up, the date rests with the label inside -->
                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-select" data-float-field>
                                    <label class="ds-float-label" for="filterTeam">Team Size</label>
                                    <select id="filterTeam" class="js-ui-select" onchange="applyFilters()">
                                        <option value="">All Teams</option>
                                        <option value="solo">solo</option>
                                        <option value="2-5">2-5</option>
                                        <option value="6-10">6-10</option>
                                        <option value="11-20">11-20</option>
                                        <option value="20+">20+</option>
                                    </select>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear team size" onclick="clearFloatSelect('filterTeam')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-select" data-float-field>
                                    <label class="ds-float-label" for="filterSource">Source</label>
                                    <select id="filterSource" class="js-ui-select" onchange="applyFilters()">
                                        <option value="">All Sources</option>
                                        <option value="google">Google</option>
                                        <option value="social-media">Social Media</option>
                                        <option value="referral">Referral</option>
                                        <option value="signage">Signage</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear source" onclick="clearFloatSelect('filterSource')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-date" data-float-field>
                                    <label class="ds-float-label" for="filterDate">Follow-up Date</label>
                                    <div class="input-icon-wrap date-field">
                                        <input type="date" id="filterDate" aria-label="Follow up date" onchange="applyFilters()">
                                        <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear follow-up date" onclick="clearFloatDate('filterDate')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                    <label class="ds-float-label" for="searchInput">Search</label>
                                    <div class="search-box ds-search-input">
                                        <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                        <input type="search" id="searchInput" class="ds-search-input-control" placeholder="Name, email or phone" aria-label="Search enquiries" onkeyup="debounceSearch()" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABLE WRAP -->
                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                    <table class="ds-table ds-table-enquiries">
                        <thead>
                            <tr>
                                <th class="ds-col-check"><input type="checkbox" id="selectAll" class="ds-table-check" aria-label="Select all enquiries on this page" onchange="toggleSelectAll(this)"></th>
                                <th onclick="sortData('name')">Details <i class="fa-solid fa-sort"></i></th>
                                <th onclick="sortData('team')">Team size <i class="fa-solid fa-sort"></i></th>
                                <th onclick="sortData('industry')">Industry <i class="fa-solid fa-sort"></i></th>
                                <th onclick="sortData('status')">Status <i class="fa-solid fa-sort"></i></th>
                                <th>Description</th>
                                <th>Follow up date</th>
                                <th onclick="sortData('date')">Date <i class="fa-solid fa-sort"></i></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="enquiriesTableBody">
                            <tr class="ds-table-state-row">
                                <td colspan="9"><div class="ds-table-empty">Loading enquiries…</div></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <div class="pagination-bar ds-table-footer">
                        <div id="paginationInfo" class="ds-pagination-meta">Showing 0 to 0 of 0 entries</div>
                        <div class="page-btns ds-page-btns" id="paginationControls"></div>
                    </div>
                </div>
            </div>


            <!-- FULL-PAGE: NEW / EDIT ENQUIRY (title/breadcrumb in shell topbar) -->
            <div id="enquiryFormPage" class="admin-form-page ds-form-page">
                <div class="booking-form-card">
                    <form id="addEnquiryForm" novalidate>
                <div class="modal-body">
                    <div class="modal-form-grid">
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addName">Full Name</label>
                            <input class="ds-input" type="text" id="addName" required placeholder="Full Name" aria-label="Full Name" autocomplete="off">
                            <div class="field-error" id="addNameError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addEmail">Email Address</label>
                            <input class="ds-input" type="email" id="addEmail" placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addPhone">Phone Number</label>
                            <input class="ds-input" type="tel" id="addPhone" required placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                            <div class="field-error" id="addPhoneError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addTeam">Team Size</label>
                            <select id="addTeam" class="js-ui-select ds-input" required aria-label="Team Size" onchange="syncSelectEmptyState(this)">
                                    <option value="solo">Solo / Freelancer</option>
                                    <option value="2-5" selected>2–5 members</option>
                                    <option value="6-10">6–10 members</option>
                                    <option value="11-20">11–20 members</option>
                                    <option value="20+">20+ members</option>
                                </select>
                            <div class="field-error" id="addTeamError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addIndustry">Industry</label>
                            <input class="ds-input" type="text" id="addIndustry" placeholder="Industry" aria-label="Industry" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addSource">Source</label>
                            <select id="addSource" class="is-empty js-ui-select ds-input" aria-label="Source" onchange="syncSelectEmptyState(this)">
                                    <option value="" disabled selected hidden>Source</option>
                                    <option value="google">Google Search</option>
                                    <option value="social-media">Social Media</option>
                                    <option value="referral">Referral</option>
                                    <option value="signage">Signage</option>
                                    <option value="other">Other</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addStatus">Status</label>
                            <select id="addStatus" class="js-ui-select ds-input" aria-label="Status" onchange="syncSelectEmptyState(this)">
                                    <option value="New" selected>New</option>
                                    <option value="Active">Active</option>
                                    <option value="Closed">Closed</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addFollowUpDate">Follow Up Date</label>
                            <input class="ds-input" type="date" id="addFollowUpDate" aria-label="Follow Up Date">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addShiftTime">Shift Time</label>
                            <input class="ds-input" type="date" id="addShiftTime" aria-label="Shift Time">
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addAddress">Address</label>
                            <input class="ds-input" type="text" id="addAddress" placeholder="Address" aria-label="Address" autocomplete="off">
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDescription">Description / Notes</label>
                            <textarea class="ds-textarea" id="addDescription" placeholder="Description / Notes" aria-label="Description / Notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="booking-form-actions">
                    <button class="btn-modal-cancel" type="button" onclick="closeEnquiryFormPage()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Enquiry</button>
                </div>
            </form>
                    <form id="editEnquiryForm" style="display:none;" novalidate>
                <input type="hidden" id="editId">
                <div class="modal-body">
                    <div class="modal-form-grid">
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editName">Full Name</label>
                            <input class="ds-input" type="text" id="editName" required placeholder="Full Name" aria-label="Full Name" autocomplete="off">
                            <div class="field-error" id="editNameError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editEmail">Email Address</label>
                            <input class="ds-input" type="email" id="editEmail" placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editPhone">Phone Number</label>
                            <input class="ds-input" type="tel" id="editPhone" required placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                            <div class="field-error" id="editPhoneError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTeam">Team Size</label>
                            <select id="editTeam" class="js-ui-select ds-input" required aria-label="Team Size" onchange="syncSelectEmptyState(this)">
                                    <option value="solo">Solo / Freelancer</option>
                                    <option value="2-5">2–5 members</option>
                                    <option value="6-10">6–10 members</option>
                                    <option value="11-20">11–20 members</option>
                                    <option value="20+">20+ members</option>
                                </select>
                            <div class="field-error" id="editTeamError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editIndustry">Industry</label>
                            <input class="ds-input" type="text" id="editIndustry" placeholder="Industry" aria-label="Industry" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editSource">Source</label>
                            <select id="editSource" class="is-empty js-ui-select ds-input" aria-label="Source" onchange="syncSelectEmptyState(this)">
                                    <option value="" disabled selected hidden>Source</option>
                                    <option value="google">Google Search</option>
                                    <option value="social-media">Social Media</option>
                                    <option value="referral">Referral</option>
                                    <option value="signage">Signage</option>
                                    <option value="other">Other</option>
                                </select>
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editAddress">Address</label>
                            <input class="ds-input" type="text" id="editAddress" placeholder="Address" aria-label="Address" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editShiftTime">Shift Time</label>
                            <input class="ds-input" type="date" id="editShiftTime" aria-label="Shift Time">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editStatus">Status</label>
                            <select id="editStatus" class="js-ui-select ds-input" aria-label="Status" onchange="syncSelectEmptyState(this)">
                                    <option value="New">New</option>
                                    <option value="Active">Active</option>
                                    <option value="Closed">Closed</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editFollowUpDate">Follow Up Date</label>
                            <input class="ds-input" type="date" id="editFollowUpDate" aria-label="Follow Up Date">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editCreatedAt">Entry Date</label>
                            <input class="ds-input" type="date" id="editCreatedAt" aria-label="Entry Date">
                        </div>
                    </div>
                </div>
                <div class="booking-form-actions">
                    <button class="btn-modal-cancel" type="button" onclick="closeEnquiryFormPage()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
        </div> 
                       <!-- OTHER ENQUIRIES (same person, edit page only) -->
                       <!-- OTHER ENQUIRIES (same person, edit page only) -->
                       <div id="enquiryRelatedCard" class="ds-list-shell" style="display:none; margin-top:20px;">

                        <div class="enq-related-head">
                            {{-- <h3>Other enquiries from this person</h3> --}}
                            <p id="enquiryRelatedSub"></p>
                        </div>
    
                        <!-- TABLE WRAP (same classes as the Enquiries list) -->
                        <div class="table-wrap ds-table-card">
                            <div class="ds-table-scroll">
                            <table class="ds-table ds-table-enquiries">
                                <thead>
                                    <tr>
                                        <th class="ds-col-check"><input type="checkbox" class="ds-table-check" aria-label="Select all" disabled></th>
                                        <th>Details <i class="fa-solid fa-sort"></i></th>
                                        <th>Team size <i class="fa-solid fa-sort"></i></th>
                                        <th>Industry <i class="fa-solid fa-sort"></i></th>
                                        <th>Status <i class="fa-solid fa-sort"></i></th>
                                        <th>Description</th>
                                        <th>Follow up date</th>
                                        <th>Date <i class="fa-solid fa-sort"></i></th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="enquiryRelatedBody"></tbody>
                            </table>
                            </div>
                            <div class="pagination-bar ds-table-footer">
                                <div id="enquiryRelatedInfo" class="ds-pagination-meta">Showing 0 to 0 of 0 entries</div>
                                <div class="page-btns ds-page-btns"></div>
                            </div>
                        </div>
                    </div>
                </div><!-- /#enquiryFormPage -->

    <!-- TAB: AGREEMENTS (title lives in the topbar; kit form card) -->
            <!-- TAB: AGREEMENTS (title lives in the topbar; kit form card) -->
            <div id="tab-agreements" class="tab-content ds-agreements-page">
                <!-- Action row -->
                <div class="ds-page-actions">
                    <p class="ds-page-actions-hint">Generate a PDF agreement for a member or guest. Fields saved here pre-fill the next agreement.</p>
                    <button type="button" class="ds-btn ds-btn-outline ds-btn-lg btn-agreement-edit-content" onclick="openEditAgreementContentPage()">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Agreement Content
                    </button>
                </div>

                <!-- Inline form card (same kit chrome as the transaction / member form pages) -->
                <div class="admin-form-page is-open ds-form-page ds-inline-form-page" id="agreementInlineCard">
                    <div class="booking-form-card ds-form-card">
                    <form id="agreementInlineForm" novalidate>
                        <div class="modal-body">
                            <div id="agreementInlineError" class="booking-form-error" style="display:none;"></div>

                            {{-- Single kit grid (no section titles) — same approach as Member / Team Member forms --}}
                            @php $__agrTemplates = \App\Models\AgreementTemplate::ensureAll(); @endphp
                            <div class="modal-form-grid">
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrTemplateId">Agreement Type</label>
                                    <select id="agrTemplateId" class="js-ui-select ds-input" aria-label="Agreement type" onchange="syncSelectEmptyState(this)">
                                        @foreach ($__agrTemplates as $__t)<option value="{{ $__t->id }}">{{ $__t->template_name }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrMemberSearch">Select Member</label>
                                    <div class="member-combobox is-empty" id="agrMemberCombobox" data-member-combobox>
                                        <input class="ds-input" type="text" id="agrMemberSearch" role="combobox"
                                               aria-expanded="false" aria-controls="agrMemberListbox"
                                               aria-autocomplete="list" aria-label="Select Member"
                                               autocomplete="off" placeholder="Select Member or Other…">
                                        <select id="agrUserId" class="sr-only" tabindex="-1" aria-hidden="true"></select>
                                        <ul id="agrMemberListbox" class="member-combobox-list" role="listbox" hidden></ul>
                                    </div>
                                    <div class="field-error" id="agrMemberError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" id="agrGuestNameWrap" style="display:none;" data-float-field>
                                    <label class="ds-label-float" for="agrGuestName">Guest Name</label>
                                    <input class="ds-input" type="text" id="agrGuestName" placeholder="Guest / Company Name" aria-label="Guest Name" autocomplete="off">
                                    <div class="field-error" id="agrGuestNameError"></div>
                                </div>
                                <div class="name-with-prefix">
                                    <div class="modal-field ds-field ds-field-float name-prefix-select" data-float-field>
                                        <label class="ds-label-float" for="agrPrefix">Prefix</label>
                                        <select id="agrPrefix" class="is-empty js-ui-select ds-input" aria-label="Prefix" onchange="syncSelectEmptyState(this)">
                                            <option value=""></option>
                                            @foreach (\App\Models\User::PREFIXES as $__p)<option value="{{ $__p }}">{{ $__p }}</option>@endforeach
                                        </select>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float name-prefix-input" data-float-field>
                                        <label class="ds-label-float" for="agrName">Name</label>
                                        <input class="ds-input" type="text" id="agrName" placeholder="Name" aria-label="Name" autocomplete="off" required>
                                        <div class="field-error" id="agrNameError"></div>
                                    </div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrDate">Document Generate Date</label>
                                    <input class="ds-input" type="date" id="agrDate" aria-label="Document Generate Date"
                                           oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)" required>
                                    <div class="field-error" id="agrDateError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrStartDate">Agreement Start Date</label>
                                    <input class="ds-input" type="date" id="agrStartDate" aria-label="Agreement Start Date"
                                           oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)" required>
                                    <div class="field-error" id="agrStartDateError"></div>
                                </div>
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrAddress">Address</label>
                                    <textarea class="ds-textarea" id="agrAddress" placeholder="Address" aria-label="Address" required></textarea>
                                    <div class="field-error" id="agrAddressError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrDeskCount">Desk Count</label>
                                    <input class="ds-input" type="number" id="agrDeskCount" min="1" step="1" placeholder="Desk Count" aria-label="Desk Count" oninput="agrCalcSingleRent()">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrTotalRent">Total Rent</label>
                                    <input class="ds-input" type="number" id="agrTotalRent" min="0" step="0.01" placeholder="Total Rent (&#8377;)" aria-label="Total Rent" oninput="agrCalcSingleRent()" required>
                                    <div class="field-error" id="agrTotalRentError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrSingleRent">Single Desk Rent</label>
                                    <input class="ds-input" type="number" id="agrSingleRent" min="0" step="0.01" placeholder="Single Desk Rent (&#8377;)" aria-label="Single Desk Rent">
                                    <div class="modal-field-hint ds-field-hint" id="agrSingleRentHint"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="agrSignatoryName">Signatory Name</label>
                                    <input class="ds-input" type="text" id="agrSignatoryName" placeholder="Signatory Name" aria-label="Signatory Name" autocomplete="off">
                                </div>
                                <div class="modal-field ds-signature-field">
                                    <label class="agr-checkbox-label" for="agrShowSignature">
                                        <input type="checkbox" id="agrShowSignature" class="ds-table-check">
                                        <span>Include Signature in PDF</span>
                                    </label>
                                    <div id="agrSignatureUploadRow" class="ds-signature-row">
                                        <img id="agrSignaturePreview" class="ds-signature-preview" src="" alt="Signature preview" style="display:none;">
                                        <span id="agrSignatureNone" class="ds-signature-none">No signature uploaded</span>
                                        <input type="file" id="agrSignatureFile" accept="image/png,image/jpeg" style="display:none;">
                                        <button type="button" class="ds-btn ds-btn-outline ds-btn-sm" onclick="document.getElementById('agrSignatureFile').click()">
                                            <i class="fa-solid fa-upload"></i> <span id="agrSignatureUploadLabel">Upload</span>
                                        </button>
                                        <button type="button" id="agrSignatureRemoveBtn" class="ds-btn ds-btn-danger-outline ds-btn-sm" style="display:none;" onclick="removeAgreementSignature()">
                                            <i class="fa-solid fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="booking-form-actions ds-form-page-actions">
                            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="saveAgreementFormData()">
                                <i class="fa-solid fa-floppy-disk"></i> Save
                            </button>
                            <button type="submit" class="ds-btn ds-btn-primary ds-btn-lg" id="agrGenerateBtn">
                                <i class="fa-solid fa-file-export"></i> Generate Agreement
                            </button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>


            <!-- TAB 2: TESTIMONIALS (kit form card + Data table; title lives in the topbar) -->
            <div id="tab-testimonials" class="tab-content ds-list-shell">
                <!-- Add Testimonial: kit form card (admin-form-page chrome, rendered inline) -->
                <div class="admin-form-page is-open ds-form-page ds-inline-form-page" id="testimonialInlineCard">
                    <div class="booking-form-card ds-form-card">
                        <form id="addTestimonialInlineForm">
                            <div class="modal-body">
                                {{-- No section title — same kit approach as Agreement / Member forms --}}
                                <div class="modal-form-grid">
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="t-name">Name</label>
                            <input class="ds-input" type="text" id="t-name" required placeholder="Name (e.g. Rajesh Mehta)" aria-label="Name" autocomplete="off">
                                    </div>
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="t-role">Role / Designation</label>
                            <input class="ds-input" type="text" id="t-role" placeholder="Role / Designation (e.g. Chartered Accountant)" aria-label="Role / Designation" autocomplete="off">
                                    </div>
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="t-source">Source</label>
                            <select id="t-source" class="js-ui-select ds-input" aria-label="Source">
                                                <option value="manual">Manual</option>
                                                <option value="google">Google</option>
                                                <option value="facebook">Facebook</option>
                                                <option value="website">Website</option>
                                                <option value="other">Other</option>
                                            </select>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="t-rating">Rating (1–5)</label>
                            <select id="t-rating" class="js-ui-select ds-input" aria-label="Rating (1–5)">
                                                <option value="5">★★★★★ (5)</option>
                                                <option value="4">★★★★☆ (4)</option>
                                                <option value="3">★★★☆☆ (3)</option>
                                                <option value="2">★★☆☆☆ (2)</option>
                                                <option value="1">★☆☆☆☆ (1)</option>
                                            </select>
                                    </div>
                                    <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="t-text">Review Text</label>
                            <textarea class="ds-textarea" id="t-text" required placeholder="Review text — write the testimonial" aria-label="Review Text"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="booking-form-actions">
                                <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Add Testimonial</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Testimonials Table (Design Kit Data table card) — count lives in topbar entries badge only -->
                <div class="toolbar">
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                <label class="ds-float-label" for="testimonialSearchInput">Search</label>
                                <div class="search-box ds-search-input">
                                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                    <input type="search" id="testimonialSearchInput" class="ds-search-input-control" placeholder="Name, role or review" aria-label="Search testimonials" oninput="renderTestimonialsTable()" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                    <table class="ds-table ds-table-testimonials">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Rating</th>
                                <th>Source</th>
                                <th>Review</th>
                                <th>Added</th>
                                <th class="ds-col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="testimonialsTableBody">
                            <tr class="ds-table-state-row">
                                <td colspan="7"><div class="ds-table-empty">Loading testimonials…</div></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- TAB 3: MEMBERS / REGISTERED USERS (Design Kit Data table: account-type tabs, Show + Search) -->
            <div id="tab-members" class="tab-content ds-list-shell">
                <div class="toolbar">
                    <div class="toolbar-header ds-list-tabs-row">
                        <!-- Kit text tabs (underline + count pill); drives hidden #memberTypeFilter -->
                        <nav class="ds-tabs ds-table-tabs" id="memberTypeTabs" role="tablist" aria-label="Filter members by account type">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-type="" onclick="setMemberTypeTab('')">All <span class="ds-tab-count" id="statMembersTotal" data-count-for="">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-type="business" onclick="setMemberTypeTab('business')">Business <span class="ds-tab-count" id="statMembersBusiness" data-count-for="business">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-type="individual" onclick="setMemberTypeTab('individual')">Individual <span class="ds-tab-count" id="statMembersIndividual" data-count-for="individual">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-type="deleted" onclick="setMemberTypeTab('deleted')">Deleted <span class="ds-tab-count" id="statMembersDeleted" data-count-for="deleted">0</span></button>
                        </nav>
                        <select id="memberTypeFilter" class="ds-status-sync" hidden tabindex="-1" aria-hidden="true" onchange="loadMembers(1)">
                            <option value="">All Account Types</option>
                            <option value="business">Business Account</option>
                            <option value="individual">Individual User</option>
                            <option value="deleted">Deleted</option>
                        </select>
                        <div class="toolbar-header-actions">
                            <button type="button" class="btn-add" onclick="openMemberFormPage()"><i class="fa-solid fa-user-plus"></i> Add Member</button>
                        </div>
                    </div>

                    <!-- DATA TABLE TOOLBAR (Design Kit .ds-table-toolbar): Show + Search -->
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="memberPerPageSelect">Show</label>
                                <select id="memberPerPageSelect" class="js-ui-select" aria-label="Entries per page" onchange="loadMembers(1)">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                <label class="ds-float-label" for="memberSearchInput">Search</label>
                                <div class="search-box ds-search-input">
                                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                    <input type="search" id="memberSearchInput" class="ds-search-input-control" placeholder="Name, email, phone or desk" aria-label="Search members" oninput="debounceLoadMembers()" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MEMBERS TABLE -->
                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                        <table id="membersTable" class="ds-table ds-table-members">
                        <thead>
                            <tr>
                                <th class="ds-col-toggle" aria-label="Expand"></th>
                                <th>Member Details</th>
                                <th>Account Type</th>
                                <th>Desk Information</th>
                                <th>Created Date</th>
                                <th>Joining</th>
                                <th>Last</th>
                                <th>Rent</th>
                                <th>Status</th>
                                <th class="ds-col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="membersTableBody">
                            <tr class="ds-table-state-row">
                                <td colspan="9"><div class="ds-table-empty">Loading members…</div></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <!-- MEMBERS PAGINATION -->
                    <div class="pagination-bar ds-table-footer" id="membersPaginationBar">
                        <span id="membersPaginationInfo" class="ds-pagination-meta">Showing 0 to 0 of 0 entries</span>
                        <div class="page-btns ds-page-btns" id="membersPaginationControls"></div>
                    </div>
                </div>
            </div>


            <!-- FULL-PAGE: NEW / EDIT MEMBER (title/breadcrumb in shell topbar) -->
            <div id="memberFormPage" class="admin-form-page ds-form-page">
                <div class="ds-form-step-toolbar booking-form-toolbar">
                    <div class="admin-form-toolbar-extra">
                        <button type="button" id="btnBackToAddMemberStep1" class="btn-back-step" style="display: none;" onclick="goToAddDirectMemberStep(1)">
                            <i class="fa-solid fa-arrow-left"></i> Change Type
                        </button>
                    </div>
                </div>
                <div class="booking-form-card">
                    <div id="memberAddPanel">
                        <div id="addDirectMemberStep1" class="modal-body">
                <p class="account-type-intro">
                    Please select whether you are creating a <strong>Business / Team Account</strong> or an <strong>Individual Member Account</strong>.
                </p>
                <div class="account-type-grid">
                    <div class="account-card" onclick="selectAddDirectMemberAccountType('business')">
                        <span class="account-card-badge">Team / Company</span>
                        <div class="account-card-icon"><i class="fa-solid fa-building-user"></i></div>
                        <h3 class="account-card-title">Business Account</h3>
                        <p class="account-card-desc">For registered companies & corporate teams. Includes desk count selection, GST & Registration certificates, and multi-user team registration.</p>
                    </div>
                    <div class="account-card" onclick="selectAddDirectMemberAccountType('individual')">
                        <span class="account-card-badge">Solo / Member</span>
                        <div class="account-card-icon"><i class="fa-solid fa-user"></i></div>
                        <h3 class="account-card-title">Individual User</h3>
                        <p class="account-card-desc">For solo members or freelancers. Includes desk assignment and personal ID verification (Aadhar Card & PAN Card uploads).</p>
                    </div>
                </div>
            </div>
                        <form id="addDirectMemberForm" style="display: none;" novalidate>
                            <input type="hidden" id="addDirectMemberAccountType" value="individual">

                

                <div class="modal-body">
                    <!-- INLINE MODAL ALERT CONTAINER -->
                    <div id="addDirectMemberModalAlert" class="alert-error" style="display: none; margin-bottom: 14px;"></div>

                    <!-- BASIC MEMBER DETAILS -->
                    <div class="modal-form-grid member-contact-grid" style="margin-bottom: 20px;">
                        <div class="name-with-prefix">
                            <div class="modal-field ds-field ds-field-float name-prefix-select" data-float-field>
                              <label class="ds-label-float" for="addDirectMemberPrefix">Prefix</label>
                              <select id="addDirectMemberPrefix" class="is-empty js-ui-select ds-input" aria-label="Prefix" onchange="syncSelectEmptyState(this)">
                                <option value=""></option>
                                @foreach (\App\Models\User::PREFIXES as $__p)<option value="{{ $__p }}">{{ $__p }}</option>@endforeach
                              </select>
                            </div>
                            <div class="modal-field ds-field ds-field-float name-prefix-input" data-float-field>
                               
                         
                        {{-- Row 1: Name · Email · Phone --}}
                            <label class="ds-label-float" for="addDirectMemberName">Full / Business Name</label>
                            <input class="ds-input" type="text" id="addDirectMemberName" required placeholder="Full / Business Name" aria-label="Full / Business Name" autocomplete="off">
                            <div class="field-error" id="addDirectMemberNameError"></div>
                        </div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberEmail">Email Address</label>
                            <input class="ds-input" type="email" id="addDirectMemberEmail" required placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                            <div class="field-error" id="addDirectMemberEmailError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberPhone">Phone Number</label>
                            <input class="ds-input" type="tel" id="addDirectMemberPhone" placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                        </div>
                        {{-- Row 2: Address · Notes --}}
                        <div class="modal-field member-contact-half ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberBillingAddress">Billing address</label>
                            <textarea class="ds-textarea" id="addDirectMemberBillingAddress" rows="4" maxlength="2000" placeholder="Billing address (for rent invoices)" aria-label="Billing address"></textarea>
                        </div>
                        <div class="modal-field member-contact-half ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberNotes">Notes / Description</label>
                            <textarea class="ds-textarea" id="addDirectMemberNotes" rows="4" maxlength="5000" placeholder="Notes / Description (internal admin notes for this member)" aria-label="Notes / Description"></textarea>
                            <div class="field-error" id="addDirectMemberNotesError"></div>
                        </div>
                        {{-- Row 3: Password (Add has no Account Type select) · Joining · Last --}}
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberPassword">Account Password</label>
                            <input class="ds-input" type="password" id="addDirectMemberPassword" placeholder="Account Password (optional)" aria-label="Account Password" autocomplete="off">
                            <small style="color: var(--muted-foreground); font-size: 11px; margin-top: 4px; display: block;">Leave blank to send set-password email link</small>
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberJoiningDate">Joining date</label>
                            <input class="ds-input" type="date" id="addDirectMemberJoiningDate" aria-label="Joining date"
                                       oninput="syncTransactionDateEmptyState(this); syncMemberLastDateMin('addDirectMemberJoiningDate','addDirectMemberLastDate')"
                                       onchange="syncTransactionDateEmptyState(this); syncMemberLastDateMin('addDirectMemberJoiningDate','addDirectMemberLastDate')">
                            <div class="field-error" id="addDirectMemberJoiningDateError"></div>
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberLastDate">Last date</label>
                            <input class="ds-input" type="date" id="addDirectMemberLastDate" aria-label="Last date"
                                       oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                            <div class="field-error" id="addDirectMemberLastDateError"></div>
                        </div>
                        {{-- Row 4: GSTIN · Rent · GST checkbox + Status (shared cell) --}}
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberGstin">GSTIN</label>
                            <input class="ds-input" type="text" id="addDirectMemberGstin" maxlength="15" placeholder="GSTIN (optional)" aria-label="GSTIN" style="text-transform:uppercase;" autocomplete="off">
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="addDirectMemberRentAmount">Rent amount</label>
                            <input class="ds-input" type="number" id="addDirectMemberRentAmount" min="0" step="0.01" placeholder="Monthly rent amount (₹)" aria-label="Rent amount">
                        </div>
                        <div class="modal-field member-contact-quarter member-gst-status-row">
                            <label class="member-gst-check" for="addDirectMemberAutoRentGst">
                                <input type="checkbox" id="addDirectMemberAutoRentGst">
                                Apply GST on auto rent
                            </label>
                            <div class="member-status-switch">
                                <button type="button" class="ds-switch-btn" id="addDirectMemberStatusToggle" role="switch" aria-checked="true" aria-labelledby="addDirectMemberStatusLabel" onclick="toggleMemberStatusSwitch(this)">
                                    <span class="ds-switch-track" aria-hidden="true"></span>
                                    <span class="ds-control-halo ds-switch-halo" aria-hidden="true"><span class="ds-switch-thumb"></span></span>
                                </button>
                                <div class="member-status-switch-text">
                                    <span id="addDirectMemberStatusLabel" class="member-status-switch-label">Status</span>
                                    <span class="member-status-switch-state" data-status-state>Active</span>
                                </div>
                                <select id="addDirectMemberStatus" class="sr-only" tabindex="-1" aria-hidden="true">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Disabled</option>
                                </select>
                            </div>
                        </div>
                        {{-- Row 5: Desk Numbers · Desk Count (span 8 / two thirds like GSTIN+Rent; third empty) --}}
                        <div class="member-desk-row member-desk-biz" style="display: none;">
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="addDirectBizDeskNumbers">Desk Numbers</label>
                                <input class="ds-input" type="text" id="addDirectBizDeskNumbers" placeholder="Desk Numbers" aria-label="Desk Numbers" autocomplete="off">
                            </div>
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="addDirectBizDeskCount">Desk Count</label>
                                <select id="addDirectBizDeskCount" class="js-ui-select ds-input" aria-label="Desk Count" onchange="syncSelectEmptyState(this); updateDeskSeatHints()">
                                    @for($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}" @selected($i === 5)>{{ $i }} {{ $i === 1 ? 'Desk' : 'Desks' }}</option>
                                    @endfor
                                </select>
                                <div class="field-error" id="addDirectBizDeskCountError"></div>
                            </div>
                        </div>
                    </div>

                    <!-- BUSINESS SPECIFIC FIELDS -->
                    <div id="addDirectMemberBusinessFields" style="display: none;">
                        <div class="modal-form-grid" style="margin-bottom: 20px;">
                            {{-- Row 5: Upload Aadhar/PAN · Company certificate · GST certificate --}}
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="addDirectBizAadharPanCards">Aadhar Card / PAN Card Documents</label>
                                <label class="ds-file-drop" for="addDirectBizAadharPanCards">
                                    <input class="ds-file-native" type="file" id="addDirectBizAadharPanCards" multiple accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card / PAN Card Documents">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="addDirectBizRegisterCert">Company certificate</label>
                                <label class="ds-file-drop" for="addDirectBizRegisterCert">
                                    <input class="ds-file-native" type="file" id="addDirectBizRegisterCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="Company certificate">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="addDirectBizGstCert">GST certificate</label>
                                <label class="ds-file-drop" for="addDirectBizGstCert">
                                    <input class="ds-file-native" type="file" id="addDirectBizGstCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="GST certificate">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                        </div>

                        <!-- ADD MORE USERS OPTION FOR BUSINESS -->
                        <p style="font-size: 12px; color: var(--muted-foreground); margin-top: 0; margin-bottom: 10px;">Add additional team members belonging to this Business Account. <span id="addDirectSeatHint" style="font-weight:600;"></span></p>
                        <div class="modal-field full-width" id="addDirectMemberTeam" data-field="addDirectMemberTeam">
                            <div id="addDirectMemberTeamContainer"></div>
                            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="addDirectMemberTeamBtn" onclick="addDirectMemberTeamRow()">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i> <span class="btn-add-member-label">Add Team Member</span>
                            </button>
                            <div class="field-error" id="addDirectMemberTeamError"></div>
                        </div>
                    </div>

                    <!-- INDIVIDUAL USER SPECIFIC FIELDS: Desk · Aadhar · PAN (equal thirds) -->
                    <div id="addDirectMemberIndividualFields" style="display: none;">
                        <div class="modal-form-grid">
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="addDirectUserDeskNumber">Desk Number</label>
                                <input class="ds-input" type="text" id="addDirectUserDeskNumber" placeholder="Desk Number" aria-label="Desk Number" autocomplete="off">
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="addDirectUserAadharCard">Aadhar Card Document</label>
                                <label class="ds-file-drop" for="addDirectUserAadharCard">
                                    <input class="ds-file-native" type="file" id="addDirectUserAadharCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card Document">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="addDirectUserPanCard">PAN Card Document</label>
                                <label class="ds-file-drop" for="addDirectUserPanCard">
                                    <input class="ds-file-native" type="file" id="addDirectUserPanCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="PAN Card Document">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="booking-form-actions ds-form-page-actions">
                    <button class="btn-modal-cancel" type="button" onclick="closeMemberFormPage()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-user-plus"></i> Add Member</button>
                </div>
            
                        </form>
                    </div>
                    <div id="memberEditPanel" style="display: none;">
                        <form id="editUserForm" novalidate>
                <input type="hidden" id="editUserId">
                <div class="modal-body">
                    <div id="editUserModalAlert" class="alert-error" style="display: none; margin-bottom: 14px;"></div>
                    
                    <!-- BASIC CONTACT DETAILS -->
                    <div class="modal-form-grid member-contact-grid" style="margin-bottom: 20px;">
                        {{-- Row 1: Name · Email · Phone --}}
                        <div class="name-with-prefix">
                            <div class="modal-field ds-field ds-field-float name-prefix-select" data-float-field>
                                <label class="ds-label-float" for="editUserPrefix">Prefix</label>
                                <select id="editUserPrefix" class="is-empty js-ui-select ds-input" aria-label="Prefix" onchange="syncSelectEmptyState(this)">
                                    <option value=""></option>
                                    @foreach (\App\Models\User::PREFIXES as $__p)<option value="{{ $__p }}">{{ $__p }}</option>@endforeach
                                </select>
                            </div>
                            <div class="modal-field ds-field ds-field-float name-prefix-input" data-float-field>
                                <label class="ds-label-float" for="editUserName">Full / Business Name</label>
                                <input class="ds-input" type="text" id="editUserName" required placeholder="Full / Business Name" aria-label="Full / Business Name" autocomplete="off">
                                <div class="field-error" id="editUserNameError"></div>
                            </div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserEmail">Email Address</label>
                            <input class="ds-input" type="email" id="editUserEmail" required placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                            <div class="field-error" id="editUserEmailError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserPhone">Phone Number</label>
                            <input class="ds-input" type="tel" id="editUserPhone" placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                        </div>
                        {{-- Row 2: Address · Notes --}}
                        <div class="modal-field member-contact-half ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserBillingAddress">Billing address</label>
                            <textarea class="ds-textarea" id="editUserBillingAddress" rows="4" maxlength="2000" placeholder="Billing address (for rent invoices)" aria-label="Billing address"></textarea>
                        </div>
                        <div class="modal-field member-contact-half ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserNotes">Notes / Description</label>
                            <textarea class="ds-textarea" id="editUserNotes" rows="4" maxlength="5000" placeholder="Notes / Description (internal admin notes for this member)" aria-label="Notes / Description"></textarea>
                            <div class="field-error" id="editUserNotesError"></div>
                        </div>
                        {{-- Row 3: Account Type · Joining · Last --}}
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserAccountType">Account Type</label>
                            <select id="editUserAccountType" class="js-ui-select ds-input" aria-label="Account Type" onchange="syncSelectEmptyState(this); toggleEditUserAccountTypeFields()">
                                    <option value="business">Business Account</option>
                                    <option value="individual">Individual User</option>
                                </select>
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserJoiningDate">Joining date</label>
                            <input class="ds-input" type="date" id="editUserJoiningDate" aria-label="Joining date"
                                       oninput="syncTransactionDateEmptyState(this); syncMemberLastDateMin('editUserJoiningDate','editUserLastDate')"
                                       onchange="syncTransactionDateEmptyState(this); syncMemberLastDateMin('editUserJoiningDate','editUserLastDate')">
                            <div class="field-error" id="editUserJoiningDateError"></div>
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserLastDate">Last date</label>
                            <input class="ds-input" type="date" id="editUserLastDate" aria-label="Last date"
                                       oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                            <div class="field-error" id="editUserLastDateError"></div>
                        </div>
                        {{-- Row 4: GSTIN · Rent · GST checkbox + Status (shared cell) --}}
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserGstin">GSTIN</label>
                            <input class="ds-input" type="text" id="editUserGstin" maxlength="15" placeholder="GSTIN (optional)" aria-label="GSTIN" style="text-transform:uppercase;" autocomplete="off">
                        </div>
                        <div class="modal-field member-contact-quarter ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editUserRentAmount">Rent amount</label>
                            <input class="ds-input" type="number" id="editUserRentAmount" min="0" step="0.01" placeholder="Monthly rent amount (₹)" aria-label="Rent amount">
                        </div>
                        <div class="modal-field member-contact-quarter member-gst-status-row">
                            <label class="member-gst-check" for="editUserAutoRentGst">
                                <input type="checkbox" id="editUserAutoRentGst">
                                Apply GST on auto rent
                            </label>
                            <div class="member-status-switch">
                                <button type="button" class="ds-switch-btn" id="editUserStatusToggle" role="switch" aria-checked="true" aria-labelledby="editUserStatusLabel" onclick="toggleMemberStatusSwitch(this)">
                                    <span class="ds-switch-track" aria-hidden="true"></span>
                                    <span class="ds-control-halo ds-switch-halo" aria-hidden="true"><span class="ds-switch-thumb"></span></span>
                                </button>
                                <div class="member-status-switch-text">
                                    <span id="editUserStatusLabel" class="member-status-switch-label">Status</span>
                                    <span class="member-status-switch-state" data-status-state>Active</span>
                                </div>
                                <select id="editUserStatus" class="sr-only" tabindex="-1" aria-hidden="true">
                                    <option value="1">Active</option>
                                    <option value="0">Disabled</option>
                                </select>
                            </div>
                        </div>
                        {{-- Row 5: Desk Numbers · Desk Count (span 8 / two thirds like GSTIN+Rent; third empty) --}}
                        <div class="member-desk-row member-desk-biz" style="display: none;">
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="editBizDeskNumber">Desk Numbers</label>
                                <input class="ds-input" type="text" id="editBizDeskNumber" placeholder="Desk Numbers" aria-label="Desk Numbers" autocomplete="off">
                            </div>
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="editBizDeskCount">Desk Count</label>
                                <select id="editBizDeskCount" class="js-ui-select ds-input" aria-label="Desk Count" onchange="syncSelectEmptyState(this); updateDeskSeatHints()">
                                    @for($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Desk' : 'Desks' }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- BUSINESS ACCOUNT SPECIFIC EDIT FIELDS -->
                    <div id="editBusinessFieldsSection" style="display: none;">
                        <div class="modal-form-grid" style="margin-bottom: 20px;">
                            {{-- Row 5: Upload Aadhar/PAN · Company certificate · GST certificate --}}
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="editBizAadharPanCards">Upload Aadhar Card / PAN Card Documents</label>
                                <label class="ds-file-drop" for="editBizAadharPanCards">
                                    <input class="ds-file-native" type="file" id="editBizAadharPanCards" multiple accept=".pdf,.png,.jpg,.jpeg" aria-label="Upload Aadhar Card / PAN Card Documents">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="editBizRegisterCert">Company certificate</label>
                                <label class="ds-file-drop" for="editBizRegisterCert">
                                    <input class="ds-file-native" type="file" id="editBizRegisterCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="Company certificate">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="editBizGstCert">GST certificate</label>
                                <label class="ds-file-drop" for="editBizGstCert">
                                    <input class="ds-file-native" type="file" id="editBizGstCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="GST certificate">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <!-- UPLOADED DOCUMENTS PREVIEW: after uploads (JS may relocate for Individual) -->
                            <div id="editUserDocsSection" class="attached-docs-panel full-width" style="display: none;">
                                <button type="button" class="attached-docs-toggle" id="editUserDocsToggle"
                                        aria-expanded="true" aria-controls="editUserExistingDocs"
                                        onclick="toggleAttachedDocsPanel(this)">
                                    <span class="attached-docs-toggle-main">
                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                        <span class="attached-docs-title">Currently Attached Documents</span>
                                        <span class="attached-docs-count" id="editUserDocsCount">0</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down attached-docs-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="attached-docs-body">
                                    <div id="editUserExistingDocs" class="doc-grid-container" role="list"></div>
                                </div>
                            </div>
                        </div>

                        <!-- EDIT ADDITIONAL TEAM MEMBERS SECTION FOR BUSINESS -->
                        <p style="font-size: 12px; color: var(--muted-foreground); margin-top: 0; margin-bottom: 10px;">Name/email/phone only here. Personal Aadhar/PAN and desk details are managed via each team member’s Edit action. <span id="editSeatHint" style="font-weight:600;"></span></p>
                        <div id="editAdditionalMembersContainer"></div>
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="editAddMemberTeamBtn" onclick="addEditMemberRow()">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i> <span class="btn-add-member-label">Add Team Member</span>
                        </button>
                    </div>

                    <!-- INDIVIDUAL USER SPECIFIC EDIT FIELDS: Desk · Aadhar · PAN (equal thirds) -->
                    <div id="editIndividualFieldsSection" style="display: none;">
                        <div class="modal-form-grid">
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label class="ds-label-float" for="editIndDeskNumber">Desk Number</label>
                                <input class="ds-input" type="text" id="editIndDeskNumber" placeholder="Desk Number" aria-label="Desk Number" autocomplete="off">
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="editIndAadharCard">Aadhar Card Document</label>
                                <label class="ds-file-drop" for="editIndAadharCard">
                                    <input class="ds-file-native" type="file" id="editIndAadharCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card Document">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                            <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="editIndPanCard">PAN Card Document</label>
                                <label class="ds-file-drop" for="editIndPanCard">
                                    <input class="ds-file-native" type="file" id="editIndPanCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="PAN Card Document">
                                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="booking-form-actions ds-form-page-actions">
                    <button class="btn-modal-cancel" type="button" onclick="closeMemberFormPage()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
                    </div>
                </div>
            </div>

            <!-- TAB 4: BOOKINGS (Design Kit Data table: status tabs, Show + Search, float-label filters; week board stays) -->
            <div id="tab-bookings" class="tab-content ds-list-shell">
                <div class="toolbar ds-list-head">
                    <div class="toolbar-header ds-list-tabs-row">
                        <!-- Kit text tabs (underline + count pill); drives hidden #bookingStatusFilter -->
                        <nav class="ds-tabs ds-table-tabs" id="bookingStatusTabs" role="tablist" aria-label="Filter bookings by status">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-status="active" onclick="setBookingStatusTab('active')">Active <span class="ds-tab-count" data-count-for="active">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="pending" onclick="setBookingStatusTab('pending')">Pending <span class="ds-tab-count" data-count-for="pending">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="confirmed" onclick="setBookingStatusTab('confirmed')">Confirmed <span class="ds-tab-count" data-count-for="confirmed">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="cancelled" onclick="setBookingStatusTab('cancelled')">Cancelled <span class="ds-tab-count" data-count-for="cancelled">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="completed" onclick="setBookingStatusTab('completed')">Completed <span class="ds-tab-count" data-count-for="completed">0</span></button>
                        </nav>
                        <select id="bookingStatusFilter" class="ds-status-sync" hidden tabindex="-1" aria-hidden="true" onchange="loadBookings(1)">
                            <option value="active" selected>Active</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <div class="toolbar-header-actions">
                            <button type="button" class="btn-secondary-outline" id="complimentarySettingsBtn" onclick="openComplimentarySettingsModal()">
                                Complimentary: <span id="complimentarySettingsLabel">2h</span>
                            </button>
                            <button type="button" class="btn-secondary-outline" id="printingComplimentarySettingsBtn" onclick="openPrintingComplimentarySettingsModal()">
                                Printing complimentary: <span id="printingComplimentarySettingsLabel">50p</span>
                            </button>
                            <button type="button" class="btn-add" onclick="openBookingFormPage()"><i class="fa-solid fa-plus"></i> New Booking</button>
                        </div>
                    </div>
                </div>

                <div id="bookingWeekStrip" class="booking-week-strip"></div>

                <div class="toolbar">
                    <!-- DATA TABLE TOOLBAR (Design Kit .ds-table-toolbar): Show + Search on row 1, filters on row 2 inside the same card -->
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="bookingPerPageSelect">Show</label>
                                <select id="bookingPerPageSelect" class="js-ui-select" aria-label="Entries per page" onchange="loadBookings(1)">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                <label class="ds-float-label" for="bookingSearchInput">Search</label>
                                <div class="search-box ds-search-input">
                                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                    <input type="search" id="bookingSearchInput" class="ds-search-input-control" placeholder="Member, room or booked for" aria-label="Search bookings" oninput="debounceLoadBookings()" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <div class="ds-table-toolbar-filters" role="group" aria-label="More booking filters">
                            <div class="ds-table-filters-inner">
                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-select" data-float-field>
                                    <label class="ds-float-label" for="bookingRoomFilter">Room</label>
                                    <select id="bookingRoomFilter" class="js-ui-select" onchange="loadBookings(1)">
                                        <option value="">All Rooms</option>
                                    </select>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear room" onclick="clearFloatSelect('bookingRoomFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-combobox" data-float-field>
                                    <label class="ds-float-label" for="bookingCompanySearch">Company</label>
                                    <div class="member-combobox is-empty" id="bookingCompanyCombobox" data-member-combobox>
                                        <input type="text" id="bookingCompanySearch" role="combobox"
                                               aria-expanded="false" aria-controls="bookingCompanyListbox"
                                               aria-autocomplete="list" aria-label="Company"
                                               autocomplete="off" placeholder="Search company…">
                                        <select id="bookingCompanyFilter" class="sr-only" tabindex="-1" aria-hidden="true">
                                            <option value="">All Companies</option>
                                        </select>
                                        <ul id="bookingCompanyListbox" class="member-combobox-list" role="listbox" hidden></ul>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear company" onclick="clearFloatCombobox('bookingCompanyFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-combobox" data-float-field>
                                    <label class="ds-float-label" for="bookingUserSearch">User</label>
                                    <div class="member-combobox is-empty" id="bookingUserCombobox" data-member-combobox>
                                        <input type="text" id="bookingUserSearch" role="combobox"
                                               aria-expanded="false" aria-controls="bookingUserListbox"
                                               aria-autocomplete="list" aria-label="User"
                                               autocomplete="off" placeholder="Search user…">
                                        <select id="bookingUserFilter" class="sr-only" tabindex="-1" aria-hidden="true">
                                            <option value="">All Users</option>
                                        </select>
                                        <ul id="bookingUserListbox" class="member-combobox-list" role="listbox" hidden></ul>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear user" onclick="clearFloatCombobox('bookingUserFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-date" data-float-field>
                                    <label class="ds-float-label" for="bookingDateFrom">From</label>
                                    <div class="input-icon-wrap date-field">
                                        <input type="date" id="bookingDateFrom" aria-label="Booking date from" onchange="loadBookings(1)">
                                        <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear booking from date" onclick="clearFloatDate('bookingDateFrom')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-date" data-float-field>
                                    <label class="ds-float-label" for="bookingDateTo">To</label>
                                    <div class="input-icon-wrap date-field">
                                        <input type="date" id="bookingDateTo" aria-label="Booking date to" onchange="loadBookings(1)">
                                        <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear booking to date" onclick="clearFloatDate('bookingDateTo')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <button type="button" class="filter-today-btn" title="Filter to today (IST)" onclick="filterBookingsToday()"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Today</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                    <table class="ds-table ds-table-bookings">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Room</th>
                                <th>Schedule</th>
                                <th>Mode</th>
                                <th>Status</th>
                                <th class="ds-col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTableBody">
                            <tr class="ds-table-state-row">
                                <td colspan="6"><div class="ds-table-empty">Loading bookings…</div></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <div class="pagination-bar ds-table-footer" id="bookingsPaginationBar">
                        <span id="bookingsPaginationInfo" class="ds-pagination-meta">Showing 0 to 0 of 0 entries</span>
                        <div class="page-btns ds-page-btns" id="bookingsPaginationControls"></div>
                    </div>
                </div>
            </div>

            <!-- FULL-PAGE: NEW / EDIT BOOKING (title/breadcrumb in shell topbar) -->
            <div id="bookingFormPage" class="booking-form-page ds-form-page">
                <div class="booking-form-card">
                    <form id="bookingForm" novalidate>
                        <input type="hidden" id="bookingId">
                        <!-- Hidden date; start/end live in calendar Design Kit time pickers -->
                        <input type="hidden" id="bookingDate">
                        <div id="bookingFormError" class="booking-form-error" style="display:none;"></div>
                        @include('partials.booking-form-fields', ['variant' => 'admin'])
                        <div class="booking-form-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeBookingFormPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit" id="bookingSubmitBtn"><i class="fa-solid fa-floppy-disk"></i> Save Booking</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TAB 5: TRANSACTIONS (Design Kit Data table: status tabs, Show + Search, float-label filters) -->
            <div id="tab-transactions" class="tab-content ds-list-shell">
                <div class="toolbar">
                    <div class="toolbar-header ds-list-tabs-row">
                        <!-- Kit text tabs (underline + count pill); drives hidden #transactionStatusFilter -->
                        <nav class="ds-tabs ds-table-tabs" id="transactionStatusTabs" role="tablist" aria-label="Filter transactions by status">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-status="" onclick="setTransactionStatusTab('')">All <span class="ds-tab-count" data-count-for="">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="pending" onclick="setTransactionStatusTab('pending')">Pending <span class="ds-tab-count" data-count-for="pending">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="paid" onclick="setTransactionStatusTab('paid')">Paid <span class="ds-tab-count" data-count-for="paid">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="refunded" onclick="setTransactionStatusTab('refunded')">Refunded <span class="ds-tab-count" data-count-for="refunded">0</span></button>
                        </nav>
                        <select id="transactionStatusFilter" class="ds-status-sync" hidden tabindex="-1" aria-hidden="true" onchange="loadTransactions(1)">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="refunded">Refunded</option>
                        </select>
                        <div class="toolbar-header-actions">
                            <button type="button" class="btn-secondary-outline" onclick="openInvoiceSettingsModal()">
                                <i class="fa-solid fa-file-invoice"></i> Invoice Settings
                            </button>
                            <button type="button" class="btn-add" onclick="openTransactionFormPage()"><i class="fa-solid fa-plus"></i> New Transaction</button>
                        </div>
                    </div>

                    <!-- DATA TABLE TOOLBAR (Design Kit .ds-table-toolbar): ONE row — Show (left) · Type, Member, Search (right) -->
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="transactionPerPageSelect">Show</label>
                                <select id="transactionPerPageSelect" class="js-ui-select" aria-label="Entries per page" onchange="loadTransactions(1)">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="ds-table-toolbar-filters ds-toolbar-filters-inline" role="group" aria-label="Transaction filters and search">
                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-select" data-float-field>
                                    <label class="ds-float-label" for="transactionTypeFilter">Type</label>
                                    <select id="transactionTypeFilter" class="js-ui-select" onchange="loadTransactions(1)">
                                        <option value="">All Types</option>
                                        <option value="deposit">Deposit</option>
                                        <option value="rent">Rent</option>
                                    </select>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear type" onclick="clearFloatSelect('transactionTypeFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-combobox" data-float-field>
                                    <label class="ds-float-label" for="transactionMemberFilterSearch">Member</label>
                                    <div class="member-combobox is-empty" id="transactionMemberComboboxFilter" data-member-combobox>
                                        <input type="text" id="transactionMemberFilterSearch" role="combobox"
                                               aria-expanded="false" aria-controls="transactionMemberFilterListbox"
                                               aria-autocomplete="list" aria-label="Member"
                                               autocomplete="off" placeholder="Search member…">
                                        <select id="transactionMemberFilter" class="sr-only" tabindex="-1" aria-hidden="true">
                                            <option value="">All Members</option>
                                        </select>
                                        <ul id="transactionMemberFilterListbox" class="member-combobox-list" role="listbox" hidden></ul>
                                    </div>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear member" onclick="clearFloatCombobox('transactionMemberFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>

                                <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                    <label class="ds-float-label" for="transactionSearchInput">Search</label>
                                    <div class="search-box ds-search-input">
                                        <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                        <input type="search" id="transactionSearchInput" class="ds-search-input-control" placeholder="Member, guest, method or invoice" aria-label="Search transactions" oninput="debounceLoadTransactions()" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                    <table class="ds-table ds-table-transactions">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Period</th>
                                <th>Status</th>
                                <th>Method</th>
                                <th class="ds-col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsTableBody">
                            <tr class="ds-table-state-row">
                                <td colspan="8"><div class="ds-table-empty">Loading transactions…</div></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <div class="pagination-bar ds-table-footer" id="transactionsPaginationBar">
                        <span id="transactionsPaginationInfo" class="ds-pagination-meta">Showing 0 to 0 of 0 entries</span>
                        <div class="page-btns ds-page-btns" id="transactionsPaginationControls"></div>
                    </div>
                </div>
            </div>

            <!-- FULL-PAGE: NEW / EDIT TRANSACTION (title/breadcrumb in shell topbar) -->
            <div id="transactionFormPage" class="admin-form-page ds-form-page">
                <div class="booking-form-card">
                    <form id="transactionForm" novalidate>
                <input type="hidden" id="transactionId">
                <div class="modal-body">
                    <div id="transactionFormError" class="booking-form-error" style="display:none;"></div>
                    <div class="modal-form-grid">
                        {{-- Row 1: Member/Other · Type · Amount --}}
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionMemberSearch">Member</label>
                            <div class="member-combobox is-empty" id="transactionMemberCombobox" data-member-combobox>
<input class="ds-input" type="text" id="transactionMemberSearch" role="combobox"
                                       aria-expanded="false" aria-controls="transactionMemberListbox"
                                       aria-autocomplete="list" aria-label="Member"
                                       autocomplete="off" placeholder="Search member…">
                                <select id="transactionUserId" class="sr-only" tabindex="-1" aria-hidden="true" required></select>
                                <ul id="transactionMemberListbox" class="member-combobox-list" role="listbox" hidden></ul>
                            </div>
                            <div class="field-error" id="transactionUserIdError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionType">Type</label>
                            <select id="transactionType" class="js-ui-select ds-input" required aria-label="Type" onchange="syncSelectEmptyState(this); syncTransactionPeriodRequirements()">
                                    <option value="deposit">Deposit</option>
                                    <option value="rent">Rent</option>
                                </select>
                            <div class="field-error" id="transactionTypeError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionAmount">Amount (₹)</label>
                            <input class="ds-input" type="number" id="transactionAmount" min="0" step="0.01" required placeholder="Amount (₹)" aria-label="Amount (₹)" oninput="updateTransactionGstPreview()">
                            <div class="field-error" id="transactionAmountError"></div>
                        </div>
                        {{-- Row 2: Paid date · Period start · Period end --}}
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionPaidAt"  id="transactionPaidAtLabel">Date</label>
                            <input class="ds-input" type="date" id="transactionPaidAt" aria-label="Date" oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                            <div class="field-error" id="transactionPaidAtError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" id="transactionPeriodStartField" data-float-field>
                            <label class="ds-label-float" for="transactionPeriodStart">Start date</label>
                            <input class="ds-input" type="date" id="transactionPeriodStart" aria-label="Start date" oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                            <div class="field-error" id="transactionPeriodStartError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" id="transactionPeriodEndField" data-float-field>
                            <label class="ds-label-float" for="transactionPeriodEnd"  id="transactionPeriodEndLabel">End date</label>
                            <input class="ds-input" type="date" id="transactionPeriodEnd" aria-label="End date" oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                            <div class="field-error" id="transactionPeriodEndError"></div>
                        </div>
                        {{-- Row 3: Status · Method · Guest name (Other) / spacer --}}
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionStatus">Status</label>
                            <select id="transactionStatus" class="js-ui-select ds-input" aria-label="Status" onchange="syncSelectEmptyState(this); onTransactionStatusChange()">
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="refunded">Refunded</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="transactionMethod">Method</label>
                            <select id="transactionMethod" class="is-empty js-ui-select ds-input" aria-label="Method" onchange="syncSelectEmptyState(this)">
                                    <option value="" disabled selected hidden>Method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Bank">Bank</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" id="transactionGuestNameField" style="display:none;" data-float-field>
                            <label class="ds-label-float" for="transactionGuestName">Guest name</label>
                            <input class="ds-input" type="text" id="transactionGuestName" maxlength="255" placeholder="Guest name" aria-label="Guest name" oninput="updateTransactionGstPreview()">
                            <div class="field-error" id="transactionGuestNameError"></div>
                        </div>
                        <div class="modal-field" id="transactionGuestNameSpacer" aria-hidden="true"></div>
                        {{-- Other-only: Address · Desk count --}}
                        <div class="modal-field ds-field ds-field-float" id="transactionGuestAddressField" style="display:none; grid-column: 1 / span 2;" data-float-field>
                            <label class="ds-label-float" for="transactionGuestAddress">Address</label>
                            <textarea class="ds-textarea" id="transactionGuestAddress" rows="2" maxlength="2000" placeholder="Address (for invoice Bill To)" aria-label="Address" oninput="updateTransactionGstPreview()"></textarea>
                            <div class="field-error" id="transactionGuestAddressError"></div>
                        </div>
                        <div class="modal-field ds-field ds-field-float" id="transactionGuestDeskCountField" style="display:none;" data-float-field>
                            <label class="ds-label-float" for="transactionGuestDeskCount">Desk count</label>
                            <input class="ds-input" type="number" id="transactionGuestDeskCount" min="1" max="20" step="1" placeholder="Desks (1–20)" aria-label="Desk count" oninput="updateTransactionGstPreview()">
                            <div class="field-error" id="transactionGuestDeskCountError"></div>
                        </div>
                        {{-- Notes --}}
                        <div class="modal-field ds-field ds-field-float" style="grid-column: 1 / -1;" data-float-field>
                            <label class="ds-label-float" for="transactionNotes">Notes</label>
                            <textarea class="ds-textarea" id="transactionNotes" rows="3" placeholder="Notes" aria-label="Notes"></textarea>
                        </div>
                        {{-- Apply GST — after Notes --}}
                        <div class="transaction-gst-block transaction-gst-card" id="transactionGstBlock" style="display:none;">
                            <div class="transaction-gst-card-header" id="transactionGstEnabledField">
                                <label for="transactionGstEnabled">
                                    <input type="checkbox" id="transactionGstEnabled" onchange="onTransactionGstEnabledChange()" style="width:auto; margin:0;">
                                    Apply GST
                                </label>
                            </div>
                            <div class="transaction-gst-card-body" id="transactionGstCardBody">
                                <div class="transaction-gst-card-row">
                                    <div class="modal-field ds-field ds-field-float" id="transactionBuyerGstinField" data-float-field>
                            <label class="ds-label-float" for="transactionBuyerGstin">GSTIN</label>
                            <input class="ds-input" type="text" id="transactionBuyerGstin" maxlength="15" placeholder="15-CHARACTER GSTIN" aria-label="GSTIN"
                                                   autocomplete="off" style="text-transform:uppercase;"
                                                   oninput="this.dataset.touched='1'; this.value = this.value.toUpperCase().replace(/[^0-9A-Z]/g, ''); updateTransactionGstPreview()">
                                        <div class="field-error" id="transactionBuyerGstinError"></div>
                                    </div>
                                    <div id="transactionGstPreview" class="gst-preview-box"></div>
                                </div>
                            </div>
                        </div>
                        {{-- Other-only docs: after GST --}}
                        <div id="transactionGuestDocsField" class="modal-field" style="display:none; grid-column: 1 / -1;">
                            <div id="transactionGuestDocsSection" class="attached-docs-panel full-width" style="display: none;">
                                <button type="button" class="attached-docs-toggle" id="transactionGuestDocsToggle"
                                        aria-expanded="true" aria-controls="transactionGuestExistingDocs"
                                        onclick="toggleAttachedDocsPanel(this)">
                                    <span class="attached-docs-toggle-main">
                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                        <span class="attached-docs-title">Currently Attached Documents</span>
                                        <span class="attached-docs-count" id="transactionGuestDocsCount">0</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down attached-docs-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="attached-docs-body">
                                    <div id="transactionGuestExistingDocs" class="doc-grid-container" role="list"></div>
                                </div>
                            </div>
                            <label for="transactionGuestDocs" class="sr-only">Aadhar/PAN doc</label>
                            <input type="file" id="transactionGuestDocs" multiple accept=".pdf,.jpg,.jpeg,.png" aria-label="Aadhar/PAN doc">
                            <small style="color: var(--muted-foreground); font-size: 11px; margin-top: 4px; display: block;">Upload Aadhar or PAN card documents (select multiple if needed).</small>
                            <div class="field-error" id="transactionGuestDocsError"></div>
                        </div>
                        <div id="transactionInvoiceActions" style="display:none; grid-column: 1 / -1; gap: 8px; flex-wrap: wrap; align-items: center;">
                            <button type="button" class="btn-secondary-outline" id="transactionDownloadInvoiceBtn" title="Download invoice PDF" onclick="downloadTransactionInvoice()" style="display:none;">
                                <i class="fa-solid fa-download"></i> Download Invoice
                            </button>
                            <span id="transactionInvoiceNumber" style="font-size:12px; color:var(--muted-foreground);"></span>
                        </div>
                    </div>
                </div>
                <div class="booking-form-actions">
                    <button class="btn-modal-cancel" type="button" onclick="closeTransactionFormPage()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Transaction</button>
                </div>
            </form>
                </div>
            </div>

            <!-- FULL-PAGE: CREATE USER ACCOUNT FROM ENQUIRY (title/breadcrumb in shell topbar) -->
            <div id="createUserFormPage" class="admin-form-page ds-form-page">
                <div class="ds-form-step-toolbar booking-form-toolbar">
                    <div class="admin-form-toolbar-extra">
                        <button type="button" id="btnBackToStep1" class="btn-back-step" style="display: none;" onclick="goToCreateUserStep(1)">
                            <i class="fa-solid fa-arrow-left"></i> Change Type
                        </button>
                    </div>
                </div>
                <div class="booking-form-card">
                    <div id="createUserStep1" class="modal-body">
                        <p class="account-type-intro">
                            Please select whether you are creating a <strong>Business / Team Account</strong> or an <strong>Individual Member Account</strong> for this enquiry.
                        </p>
                        <div class="account-type-grid">
                            <div class="account-card" onclick="selectAccountType('business')">
                                <span class="account-card-badge">Team / Company</span>
                                <div class="account-card-icon"><i class="fa-solid fa-building-user"></i></div>
                                <h3 class="account-card-title">Business Account</h3>
                                <p class="account-card-desc">For registered companies & corporate teams. Includes company desk allocation, GST & Registration certificates, and multi-user registration options.</p>
                            </div>
                            <div class="account-card" onclick="selectAccountType('individual')">
                                <span class="account-card-badge">Solo / Member</span>
                                <div class="account-card-icon"><i class="fa-solid fa-user"></i></div>
                                <h3 class="account-card-title">Individual User</h3>
                                <p class="account-card-desc">For solo members or freelancers. Includes desk count selection and personal ID verification (Aadhar Card & PAN Card uploads).</p>
                            </div>
                        </div>
                    </div>

                    <form id="createUserForm" style="display: none;" novalidate>
                        <input type="hidden" id="createUserEnquiryId">
                        <input type="hidden" id="createUserAccountType" value="individual">

                        <div class="modal-body">
                            <div id="createUserFormAlert" class="alert-error" style="display: none; margin-bottom: 14px;"></div>

                            <div class="admin-form-section-title">
                                <i class="fa-solid fa-id-card"></i> Member Contact Details (Pre-filled)
                            </div>
                            <div class="modal-form-grid" style="margin-bottom: 20px;">
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserName">Full / Business Name</label>
                            <input class="ds-input" type="text" id="createUserName" required placeholder="Full / Business Name" aria-label="Full / Business Name" autocomplete="off">
                                    <div class="field-error" id="createUserNameError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserEmail">Email Address</label>
                            <input class="ds-input" type="email" id="createUserEmail" required placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                                    <div class="field-error" id="createUserEmailError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserPhone">Phone Number</label>
                            <input class="ds-input" type="tel" id="createUserPhone" placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserGstin">GSTIN</label>
                            <input class="ds-input" type="text" id="createUserGstin" maxlength="15" placeholder="GSTIN (optional)" aria-label="GSTIN" style="text-transform:uppercase;" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" style="grid-column: 1 / -1;" data-float-field>
                            <label class="ds-label-float" for="createUserBillingAddress">Billing address</label>
                            <textarea class="ds-textarea" id="createUserBillingAddress" rows="2" maxlength="2000" placeholder="Billing address (for rent invoices)" aria-label="Billing address"></textarea>
                                </div>
                                <div class="modal-field ds-field ds-field-float" style="grid-column: 1 / -1;" data-float-field>
                            <label class="ds-label-float" for="createUserNotes">Notes / Description</label>
                            <textarea class="ds-textarea" id="createUserNotes" rows="2" maxlength="5000" placeholder="Notes / Description (internal admin notes for this member)" aria-label="Notes / Description"></textarea>
                                    <div class="field-error" id="createUserNotesError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserJoiningDate">Joining date</label>
                            <input class="ds-input" type="date" id="createUserJoiningDate" aria-label="Joining date"
                                               oninput="syncTransactionDateEmptyState(this); syncMemberLastDateMin('createUserJoiningDate','createUserLastDate')"
                                               onchange="syncTransactionDateEmptyState(this); syncMemberLastDateMin('createUserJoiningDate','createUserLastDate')">
                                    <div class="field-error" id="createUserJoiningDateError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserLastDate">Last date</label>
                            <input class="ds-input" type="date" id="createUserLastDate" aria-label="Last date"
                                               oninput="syncTransactionDateEmptyState(this)" onchange="syncTransactionDateEmptyState(this)">
                                    <div class="field-error" id="createUserLastDateError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserRentAmount">Rent amount</label>
                            <input class="ds-input" type="number" id="createUserRentAmount" min="0" step="0.01" placeholder="Monthly rent amount (₹)" aria-label="Rent amount">
                                </div>
                                <div class="modal-field">
                                    <label class="member-gst-check" for="createUserAutoRentGst">
                                        <input type="checkbox" id="createUserAutoRentGst">
                                        Apply GST on auto rent
                                    </label>
                                </div>
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="createUserStatus">Status</label>
                            <select id="createUserStatus" class="js-ui-select ds-input" aria-label="Status" onchange="syncSelectEmptyState(this)">
                                            <option value="1" selected>Active</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                </div>
                            </div>

                            <div id="businessFieldsSection" style="display: none;">
                                <div class="admin-form-section-title">
                                    <i class="fa-solid fa-briefcase"></i> Business Details & Documents
                                </div>
                                <div class="modal-form-grid" style="margin-bottom: 20px;">
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="bizDeskNumbers">Desk Numbers</label>
                            <input class="ds-input" type="text" id="bizDeskNumbers" placeholder="Desk Numbers" aria-label="Desk Numbers" autocomplete="off">
                                    </div>
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="bizDeskCount">Desk Count</label>
                            <select id="bizDeskCount" class="js-ui-select ds-input" aria-label="Desk Count" onchange="syncSelectEmptyState(this); updateDeskSeatHints()">
                                                @for($i = 1; $i <= 20; $i++)
                                                    <option value="{{ $i }}" @selected($i === 5)>{{ $i }} {{ $i === 1 ? 'Desk' : 'Desks' }}</option>
                                                @endfor
                                            </select>
                                        <div class="field-error" id="bizDeskCountError"></div>
                                    </div>
                                    <div class="modal-field full-width ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="bizAadharPanCards">Aadhar Card / PAN Card Documents</label>
                                        <label class="ds-file-drop" for="bizAadharPanCards">
                                            <input class="ds-file-native" type="file" id="bizAadharPanCards" multiple accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card / PAN Card Documents">
                                            <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                            <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                        </label>
                                        <small style="color: var(--muted-foreground); font-size: 11px; margin-top: 4px; display: block;">Upload Aadhar or PAN card documents (select multiple if needed). Min 1 required.</small>
                                        <div class="field-error" id="bizAadharPanCardsError"></div>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="bizRegisterCert">Company certificate</label>
                                        <label class="ds-file-drop" for="bizRegisterCert">
                                            <input class="ds-file-native" type="file" id="bizRegisterCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="Company certificate">
                                            <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                            <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                        </label>
                                        <small style="color: var(--muted-foreground); font-size: 11px; margin-top: 4px; display: block;">Upload company registration certificate (PDF, PNG, or JPG).</small>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="bizGstCert">GST certificate</label>
                                        <label class="ds-file-drop" for="bizGstCert">
                                            <input class="ds-file-native" type="file" id="bizGstCert" accept=".pdf,.png,.jpg,.jpeg" aria-label="GST certificate">
                                            <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                            <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                        </label>
                                        <small style="color: var(--muted-foreground); font-size: 11px; margin-top: 4px; display: block;">Upload GST registration certificate (PDF, PNG, or JPG).</small>
                                    </div>
                                </div>

                                <div class="admin-form-section-title" style="display: flex; align-items: center; justify-content: space-between;">
                                    <span><i class="fa-solid fa-users-gear"></i> Additional Team Members</span>
                                </div>
                                <p style="font-size: 12px; color: var(--muted-foreground); margin-top: -6px; margin-bottom: 10px;">Add additional team members belonging to this Business Account. <span id="createUserSeatHint" style="font-weight:600;"></span></p>
                                <div class="modal-field full-width" id="additionalMembers" data-field="additionalMembers">
                                    <div id="additionalMembersContainer"></div>
                                    <button type="button" class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="createUserAddMemberBtn" onclick="addMemberRow()">
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i> <span class="btn-add-member-label">Add Team Member</span>
                                    </button>
                                    <div class="field-error" id="additionalMembersError"></div>
                                </div>
                            </div>

                            <div id="individualFieldsSection" style="display: none;">
                                <div class="admin-form-section-title">
                                    <i class="fa-solid fa-chair"></i> Desk Assignment & ID Verification
                                </div>
                                <div class="modal-form-grid">
                                    <div class="modal-field full-width ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="userDeskNumber">Desk Number</label>
                            <input class="ds-input" type="text" id="userDeskNumber" placeholder="Desk Number" aria-label="Desk Number" autocomplete="off">
                                    </div>
                                    <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="userAadharCard">Aadhar Card Document</label>
                                        <label class="ds-file-drop" for="userAadharCard">
                                            <input class="ds-file-native" type="file" id="userAadharCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card Document">
                                            <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                            <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                        </label>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                            <label class="ds-label-float" for="userPanCard">PAN Card Document</label>
                                        <label class="ds-file-drop" for="userPanCard">
                                            <input class="ds-file-native" type="file" id="userPanCard" accept=".pdf,.png,.jpg,.jpeg" aria-label="PAN Card Document">
                                            <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                            <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="booking-form-actions ds-form-page-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeCreateUserFormPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-user-check"></i> Create User Account</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- FULL-PAGE: ADD / EDIT TEAM MEMBER (title/breadcrumb in shell topbar) -->
            <div id="teamMemberFormPage" class="admin-form-page ds-form-page">
                <div class="booking-form-card">
                    <form id="addSingleTeamMemberForm" novalidate>
                        <input type="hidden" id="addSubMemberCompanyId">
                        <div class="modal-body">
                            <div id="addSingleTeamMemberModalAlert" class="alert-error" style="display: none; margin-bottom: 14px;"></div>
                            {{-- Row 1: Name · Email · Phone · Row 2: Desk · Aadhar · PAN (equal thirds / span 4) --}}
                            <div class="modal-form-grid member-contact-grid">
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberName">Member Name</label>
                                    <input class="ds-input" type="text" id="addSubMemberName" required placeholder="Full Name" aria-label="Member Name" autocomplete="off">
                                    <div class="field-error" id="addSubMemberNameError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberEmail">Email Address</label>
                                    <input class="ds-input" type="email" id="addSubMemberEmail" placeholder="Email Address" aria-label="Email Address" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberPhone">Phone Number</label>
                                    <input class="ds-input" type="tel" id="addSubMemberPhone" placeholder="Phone Number" aria-label="Phone Number" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberDeskNumber">Desk Number</label>
                                    <input class="ds-input" type="text" id="addSubMemberDeskNumber" placeholder="e.g. 104" aria-label="Desk Number" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberAadhar">Aadhar Card Document</label>
                                    <label class="ds-file-drop" for="addSubMemberAadhar">
                                        <input class="ds-file-native" type="file" id="addSubMemberAadhar" accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card Document">
                                        <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                        <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                    </label>
                                </div>
                                <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                                    <label class="ds-label-float" for="addSubMemberPan">PAN Card Document</label>
                                    <label class="ds-file-drop" for="addSubMemberPan">
                                        <input class="ds-file-native" type="file" id="addSubMemberPan" accept=".pdf,.png,.jpg,.jpeg" aria-label="PAN Card Document">
                                        <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                        <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="booking-form-actions ds-form-page-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeTeamMemberFormPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-plus"></i> Add to Company</button>
                        </div>
                    </form>

                    <form id="singleTeamMemberForm" style="display:none;" novalidate>
                        <input type="hidden" id="subMemberCompanyId">
                        <input type="hidden" id="subMemberId">
                        <div class="modal-body">
                            <div id="singleTeamMemberModalAlert" class="alert-error" style="display: none; margin-bottom: 14px;"></div>
                            {{-- Row 1: Name · Email · Phone · Row 2: Desk · Aadhar · PAN (equal thirds / span 4) --}}
                            <div class="modal-form-grid member-contact-grid" style="margin-bottom: 4px;">
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="subMemberName">Member Name</label>
                                    <input class="ds-input" type="text" id="subMemberName" required placeholder="Full Name" aria-label="Member Name" autocomplete="off">
                                    <div class="field-error" id="subMemberNameError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="subMemberEmail">Email Address</label>
                                    <input class="ds-input" type="email" id="subMemberEmail" placeholder="Email" aria-label="Email Address" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="subMemberPhone">Phone Number</label>
                                    <input class="ds-input" type="tel" id="subMemberPhone" placeholder="Phone" aria-label="Phone Number" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="subMemberDeskNumber">Desk Number</label>
                                    <input class="ds-input" type="text" id="subMemberDeskNumber" placeholder="e.g. 104" aria-label="Desk Number" autocomplete="off">
                                </div>
                                <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                                    <label class="ds-label-float" for="subMemberAadhar">Aadhar Card Document</label>
                                    <label class="ds-file-drop" for="subMemberAadhar">
                                        <input class="ds-file-native" type="file" id="subMemberAadhar" accept=".pdf,.png,.jpg,.jpeg" aria-label="Aadhar Card Document">
                                        <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                        <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                    </label>
                                </div>
                                <div class="modal-field ds-field ds-field-float ds-field-float-always" data-float-field>
                                    <label class="ds-label-float" for="subMemberPan">PAN Card Document</label>
                                    <label class="ds-file-drop" for="subMemberPan">
                                        <input class="ds-file-native" type="file" id="subMemberPan" accept=".pdf,.png,.jpg,.jpeg" aria-label="PAN Card Document">
                                        <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                                        <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                                    </label>
                                </div>
                                <div id="subMemberDocsSection" class="attached-docs-panel full-width" style="display: none;">
                                    <button type="button" class="attached-docs-toggle" id="subMemberDocsToggle"
                                            aria-expanded="true" aria-controls="subMemberExistingDocs"
                                            onclick="toggleAttachedDocsPanel(this)">
                                        <span class="attached-docs-toggle-main">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span class="attached-docs-title">Currently Attached Documents</span>
                                            <span class="attached-docs-count" id="subMemberDocsCount">0</span>
                                        </span>
                                        <i class="fa-solid fa-chevron-down attached-docs-chevron" aria-hidden="true"></i>
                                    </button>
                                    <div class="attached-docs-body">
                                        <div id="subMemberExistingDocs" class="doc-grid-container" role="list"></div>
                                    </div>
                                </div>
                            </div>
                            <small style="color:var(--muted-foreground); font-size:11px;">Only upload to replace existing documents. Leave blank to keep current files.</small>
                        </div>
                        <div class="booking-form-actions ds-form-page-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeTeamMemberFormPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Update Team Member</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- FULL-PAGE: SETTINGS (title/breadcrumb in shell topbar) -->
            <div id="settingsFormPage" class="admin-form-page ds-form-page">
                <div class="booking-form-card">
                    <form id="settingsForm" novalidate hidden style="display:none;">
                        <div class="modal-body">
                            <div id="settingsFormError" class="booking-form-error" style="display:none;"></div>
                            <div class="admin-form-section-title">
                                <i class="fa-solid fa-shield-halved"></i> Google reCAPTCHA
                            </div>
                            <div class="modal-form-grid">
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="settingsRecaptchaEnabled" data-settings-label="Contact Form Protection">Contact Form Protection</label>
                                    <select id="settingsRecaptchaEnabled" class="js-ui-select ds-input" required aria-label="Contact Form Protection" onchange="syncSelectEmptyState(this)">
                                        <option value="1">On</option>
                                        <option value="0">Off</option>
                                    </select>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="settingsRecaptchaMinScore" data-settings-label="Minimum Score">Minimum Score</label>
                                    <input class="ds-input" type="number" id="settingsRecaptchaMinScore" min="0" max="1" step="0.1" value="0.5" required placeholder=" " aria-label="Minimum Score">
                                </div>
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="settingsRecaptchaSiteKey" data-settings-label="Site Key">Site Key</label>
                                    <input class="ds-input" type="text" id="settingsRecaptchaSiteKey" autocomplete="off" spellcheck="false" placeholder=" " aria-label="Site Key">
                                </div>
                                <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="settingsRecaptchaSecretKey" data-settings-label="Secret Key">Secret Key</label>
                                    <input class="ds-input" type="text" id="settingsRecaptchaSecretKey" autocomplete="new-password" spellcheck="false" placeholder=" " aria-label="Secret Key">
                                </div>
                            </div>
                        </div>
                        <div class="booking-form-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeSettingsPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                        </div>

                    </form>
                    <form id="changePasswordForm" novalidate>
                        <div class="modal-body">
                            <div id="passwordFormError" class="booking-form-error" style="display:none;"></div>
                            <div class="admin-form-section-title">
                                <i class="fa-solid fa-lock"></i> Change Password
                            </div>
                            <div class="modal-form-grid">
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="pwdCurrent">Current Password</label>
                                    <input class="ds-input" type="password" id="pwdCurrent" autocomplete="current-password" placeholder=" " aria-label="Current Password" required>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="pwdNew">New Password</label>
                                    <input class="ds-input" type="password" id="pwdNew" autocomplete="new-password" minlength="8" placeholder=" " aria-label="New Password" required>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label class="ds-label-float" for="pwdConfirm">Confirm New Password</label>
                                    <input class="ds-input" type="password" id="pwdConfirm" autocomplete="new-password" minlength="8" placeholder=" " aria-label="Confirm New Password" required>
                                </div>
                            </div>
                            <p class="ds-field-hint">Use at least 8 characters. You will stay signed in after changing your password.</p>
                        </div>
                        <div class="booking-form-actions">
                            <button class="btn-modal-cancel" type="button" onclick="closeSettingsPage()">Cancel</button>
                            <button type="submit" class="btn-modal-submit" id="pwdSaveBtn"><i class="fa-solid fa-floppy-disk"></i> Update Password</button>
                        </div>
                    </form>
                </div>
            </div>



    <!-- FULL-PAGE: EDIT AGREEMENT CONTENT (title/breadcrumb in shell topbar) -->
            <div id="editAgreementContentPage" class="admin-form-page ds-form-page">
                <div class="booking-form-card">
                    <div class="modal-body">
                        <p class="ds-form-hint">
                            Edit the agreement body content. Use the placeholder buttons below to insert dynamic fields — they will be replaced with actual member data when generating the agreement.
                        </p>
                        <div style="display:flex; flex-wrap:wrap; gap:16px; margin-bottom:16px;">
                            <div class="modal-field ds-field ds-field-float" data-float-field style="flex:1 1 280px; max-width:420px;">
                                <label class="ds-label-float" for="agreementTemplateId">Agreement type</label>
                                <select id="agreementTemplateId" class="js-ui-select ds-input" aria-label="Agreement type"
                                        onchange="syncSelectEmptyState(this); onAgreementTemplateChange(this.value)">
                                    @foreach ($__agrTemplates as $__t)<option value="{{ $__t->id }}">{{ $__t->template_name }}</option>@endforeach
                                </select>
                            </div>
                            <div class="modal-field ds-field ds-field-float" data-float-field style="flex:1 1 280px; max-width:420px;">
                                <label class="ds-label-float" for="agreementTemplateName">Template name</label>
                                <input class="ds-input" type="text" id="agreementTemplateName" maxlength="100" placeholder=" " autocomplete="off" aria-label="Template name">
                            </div>
                        </div>
                        <div class="placeholder-helper-bar">
                            <span class="placeholder-helper-label">INSERT:</span>
                            <button type="button" class="placeholder-btn" data-token="prefix">&#123;&#123;prefix&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="name">&#123;&#123;name&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="address">&#123;&#123;address&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="desk_count">&#123;&#123;desk_count&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="total_rent">&#123;&#123;total_rent&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="total_rent_words">&#123;&#123;total_rent_words&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="single_rent">&#123;&#123;single_rent&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="agreement_date">&#123;&#123;agreement_date&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="start_date">&#123;&#123;start_date&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="signatory_name">&#123;&#123;signatory_name&#125;&#125;</button>
                            <button type="button" class="placeholder-btn" data-token="signature">&#123;&#123;signature&#125;&#125;</button>
                        </div>
                        <div id="agreementTemplateEditorWrap">
                            <textarea id="agreementTemplateEditor" class="ds-template-editor" aria-label="Agreement template body"></textarea>
                        </div>
                    </div>
                    <div class="booking-form-actions ds-form-page-actions">
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="closeEditAgreementContentPage()">Cancel</button>
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="resetAgreementTemplate()"><i class="fa-solid fa-rotate-left"></i> Reset to Default</button>
                        <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" onclick="saveAgreementTemplate()"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                    </div>
                </div>
            </div>

        @include('partials.admin-shell-close')
    </div>

    <!-- MODAL: EDIT TESTIMONIAL (Design Kit form fields + footer) -->
    <div id="editTestimonialModal" class="modal-overlay">
        <div class="modal-box ds-modal-md">
            <div class="modal-header">
                <h2><i class="fa-solid fa-pen-to-square"></i> Edit Testimonial</h2>
                @include('partials.admin-modal-close', ['onclick' => 'closeEditTestimonialModal()'])
            </div>
            <form id="editTestimonialForm">
                <input type="hidden" id="editTestiId">
                <div class="modal-body">
                    <div class="modal-form-grid">
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiName">Name</label>
                            <input class="ds-input" type="text" id="editTestiName" required placeholder="Name" aria-label="Name" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiRole">Role / Designation</label>
                            <input class="ds-input" type="text" id="editTestiRole" placeholder="Role / Designation" aria-label="Role / Designation" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiSource">Source</label>
                            <select id="editTestiSource" class="js-ui-select ds-input" aria-label="Source">
                                    <option value="manual">Manual</option>
                                    <option value="google">Google</option>
                                    <option value="facebook">Facebook</option>
                                    <option value="website">Website</option>
                                    <option value="other">Other</option>
                                </select>
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiRating">Rating (1–5)</label>
                            <select id="editTestiRating" class="js-ui-select ds-input" aria-label="Rating (1–5)">
                                    <option value="5">★★★★★ (5)</option>
                                    <option value="4">★★★★☆ (4)</option>
                                    <option value="3">★★★☆☆ (3)</option>
                                    <option value="2">★★☆☆☆ (2)</option>
                                    <option value="1">★☆☆☆☆ (1)</option>
                                </select>
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiStatus">Status</label>
                            <select id="editTestiStatus" class="js-ui-select ds-input" aria-label="Status">
                                    <option value="1">Active (Published on website)</option>
                                    <option value="0">Inactive (Hidden)</option>
                                </select>
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="editTestiText">Review Text</label>
                            <textarea class="ds-textarea" id="editTestiText" required placeholder="Review text" aria-label="Review Text"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" type="button" onclick="closeEditTestimonialModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CUSTOM CONFIRMATION MODAL (Design Kit confirm / danger) -->
    <div id="confirmModal" class="modal-overlay">
        <div class="modal-box ds-modal-sm">
            <div class="modal-body ds-confirm-body">
                <div id="confirmModalIconWrap" class="ds-confirm-icon ds-confirm-icon--danger">
                    <i id="confirmModalIcon" class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 id="confirmModalTitle" class="ds-confirm-title">Are you sure?</h3>
                <p id="confirmModalMessage" class="ds-confirm-message">This action cannot be undone.</p>
                <div class="ds-confirm-actions">
                    <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="closeConfirmModal(false)">Cancel</button>
                    <button type="button" id="confirmModalBtn" class="ds-btn ds-btn-danger ds-btn-lg">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: COMPLIMENTARY SETTINGS -->
    <div id="complimentarySettingsModal" class="modal-overlay">
        <div class="modal-box ds-modal-sm">
            <div class="modal-header">
                <h2><i class="fa-solid fa-gift"></i> Monthly complimentary (Conference)</h2>
                @include('partials.admin-modal-close', ['onclick' => 'closeComplimentarySettingsModal()'])
            </div>
            <form id="complimentarySettingsForm">
                <div class="modal-body">
                    <div id="complimentarySettingsError" class="ds-modal-alert" style="display:none;"></div>
                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="complimentaryHoursInput">Hours per month</label>
                            <input class="ds-input" type="number" id="complimentaryHoursInput" min="0.25" max="8" step="0.25" required placeholder=" " aria-label="Hours per month">
                        <div class="modal-field-hint">
                            Applies to every individual and company shared Conference pool (0.25–8 hours).
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" type="button" onclick="closeComplimentarySettingsModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
<!-- MODAL: ENQUIRY DESCRIPTION -->
<div id="descriptionModal" class="modal-overlay">
    <div class="modal-box ds-modal-md" style="max-width: 36rem;">
        <div class="modal-header">
            <h2><i class="fa-solid fa-align-left"></i> Description <span id="descModalSubtitle" style="font-weight:500;color:var(--ink-600);font-size:14px;"></span></h2>
            @include('partials.admin-modal-close', ['onclick' => 'closeDescriptionModal()'])
        </div>
        <form onsubmit="event.preventDefault(); saveDescriptionModal();">
            <div class="modal-body">
                <div id="descModalMessage" class="ds-modal-alert" role="alert" style="display:none;"></div>
                <div class="modal-field ds-field ds-field-float" data-float-field>
                    <label class="ds-label-float" for="descModalText">Description</label>
                    <textarea class="ds-textarea" id="descModalText" rows="8" placeholder=" " aria-label="Description"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" type="button" onclick="closeDescriptionModal()">Cancel</button>
                <button type="submit" class="btn-modal-submit" id="descModalSaveBtn"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>
    <!-- MODAL: PRINTING COMPLIMENTARY SETTINGS -->
    <div id="printingComplimentarySettingsModal" class="modal-overlay">
        <div class="modal-box ds-modal-sm">
            <div class="modal-header">
                <h2><i class="fa-solid fa-print"></i> Monthly complimentary (Printing)</h2>
                @include('partials.admin-modal-close', ['onclick' => 'closePrintingComplimentarySettingsModal()'])
            </div>
            <form id="printingComplimentarySettingsForm">
                <div class="modal-body">
                    <div id="printingComplimentarySettingsError" class="ds-modal-alert" style="display:none;"></div>
                    <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="printingComplimentaryPagesInput">Pages per month</label>
                            <input class="ds-input" type="number" id="printingComplimentaryPagesInput" min="0" max="500" step="1" required placeholder=" " aria-label="Pages per month">
                        <div class="modal-field-hint">
                            Applies to every individual and company shared Printing pool (0–500 pages).
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" type="button" onclick="closePrintingComplimentarySettingsModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: INVOICE SETTINGS (kit icon-left fields) -->
    <div id="invoiceSettingsModal" class="modal-overlay">
        <div class="modal-box ds-modal-md" style="max-width: 560px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-file-invoice"></i> Invoice Settings</h2>
                @include('partials.admin-modal-close', ['onclick' => 'closeInvoiceSettingsModal()'])
            </div>
            <form id="invoiceSettingsForm">
                <div class="modal-body">
                    <div id="invoiceSettingsError" class="ds-modal-alert" style="display:none;"></div>
                    <p class="modal-field-hint" style="margin:0 0 14px;">
                        Invoice numbers are assigned on first download and stay fixed afterward. PDF amounts and supplier details follow the latest transaction and Invoice Settings. Supplier GSTIN is required before downloading invoices.
                    </p>
                    <div class="modal-form-grid">
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="gstSupplierName">Supplier name</label>
                            <input class="ds-input" type="text" id="gstSupplierName" required maxlength="255" placeholder="Supplier name *" aria-label="Supplier name" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="gstSupplierGstin">Supplier GSTIN</label>
                            <input class="ds-input" type="text" id="gstSupplierGstin" maxlength="15" placeholder="Supplier GSTIN *" aria-label="Supplier GSTIN" style="text-transform:uppercase;" autocomplete="off">
                        </div>
                        <div class="modal-field ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="gstSupplierEmail">Supplier email</label>
                            <input class="ds-input" type="email" id="gstSupplierEmail" maxlength="255" placeholder="Supplier email" aria-label="Supplier email" autocomplete="email">
                        </div>
                        <div class="modal-field full-width ds-field ds-field-float" data-float-field>
                            <label class="ds-label-float" for="gstSupplierAddress">Supplier address</label>
                            <textarea class="ds-textarea" id="gstSupplierAddress" rows="3" required maxlength="2000" placeholder="Supplier address *" aria-label="Supplier address"></textarea>
                        </div>
                        <div class="modal-field modal-field--checkbox full-width">
                            <label class="modal-checkbox-label" for="gstShowSignature">
                                <input type="checkbox" id="gstShowSignature" class="ds-table-check">
                                Show authorised signature on invoices
                            </label>
                        </div>
                    </div>
                    <div id="gstSettingsMeta" class="modal-field-hint" style="margin-top:12px;"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" type="button" onclick="closeInvoiceSettingsModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

            <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
            <script src="{{ $appBase }}/assets/js/app-theme.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
            <script src="{{ $appBase }}/assets/js/admin-shell.js"></script>
            <script src="{{ $appBase }}/assets/js/admin-charts.js"></script>
            <script src="{{ $appBase }}/assets/js/ui-select.js"></script>
            <script src="{{ $appBase }}/assets/js/ui-date-picker.js"></script>
            <script src="{{ $appBase }}/assets/js/ui-time-picker.js"></script>
            <script src="{{ $appBase }}/assets/js/booking-list.js"></script>
            <script src="{{ $appBase }}/assets/js/booking-calendar.js"></script>
<script>
        const API_BASE = `${window.location.origin}${window.APP_BASE}/api/v1`;

        AppTheme.init({
            storageKey: 'admin_theme',
            toggleBtnId: 'themeToggleBtn',
            forceLight: true,
            writeKeys: ['admin_theme']
        });

        function resolveFormFieldEl(rootSelector, fieldId) {
            const root = rootSelector ? document.querySelector(rootSelector) : document;
            if (!root || !fieldId) return null;
            let field = root.querySelector(`.modal-field[data-field="${fieldId}"]`);
            if (!field) field = root.querySelector(`[data-booking-field="${fieldId}"]`);
            if (!field) {
                const control = root.querySelector(`#${CSS.escape(fieldId)}`);
                if (control) field = control.closest('.modal-field');
            }
            return field;
        }

        function setFormFieldError(rootSelector, fieldId, message) {
            const field = resolveFormFieldEl(rootSelector, fieldId);
            if (field) field.classList.add('is-invalid');
            const errEl = document.getElementById(`${fieldId}Error`);
            if (errEl) errEl.textContent = message || 'This field is required.';
        }

        function clearFormFieldError(rootSelector, fieldId) {
            const field = resolveFormFieldEl(rootSelector, fieldId);
            if (field) field.classList.remove('is-invalid');
            const errEl = document.getElementById(`${fieldId}Error`);
            if (errEl) errEl.textContent = '';
        }

        function clearAllFormFieldErrors(rootSelector) {
            const root = rootSelector ? document.querySelector(rootSelector) : null;
            if (!root) return;
            root.querySelectorAll('.modal-field.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            root.querySelectorAll('.field-error').forEach(el => { el.textContent = ''; });
        }

        function wireFormFieldErrorClear(rootSelector) {
            const root = rootSelector ? document.querySelector(rootSelector) : null;
            if (!root || root.dataset.fieldErrorWired === '1') return;
            root.dataset.fieldErrorWired = '1';
            const clearFromEvent = (e) => {
                const field = e.target.closest('.modal-field');
                if (!field || !field.classList.contains('is-invalid')) return;
                const control = field.querySelector('input[id], select[id], textarea[id]');
                if (control && control.id) clearFormFieldError(rootSelector, control.id);
            };
            root.addEventListener('input', clearFromEvent);
            root.addEventListener('change', clearFromEvent);
        }

        function requireFormFields(rootSelector, specs) {
            let ok = true;
            (specs || []).forEach(({ id, message }) => {
                const el = document.getElementById(id);
                const value = el ? (el.value || '').toString().trim() : '';
                if (!value) {
                    setFormFieldError(rootSelector, id, message || 'This field is required.');
                    ok = false;
                }
            });
            return ok;
        }

        function looksLikeSqlOrDuplicateMessage(message) {
            if (!message) return false;
            const text = String(message);
            return /SQLSTATE|Integrity constraint|Duplicate entry|already been taken|duplicate/i.test(text);
        }

        function firstApiFieldError(data, key) {
            const errs = data && data.errors ? data.errors[key] : null;
            if (!errs) return null;
            if (Array.isArray(errs)) return errs[0] || null;
            return String(errs);
        }

        /**
         * Map member-form API 422 errors onto field-error anchors.
         * Returns true when at least one field was mapped (caller should not showAlert / formAlert).
         */
        function applyMemberFormApiErrors(root, data, { email, team, deskCount } = {}) {
            let mapped = false;
            const friendlyEmail = 'This email is already registered.';
            const messages = [];
            if (data && data.message) messages.push(data.message);
            if (data && data.errors) {
                Object.values(data.errors).flat().forEach((m) => { if (m) messages.push(m); });
            }

            const emailErr = email ? firstApiFieldError(data, 'email') : null;
            if (email && (emailErr || messages.some(looksLikeSqlOrDuplicateMessage))) {
                const raw = emailErr || data.message || '';
                const msg = looksLikeSqlOrDuplicateMessage(raw) || looksLikeSqlOrDuplicateMessage(messages.join(' '))
                    ? friendlyEmail
                    : (emailErr || friendlyEmail);
                setFormFieldError(root, email, msg);
                mapped = true;
            }

            if (team) {
                const teamErr = firstApiFieldError(data, 'additional_members')
                    || firstApiFieldError(data, 'team_members');
                if (teamErr) {
                    if (looksLikeSqlOrDuplicateMessage(teamErr) && email) {
                        setFormFieldError(root, email, friendlyEmail);
                    } else {
                        setFormFieldError(root, team, teamErr);
                    }
                    mapped = true;
                }
            }

            if (deskCount) {
                const deskErr = firstApiFieldError(data, 'desk_count');
                if (deskErr) {
                    setFormFieldError(root, deskCount, deskErr);
                    mapped = true;
                }
            }

            if (mapped) {
                const rootEl = root ? document.querySelector(root) : null;
                const formAlert = rootEl ? rootEl.querySelector('.alert-error') : null;
                if (formAlert) formAlert.style.display = 'none';
            }

            return mapped;
        }

        function isAdminFormPath(pathname) {
            if (!pathname || typeof pathname !== 'string') return null;
            const teamNewMatch = pathname.match(/^\/members\/(\d+)\/team-members\/new$/);
            if (teamNewMatch) return { entity: 'members', mode: 'team-new', companyId: Number(teamNewMatch[1]), id: null };
            const teamEditMatch = pathname.match(/^\/members\/(\d+)\/team-members\/(\d+)\/edit$/);
            if (teamEditMatch) {
                return {
                    entity: 'members',
                    mode: 'team-edit',
                    companyId: Number(teamEditMatch[1]),
                    id: Number(teamEditMatch[2])
                };
            }
            const agrTplMatch = pathname.match(/^\/agreements\/template\/(\d+)\/edit$/);
            if (agrTplMatch) return { entity: 'agreements', mode: 'template-edit', id: Number(agrTplMatch[1]) };
            const createUserMatch = pathname.match(/^\/enquiries\/(\d+)\/create-user$/);
            if (createUserMatch) return { entity: 'enquiries', mode: 'create-user', id: Number(createUserMatch[1]) };
            const entities = ['bookings', 'enquiries', 'members', 'transactions'];
            for (const entity of entities) {
                if (pathname === `/${entity}/new`) return { entity, mode: 'new', id: null };
                const match = pathname.match(new RegExp(`^/${entity}/(\\d+)/edit$`));
                if (match) return { entity, mode: 'edit', id: Number(match[1]) };
            }
            return null;
        }

        function isBookingFormPath(pathname) {
            const form = isAdminFormPath(pathname);
            if (!form || form.entity !== 'bookings') return null;
            return { mode: form.mode, id: form.id };
        }

        function getSafeAdminRedirectPath(path) {
            if (!path || typeof path !== 'string') return null;
            const pathname = path.split('?')[0];
            if (pathname.startsWith('//') || pathname.includes('://') || pathname.includes('\\')) return null;
            const validTabs = ['/', '/enquiries', '/members', '/testimonials', '/bookings', '/transactions', '/agreements'];
            if (validTabs.includes(pathname) || isAdminFormPath(pathname)) return path;
            return null;
        }

        function hideAllAdminFormPages() {
            hideBookingFormPageUi();
            hideEnquiryFormPageUi();
            hideMemberFormPageUi();
            hideTransactionFormPageUi();
            hideCreateUserFormPageUi();
            hideTeamMemberFormPageUi();
            hideSettingsPageUi();
            hideEditAgreementContentPageUi();
        }

        function hideSettingsPageUi() {
            const page = document.getElementById('settingsFormPage');
            if (page) page.classList.remove('is-open');
        }

        /** Field label/placeholder config — single source for settings form copy. */
        const SETTINGS_RECAPTCHA_FIELD_COPY = {
            settingsRecaptchaEnabled: 'Contact Form Protection',
            settingsRecaptchaMinScore: 'Minimum Score',
            settingsRecaptchaSiteKey: 'Site Key',
            settingsRecaptchaSecretKey: 'Secret Key',
        };

        const settingsKeyFieldState = {
            siteKey: { real: '', masked: '', editing: false },
            secretKey: { real: '', masked: '', configured: false, editing: false, dirty: false },
        };

        /** Idle display: prefix****suffix (e.g. 6Ldp****E9zO). Never password-dots. */
        function maskApiKey(value) {
            const s = String(value || '');
            const len = s.length;
            if (!len) return '';
            if (len <= 8) return '*'.repeat(Math.max(8, len));
            return s.slice(0, 4) + '****' + s.slice(-4);
        }

        function applySettingsFieldCopy() {
            Object.keys(SETTINGS_RECAPTCHA_FIELD_COPY).forEach((id) => {
                const labelText = SETTINGS_RECAPTCHA_FIELD_COPY[id];
                const el = document.getElementById(id);
                if (!el) return;
                const label = document.querySelector(`label[for="${id}"]`);
                if (label) {
                    label.textContent = labelText;
                    label.setAttribute('data-settings-label', labelText);
                }
                el.setAttribute('aria-label', labelText);
                // Float label is the resting cue — keep placeholder blank so masked values
                // never ghost with duplicate "Site Key" / "Secret Key" text.
                if (el.tagName === 'INPUT' && el.type !== 'hidden') {
                    el.placeholder = ' ';
                }
            });
        }

        function syncSettingsMaskedKeyFloat(el) {
            const floatField = el && el.closest ? el.closest('[data-float-field]') : null;
            if (floatField && typeof syncFloatFieldEl === 'function') syncFloatFieldEl(floatField);
        }

        function bindSettingsMaskedKeyField(inputId, stateKey) {
            const el = document.getElementById(inputId);
            if (!el || el.dataset.maskedKeyBound === '1') return;
            el.dataset.maskedKeyBound = '1';
            // Always text — custom maskApiKey, never browser password bullets.
            el.type = 'text';

            el.addEventListener('focus', () => {
                const st = settingsKeyFieldState[stateKey];
                if (st.editing) return;
                st.editing = true;
                el.type = 'text';
                el.value = '';
                syncSettingsMaskedKeyFloat(el);
            });

            el.addEventListener('blur', () => {
                const st = settingsKeyFieldState[stateKey];
                const typed = (el.value || '').trim();
                el.type = 'text';

                if (typed === '' || typed === st.masked) {
                    // Empty / unchanged mask → keep previous; idle remask of last known.
                    st.editing = false;
                    el.value = st.masked || '';
                    syncSettingsMaskedKeyFloat(el);
                    return;
                }

                // New full key typed then blurred: store privately, show prefix****suffix.
                st.real = typed;
                st.masked = maskApiKey(typed);
                st.editing = false;
                if (stateKey === 'secretKey') {
                    st.dirty = true;
                    st.configured = true;
                }
                el.value = st.masked;
                syncSettingsMaskedKeyFloat(el);
            });
        }

        function initSettingsMaskedKeyFields() {
            bindSettingsMaskedKeyField('settingsRecaptchaSiteKey', 'siteKey');
            bindSettingsMaskedKeyField('settingsRecaptchaSecretKey', 'secretKey');
        }

        async function openSettingsPage() {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const page = document.getElementById('settingsFormPage');
            if (page) page.classList.add('is-open');
            // Title stays Settings; trail is Dashboard / Site Settings (Settings is not a list tab).
            setAdminShellFormChrome('Settings', 'Site Settings', 'Dashboard');
            const err = document.getElementById('settingsFormError');
            if (err) { err.style.display = 'none'; err.textContent = ''; }
            applySettingsFieldCopy();
            initSettingsMaskedKeyFields();
            if (!document.getElementById('settingsForm')?.hidden) await loadSettingsForm();
        }

        function closeSettingsPage() {
            hideSettingsPageUi();
            switchTab('dashboard');
        }

        async function loadSettingsForm() {
            try {
                const res = await fetch(`${API_BASE}/admin/recaptcha-settings`, {
                    headers: await authHeaders()
                });
                const data = await res.json();
                if (!res.ok || !data.data) {
                    showAlert(data.message || 'Failed to load settings.', 'error');
                    return;
                }
                const d = data.data;
                const enabledEl = document.getElementById('settingsRecaptchaEnabled');
                if (enabledEl) {
                    enabledEl.value = d.enabled !== false ? '1' : '0';
                    // Refresh ui-select trigger so "On"/"Off" is not an empty-ghost under the float label.
                    if (typeof syncSelectEmptyState === 'function') syncSelectEmptyState(enabledEl);
                    else if (typeof refreshUiSelect === 'function') refreshUiSelect(enabledEl);
                }

                const siteEl = document.getElementById('settingsRecaptchaSiteKey');
                const siteReal = d.site_key || '';
                const siteMasked = siteReal ? maskApiKey(siteReal) : '';
                settingsKeyFieldState.siteKey = { real: siteReal, masked: siteMasked, editing: false };
                if (siteEl) {
                    siteEl.type = 'text';
                    siteEl.value = siteMasked; // idle: never full plaintext
                }

                const secretEl = document.getElementById('settingsRecaptchaSecretKey');
                const secretMasked = d.secret_configured ? (d.secret_masked || '********') : '';
                settingsKeyFieldState.secretKey = {
                    real: '',
                    masked: secretMasked,
                    configured: !!d.secret_configured,
                    editing: false,
                    dirty: false,
                };
                if (secretEl) {
                    secretEl.type = 'text';
                    secretEl.value = secretMasked; // idle: prefix****suffix, never password dots
                }

                const minEl = document.getElementById('settingsRecaptchaMinScore');
                if (minEl) minEl.value = (d.min_score != null ? d.min_score : 0.5);

                // Programmatic populate must re-sync .is-filled or float labels overlap values
                // (ui-select "On" + masked Site/Secret keys). Shared by open + save→reload.
                initFormFloatFields();
                syncFormFloatFields(document.getElementById('settingsFormPage'));
            } catch {
                showAlert('Server error while loading settings.', 'error');
            }
        }

        document.getElementById('settingsForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('settingsFormError');
            if (err) { err.style.display = 'none'; err.textContent = ''; }
            const enabled = document.getElementById('settingsRecaptchaEnabled')?.value === '1';
            const siteEl = document.getElementById('settingsRecaptchaSiteKey');
            const secretEl = document.getElementById('settingsRecaptchaSecretKey');
            const siteSt = settingsKeyFieldState.siteKey;
            const secretSt = settingsKeyFieldState.secretKey;
            const siteTyped = (siteEl?.value || '').trim();
            const secretTyped = (secretEl?.value || '').trim();

            // Never POST the masked display string. Prefer in-memory real; if still focused, use typed.
            let siteKey = siteSt.real;
            if (siteSt.editing && siteTyped !== '' && siteTyped !== siteSt.masked) {
                siteKey = siteTyped;
            }

            const minScore = Number(document.getElementById('settingsRecaptchaMinScore')?.value);
            const payload = {
                enabled,
                site_key: siteKey,
                min_score: Number.isFinite(minScore) ? minScore : 0.5,
            };
            // Blank secret = keep previous. Only send when user typed a new full key.
            if (secretSt.editing && secretTyped !== '' && secretTyped !== secretSt.masked) {
                payload.secret_key = secretTyped;
            } else if (secretSt.dirty && secretSt.real) {
                payload.secret_key = secretSt.real;
            }
            try {
                const res = await fetch(`${API_BASE}/admin/recaptcha-settings`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Failed to save settings.');
                    if (err) { err.textContent = msg; err.style.display = 'block'; }
                    showAlert(msg, 'error');
                    return;
                }
                showAlert('reCAPTCHA settings updated.', 'success');
                await loadSettingsForm();
            } catch {
                const msg = 'Server error while saving settings.';
                if (err) { err.textContent = msg; err.style.display = 'block'; }
                showAlert(msg, 'error');
            }
        });
// ---- Change Password (admin) ----
function resetChangePasswordForm() {
    ['pwdCurrent', 'pwdNew', 'pwdConfirm'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    const err = document.getElementById('passwordFormError');
    if (err) { err.style.display = 'none'; err.textContent = ''; }
    syncFormFloatFields(document.getElementById('settingsFormPage'));
}

document.getElementById('changePasswordForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const err = document.getElementById('passwordFormError');
    const btn = document.getElementById('pwdSaveBtn');
    const showErr = (msg) => {
        if (err) { err.textContent = msg; err.style.display = 'block'; }
        showAlert(msg, 'error');
    };
    if (err) { err.style.display = 'none'; err.textContent = ''; }

    const current = document.getElementById('pwdCurrent').value;
    const next = document.getElementById('pwdNew').value;
    const confirm = document.getElementById('pwdConfirm').value;

    if (!current || !next || !confirm) return showErr('Please fill in all password fields.');
    if (next.length < 8) return showErr('New password must be at least 8 characters.');
    if (next !== confirm) return showErr('New password and confirmation do not match.');
    if (next === current) return showErr('The new password must be different from the current password.');

    if (btn) btn.disabled = true;
    try {
        const res = await fetch(`${API_BASE}/admin/password`, {
            method: 'PUT',
            headers: authHeaders(),
            body: JSON.stringify({ current_password: current, password: next, password_confirmation: confirm })
        });
        if (res.status === 401) { handleUnauthorized(); return; }
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            return showErr(data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Failed to update password.'));
        }
        resetChangePasswordForm();
        showAlert(data.message || 'Password updated successfully.', 'success');
    } catch {
        showErr('Server error while updating password.');
    } finally {
        if (btn) btn.disabled = false;
    }
});
        // ---- Sidebar: gray "new" badge (gone once seen) + circle with Active enquiries / Confirmed bookings ----
        const SIDEBAR_KEYS = ['enquiries', 'members', 'bookings'];
        const SIDEBAR_TOAST = { enquiries: 'New enquiry', members: 'New member', bookings: 'New booking' };
        const SIDEBAR_CIRCLE = {
            enquiries: { field: 'active', text: 'active enquiries' },
            bookings: { field: 'confirmed', text: 'confirmed bookings' }
        };
        const SIDEBAR_BASE_TITLE = document.title;
        const sidebarNewLast = {};
        let sidebarServerTime = '';

        function getSidebarSince(key) {
            try { return localStorage.getItem(`sidebarSince:${key}`) || ''; } catch (_) { return ''; }
        }
        function setSidebarSince(key, iso) {
            try { localStorage.setItem(`sidebarSince:${key}`, iso); } catch (_) { /* ignore */ }
        }
        function activeSidebarTab() {
            return document.querySelector('.admin-shell-nav-item.active[data-tab]')?.getAttribute('data-tab') || '';
        }

        function renderSidebarItem(key, info) {
            const newCount = Number(info?.new) || 0;
            const prev = sidebarNewLast[key];

            const badge = document.querySelector(`[data-new-count="${key}"]`);
            if (badge) {
                badge.hidden = newCount === 0;
                badge.textContent = newCount > 99 ? '99+' : String(newCount);
                badge.title = `${newCount} new since you last looked`;
                if (prev !== undefined && newCount > prev) {
                    badge.classList.remove('is-bump');
                    void badge.offsetWidth;
                    badge.classList.add('is-bump');
                    showAlert(SIDEBAR_TOAST[key] + (info?.latest_label ? `: ${info.latest_label}` : ''), 'success');
                }
            }

            const circleCfg = SIDEBAR_CIRCLE[key];
            const circle = circleCfg ? document.querySelector(`[data-circle-count="${key}"]`) : null;
            if (circle) {
                const c = Number(info?.[circleCfg.field]) || 0;
                circle.textContent = String(c);
                circle.classList.toggle('is-zero', c === 0);
                circle.title = `${c} ${circleCfg.text}`;
            }

            sidebarNewLast[key] = newCount;
            return newCount;
        }

        async function refreshSidebarCounts() {
            try {
                const params = new URLSearchParams();
                SIDEBAR_KEYS.forEach((key) => {
                    const since = getSidebarSince(key);
                    if (since) params.set(`since_${key}`, since);
                });
                const res = await fetch(`${API_BASE}/admin/sidebar-counts?${params.toString()}`, { headers: authHeaders() });
                if (!res.ok) return;
                const data = await res.json();
                sidebarServerTime = data.server_time || sidebarServerTime;

                const openTab = activeSidebarTab();
                let newTotal = 0;
                SIDEBAR_KEYS.forEach((key) => {
                    const info = data[key] || {};
                    if (openTab === key && sidebarServerTime) {
                        setSidebarSince(key, sidebarServerTime); // admin is looking at this list: nothing is "new"
                        info.new = 0;
                    }
                    newTotal += renderSidebarItem(key, info);
                });
                document.title = newTotal > 0 ? `(${newTotal}) ${SIDEBAR_BASE_TITLE}` : SIDEBAR_BASE_TITLE;
            } catch (_) { /* keep the last numbers on a network error */ }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Opening a section marks it as seen, so its gray badge disappears.
            document.getElementById('adminShellNav')?.addEventListener('click', (e) => {
                const key = e.target.closest('.admin-shell-nav-item[data-tab]')?.getAttribute('data-tab');
                if (!key || !SIDEBAR_KEYS.includes(key) || !sidebarServerTime) return;
                setSidebarSince(key, sidebarServerTime);
                sidebarNewLast[key] = 0;
                const badge = document.querySelector(`[data-new-count="${key}"]`);
                if (badge) badge.hidden = true;
                refreshSidebarCounts();
            }, true);

            refreshSidebarCounts();
            setInterval(() => { if (!document.hidden) refreshSidebarCounts(); }, 30000);
            document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshSidebarCounts(); });
        });
                // Refresh the sidebar numbers right after any change the admin makes (save, status change,
        // delete, restore...) so they update at once, without waiting for the 30-second check.
        (function () {
            const nativeFetch = window.fetch.bind(window);
            let sidebarRefreshTimer = null;
            window.fetch = async function (input, init) {
                const response = await nativeFetch(input, init);
                try {
                    const url = typeof input === 'string' ? input : (input && input.url) || '';
                    const method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                    if (method !== 'GET' && response.ok && url.includes('/admin/') && !url.includes('sidebar-counts')) {
                        clearTimeout(sidebarRefreshTimer);
                        sidebarRefreshTimer = setTimeout(() => refreshSidebarCounts(), 400);
                    }
                } catch (_) { /* never break the original request */ }
                return response;
            };
        })();
        async function openAdminFormFromPath(formPath, opts = {}) {
            if (!formPath) return;
            if (formPath.entity === 'bookings') return openBookingFormPage(formPath.id, opts);
            if (formPath.entity === 'agreements') return openEditAgreementContentPage(formPath.id, opts);
            if (formPath.entity === 'enquiries' && formPath.mode === 'create-user') return openCreateUserFormPage(formPath.id, opts);
            if (formPath.entity === 'enquiries') return openEnquiryFormPage(formPath.id, opts);
            if (formPath.entity === 'members' && formPath.mode === 'team-new') {
                return openAddTeamMemberFormPage(formPath.companyId, opts);
            }
            if (formPath.entity === 'members' && formPath.mode === 'team-edit') {
                return openEditTeamMemberFormPage(formPath.companyId, formPath.id, opts);
            }
            if (formPath.entity === 'members') return openMemberFormPage(formPath.id, opts);
            if (formPath.entity === 'transactions') return openTransactionFormPage(formPath.id, opts);
        }

        function getLoginRedirectUrl() {
            const current = appPath() + window.location.search;
            const safe = getSafeAdminRedirectPath(current);
            if (!safe) return appUrl('/login');
            return appUrl('/login?redirect=' + encodeURIComponent(safe));
        }

        function clearAuthTokens() {
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
            localStorage.removeItem('member_token');
            localStorage.removeItem('member_user');
        }

        function redirectToLogin(includeCurrentUrl = true) {
            window.location.replace(includeCurrentUrl ? getLoginRedirectUrl() : appUrl('/login'));
        }

        function handleUnauthorized() {
            clearAuthTokens();
            redirectToLogin(true);
        }

        let currentPage = 1;
        let currentSort = 'date';
        let currentOrder = 'desc';
        let selectedIds = [];
        let searchTimer = null;
        // Dashboard KPI deep-link period (created date). No visible inputs; sent as date_from/date_to; counts as an active filter (Clear button resets it).
        let enquiryPeriod = { from: '', to: '' };
        let allEnquiriesCache = [];
        const descriptionAutosaveTimers = Object.create(null);
        const descriptionAutosaveLast = Object.create(null);

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function authHeaders() {
            const token = localStorage.getItem('admin_token');
            return {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
        }

        document.addEventListener('DOMContentLoaded', async () => {
            AppTheme.init({
                storageKey: 'admin_theme',
                toggleBtnId: 'themeToggleBtn',
                forceLight: true,
                writeKeys: ['admin_theme']
            });

            const token = localStorage.getItem('admin_token');
            if (!token) {
                redirectToLogin(true);
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/auth/me`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (!res.ok) {
                    handleUnauthorized();
                    return;
                }
                const data = await res.json();
                const user = data.user;
                if (!user || (user.role !== 'admin' && user.role !== 'superadmin')) {
                    handleUnauthorized();
                    return;
                }
                localStorage.setItem('admin_user', JSON.stringify(user));
            } catch {
                // Network error — allow dashboard with existing token
            }

            showDashboard();
        });

        function showLogin() {
            redirectToLogin(false);
        }

        function syncAdminShellUser() {
            try {
                const raw = localStorage.getItem('admin_user');
                if (!raw) return;
                const user = JSON.parse(raw);
                let roleLabel = 'Buddy Location Admin';
                if (user.role === 'superadmin') roleLabel = 'Super Admin';
                else if (user.role === 'member') roleLabel = 'Member';
                else if (user.role === 'admin') roleLabel = 'Buddy Location Admin';
                const badgeEl = document.getElementById('adminShellBrandBadge');
                if (badgeEl) badgeEl.textContent = roleLabel;
            } catch (e) {}
        }

        function showDashboard() {
            document.getElementById('dashboardSection').style.display = 'flex';
            syncAdminShellUser();
            initAllMemberComboboxes();
            initUiSelectsIn(document);

            const formPath = isAdminFormPath(appPath());
            if (formPath) {
                openAdminFormFromPath(formPath, { skipPush: true });
                return;
            }

            // Restore active tab from pathname (/members), hash (#members), or localStorage
            // Note: `/` = admin Dashboard. Do NOT use `/dashboard` (that is the member portal).
            const pathParts = appPath().split('/').filter(Boolean);
            const validTabs = ['enquiries', 'members', 'testimonials', 'bookings', 'transactions', 'agreements'];
            const pathTab = !pathParts.length
                ? 'dashboard'
                : ((pathParts[0] && validTabs.includes(pathParts[0])) ? pathParts[0] : null);
            const hashTab = window.location.hash ? window.location.hash.replace('#', '') : null;
            const savedTab = pathTab || hashTab || localStorage.getItem('admin_active_tab') || 'dashboard';
            switchTab(savedTab);
        }

        // Logout
        document.getElementById('logoutBtn').addEventListener('click', async () => {
            const token = localStorage.getItem('admin_token');
            if (token) {
                await fetch(`${API_BASE}/auth/logout`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                }).catch(() => {});
            }
            clearAuthTokens();
            redirectToLogin(false);
        });

        // Tab Switching — dashboard URL is `/` (not `/dashboard`, which is member portal)
        function adminTabPath(tabName) {
            return tabName === 'dashboard' ? '/' : `/${tabName}`;
        }

        // List tabs: title only — no descriptive tagline under the H1 (form pages still use breadcrumb via setAdminShellFormChrome).
        const ADMIN_SHELL_TAB_META = {
            dashboard: ['Dashboard', ''],
            enquiries: ['Enquiries', ''],
            members: ['Members', ''],
            testimonials: ['Testimonials', ''],
            bookings: ['Booking', ''],
            transactions: ['Transactions', ''],
            agreements: ['Agreement', ''],
        };

        /** Section label → list path for form-page parent crumbs (Add/Edit → list). */
        const ADMIN_SHELL_FORM_PARENT = {
            Enquiries: '/enquiries',
            Members: '/members',
            Booking: '/bookings',
            Transactions: '/transactions',
            Agreement: '/agreements',
            Dashboard: '/',
        };

        /**
         * Close the open Add/Edit form page and restore its list tab (SPA + real routes).
         * Detects by `.is-open` so Enquiries covers enquiry + create-user, Members covers member + team.
         */
        function adminFormPageBackToList() {
            const openers = [
                ['enquiryFormPage', () => closeEnquiryFormPage()],
                ['createUserFormPage', () => closeCreateUserFormPage()],
                ['memberFormPage', () => closeMemberFormPage()],
                ['teamMemberFormPage', () => closeTeamMemberFormPage()],
                ['bookingFormPage', () => closeBookingFormPage()],
                ['transactionFormPage', () => closeTransactionFormPage()],
                ['editAgreementContentPage', () => closeEditAgreementContentPage()],
                ['settingsFormPage', () => closeSettingsPage()],
            ];
            for (const [id, closeFn] of openers) {
                const el = document.getElementById(id);
                if (el && el.classList.contains('is-open')) {
                    closeFn();
                    return;
                }
            }
        }

        /**
         * Form-page chrome in the shell topbar (Patients-style):
         * large section title + lighter breadcrumb under it, e.g. "Enquiries" / "Enquiries / Add Enquiries".
         * Parent segment is a link back to the list (or Dashboard for Settings); current page stays plain text.
         * Optional parentLabel overrides the clickable first crumb when it differs from the H1 (Settings → Dashboard).
         * Hides the entries badge while a form page is open. Restored via syncAdminShellChrome on close.
         */
        function setAdminShellFormChrome(section, crumb, parentLabel) {
            const title = document.getElementById('adminShellTopbarTitle');
            const sub = document.getElementById('adminShellTopbarSubtitle');
            const badge = document.getElementById('totalBadge');
            if (title) title.textContent = section;
            if (sub) {
                sub.hidden = false;
                sub.classList.add('is-breadcrumb');
                sub.setAttribute('role', 'navigation');
                sub.setAttribute('aria-label', 'Breadcrumb');
                if (crumb) {
                    sub.replaceChildren();
                    const parentKey = parentLabel || section;
                    const parentHref = ADMIN_SHELL_FORM_PARENT[parentKey];
                    const parent = document.createElement(parentHref ? 'a' : 'button');
                    parent.className = 'admin-shell-breadcrumb-parent';
                    parent.textContent = parentKey;
                    parent.setAttribute('aria-label', `Back to ${parentKey}`);
                    if (parentHref) {
                        parent.href = appUrl(parentHref);
                    } else {
                        parent.type = 'button';
                    }
                    parent.addEventListener('click', (e) => {
                        e.preventDefault();
                        adminFormPageBackToList();
                    });
                    const sep = document.createTextNode(' / ');
                    const current = document.createElement('span');
                    current.className = 'admin-shell-breadcrumb-current';
                    current.textContent = crumb;
                    current.setAttribute('aria-current', 'page');
                    sub.append(parent, sep, current);
                } else {
                    sub.textContent = section;
                }
            }
            if (badge) badge.hidden = true;
            document.body.classList.add('admin-form-open');
        }

        function clearAdminShellFormChrome(tabName) {
            document.body.classList.remove('admin-form-open');
            const sub = document.getElementById('adminShellTopbarSubtitle');
            if (sub) {
                sub.classList.remove('is-breadcrumb');
                sub.removeAttribute('role');
                sub.removeAttribute('aria-label');
            }
            if (tabName) syncAdminShellChrome(tabName);
        }

        /**
         * Entries count lives in the shell topbar (#totalBadge) next to the page title, for every list tab
         * (Enquiries, Members, Bookings, Transactions, Testimonials). Each tab remembers its own label;
         * the badge is hidden until the active tab has loaded a count.
         */
        let adminShellActiveTab = 'dashboard';
        const adminListTotals = {};
        function syncEnquiriesTopbarBadge(tabName) {
            const badge = document.getElementById('totalBadge');
            if (!badge) return;
            if (tabName) adminShellActiveTab = tabName;
            const entry = adminListTotals[adminShellActiveTab];
            if (entry) {
                badge.textContent = entry.label;
                badge.dataset.total = String(entry.total);
            }
            badge.hidden = !entry;
        }

        function setListTotalBadge(tabName, total) {
            const n = Number(total) || 0;
            adminListTotals[tabName] = { total: n, label: `${n} ${n === 1 ? 'entry' : 'entries'}` };
            syncEnquiriesTopbarBadge();
        }

        function setEnquiriesTotalBadge(total) {
            setListTotalBadge('enquiries', total);
        }

        /**
         * Highlight the correct shell/sidebar nav item for list tabs and Add/Edit form pages.
         * Form openers used to only target legacy `.header-tab-item`, so Dashboard stayed active.
         */
        function setActiveAdminNav(tabName) {
            document.querySelectorAll('.header-tab-item, .tab-item, .admin-shell-nav-item[data-tab]').forEach(btn => {
                btn.classList.remove('active');
            });
            const shellBtn = document.querySelector(`.admin-shell-nav-item[data-tab="${tabName}"]`);
            if (shellBtn) shellBtn.classList.add('active');
            const headerBtn = document.querySelector(`.header-tab-item[onclick*="'${tabName}'"]`);
            if (headerBtn) headerBtn.classList.add('active');
            adminShellActiveTab = tabName;
            localStorage.setItem('admin_active_tab', tabName);
        }

        function syncAdminShellChrome(tabName) {
            document.body.classList.remove('admin-form-open');
            setActiveAdminNav(tabName);
            const meta = ADMIN_SHELL_TAB_META[tabName] || [tabName, ''];
            const title = document.getElementById('adminShellTopbarTitle');
            const sub = document.getElementById('adminShellTopbarSubtitle');
            if (title) title.textContent = meta[0];
            syncEnquiriesTopbarBadge(tabName);
            if (sub) {
                sub.classList.remove('is-breadcrumb');
                sub.removeAttribute('role');
                sub.removeAttribute('aria-label');
                if (meta[1]) {
                    sub.hidden = false;
                    sub.textContent = meta[1];
                } else {
                    sub.hidden = true;
                    sub.textContent = '';
                }
            }
            closeAdminShellNav();
        }

        function switchTab(tabName, btnEl) {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            if (btnEl) {
                document.querySelectorAll('.header-tab-item, .tab-item, .admin-shell-nav-item[data-tab]').forEach(btn => btn.classList.remove('active'));
                btnEl.classList.add('active');
                adminShellActiveTab = tabName;
                localStorage.setItem('admin_active_tab', tabName);
            } else {
                setActiveAdminNav(tabName);
            }

            const tabContent = document.getElementById(`tab-${tabName}`);
            if (tabContent) tabContent.classList.add('active');

            syncAdminShellChrome(tabName);

            // Save active tab state & update URL clean path
            localStorage.setItem('admin_active_tab', tabName);
            const targetPath = adminTabPath(tabName);
            if (appPath() !== targetPath) {
                if (history.pushState) {
                    history.pushState(null, null, targetPath);
                } else {
                    location.pathname = appUrl(targetPath);
                }
            }

            if (tabName === 'dashboard') {
                loadAdminDashboard();
            } else if (tabName === 'members') {
                loadMembers(1);
            } else if (tabName === 'enquiries') {
                loadEnquiries(1);
            } else if (tabName === 'testimonials') {
                loadTestimonials();
            } else if (tabName === 'bookings') {
                loadRoomsForBookingUI()
                    .then(() => loadMembersForSelects())
                    .then(() => Promise.all([loadBookings(1), loadComplimentarySettings(), loadPrintingComplimentarySettings()]));
            } else if (tabName === 'transactions') {
                loadTransactions(1);
            } else if (tabName === 'agreements') {
                loadAgreements();
            }
        }

        window.addEventListener('popstate', () => {
            const formPath = isAdminFormPath(appPath());
            if (formPath) {
                openAdminFormFromPath(formPath, { skipPush: true });
                return;
            }
            const pathParts = appPath().split('/').filter(Boolean);
            const validTabs = ['enquiries', 'members', 'testimonials', 'bookings', 'transactions', 'agreements'];
            const tab = !pathParts.length
                ? 'dashboard'
                : ((pathParts[0] && validTabs.includes(pathParts[0])) ? pathParts[0] : 'dashboard');
            switchTab(tab);
        });

        function dashIsoDate(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        // ---- Dashboard period filter (Today / Week / Month / Year / All) ----
        const DASH_PERIODS = ['today', 'week', 'month', 'year', 'all'];
        const DASH_PERIOD_STORAGE_KEY = 'admin_dash_period';
        const DASH_PHRASE = { today: 'today', week: 'this week', month: 'this month', year: 'this year', all: 'all time' };
        let dashPeriod = (() => {
            try {
                const saved = localStorage.getItem(DASH_PERIOD_STORAGE_KEY);
                return DASH_PERIODS.includes(saved) ? saved : 'week';
            } catch (e) { return 'week'; }
        })();
        let dashLoadSeq = 0;

        function dashHourLabel(h) {
            if (h === 0) return '12a';
            if (h < 12) return `${h}a`;
            if (h === 12) return '12p';
            return `${h - 12}p`;
        }

        /**
         * Resolve a period into: chart buckets (labels + index fn), the date range used for
         * KPI/pipeline/recent lists (sum*; null = lifetime) and the range fetched for the chart (chart*).
         */
        function dashBuildPeriod(period, now = new Date()) {
            const y = now.getFullYear();
            const m = now.getMonth();
            const dt = now.getDate();
            const monthShort = (d) => d.toLocaleString('en', { month: 'short' });
            let start, end, labels, idxOf, sumFrom = null, sumTo = null, chartFrom, chartTo;

            if (period === 'today') {
                start = new Date(y, m, dt);
                end = new Date(y, m, dt + 1);
                labels = Array.from({ length: 24 }, (_, h) => dashHourLabel(h));
                idxOf = (d) => d.getHours();
                sumFrom = sumTo = dashIsoDate(start);
            } else if (period === 'month') {
                start = new Date(y, m, 1);
                end = new Date(y, m + 1, 1);
                const days = new Date(y, m + 1, 0).getDate();
                labels = Array.from({ length: days }, (_, i) => String(i + 1));
                idxOf = (d) => d.getDate() - 1;
                sumFrom = dashIsoDate(start);
                sumTo = dashIsoDate(new Date(y, m + 1, 0));
            } else if (period === 'year') {
                start = new Date(y, 0, 1);
                end = new Date(y + 1, 0, 1);
                labels = Array.from({ length: 12 }, (_, i) => monthShort(new Date(y, i, 1)));
                idxOf = (d) => d.getMonth();
                sumFrom = dashIsoDate(start);
                sumTo = dashIsoDate(new Date(y, 11, 31));
            } else if (period === 'all') {
                // Chart shows the trailing 12 months; KPIs / pipeline / lists stay lifetime.
                start = new Date(y, m - 11, 1);
                end = new Date(y, m + 1, 1);
                labels = Array.from({ length: 12 }, (_, i) => {
                    const d = new Date(y, m - 11 + i, 1);
                    return (i === 0 || d.getMonth() === 0) ? `${monthShort(d)} ’${String(d.getFullYear()).slice(2)}` : monthShort(d);
                });
                idxOf = (d) => (d.getFullYear() - start.getFullYear()) * 12 + d.getMonth() - start.getMonth();
            } else {
                period = 'week';
                const off = (now.getDay() + 6) % 7; // Mon = 0
                start = new Date(y, m, dt - off);
                end = new Date(y, m, dt - off + 7);
                labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                idxOf = (d) => (d.getDay() + 6) % 7;
                sumFrom = dashIsoDate(start);
                sumTo = dashIsoDate(new Date(y, m, dt - off + 6));
            }

            chartFrom = dashIsoDate(start);
            chartTo = dashIsoDate(new Date(end.getFullYear(), end.getMonth(), end.getDate() - 1));
            return { period, start, end, labels, idxOf, sumFrom, sumTo, chartFrom, chartTo };
        }

        function dashRangeQuery(from, to) {
            let qs = '';
            if (from) qs += `&date_from=${from}`;
            if (to) qs += `&date_to=${to}`;
            return qs;
        }

        function dashBucketCounts(items, getRaw, p) {
            const counts = new Array(p.labels.length).fill(0);
            items.forEach((item) => {
                const raw = getRaw(item);
                if (!raw) return;
                const d = new Date(raw);
                if (Number.isNaN(d.getTime()) || d < p.start || d >= p.end) return;
                const idx = p.idxOf(d);
                if (idx >= 0 && idx < counts.length) counts[idx] += 1;
            });
            return counts;
        }

        function dashApplyPeriodLabels(period) {
            const phrase = DASH_PHRASE[period] || DASH_PHRASE.week;
            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };
            setText('dashKpiEnquiriesLabel', period === 'all' ? 'Total Enquiries' : `Enquiries ${phrase}`);
            setText('dashKpiBookingsLabel', period === 'all' ? 'Total Bookings' : (period === 'today' ? "Today's Bookings" : `Bookings ${phrase}`));
            const titles = { today: "Today's activity", week: 'Weekly activity', month: 'Monthly activity', year: 'Yearly activity', all: 'Activity overview' };
            setText('dashActivityTitle', titles[period] || titles.week);
            setText('dashActivitySub', period === 'all'
                ? 'Enquiries and bookings, last 12 months'
                : (period === 'today' ? 'Enquiries and bookings opened today, by hour' : `Enquiries and bookings opened ${phrase}`));
            setText('dashPipelineSub', `New, active, and closed · ${phrase}`);
            setText('dashRecentEnquiriesTitle', period === 'all' ? 'Recent Enquiries' : `Recent Enquiries · ${phrase}`);
            setText('dashRecentBookingsTitle', period === 'all' ? 'Upcoming Bookings' : `Bookings · ${phrase}`);
        }

        function dashSyncPeriodTabs() {
            document.querySelectorAll('#dashPeriodTabs .dash-period-tab').forEach((btn) => {
                const on = btn.dataset.period === dashPeriod;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
                btn.tabIndex = on ? 0 : -1;
            });
            dashApplyPeriodLabels(dashPeriod);
        }

        function setDashPeriod(period) {
            if (!DASH_PERIODS.includes(period)) return;
            const changed = period !== dashPeriod;
            dashPeriod = period;
            try { localStorage.setItem(DASH_PERIOD_STORAGE_KEY, period); } catch (e) { /* noop */ }
            dashSyncPeriodTabs();
            if (changed) loadAdminDashboard();
        }

        (function initDashPeriodTabs() {
            const bind = () => {
                const wrap = document.getElementById('dashPeriodTabs');
                if (!wrap || wrap.dataset.bound === '1') return;
                wrap.dataset.bound = '1';
                wrap.addEventListener('click', (ev) => {
                    const btn = ev.target.closest('.dash-period-tab');
                    if (btn) setDashPeriod(btn.dataset.period);
                });
                wrap.addEventListener('keydown', (ev) => {
                    if (ev.key !== 'ArrowRight' && ev.key !== 'ArrowLeft') return;
                    ev.preventDefault();
                    const dir = ev.key === 'ArrowRight' ? 1 : -1;
                    const next = DASH_PERIODS[(DASH_PERIODS.indexOf(dashPeriod) + dir + DASH_PERIODS.length) % DASH_PERIODS.length];
                    setDashPeriod(next);
                    const btn = wrap.querySelector(`[data-period="${next}"]`);
                    if (btn) btn.focus();
                });
                dashSyncPeriodTabs();
            };
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bind);
            else bind();
        })();

        /**
         * KPI card click -> open the matching admin tab with filters that reproduce the card's records.
         * Filters are set *before* switchTab(), which then performs the single list load.
         * Period-scoped cards (enquiries, bookings) reuse dashBuildPeriod(dashPeriod).sumFrom/sumTo —
         * the same range loadAdminDashboard() sends — so the list total equals the KPI number.
         */
        function openDashKpi(kind) {
            const p = dashBuildPeriod(dashPeriod);
            const from = p.sumFrom || '';
            const to = p.sumTo || '';
            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.value = val;
                if (el.tagName === 'SELECT' && typeof refreshUiSelect === 'function') refreshUiSelect(el);
            };
            const safe = (fn) => { try { fn(); } catch (e) { /* combobox not initialised yet -> nothing to clear */ } };

            if (kind === 'enquiries') {
                // Card counts enquiries by created date, all statuses.
                setVal('filterStatus', '');
                setVal('filterTeam', '');
                setVal('filterSource', '');
                setVal('filterDate', '');
                setVal('searchInput', '');
                enquiryPeriod = { from, to };
                syncEnquiryFilterFloat();
                switchTab('enquiries');
            } else if (kind === 'members') {
                // Card is lifetime (not period scoped); list API has no active/inactive filter, so show all.
                setVal('memberTypeFilter', '');
                setVal('memberSearchInput', '');
                switchTab('members');
            } else if (kind === 'bookings') {
                // Card counts status=active bookings whose start falls in the period.
                setVal('bookingRoomFilter', '');
                safe(() => setMemberComboboxValue('bookingCompanyFilter', ''));
                safe(() => populateBookingUserFilter());
                safe(() => setMemberComboboxValue('bookingUserFilter', ''));
                setVal('bookingDateFrom', from);
                setVal('bookingDateTo', to);
                setVal('bookingStatusFilter', 'active');
                switchTab('bookings');
            } else if (kind === 'payments') {
                // Card is lifetime pending transactions.
                setVal('transactionTypeFilter', '');
                setVal('transactionStatusFilter', 'pending');
                safe(() => setMemberComboboxValue('transactionMemberFilter', ''));
                safe(() => populateTransactionMemberFilter());
                switchTab('transactions');
            }
        }

        async function loadAdminDashboard() {
            const token = localStorage.getItem('admin_token');
            if (!token) return;
            const headers = { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' };
            const seq = ++dashLoadSeq;
            const period = dashPeriod;
            const p = dashBuildPeriod(period);
            const sumQs = dashRangeQuery(p.sumFrom, p.sumTo);
            const chartQs = dashRangeQuery(p.chartFrom, p.chartTo);
            const tab = document.getElementById('tab-dashboard');

            dashSyncPeriodTabs();
            if (tab) tab.classList.add('dash-is-loading');

            const emptyList = (id, msg, cols = 3) => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = `<tr><td colspan="${cols}" class="dash-empty">${msg}</td></tr>`;
            };
            const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            const dashInitials = (name) => {
                const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
                if (!parts.length) return '?';
                if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
                return (parts[0][0] + parts[1][0]).toUpperCase();
            };

            const dashStatusTone = (status) => {
                // Match Design Kit StatusBadge tones: info / warning / success / neutral
                if (status === 'New' || status === 'confirmed') return 'tone-new';
                if (status === 'Active' || status === 'pending' || status === 'In-Progress' || status === 'in_progress') return 'tone-active';
                if (status === 'Closed' || status === 'completed' || status === 'Converted' || status === 'visited') return 'tone-closed';
                return '';
            };
            const dashStatusLabel = (status) => {
                const raw = String(status ?? '').trim();
                if (!raw || raw === '—') return '—';
                // Title Case for kit presentation (confirmed → Confirmed) without changing API values
                return raw.replace(/[_-]+/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
            };

            // Single request -> { data, total } (never throws; failed requests resolve to empty).
            const getPage = async (url) => {
                try {
                    const res = await fetch(url, { headers });
                    if (!res.ok) return { data: [], total: 0, ok: false };
                    const j = await res.json();
                    const data = j.data || [];
                    return { data, total: j.meta?.total ?? j.total ?? data.length, ok: true };
                } catch (e) {
                    return { data: [], total: 0, ok: false };
                }
            };

            // Page through a list endpoint (200 per page, capped) for client-side chart bucketing.
            const getAll = async (url, maxPages = 5) => {
                let items = [];
                let total = 0;
                for (let page = 1; page <= maxPages; page++) {
                    try {
                        const res = await fetch(`${url}&per_page=200&page=${page}`, { headers });
                        if (!res.ok) break;
                        const j = await res.json();
                        items = items.concat(j.data || []);
                        total = j.meta?.total ?? j.total ?? items.length;
                        const last = j.meta?.last_page ?? j.last_page ?? 1;
                        if (page >= last) break;
                    } catch (e) { break; }
                }
                return { data: items, total };
            };

            try {
                const enqBase = `${API_BASE}/admin/enquiries?sort=date&order=desc${sumQs}`;
                const [recentEnq, newEnq, activeEnq, closedEnq, members, bookingsSummary, enqChart, bookChart, pending] = await Promise.all([
                    getPage(`${enqBase}&per_page=5`),
                    getPage(`${enqBase}&per_page=1&status=New`),
                    getPage(`${enqBase}&per_page=1&status=Active`),
                    getPage(`${enqBase}&per_page=1&status=Closed`),
                    getPage(`${API_BASE}/admin/users?per_page=1`),
                    getPage(`${API_BASE}/admin/bookings?per_page=1&status=active${sumQs}`),
                    getAll(`${API_BASE}/admin/enquiries?sort=date&order=desc${chartQs}`),
                    getAll(`${API_BASE}/admin/bookings?status=active${chartQs}`),
                    getPage(`${API_BASE}/admin/transactions?per_page=1&status=pending`),
                ]);

                // A newer request (period switched / tab reopened) superseded this one.
                if (seq !== dashLoadSeq) return;

                const setText = (id, val) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = String(val);
                };
                // Period-scoped: enquiries + bookings. Lifetime: members, pending payments.
                setText('dashKpiEnquiries', recentEnq.total);
                setText('dashKpiMembers', members.total);
                setText('dashKpiBookingsToday', bookingsSummary.total);
                setText('dashKpiPendingPayments', pending.total);

                const enquiryCounts = dashBucketCounts(enqChart.data, (e) => e.created_at, p);
                const bookingCounts = dashBucketCounts(bookChart.data, (b) => b.starts_at || b.date || b.booking_date, p);

                if (window.AdminCharts) {
                    window.AdminCharts.renderWeekly({ labels: p.labels, enquiries: enquiryCounts, bookings: bookingCounts });
                    window.AdminCharts.renderPipeline({
                        labels: ['New', 'Active', 'Closed'],
                        values: [newEnq.total, activeEnq.total, closedEnq.total],
                    });
                }

                const phrase = DASH_PHRASE[period];
                const recentEnqEl = document.getElementById('dashRecentEnquiries');
                if (recentEnqEl) {
                    const recent = recentEnq.data.slice(0, 5);
                    if (!recent.length) {
                        emptyList('dashRecentEnquiries', period === 'all' ? 'No enquiries yet' : `No enquiries ${phrase}`, 4);
                    } else {
                        recentEnqEl.innerHTML = recent.map(e => {
                            const name = esc(e.full_name || e.name || '—');
                            const email = e.email ? esc(e.email) : '';
                            const phone = esc(e.phone || '—');
                            const team = esc(e.team_size || '—');
                            const status = esc(dashStatusLabel(e.status));
                            return `<tr>
                                <td>
                                    <div class="dash-person">
                                        <span class="dash-person-avatar">${esc(dashInitials(e.full_name || e.name))}</span>
                                        <div class="dash-person-stack">
                                            <span class="dash-person-name">${name}</span>
                                            ${email ? `<span class="dash-person-email" title="${email}">${email}</span>` : ''}
                                        </div>
                                    </div>
                                </td>
                                <td class="dash-cell-number">${phone}</td>
                                <td class="dash-cell-team">${team}</td>
                                <td><span class="dash-chip ${dashStatusTone(e.status)}">${status}</span></td>
                            </tr>`;
                        }).join('');
                    }
                }

                const recentBookEl = document.getElementById('dashRecentBookings');
                if (recentBookEl) {
                    const nowMs = Date.now();
                    const startMs = (b) => { const t = new Date(b.starts_at).getTime(); return Number.isNaN(t) ? Infinity : t; };
                    // Upcoming first (soonest), then earlier bookings in the period (most recent first).
                    let pool = bookChart.data.filter(b => b.starts_at);
                    if (period !== 'all') pool = pool.filter(b => { const d = new Date(b.starts_at); return d >= p.start && d < p.end; });
                    const upcomingList = pool.filter(b => startMs(b) >= nowMs).sort((a, b) => startMs(a) - startMs(b));
                    const pastList = period === 'all' ? [] : pool.filter(b => startMs(b) < nowMs).sort((a, b) => startMs(b) - startMs(a));
                    const upcoming = upcomingList.concat(pastList).slice(0, 5);
                    if (!upcoming.length) {
                        emptyList('dashRecentBookings', period === 'all' ? 'No upcoming bookings' : `No bookings ${phrase}`, 3);
                    } else {
                        recentBookEl.innerHTML = upcoming.map(b => {
                            const when = b.starts_at ? new Date(b.starts_at).toLocaleString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';
                            const who = esc(b.user?.name || b.guest_name || b.booked_for_name || 'Guest');
                            const room = esc(b.room?.name || b.room_name || 'Room');
                            const status = esc(dashStatusLabel(b.status));
                            return `<tr>
                                <td>
                                    <div class="title" style="font-weight:700">${room}</div>
                                    <div class="meta" style="font-size:12px;color:var(--muted-foreground)">${who}</div>
                                </td>
                                <td>${when}</td>
                                <td><span class="dash-chip ${dashStatusTone(b.status)}">${status}</span></td>
                            </tr>`;
                        }).join('');
                    }
                }
            } catch (err) {
                if (seq !== dashLoadSeq) return;
                console.error('Dashboard load failed', err);
                emptyList('dashRecentEnquiries', 'Could not load enquiries', 4);
                emptyList('dashRecentBookings', 'Could not load bookings', 3);
            } finally {
                if (seq === dashLoadSeq && tab) tab.classList.remove('dash-is-loading');
            }
        }

        // Fetch & Render Enquiries
        async function loadEnquiries(page = 1) {
            currentPage = page;
            const token = localStorage.getItem('admin_token');
            const tbody = document.getElementById('enquiriesTableBody');
            if (tbody) {
                tbody.innerHTML = `<tr class="ds-table-state-row"><td colspan="9"><div class="ds-table-empty ds-table-loading">Loading enquiries…</div></td></tr>`;
            }

            syncEnquiryStatusTabsActive();
            const perPage = document.getElementById('perPageSelect').value;
            const status = document.getElementById('filterStatus').value;
            const isDeletedView = status === '__deleted';
            document.getElementById('tab-enquiries')?.classList.toggle('is-deleted-view', isDeletedView);
            const team = document.getElementById('filterTeam').value;
            const source = document.getElementById('filterSource').value;
            const date = document.getElementById('filterDate').value;
            const createdFrom = enquiryPeriod.from || '';
            const createdTo = enquiryPeriod.to || '';
            const search = document.getElementById('searchInput').value;

            let url = `${API_BASE}/admin/enquiries?page=${page}&per_page=${perPage}&sort=${currentSort}&order=${currentOrder}`;
            if (isDeletedView) url += '&deleted=1';
            else if (status) url += `&status=${encodeURIComponent(status)}`;
            if (team) url += `&team_size=${encodeURIComponent(team)}`;
            if (source) url += `&source=${encodeURIComponent(source)}`;
            if (date) url += `&follow_up_date=${encodeURIComponent(date)}`;
            if (createdFrom) url += `&date_from=${encodeURIComponent(createdFrom)}`;
            if (createdTo) url += `&date_to=${encodeURIComponent(createdTo)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;

            let result;
            try {
                const res = await fetch(url, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('Failed to load enquiries');
                result = await res.json();
            } catch (err) {
                if (tbody) {
                    tbody.innerHTML = `<tr class="ds-table-state-row"><td colspan="9"><div class="ds-table-error">Could not load enquiries. <button type="button" class="ds-table-retry" onclick="loadEnquiries(${page})">Retry</button></div></td></tr>`;
                }
                renderPagination(0, 0, 0, 1);
                return;
            }

            const data = result.data || [];
            allEnquiriesCache = data;

            setEnquiriesTotalBadge(result.total ?? data.length);
            renderEnquiryStatusTabs(result.status_counts);
            syncEnquiryFilterFloat();

            if (data.length === 0) {
                tbody.innerHTML = `<tr class="ds-table-state-row"><td colspan="9"><div class="ds-table-empty">${isDeletedView ? 'No deleted enquiries.' : 'No enquiries matching your filter.'}</div></td></tr>`;
                selectedIds = [];
                syncEnquirySelectionUi();
                renderPagination(0, 0, 0, 1);
                return;
            }

            const dash = '<span class="ds-cell-muted">-</span>';

            tbody.innerHTML = data.map(item => {
                const isSelected = selectedIds.includes(item.id);
                const isChecked = isSelected ? 'checked' : '';
                const followDate = item.follow_up_date ? item.follow_up_date.split('T')[0] : '';
                const dateStr = item.created_at ? item.created_at.split('T')[0] : '';
                const statusClass = `st-${(item.status || 'New').replace(/\s+/g, '-')}`;
                const safeName = escapeHtml(item.full_name || '');
                const industryLabel = item.industry ? escapeHtml(String(item.industry)) : '';
                const enqCount = Number(item.enquiry_count || 1);
const enqOrd = (n) => n + (['th', 'st', 'nd', 'rd'][(n % 100 >= 11 && n % 100 <= 13) ? 0 : (n % 10 < 4 ? n % 10 : 0)]);
const repeatBadge = enqCount > 1
    ? ` <span class="enquiry-repeat-count" title="${enqOrd(enqCount)} enquiry from this person">(${enqCount})</span>`
    : '';

                const userActionBtn = item.user_id ?
                    `<button type="button" class="icon-btn view-member" title="View Member in Members List" aria-label="View member for ${safeName}" onclick="goToMemberFromEnquiry(${item.user_id})"><i class="fa-solid fa-users"></i></button>` :
                    `<button type="button" class="icon-btn create-user" title="Create User Account" aria-label="Create user account for ${safeName}" onclick="openCreateUserModal(${item.id})"><i class="fa-solid fa-user-plus"></i></button>`;

                return `
                    <tr class="${isSelected ? 'is-selected' : ''}">
                        <td class="ds-col-check"><input type="checkbox" class="row-checkbox ds-table-check" value="${item.id}" ${isChecked} aria-label="Select ${safeName}" onchange="updateSelectedIds()"></td>
                        <td class="details-col ds-col-name">
                            <div class="ds-table-name-cell">
                                <div class="ds-table-name-stack">
                                    <button type="button" class="ds-cell-link ds-cell-primary" title="Edit enquiry" onclick="openEditModal(${item.id})">${safeName}${repeatBadge}</button>
                                    <span class="ds-cell-secondary ds-cell-phone"${item.phone ? ` title="${escapeHtml(item.phone)}"` : ''}>${item.phone ? escapeHtml(item.phone) : '-'}</span>
                                    ${item.email ? `<span class="ds-cell-secondary" title="${escapeHtml(item.email)}">${escapeHtml(item.email)}</span>` : ''}
                                </div>
                            </div>
                        </td>
                        <td class="ds-cell-nowrap"><i class="fa-solid fa-users ds-cell-icon" aria-hidden="true"></i>${escapeHtml(item.team_size)}</td>
                        <td class="ds-cell-nowrap">${industryLabel ? `<span class="ds-cell-plain ds-cell-ellipsis" title="${industryLabel}">${industryLabel}</span>` : dash}</td>
                        <td>
                            <select class="select-status-dropdown js-ui-select ${statusClass}" aria-label="Status for ${safeName}" onchange="updateStatus(${item.id}, this.value)">
                                <option value="New" ${item.status==='New'?'selected':''}>New</option>
                                <option value="Active" ${item.status==='Active'?'selected':''}>Active</option>
                                <option value="Closed" ${item.status==='Closed'?'selected':''}>Closed</option>
                            </select>
                        </td>
                        <td>
                           <div class="desc-box" data-enquiry-id="${item.id}">
    <button type="button" class="desc-preview${item.description ? '' : ' is-empty'}" id="desc-${item.id}" data-name="${safeName}" title="Click to view / edit description" aria-label="Edit description for ${safeName}" onclick="openDescriptionModal(${item.id})">${item.description ? escapeHtml(item.description) : 'Add description…'}</button>
</div>
                        </td>
                        <td class="ds-cell-nowrap">
                            <div class="input-icon-wrap date-field ds-inline-date">
                                <input type="date" value="${escapeHtml(followDate)}" aria-label="Follow-up date for ${safeName}" onchange="updateFollowUpDate(${item.id}, this.value)">
                                <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                            </div>
                        </td>
                        <td class="ds-cell-nowrap">
                            <div class="input-icon-wrap date-field ds-inline-date">
                                <input type="date" value="${escapeHtml(dateStr)}" aria-label="Entry date for ${safeName}" onchange="updateCreatedAt(${item.id}, this.value)">
                                <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                            </div>
                        </td>
                        <td class="ds-col-actions">
                            <div class="action-btns">
                                                                ${isDeletedView ? `<button type="button" class="icon-btn restore" title="Restore" aria-label="Restore ${safeName}" onclick="restoreEnquiry(${item.id})"><i class="fa-solid fa-rotate-left"></i></button>` : ''}
                                ${userActionBtn}
                                <button type="button" class="icon-btn edit" title="Edit" aria-label="Edit ${safeName}" onclick="openEditModal(${item.id})"><i class="fa-solid fa-pen"></i></button>
                                <button type="button" class="icon-btn delete" title="Delete" aria-label="Delete ${safeName}" onclick="deleteEnquiry(${item.id}, event)"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            // Selection only survives for rows still on screen; keeps bar / select-all / row tint in sync.
            selectedIds = selectedIds.filter(id => data.some(item => item.id === id));
            syncEnquirySelectionUi();

            data.forEach(item => {
                descriptionAutosaveLast[item.id] = item.description || '';
            });

            renderPagination(result.from || 1, result.to || data.length, result.total || data.length, result.last_page || 1);
            initUiSelectsIn(tbody);
        }

        const ENQUIRY_STATUS_KEYS = ['New', 'Active', 'Closed'];

        /** Highlight the status tab that matches the (hidden) #filterStatus value. */
        function syncEnquiryStatusTabsActive() {
            const current = document.getElementById('filterStatus')?.value || '';
            document.querySelectorAll('#enquiryStatusTabs .ds-tab').forEach(tab => {
                const on = (tab.getAttribute('data-status') || '') === current;
                tab.classList.toggle('is-active', on);
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
            });
        }

        /** Fill count pills from API `status_counts` (counts respect every filter except status). */
        function renderEnquiryStatusTabs(counts) {
            syncEnquiryStatusTabsActive();
            if (!counts || typeof counts !== 'object') return;
            let all = 0;
            ENQUIRY_STATUS_KEYS.forEach(key => {
                const n = Number(counts[key]) || 0;
                all += n;
                const el = document.querySelector(`#enquiryStatusTabs [data-count-for="${key}"]`);
                if (el) el.textContent = String(n);
            });
            const allEl = document.querySelector('#enquiryStatusTabs [data-count-for=""]');
            if (allEl) allEl.textContent = String(Number(counts.all ?? all) || 0);
            const deletedEl = document.querySelector('#enquiryStatusTabs [data-count-for="deleted"]');
            if (deletedEl) deletedEl.textContent = String(Number(counts.deleted) || 0);
        }

        /** Tab click: keep #filterStatus (and its change handler) as the single source of truth. */
        function setEnquiryStatusTab(status) {
            const sel = document.getElementById('filterStatus');
            if (!sel) return;
            sel.value = status || '';
            syncEnquiryStatusTabsActive();
            applyFilters();
        }

        /**
         * Float-label fields (Design Kit Filters + Form pages): mirror "has a value" onto .is-filled so CSS can
         * tint the border / show the clear X. `.ds-float-field-always` only keeps the label on the border
         * (kit "always") — it must NOT force .is-filled, or default "All …" selects show a clear X with no value.
         * Member comboboxes are filled when their hidden <select> has an id. Form pages also toggle .is-focused.
         */
        const LIST_FLOAT_FIELD_SELECTOR = '.ds-list-shell .toolbar-controls-bar [data-float-field]';
        const FORM_FLOAT_FIELD_SELECTOR = '.ds-form-page [data-float-field], .modal-overlay [data-float-field], .additional-member-row [data-float-field]';

        function syncFloatFieldEl(field) {
            if (!field || !field.hasAttribute('data-float-field')) return;
            const combo = field.querySelector('.member-combobox');
            if (combo) {
                const hidden = combo.querySelector('select');
                const filled = String((hidden && hidden.value) || '').trim() !== '';
                field.classList.toggle('is-filled', filled);
                return;
            }
            const file = field.querySelector('input[type="file"]');
            if (file) {
                const filled = !!(file.files && file.files.length);
                field.classList.toggle('is-filled', filled);
                const labelEl = field.querySelector('[data-file-label]');
                if (labelEl) {
                    if (!filled) {
                        labelEl.textContent = 'Choose A File';
                        labelEl.style.color = '';
                    } else if (file.files.length === 1) {
                        labelEl.textContent = file.files[0].name;
                        labelEl.style.color = 'var(--ink-800)';
                    } else {
                        labelEl.textContent = `${file.files.length} files selected`;
                        labelEl.style.color = 'var(--ink-800)';
                    }
                }
                return;
            }
            // Prefer native date value (YYYY-MM-DD) over the enhanced text display (DD/MM/YYYY)
            const dateInput = field.querySelector('input[type="date"]');
            if (dateInput) {
                field.classList.toggle('is-filled', String(dateInput.value || '').trim() !== '');
                return;
            }
            // Design Kit time picker — prefer 24h hidden value over display text
            const timeVal = field.querySelector('.ds-time-picker-value');
            if (timeVal) {
                field.classList.toggle('is-filled', String(timeVal.value || '').trim() !== '');
                return;
            }
            const control = field.querySelector('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="file"]), select:not(.sr-only), textarea');
            if (!control) {
                field.classList.remove('is-filled');
                return;
            }
            field.classList.toggle('is-filled', String(control.value || '').trim() !== '');
        }

        function syncListFilterFloat(root) {
            (root || document).querySelectorAll(LIST_FLOAT_FIELD_SELECTOR).forEach(syncFloatFieldEl);
        }

        function syncFormFloatFields(root) {
            (root || document).querySelectorAll(FORM_FLOAT_FIELD_SELECTOR).forEach(syncFloatFieldEl);
        }

        function syncAllFloatFields(root) {
            syncListFilterFloat(root);
            syncFormFloatFields(root);
        }

        function syncEnquiryFilterFloat() {
            syncListFilterFloat();
        }

        function initFormFloatFields() {
            document.querySelectorAll(FORM_FLOAT_FIELD_SELECTOR).forEach(field => {
                if (field.dataset.floatBound === '1') return;
                field.dataset.floatBound = '1';
                syncFloatFieldEl(field);
                field.addEventListener('focusin', () => field.classList.add('is-focused'));
                field.addEventListener('focusout', () => {
                    field.classList.remove('is-focused');
                    syncFloatFieldEl(field);
                });
                const fileInput = field.querySelector('input[type="file"]');
                if (fileInput && fileInput.dataset.fileLabelBound !== '1') {
                    fileInput.dataset.fileLabelBound = '1';
                    fileInput.addEventListener('change', () => syncFloatFieldEl(field));
                }
            });
            syncFormFloatFields();
        }

        /** Kit Category-style clear (X) on a filter select: reset to "All" and re-run the list query. */
        function clearFloatSelect(id) {
            const el = document.getElementById(id);
            if (!el || !el.value) return;
            el.value = '';
            if (typeof refreshUiSelect === 'function') refreshUiSelect(el);
            el.dispatchEvent(new Event('change', { bubbles: true }));
        }

        /** Kit clear (X) on a filter date: empty value, close popover, re-run the list query via onchange. */
        function clearFloatDate(id) {
            const el = document.getElementById(id);
            if (!el || !String(el.value || '').trim()) return;
            const picker = (typeof UiDatePicker !== 'undefined' && UiDatePicker.get) ? UiDatePicker.get(el) : null;
            if (picker && typeof picker.clear === 'function') {
                // Picker clear already fires input/change → applyFilters / loadBookings onchange
                picker.clear();
            } else {
                el.value = '';
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
            const field = el.closest('[data-float-field]');
            if (field) syncFloatFieldEl(field);
            else syncListFilterFloat();
        }

        /** Same clear (X) for a member combobox filter (Bookings company / user, Transactions member). */
        function clearFloatCombobox(valueId) {
            if (!document.getElementById(valueId)) return;
            setMemberComboboxValue(valueId, '');
            if (valueId === 'bookingCompanyFilter') onBookingCompanyFilterChange();
            else if (valueId === 'bookingUserFilter') loadBookings(1);
            else if (valueId === 'transactionMemberFilter') loadTransactions(1);
            syncListFilterFloat();
        }

        // Unenhanced date fields only — UiDatePicker hosts use the kit calendar popover
        document.addEventListener('click', (e) => {
            const input = e.target && e.target.closest
                ? e.target.closest('.ds-list-shell .ds-float-field-date input[type="date"]:not(.ui-date-native), .ds-form-page .ds-field-float input[type="date"]:not(.ui-date-native), .modal-overlay .ds-field-float input[type="date"]:not(.ui-date-native)')
                : null;
            if (input && typeof input.showPicker === 'function') {
                try { input.showPicker(); } catch (err) { /* needs user gesture / already open */ }
            }
        });
        ['input', 'change'].forEach(evt => document.addEventListener(evt, (e) => {
            if (!e.target || !e.target.closest) return;
            if (e.target.closest('.ds-list-shell [data-float-field]')) syncListFilterFloat();
            const formField = e.target.closest(FORM_FLOAT_FIELD_SELECTOR);
            if (formField) syncFloatFieldEl(formField);
        }));
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                syncListFilterFloat();
                initFormFloatFields();
            });
        } else {
            syncListFilterFloat();
            initFormFloatFields();
        }

        // Apply Filters
        function applyFilters() {
            syncEnquiryFilterFloat();
            loadEnquiries(1);
        }

        /** Reset all enquiry list filters (still used by KPI deep-links / programmatic resets). */
        function clearFilters() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterTeam').value = '';
            document.getElementById('filterSource').value = '';
            const filterDateEl = document.getElementById('filterDate');
            if (filterDateEl) {
                const picker = (typeof UiDatePicker !== 'undefined' && UiDatePicker.get) ? UiDatePicker.get(filterDateEl) : null;
                if (picker && typeof picker.clear === 'function') picker.clear(true); // silent — loadEnquiries below
                else filterDateEl.value = '';
            }
            enquiryPeriod = { from: '', to: '' };
            document.getElementById('searchInput').value = '';
            syncEnquiryStatusTabsActive();
            refreshUiSelect(document.getElementById('filterTeam'));
            refreshUiSelect(document.getElementById('filterSource'));
            syncEnquiryFilterFloat();
            loadEnquiries(1);
        }

        function debounceSearch() {
            syncEnquiryFilterFloat();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadEnquiries(1), 300);
        }

        function sortData(field) {
            if (currentSort === field) {
                currentOrder = currentOrder === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort = field;
                currentOrder = 'asc';
            }
            loadEnquiries(currentPage);
        }

        // Global toast (bottom-center + close). All admin success/error alerts go through this.
        let alertDismissTimer = null;
        let alertLeaveTimer = null;

        function getAlertArea() {
            let area = document.getElementById('topAlertArea');
            if (!area) {
                area = document.createElement('div');
                area.id = 'topAlertArea';
                area.setAttribute('role', 'region');
                area.setAttribute('aria-label', 'Notifications');
                area.setAttribute('aria-live', 'polite');
            }
            // Portal to body so no parent opacity/filter can make toast look see-through
            if (area.parentElement !== document.body) {
                document.body.appendChild(area);
            }
            return area;
        }

        function dismissAlert() {
            const area = getAlertArea();

            if (alertDismissTimer) {
                clearTimeout(alertDismissTimer);
                alertDismissTimer = null;
            }
            if (alertLeaveTimer) {
                clearTimeout(alertLeaveTimer);
                alertLeaveTimer = null;
            }

            const el = document.getElementById('activeAlertBanner');
            if (!el) {
                area.innerHTML = '';
                return;
            }

            el.classList.add('is-leaving');
            alertLeaveTimer = setTimeout(() => {
                if (area.contains(el)) area.innerHTML = '';
                alertLeaveTimer = null;
            }, 280);
        }

        function showAlert(message, type = 'success') {
            const area = getAlertArea();

            if (alertDismissTimer) {
                clearTimeout(alertDismissTimer);
                alertDismissTimer = null;
            }
            if (alertLeaveTimer) {
                clearTimeout(alertLeaveTimer);
                alertLeaveTimer = null;
            }

            const iconClass = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
            const bannerClass = type === 'success' ? 'alert-banner--success' : 'alert-banner--error';

            area.innerHTML = `
                <div class="alert-banner ${bannerClass}" id="activeAlertBanner" role="alert">
                    <span class="alert-banner__icon" aria-hidden="true">
                        <i class="fa-solid ${iconClass}"></i>
                    </span>
                    <span class="alert-banner__text"></span>
                    <button type="button" class="alert-banner__close" aria-label="Close notification" onclick="dismissAlert()">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
            `;
            const textEl = area.querySelector('.alert-banner__text');
            if (textEl) textEl.textContent = message;

            // Restart enter animation if replacing an existing toast
            const banner = document.getElementById('activeAlertBanner');
            if (banner) {
                banner.style.opacity = '';
                banner.style.transform = '';
                banner.style.backgroundColor = '';
            }

            alertDismissTimer = setTimeout(dismissAlert, 4000);
        }

        // Inline API Actions
        async function updateStatus(id, newStatus) {
            const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, {
                method: 'PATCH',
                headers: authHeaders(),
                body: JSON.stringify({
                    status: newStatus
                })
            });
            if (res.ok) {
                showAlert(`Status updated successfully to "${newStatus}".`, 'success');
                loadEnquiries(currentPage);
                refreshRelatedEnquiries();
            } else {
                showAlert('Failed to update status.', 'error');
            }
        }

        async function updateFollowUpDate(id, newDate) {
            const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, {
                method: 'PATCH',
                headers: authHeaders(),
                body: JSON.stringify({
                    follow_up_date: newDate
                })
            });
            if (res.ok) {
                showAlert('Follow-up date updated successfully.', 'success');
                loadEnquiries(currentPage);
                refreshRelatedEnquiries();
            } else {
                showAlert('Failed to update follow-up date.', 'error');
            }
        }

        async function updateCreatedAt(id, newDate) {
            const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, {
                method: 'PATCH',
                headers: authHeaders(),
                body: JSON.stringify({
                    created_at: newDate
                })
            });
            if (res.ok) {
                showAlert('Entry date updated successfully.', 'success');
                loadEnquiries(currentPage);
                refreshRelatedEnquiries();
            } else {
                showAlert('Failed to update entry date.', 'error');
            }
        }

      // ---- Description modal (click preview in table → edit & save in a popup) ----
let descModalEnquiryId = null;
function showDescModalMessage(text, type) {
    const box = document.getElementById('descModalMessage');
    if (!box) return;
    box.className = 'ds-modal-alert' + (type === 'success' ? ' ds-modal-alert--success' : '');
    box.textContent = text;
    box.style.display = 'block';
}

function hideDescModalMessage() {
    const box = document.getElementById('descModalMessage');
    if (box) { box.style.display = 'none'; box.textContent = ''; }
}

function openDescriptionModal(id, nameOverride) {
    const btn = document.getElementById(`desc-${id}`);
    const modal = document.getElementById('descriptionModal');
    const ta = document.getElementById('descModalText');
    if (!modal || !ta) return;
    descModalEnquiryId = id;
    const sub = document.getElementById('descModalSubtitle');
    if (sub) sub.textContent = btn?.dataset.name || '';
    hideDescModalMessage();
    ta.disabled = false;
    ta.value = descriptionAutosaveLast[id] || '';
    modal.classList.add('open');
    const floatField = ta.closest('[data-float-field]');
    if (floatField && typeof syncFloatFieldEl === 'function') syncFloatFieldEl(floatField);
    setTimeout(() => { ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length); }, 50);
}

function closeDescriptionModal() {
    document.getElementById('descriptionModal')?.classList.remove('open');
    descModalEnquiryId = null;
}

async function saveDescriptionModal() {
    const id = descModalEnquiryId;
    if (id === null) return;
    const ta = document.getElementById('descModalText');
    const saveBtn = document.getElementById('descModalSaveBtn');
    const desc = ta.value;
    const hadText = !!(descriptionAutosaveLast[id] || '').trim();
    hideDescModalMessage();
    if (saveBtn) saveBtn.disabled = true;
    try {
        const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, {
            method: 'PATCH',
            headers: authHeaders(),
            body: JSON.stringify({ description: desc })
        });
        if (res.status === 401) { handleUnauthorized(); return; }
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Failed to save description. Please try again.');
            showDescModalMessage(msg, 'error');
            return;
        }
        descriptionAutosaveLast[id] = desc;
// update the box in the Enquiries list AND in the "other enquiries" table (if present)
['desc-', 'reldesc-'].forEach(prefix => {
    const btn = document.getElementById(`${prefix}${id}`);
    if (btn) {
        btn.textContent = desc.trim() ? desc : 'Add description…';
        btn.classList.toggle('is-empty', !desc.trim());
    }
});
refreshRelatedEnquiries();
        showDescModalMessage(hadText ? 'Description updated successfully.' : 'Description added successfully.', 'success');
        ta.disabled = true;
        setTimeout(() => { if (descModalEnquiryId === id) closeDescriptionModal(); }, 1000);
    } catch (e) {
        showDescModalMessage('Server error. Failed to save description.', 'error');
    } finally {
        if (saveBtn) saveBtn.disabled = false;
    }
}      // Custom Confirmation Modal Helper
        let confirmResolver = null;

        function applyConfirmModalVariant(confirmLabel = 'Delete', variant = 'danger') {
            const btn = document.getElementById('confirmModalBtn');
            const iconWrap = document.getElementById('confirmModalIconWrap');
            const icon = document.getElementById('confirmModalIcon');
            if (btn) btn.innerText = confirmLabel || 'Delete';

            const isPrimary = variant === 'primary';
            if (btn) {
                btn.classList.add('ds-btn', 'ds-btn-lg');
                btn.classList.toggle('ds-btn-danger', !isPrimary);
                btn.classList.toggle('ds-btn-primary', isPrimary);
                // Drop legacy chrome if present from older markup/caches
                btn.classList.remove('btn-danger', 'btn-add', 'ds-confirm-btn');
                btn.style.background = '';
                btn.style.color = '';
                btn.style.boxShadow = '';
            }
            if (iconWrap) {
                iconWrap.classList.toggle('ds-confirm-icon--danger', !isPrimary);
                iconWrap.classList.toggle('ds-confirm-icon--primary', isPrimary);
                iconWrap.style.background = '';
                iconWrap.style.color = '';
                iconWrap.style.borderColor = '';
            }
            if (icon) {
                icon.className = isPrimary
                    ? 'fa-solid fa-circle-check'
                    : 'fa-solid fa-triangle-exclamation';
            }
        }

        function resetConfirmModalStyles() {
            applyConfirmModalVariant('Delete', 'danger');
        }

        /**
         * showConfirmModal(title, message)
         * showConfirmModal(title, message, 'Delete') // legacy string = confirm button text
         * showConfirmModal(title, message, { confirmLabel, variant }) // variant: danger|primary
         */
        function showConfirmModal(title, message, optionsOrText = 'Delete') {
            return new Promise((resolve) => {
                confirmResolver = resolve;
                document.getElementById('confirmModalTitle').innerText = title;
                document.getElementById('confirmModalMessage').innerText = message;

                let confirmLabel = 'Delete';
                let variant = 'danger';
                if (typeof optionsOrText === 'string') {
                    confirmLabel = optionsOrText || 'Delete';
                } else if (optionsOrText && typeof optionsOrText === 'object') {
                    confirmLabel = optionsOrText.confirmLabel || 'Delete';
                    variant = optionsOrText.variant || 'danger';
                }
                applyConfirmModalVariant(confirmLabel, variant);

                const modal = document.getElementById('confirmModal');
                modal.classList.add('open');
                modal.style.display = 'flex';
            });
        }

        function closeConfirmModal(result) {
            const modal = document.getElementById('confirmModal');
            modal.classList.remove('open');
            modal.style.display = 'none';
            resetConfirmModalStyles();
            if (confirmResolver) {
                confirmResolver(result);
                confirmResolver = null;
            }
        }

        const confirmModalBtn = document.getElementById('confirmModalBtn');
        if (confirmModalBtn) {
            confirmModalBtn.addEventListener('click', () => closeConfirmModal(true));
        }

        async function deleteEnquiry(id, event) {
            if (event) event.preventDefault();

            const confirmed = await showConfirmModal('Delete Enquiry?', 'Are you sure you want to delete this enquiry record?');
            if (!confirmed) return;

            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/enquiries/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: [id]
                    })
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok) {
                    showAlert('Enquiry deleted successfully.', 'success');
                    const editingDeleted = Number(id) === Number(enquiryRelatedCurrentId);
if (editingDeleted) {
    closeEnquiryFormPage();          // the enquiry being edited no longer exists (this also reloads the list)
} else {
    await refreshRelatedEnquiries(); // redraw "other enquiries" table + the "2nd enquiry (n in total)" line
    loadEnquiries(currentPage);      // keep the hidden main list in sync
}
                } else {
                    showAlert(data.message || 'Failed to delete enquiry.', 'error');
                }
            } catch (err) {
                console.error('Delete network error:', err);
                showAlert('Network error while deleting enquiry.', 'error');
            }
        }

        async function restoreEnquiry(id) {
            const confirmed = await showConfirmModal(
                'Restore Enquiry?',
                'This enquiry will move back to your active enquiries list.',
                { confirmLabel: 'Restore', variant: 'primary' }
            );
            if (!confirmed) return;

            try {
                const res = await fetch(`${API_BASE}/admin/enquiries/${id}/restore`, {
                    method: 'POST',
                    headers: authHeaders()
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    showAlert('Enquiry restored successfully.', 'success');
                    await loadEnquiries(currentPage);
                } else {
                    showAlert(data.message || 'Failed to restore enquiry.', 'error');
                }
            } catch (err) {
                showAlert('Network error while restoring enquiry.', 'error');
            }
        }

        // Checkbox Multi Select (+ Design Kit bulk bar / indeterminate select-all / selected row tint)
        function enquiryRowCheckboxes() {
            return Array.from(document.querySelectorAll('#enquiriesTableBody .row-checkbox'));
        }

        function syncEnquirySelectionUi() {
            const boxes = enquiryRowCheckboxes();
            const checkedCount = boxes.filter(cb => cb.checked).length;
            boxes.forEach(cb => {
                const row = cb.closest('tr');
                if (row) row.classList.toggle('is-selected', cb.checked);
            });

            const master = document.getElementById('selectAll');
            if (master) {
                master.checked = boxes.length > 0 && checkedCount === boxes.length;
                master.indeterminate = checkedCount > 0 && checkedCount < boxes.length;
            }

            const bar = document.getElementById('enquiryBulkBar');
            const count = document.getElementById('selectedCount');
            if (count) count.textContent = String(selectedIds.length);
            if (bar) bar.hidden = selectedIds.length === 0;
        }

        function toggleSelectAll(master) {
            enquiryRowCheckboxes().forEach(cb => cb.checked = master.checked);
            updateSelectedIds();
        }

        function updateSelectedIds() {
            selectedIds = enquiryRowCheckboxes().filter(cb => cb.checked).map(cb => parseInt(cb.value));
            syncEnquirySelectionUi();
        }

        function clearEnquirySelection() {
            enquiryRowCheckboxes().forEach(cb => cb.checked = false);
            selectedIds = [];
            syncEnquirySelectionUi();
        }

        async function deleteSelectedEnquiries(event) {
            if (event) event.preventDefault();
            if (selectedIds.length === 0) return;

            const confirmed = await showConfirmModal('Delete Selected Enquiries?', `Are you sure you want to delete ${selectedIds.length} selected enquiry(ies)?`);
            if (!confirmed) return;

            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/enquiries/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: selectedIds
                    })
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok) {
                    showAlert(`${selectedIds.length} enquiry(ies) deleted successfully.`, 'success');
                    selectedIds = [];
                    syncEnquirySelectionUi();
                    await loadEnquiries(currentPage);
                } else {
                    showAlert(data.message || 'Failed to delete selected enquiries.', 'error');
                }
            } catch (err) {
                console.error('Bulk delete network error:', err);
                showAlert('Network error while deleting selected enquiries.', 'error');
            }
        }

        // Pagination Rendering (Design Kit: chevron prev/next, windowed page pills, brand active pill)
        function enquiryPageWindow(current, last) {
            if (last <= 7) return Array.from({ length: last }, (_, i) => i + 1);
            const pages = new Set([1, last, current - 1, current, current + 1]);
            if (current <= 3) { pages.add(2); pages.add(3); pages.add(4); }
            if (current >= last - 2) { pages.add(last - 1); pages.add(last - 2); pages.add(last - 3); }
            const sorted = [...pages].filter(n => n >= 1 && n <= last).sort((x, y) => x - y);
            const out = [];
            sorted.forEach((n, i) => {
                if (i > 0 && n - sorted[i - 1] > 1) out.push('…');
                out.push(n);
            });
            return out;
        }

        function renderPagination(from, to, total, lastPage) {
            document.getElementById('paginationInfo').innerText = `Showing ${from} to ${to} of ${total} entries`;
            const controls = document.getElementById('paginationControls');
            const last = Math.max(1, Number(lastPage) || 1);
            const prevOff = currentPage <= 1;
            const nextOff = currentPage >= last;

            let html = `<button type="button" class="page-btn page-btn-nav ${prevOff ? 'disabled' : ''}" aria-label="Previous page" ${prevOff ? 'disabled' : ''} onclick="if(${currentPage}>1) loadEnquiries(${currentPage - 1})"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>`;
            enquiryPageWindow(currentPage, last).forEach(p => {
                if (p === '…') {
                    html += `<span class="page-ellipsis" aria-hidden="true">…</span>`;
                } else {
                    html += `<button type="button" class="page-btn ${currentPage === p ? 'active' : ''}" ${currentPage === p ? 'aria-current="page"' : ''} aria-label="Page ${p}" onclick="loadEnquiries(${p})">${p}</button>`;
                }
            });
            html += `<button type="button" class="page-btn page-btn-nav ${nextOff ? 'disabled' : ''}" aria-label="Next page" ${nextOff ? 'disabled' : ''} onclick="if(${currentPage}<${last}) loadEnquiries(${currentPage + 1})"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>`;
            controls.innerHTML = html;
        }

        // ── Shared Design Kit list helpers (Members / Bookings / Transactions / Testimonials) ──
        /** Latest request id per list; slower, older responses are dropped so tabs / counts never flip back. */
        const listLoadSeq = { members: 0, bookings: 0, transactions: 0 };

        function kitInitials(full) {
            const parts = String(full || '').trim().split(/\s+/).filter(Boolean);
            if (!parts.length) return '?';
            return ((parts[0][0] || '') + (parts.length > 1 ? (parts[parts.length - 1][0] || '') : '')).toUpperCase();
        }

        /** Loading / empty / error row for a kit table body. `retry` is an inline JS string for the Retry button. */
        function kitTableStateRow(colspan, message, kind, retry) {
            if (kind === 'error') {
                return `<tr class="ds-table-state-row"><td colspan="${colspan}"><div class="ds-table-error">${message}${retry ? ` <button type="button" class="ds-table-retry" onclick="${retry}">Retry</button>` : ''}</div></td></tr>`;
            }
            const cls = kind === 'loading' ? 'ds-table-empty ds-table-loading' : 'ds-table-empty';
            return `<tr class="ds-table-state-row"><td colspan="${colspan}"><div class="${cls}">${message}</div></td></tr>`;
        }

        /**
         * Kit pagination footer for any list: "Showing a to b of n entries" + chevron prev/next with windowed pills.
         * `cfg.result` is a Laravel paginator payload (or null for empty / error); `cfg.loader` is the global loader fn name.
         */
        function renderKitPagination(cfg) {
            const info = document.getElementById(cfg.infoId);
            const controls = document.getElementById(cfg.controlsId);
            const bar = cfg.barId ? document.getElementById(cfg.barId) : null;
            if (bar) bar.style.display = '';
            if (!info || !controls) return;
            const r = cfg.result || {};
            const total = Number(r.total) || 0;
            const current = Math.max(1, Number(r.current_page) || 1);
            const last = Math.max(1, Number(r.last_page) || 1);
            const from = total ? (Number(r.from) || 1) : 0;
            const to = total ? (Number(r.to) || total) : 0;
            info.textContent = `Showing ${from} to ${to} of ${total} entries`;
            const prevOff = current <= 1;
            const nextOff = current >= last;
            let html = `<button type="button" class="page-btn page-btn-nav ${prevOff ? 'disabled' : ''}" aria-label="Previous page" ${prevOff ? 'disabled' : ''} onclick="${cfg.loader}(${current - 1})"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>`;
            enquiryPageWindow(current, last).forEach(p => {
                if (p === '…') {
                    html += `<span class="page-ellipsis" aria-hidden="true">…</span>`;
                } else {
                    html += `<button type="button" class="page-btn ${current === p ? 'active' : ''}" ${current === p ? 'aria-current="page"' : ''} aria-label="Page ${p}" onclick="${cfg.loader}(${p})">${p}</button>`;
                }
            });
            html += `<button type="button" class="page-btn page-btn-nav ${nextOff ? 'disabled' : ''}" aria-label="Next page" ${nextOff ? 'disabled' : ''} onclick="${cfg.loader}(${current + 1})"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>`;
            controls.innerHTML = html;
        }

        /** Generic kit status-tab sync / counts for a tab strip whose source of truth is a hidden select. */
        function syncKitTabsActive(navId, selectId, attr) {
            const current = document.getElementById(selectId)?.value || '';
            document.querySelectorAll(`#${navId} .ds-tab`).forEach(tab => {
                const on = (tab.getAttribute(attr) || '') === current;
                tab.classList.toggle('is-active', on);
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
            });
        }

        function setKitTabCounts(navId, counts) {
            if (!counts || typeof counts !== 'object') return;
            document.querySelectorAll(`#${navId} [data-count-for]`).forEach(el => {
                const key = el.getAttribute('data-count-for') || 'all';
                el.textContent = String(Number(counts[key]) || 0);
            });
        }

        // Enquiry full-page form handlers
        function hideEnquiryFormPageUi() {
            const page = document.getElementById('enquiryFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showEnquiryFormPageUi() {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('enquiries');
            const page = document.getElementById('enquiryFormPage');
            if (page) page.classList.add('is-open');
        }

        function fillEnquiryEditForm(item) {
            document.getElementById('editId').value = item.id;
            document.getElementById('editName').value = item.full_name || '';
            document.getElementById('editEmail').value = item.email || '';
            document.getElementById('editPhone').value = item.phone || '';
            document.getElementById('editTeam').value = item.team_size || '2-5';
            document.getElementById('editIndustry').value = item.industry || '';
            document.getElementById('editAddress').value = item.address || '';
            document.getElementById('editShiftTime').value = item.shift_time ? item.shift_time.split('T')[0] : '';
            document.getElementById('editSource').value = item.source || '';
            document.getElementById('editStatus').value = item.status || 'New';
            document.getElementById('editFollowUpDate').value = item.follow_up_date ? item.follow_up_date.split('T')[0] : '';
            document.getElementById('editCreatedAt').value = item.created_at ? item.created_at.split('T')[0] : '';
            syncSelectEmptyState(document.getElementById('editSource'));
            syncSelectEmptyState(document.getElementById('editTeam'));
            syncSelectEmptyState(document.getElementById('editStatus'));
        }

        async function fetchEnquiryById(id) {
            try {
                const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, { headers: authHeaders() });
                if (!res.ok) return null;
                const data = await res.json();
                return data.data || data || null;
            } catch {
                return null;
            }
        }
        let enquiryRelatedToken = 0;
        let enquiryRelatedCurrentId = null;
        let enquiryRelatedCurrentPhone = '';

        function hideEnquiryRelated() {
            enquiryRelatedToken++;
            enquiryRelatedCurrentId = null;
            enquiryRelatedCurrentPhone = '';
            const card = document.getElementById('enquiryRelatedCard');
            if (card) card.style.display = 'none';
        }

        /** Re-fetch the "other enquiries" table after an inline change (status, dates, description, delete). */
        function refreshRelatedEnquiries() {
    const formOpen = document.getElementById('enquiryFormPage')?.classList.contains('is-open');
    if (enquiryRelatedCurrentId && formOpen) {
        return loadRelatedEnquiries(enquiryRelatedCurrentId, enquiryRelatedCurrentPhone, true);
    }
    return Promise.resolve();
}
        /** Other enquiries from the same person (same phone number), excluding the one being edited. */
        async function loadRelatedEnquiries(id, phone, silent = false) {
            const card = document.getElementById('enquiryRelatedCard');
            const body = document.getElementById('enquiryRelatedBody');
            const sub  = document.getElementById('enquiryRelatedSub');
            const info = document.getElementById('enquiryRelatedInfo');
            if (!card || !body) return;
            const token = ++enquiryRelatedToken;
            enquiryRelatedCurrentId = id;
            enquiryRelatedCurrentPhone = phone;
            if (!silent) card.style.display = 'none';

            const phoneKey = String(phone || '').trim();
            if (!phoneKey) return;

            let all;
            try {
                const res = await fetch(`${API_BASE}/admin/enquiries?search=${encodeURIComponent(phoneKey)}&per_page=100&sort=date&order=asc`, { headers: authHeaders() });
                if (!res.ok) return;
                const result = await res.json();
                all = (result.data || []).filter(r => String(r.phone || '').trim() === phoneKey);
            } catch { return; }
            if (token !== enquiryRelatedToken) return; // another enquiry was opened meanwhile

            // oldest first -> used for "1st, 2nd, 3rd enquiry"
            all.sort((a, b) => String(a.created_at || '').localeCompare(String(b.created_at || '')) || (a.id - b.id));
            const idx = all.findIndex(r => Number(r.id) === Number(id));
            const others = all.filter(r => Number(r.id) !== Number(id));   // everything except the enquiry being edited

            const dash = '<span class="ds-cell-muted">-</span>';
            const ord = (n) => n + (['th', 'st', 'nd', 'rd'][(n % 100 >= 11 && n % 100 <= 13) ? 0 : (n % 10 < 4 ? n % 10 : 0)]);

            sub.textContent = all.length > 1 && idx >= 0
                ? `This is the ${ord(idx + 1)} enquiry from this phone number (${all.length} in total).`
                : 'This is the first enquiry from this phone number.';
            if (info) info.textContent = `Showing ${others.length ? 1 : 0} to ${others.length} of ${others.length} entries`;

            body.innerHTML = others.length ? others.map(item => {
                const safeName = escapeHtml(item.full_name || '');
                const followDate = item.follow_up_date ? item.follow_up_date.split('T')[0] : '';
                const dateStr = item.created_at ? item.created_at.split('T')[0] : '';
                const statusClass = `st-${(item.status || 'New').replace(/\s+/g, '-')}`;
                const industryLabel = item.industry ? escapeHtml(String(item.industry)) : '';
                descriptionAutosaveLast[item.id] = item.description || '';

                const userActionBtn = item.user_id
                    ? `<button type="button" class="icon-btn view-member" title="View Member in Members List" aria-label="View member for ${safeName}" onclick="goToMemberFromEnquiry(${item.user_id})"><i class="fa-solid fa-users"></i></button>`
                    : `<button type="button" class="icon-btn create-user" title="Create User Account" aria-label="Create user account for ${safeName}" onclick="openCreateUserModal(${item.id})"><i class="fa-solid fa-user-plus"></i></button>`;

                return `
                    <tr>
                        <td class="ds-col-check"><input type="checkbox" class="ds-table-check" disabled aria-label="Select ${safeName}"></td>
                        <td class="details-col ds-col-name">
                            <div class="ds-table-name-cell">
                                <div class="ds-table-name-stack">
                                    <button type="button" class="ds-cell-link ds-cell-primary" title="Edit enquiry" onclick="openEditModal(${item.id})">${safeName}</button>
                                    <span class="ds-cell-secondary ds-cell-phone">${item.phone ? escapeHtml(item.phone) : '-'}</span>
                                    ${item.email ? `<span class="ds-cell-secondary" title="${escapeHtml(item.email)}">${escapeHtml(item.email)}</span>` : ''}
                                </div>
                            </div>
                        </td>
                        <td class="ds-cell-nowrap"><i class="fa-solid fa-users ds-cell-icon" aria-hidden="true"></i>${escapeHtml(item.team_size || '')}</td>
                        <td class="ds-cell-nowrap">${industryLabel ? `<span class="ds-cell-plain ds-cell-ellipsis" title="${industryLabel}">${industryLabel}</span>` : dash}</td>
                        <td>
                            <select class="select-status-dropdown js-ui-select ${statusClass}" aria-label="Status for ${safeName}" onchange="updateStatus(${item.id}, this.value)">
                                <option value="New" ${item.status==='New'?'selected':''}>New</option>
                                <option value="Active" ${item.status==='Active'?'selected':''}>Active</option>
                                <option value="Closed" ${item.status==='Closed'?'selected':''}>Closed</option>
                            </select>
                        </td>
                        <td>
                            <div class="desc-box" data-enquiry-id="${item.id}">
                                <button type="button" class="desc-preview${item.description ? '' : ' is-empty'}" id="reldesc-${item.id}" data-name="${safeName}" title="Click to view / edit description" aria-label="Edit description for ${safeName}" onclick="openDescriptionModal(${item.id}, this.dataset.name)">${item.description ? escapeHtml(item.description) : 'Add description…'}</button>
                            </div>
                        </td>
                        <td class="ds-cell-nowrap">
                            <div class="input-icon-wrap date-field ds-inline-date">
                                <input type="date" value="${escapeHtml(followDate)}" aria-label="Follow-up date for ${safeName}" onchange="updateFollowUpDate(${item.id}, this.value)">
                                <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                            </div>
                        </td>
                        <td class="ds-cell-nowrap">
                            <div class="input-icon-wrap date-field ds-inline-date">
                                <input type="date" value="${escapeHtml(dateStr)}" aria-label="Entry date for ${safeName}" onchange="updateCreatedAt(${item.id}, this.value)">
                                <i class="fa-regular fa-calendar input-icon" aria-hidden="true"></i>
                            </div>
                        </td>
                        <td class="ds-col-actions">
                            <div class="action-btns">
                                ${userActionBtn}
                                <button type="button" class="icon-btn edit" title="Edit" aria-label="Edit ${safeName}" onclick="openEditModal(${item.id})"><i class="fa-solid fa-pen"></i></button>
                                <button type="button" class="icon-btn delete" title="Delete" aria-label="Delete ${safeName}" onclick="deleteEnquiry(${item.id}, event)"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>`;
            }).join('') : `<tr class="ds-table-state-row"><td colspan="9"><div class="ds-table-empty">No other enquiries from this person.</div></td></tr>`;

            initUiSelectsIn(body);
            card.style.display = '';
        }
        async function openEnquiryFormPage(id = null, opts = {}) {
            const skipPush = opts.skipPush === true;
            showEnquiryFormPageUi();
            const targetPath = id ? `/enquiries/${id}/edit` : '/enquiries/new';
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) history.pushState(null, null, targetPath);
                else location.pathname = appUrl(targetPath);
            }

            const addForm = document.getElementById('addEnquiryForm');
            const editForm = document.getElementById('editEnquiryForm');

            if (id) {
                let item = allEnquiriesCache.find(e => e.id === id || e.id === Number(id));
                if (!item) item = await fetchEnquiryById(id);
                if (!item) {
                    showAlert('Enquiry not found.', 'error');
                    closeEnquiryFormPage({ skipPush: false });
                    return;
                }
                fillEnquiryEditForm(item);
                addForm.style.display = 'none';
                editForm.style.display = 'block';
                setAdminShellFormChrome('Enquiries', 'Edit Enquiry');
                loadRelatedEnquiries(item.id, item.phone);
                document.getElementById('editEnquiryForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                addForm.reset();
                addForm.style.display = 'block';
                editForm.style.display = 'none';
                hideEnquiryRelated();
                setAdminShellFormChrome('Enquiries', 'Add Enquiries');
                syncSelectEmptyState(document.getElementById('addTeam'));
                syncSelectEmptyState(document.getElementById('addSource'));
                syncSelectEmptyState(document.getElementById('addStatus'));
            }
            initUiSelectsIn(document.getElementById('enquiryFormPage'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('enquiryFormPage'));
        }

        function closeEnquiryFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideEnquiryFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-enquiries');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('enquiries');
            if (!skipPush && appPath() !== '/enquiries') {
                if (history.pushState) history.pushState(null, null, '/enquiries');
                else location.pathname = appUrl('/enquiries');
            }
            loadEnquiries(currentPage || 1);
        }

        function openAddModal() { return openEnquiryFormPage(null); }
        function closeAddModal() { closeEnquiryFormPage(); }
        function openEditModal(id) { return openEnquiryFormPage(id); }
        function closeEditModal() { closeEnquiryFormPage(); }

        document.getElementById('addEnquiryForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const root = '#enquiryFormPage';
            clearAllFormFieldErrors(root);
            if (!requireFormFields(root, [
                { id: 'addName', message: 'Full name is required.' },
                { id: 'addPhone', message: 'Phone number is required.' },
                { id: 'addTeam', message: 'Team size is required.' },
            ])) return;

            const res = await fetch(`${API_BASE}/admin/enquiries`, {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({
                    full_name: document.getElementById('addName').value,
                    email: document.getElementById('addEmail').value,
                    phone: document.getElementById('addPhone').value,
                    team_size: document.getElementById('addTeam').value,
                    source: document.getElementById('addSource').value,
                    industry: document.getElementById('addIndustry').value,
                    address: document.getElementById('addAddress').value,
                    shift_time: document.getElementById('addShiftTime').value,
                    status: document.getElementById('addStatus').value,
                    follow_up_date: document.getElementById('addFollowUpDate').value,
                    description: document.getElementById('addDescription').value
                })
            });

            if (res.status === 401) {
                handleUnauthorized();
                return;
            }

            if (res.ok) {
                showAlert('New enquiry added successfully!', 'success');
                closeAddModal();
                document.getElementById('addEnquiryForm').reset();
                loadEnquiries(1);
            } else {
                const data = await res.json().catch(() => ({}));
                showAlert(data.message || 'Failed to add enquiry.', 'error');
            }
        });

        document.getElementById('editEnquiryForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const root = '#enquiryFormPage';
            clearAllFormFieldErrors(root);
            if (!requireFormFields(root, [
                { id: 'editName', message: 'Full name is required.' },
                { id: 'editPhone', message: 'Phone number is required.' },
                { id: 'editTeam', message: 'Team size is required.' },
            ])) return;

            const id = document.getElementById('editId').value;
            const res = await fetch(`${API_BASE}/admin/enquiries/${id}`, {
                method: 'PATCH',
                headers: authHeaders(),
                body: JSON.stringify({
                    full_name: document.getElementById('editName').value,
                    email: document.getElementById('editEmail').value,
                    phone: document.getElementById('editPhone').value,
                    team_size: document.getElementById('editTeam').value,
                    industry: document.getElementById('editIndustry').value,
                    address: document.getElementById('editAddress').value,
                    shift_time: document.getElementById('editShiftTime').value,
                    source: document.getElementById('editSource').value,
                    status: document.getElementById('editStatus').value,
                    follow_up_date: document.getElementById('editFollowUpDate').value,
                    created_at: document.getElementById('editCreatedAt').value
                })
            });

            if (res.ok) {
                showAlert('Enquiry updated successfully!', 'success');
                closeEditModal();
                loadEnquiries(currentPage);
            } else {
                showAlert('Failed to update enquiry.', 'error');
            }
        });

        // Create User full-page handlers (from enquiry)
        let selectedEnquiryForUser = null;

        function hideCreateUserFormPageUi() {
            const page = document.getElementById('createUserFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showCreateUserFormPageUi() {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('enquiries');
            const page = document.getElementById('createUserFormPage');
            if (page) page.classList.add('is-open');
        }

        function openCreateUserFormPage(id, opts = {}) {
            const skipPush = opts.skipPush === true;
            const enquiryId = Number(id);
            if (!enquiryId) return;

            let item = allEnquiriesCache.find(e => e.id === enquiryId || e.id === Number(enquiryId));
            const finish = async () => {
                if (!item) item = await fetchEnquiryById(enquiryId);
                if (!item) {
                    showAlert('Enquiry not found.', 'error');
                    closeCreateUserFormPage({ skipPush: false });
                    return;
                }
                selectedEnquiryForUser = item;
                document.getElementById('createUserEnquiryId').value = item.id;
                document.getElementById('createUserName').value = item.full_name || '';
                setPrefixSelect('createUserPrefix', '');
                document.getElementById('createUserEmail').value = item.email || '';
                document.getElementById('createUserPhone').value = item.phone || '';
                document.getElementById('createUserGstin').value = '';
                document.getElementById('createUserBillingAddress').value = '';
                document.getElementById('createUserNotes').value = item.description || '';
                const formAlert = document.getElementById('createUserFormAlert');
                if (formAlert) formAlert.style.display = 'none';

                document.getElementById('bizDeskNumbers').value = '';
                document.getElementById('bizDeskCount').value = '5';
                document.getElementById('bizAadharPanCards').value = '';
                document.getElementById('bizRegisterCert').value = '';
                document.getElementById('bizGstCert').value = '';
                document.getElementById('userDeskNumber').value = '';
                document.getElementById('userAadharCard').value = '';
                document.getElementById('userPanCard').value = '';
                document.getElementById('additionalMembersContainer').innerHTML = '';

                showCreateUserFormPageUi();
                goToCreateUserStep(1);
                initUiSelectsIn(document.getElementById('createUserFormPage'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('createUserFormPage'));
                refreshUiSelect(document.getElementById('bizDeskCount'));

                const targetPath = `/enquiries/${enquiryId}/create-user`;
                if (!skipPush && appPath() !== targetPath) {
                    if (history.pushState) history.pushState(null, null, targetPath);
                    else location.pathname = appUrl(targetPath);
                }
            };
            return finish();
        }

        function openCreateUserModal(id) { return openCreateUserFormPage(id); }

        function closeCreateUserFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideCreateUserFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-enquiries');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('enquiries');
            if (!skipPush && appPath() !== '/enquiries') {
                if (history.pushState) history.pushState(null, null, '/enquiries');
                else location.pathname = appUrl('/enquiries');
            }
            loadEnquiries(currentPage || 1);
        }

        function closeCreateUserModal() { closeCreateUserFormPage(); }

        function goToCreateUserStep(step) {
            const step1 = document.getElementById('createUserStep1');
            const step2Form = document.getElementById('createUserForm');
            const btnBack = document.getElementById('btnBackToStep1');
            const formAlert = document.getElementById('createUserFormAlert');
            if (formAlert) formAlert.style.display = 'none';

            if (step === 1) {
                step1.style.display = 'block';
                step2Form.style.display = 'none';
                btnBack.style.display = 'none';
                setAdminShellFormChrome('Enquiries', 'Create Account');
            } else {
                step1.style.display = 'none';
                step2Form.style.display = 'block';
                btnBack.style.display = 'inline-flex';
            }
        }

        function selectAccountType(type) {
            document.getElementById('createUserAccountType').value = type;
            const bizSection = document.getElementById('businessFieldsSection');
            const indSection = document.getElementById('individualFieldsSection');

            if (type === 'business') {
                setAdminShellFormChrome('Enquiries', 'Business Account');
                bizSection.style.display = 'block';
                indSection.style.display = 'none';
            } else {
                setAdminShellFormChrome('Enquiries', 'Individual Account');
                bizSection.style.display = 'none';
                indSection.style.display = 'block';
            }

            resetMemberMembershipFields('createUser');
            goToCreateUserStep(2);
        }
        const NAME_PREFIXES = @json(\App\Models\User::PREFIXES);
function setPrefixSelect(id, value) {
    const el = document.getElementById(id);
    if (!el) return;
    el.value = NAME_PREFIXES.includes(value) ? value : '';
    syncSelectEmptyState(el);
    const host = el.closest('[data-float-field]');
    if (host && typeof syncFloatFieldEl === 'function') syncFloatFieldEl(host);
}
function getPrefixValue(id) { return (document.getElementById(id)?.value || '').trim(); }

        function buildAdditionalMemberRowHtml({
            name = '',
            email = '',
            phone = '',
            nameClass = 'member-name',
            emailClass = 'member-email',
            phoneClass = 'member-phone',
            oninput = '',
            showRemove = true,
            readOnly = false,
        } = {}) {
            const oi = oninput ? ` oninput="${oninput}"` : '';
            const ro = readOnly ? ' readonly' : '';
            // Always expose a real Remove control when showRemove is true — including
            // over-capacity / desk-count=1 cases so users can trim seats back down.
            const removeBtn = showRemove
                ? `<button type="button" class="btn-remove-row" onclick="removeAdditionalMemberRow(this)" title="Remove team member" aria-label="Remove team member"><i class="fa-solid fa-trash"></i></button>`
                : `<span class="btn-remove-row" style="visibility:hidden; pointer-events:none;" aria-hidden="true"><i class="fa-solid fa-trash"></i></span>`;
            return `
                <div class="ds-field ds-field-float" data-float-field>
                    <label class="ds-label-float">Member Name</label>
                    <input type="text" class="ds-input ${nameClass}" placeholder="Member Name" value="${name}"${oi}${ro} aria-label="Member Name" autocomplete="off">
                </div>
                <div class="ds-field ds-field-float" data-float-field>
                    <label class="ds-label-float">Member Email</label>
                    <input type="email" class="ds-input ${emailClass}" placeholder="Member Email" value="${email}"${oi}${ro} aria-label="Member Email" autocomplete="off">
                </div>
                <div class="ds-field ds-field-float" data-float-field>
                    <label class="ds-label-float">Member Phone</label>
                    <input type="tel" class="ds-input ${phoneClass}" placeholder="Member Phone" value="${phone}"${oi}${ro} aria-label="Member Phone" autocomplete="off">
                </div>
                ${removeBtn}
            `;
        }

        async function removeAdditionalMemberRow(btn) {
            const row = btn?.closest?.('.additional-member-row');
            if (!row) return;

            const isExisting = row.dataset.existingMember === '1';
            const memberId = row.dataset.teamMemberId;
            const companyId = document.getElementById('editUserId')?.value;

            if (isExisting && memberId && companyId) {
                const mName = (row.querySelector('.edit-member-name, .member-name')?.value || '').trim() || 'this member';
                const company = (typeof allMembersCache !== 'undefined' ? allMembersCache : [])
                    .find(u => String(u.id) === String(companyId));
                const companyName = company?.name || 'this company';
                const confirmed = await showConfirmModal(
                    'Delete Team Member?',
                    `Are you sure you want to remove "${mName}" from ${companyName}? This member's bookings will be archived (soft-deleted).`
                );
                if (!confirmed) return;

                const token = localStorage.getItem('admin_token');
                try {
                    const res = await fetch(`${API_BASE}/admin/users/${companyId}/team-members/${memberId}`, {
                        method: 'DELETE',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        showAlert(data.message || 'Failed to remove team member.', 'error');
                        return;
                    }
                    showAlert('Team member removed from company.', 'success');
                    if (typeof allMembersCache !== 'undefined') {
                        // Soft-refresh list cache so nested seats stay consistent if user cancels edit later.
                        loadMembers(currentMembersPage);
                    }
                } catch (err) {
                    showAlert('Server error while removing team member.', 'error');
                    return;
                }
            }

            row.remove();
            updateDeskSeatHints();
        }

        function addMemberRow(name = '', email = '', phone = '') {
            const capacity = parseInt(document.getElementById('bizDeskCount')?.value || '0', 10) || 0;
            const container = document.getElementById('additionalMembersContainer');
            const used = container ? container.querySelectorAll('.additional-member-row').length : 0;
            if (capacity > 0 && used >= capacity) {
                showAlert(`Desk capacity is full (${capacity} seats). Increase desk count to add more members.`, 'error');
                return;
            }
            const div = document.createElement('div');
            div.className = 'additional-member-row';
            div.innerHTML = buildAdditionalMemberRowHtml({
                name,
                email,
                phone,
                oninput: 'updateDeskSeatHints()',
            });
            container.appendChild(div);
            initFormFloatFields();
            syncFormFloatFields(div);
            updateDeskSeatHints();
        }

        function updateDeskSeatHints() {
            const setCreateHint = (elId, used, capacity) => {
                const el = document.getElementById(elId);
                if (!el) return;
                if (!capacity) { el.textContent = ''; return; }
                if (used === capacity) {
                    el.textContent = `(${used} of ${capacity} seats — exact fill OK)`;
                    return;
                }
                const need = capacity - used;
                if (need > 0) {
                    el.textContent = `(${used} of ${capacity} seats — add ${need} more to match desk count)`;
                } else {
                    el.textContent = `(${used} of ${capacity} seats — remove ${used - capacity} to match desk count)`;
                }
            };
            const setEditHint = (elId, used, capacity) => {
                const el = document.getElementById(elId);
                if (!el) return;
                if (!capacity) { el.textContent = ''; return; }
                if (used === capacity) {
                    el.textContent = `(${used} of ${capacity} seats — exact fill OK)`;
                    return;
                }
                el.textContent = `(${used} of ${capacity} seats — GST invoice blocked until seats exactly match desk count)`;
            };

            const countFilledRows = (selector) => {
                let n = 0;
                document.querySelectorAll(selector).forEach(row => {
                    const name = (row.querySelector('.member-name, .edit-member-name')?.value || '').trim();
                    const email = (row.querySelector('.member-email, .edit-member-email')?.value || '').trim();
                    const phone = (row.querySelector('.member-phone, .edit-member-phone')?.value || '').trim();
                    if (name || email || phone) n++;
                });
                return n;
            };

            const syncAddTeamBtn = (btnId, used, capacity) => {
                const btn = document.getElementById(btnId);
                if (!btn) return;
                const atCapacity = capacity > 0 && used >= capacity;
                // Keep clickable so we can show an alert; only style + label change.
                // Never hide/disable Remove on rows — over-capacity is fixed by removing.
                btn.disabled = false;
                btn.classList.toggle('is-at-capacity', atCapacity);
                btn.setAttribute('aria-disabled', atCapacity ? 'true' : 'false');
                btn.title = atCapacity
                    ? `Desk capacity full (${used}/${capacity}). Remove a member or increase Desk Count to add more.`
                    : 'Add Team Member';
                const label = btn.querySelector('span.btn-add-member-label');
                if (label) {
                    label.textContent = atCapacity ? 'Seats full' : 'Add Team Member';
                }
            };

            const createCap = parseInt(document.getElementById('bizDeskCount')?.value || '0', 10) || 0;
            const createUsed = document.querySelectorAll('#additionalMembersContainer .additional-member-row').length;
            setCreateHint('createUserSeatHint', countFilledRows('#additionalMembersContainer .additional-member-row'), createCap);
            syncAddTeamBtn('createUserAddMemberBtn', createUsed, createCap);

            const directCap = parseInt(document.getElementById('addDirectBizDeskCount')?.value || '0', 10) || 0;
            const directUsed = document.querySelectorAll('#addDirectMemberTeamContainer .additional-member-row').length;
            setCreateHint('addDirectSeatHint', countFilledRows('#addDirectMemberTeamContainer .additional-member-row'), directCap);
            syncAddTeamBtn('addDirectMemberTeamBtn', directUsed, directCap);

            const editCap = parseInt(document.getElementById('editBizDeskCount')?.value || '0', 10) || 0;
            const editContainer = document.getElementById('editAdditionalMembersContainer');
            const editExisting = editContainer
                ? editContainer.querySelectorAll('.additional-member-row[data-existing-member="1"]').length
                : 0;
            const editNewRows = editContainer
                ? editContainer.querySelectorAll('.additional-member-row:not([data-existing-member="1"])').length
                : 0;
            const editUsed = editExisting + editNewRows;
            setEditHint('editSeatHint', editUsed, editCap);
            syncAddTeamBtn('editAddMemberTeamBtn', editUsed, editCap);
        }

        document.getElementById('createUserForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const enquiryId = document.getElementById('createUserEnquiryId').value;
            const accountType = document.getElementById('createUserAccountType').value;
            const token = localStorage.getItem('admin_token');
            const formAlert = document.getElementById('createUserFormAlert');
            formAlert.style.display = 'none';
            const root = '#createUserFormPage';
            clearAllFormFieldErrors(root);
            if (!requireFormFields(root, [
                { id: 'createUserName', message: 'Name is required.' },
                { id: 'createUserEmail', message: 'Email is required.' },
            ])) return;

            if (accountType === 'business') {
                const aadharPanFiles = document.getElementById('bizAadharPanCards').files;
                if (aadharPanFiles.length === 0) {
                    setFormFieldError(root, 'bizAadharPanCards', 'Please upload at least one Aadhar or PAN document.');
                    return;
                }
            }

            const formData = new FormData();
            formData.append('account_type', accountType);
            formData.append('name', document.getElementById('createUserName').value);
            const createPrefix = getPrefixValue('createUserPrefix');
if (createPrefix) formData.append('prefix', createPrefix);
            formData.append('email', document.getElementById('createUserEmail').value);
            formData.append('phone', document.getElementById('createUserPhone').value);
            const createGstin = (document.getElementById('createUserGstin')?.value || '').trim().toUpperCase();
            if (createGstin) formData.append('gstin', createGstin);
            const createBilling = (document.getElementById('createUserBillingAddress')?.value || '').trim();
            if (createBilling) formData.append('billing_address', createBilling);
            const createNotes = (document.getElementById('createUserNotes')?.value || '').trim();
            if (createNotes) formData.append('notes', createNotes);
            appendMemberMembershipFormData(formData, {
                joiningId: 'createUserJoiningDate',
                lastId: 'createUserLastDate',
                rentId: 'createUserRentAmount',
                gstId: 'createUserAutoRentGst',
                statusId: 'createUserStatus',
            });

            if (accountType === 'business') {
                formData.append('desk_number', document.getElementById('bizDeskNumbers').value);
                formData.append('desk_count', document.getElementById('bizDeskCount').value);

                const aadharPanFiles = document.getElementById('bizAadharPanCards').files;
                for (let i = 0; i < aadharPanFiles.length; i++) {
                    formData.append('aadhar_pan_cards[]', aadharPanFiles[i]);
                }

                const regCert = document.getElementById('bizRegisterCert').files[0];
                if (regCert) formData.append('register_certificate', regCert);

                const gstCert = document.getElementById('bizGstCert').files[0];
                if (gstCert) formData.append('gst_certificate', gstCert);

                const members = [];
                document.querySelectorAll('#additionalMembersContainer .additional-member-row').forEach(row => {
                    const mName = row.querySelector('.member-name').value.trim();
                    const mEmail = row.querySelector('.member-email').value.trim();
                    const mPhone = row.querySelector('.member-phone').value.trim();
                    if (mName || mEmail || mPhone) {
                        members.push({ name: mName, email: mEmail, phone: mPhone });
                    }
                });
                const deskCount = parseInt(document.getElementById('bizDeskCount')?.value || '0', 10) || 0;
                if (deskCount > 0 && members.length !== deskCount) {
                    const msg = `Business accounts require exactly ${deskCount} team member(s) to match desk count (got ${members.length}). The company contact does not count as a seat.`;
                    setFormFieldError(root, 'additionalMembers', msg);
                    return;
                }
                formData.append('additional_members', JSON.stringify(members));
            } else {
                formData.append('desk_number', document.getElementById('userDeskNumber').value);

                const aadhar = document.getElementById('userAadharCard').files[0];
                if (aadhar) formData.append('aadhar_card', aadhar);

                const pan = document.getElementById('userPanCard').files[0];
                if (pan) formData.append('pan_card', pan);
            }

            try {
                const res = await fetch(`${API_BASE}/admin/enquiries/${enquiryId}/convert-to-user`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (res.ok) {
                    showAlert('Member account created successfully & welcome email sent!', 'success');
                    closeCreateUserFormPage();
                    const createdEmail = document.getElementById('createUserEmail').value;
                    switchTab('members');
                    setTimeout(() => {
                        const searchInput = document.getElementById('memberSearch');
                        if (searchInput) {
                            searchInput.value = createdEmail || '';
                            filterMembers();
                        }
                    }, 200);
                    loadEnquiries(currentPage);
                } else if (applyMemberFormApiErrors(root, data, {
                    email: 'createUserEmail',
                    team: 'additionalMembers',
                    deskCount: 'bizDeskCount',
                })) {
                    return;
                } else {
                    const fallback = data.message || 'Failed to convert enquiry to user account.';
                    formAlert.innerText = looksLikeSqlOrDuplicateMessage(fallback)
                        ? 'This email is already registered.'
                        : fallback;
                    formAlert.style.display = 'block';
                }
            } catch (err) {
                formAlert.innerText = 'Server error during user account creation.';
                formAlert.style.display = 'block';
            }
        });

        /* ===== MEMBER FULL-PAGE FORM HANDLERS ===== */
        function hideMemberFormPageUi() {
            const page = document.getElementById('memberFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showMemberFormPageUi() {
            hideBookingFormPageUi();
            hideEnquiryFormPageUi();
            hideTransactionFormPageUi();
            hideCreateUserFormPageUi();
            hideTeamMemberFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('members');
            const page = document.getElementById('memberFormPage');
            if (page) page.classList.add('is-open');
        }

        function resetAddDirectMemberFields() {
            document.getElementById('addDirectMemberName').value = '';
            setPrefixSelect('addDirectMemberPrefix', '');
            document.getElementById('addDirectMemberEmail').value = '';
            document.getElementById('addDirectMemberPhone').value = '';
            document.getElementById('addDirectMemberGstin').value = '';
            document.getElementById('addDirectMemberBillingAddress').value = '';
            document.getElementById('addDirectMemberNotes').value = '';
            document.getElementById('addDirectMemberPassword').value = '';
            document.getElementById('addDirectMemberModalAlert').style.display = 'none';
            document.getElementById('addDirectBizDeskNumbers').value = '';
            document.getElementById('addDirectBizDeskCount').value = '5';
            document.getElementById('addDirectBizAadharPanCards').value = '';
            document.getElementById('addDirectBizRegisterCert').value = '';
            document.getElementById('addDirectBizGstCert').value = '';
            document.getElementById('addDirectUserDeskNumber').value = '';
            document.getElementById('addDirectUserAadharCard').value = '';
            document.getElementById('addDirectUserPanCard').value = '';
            document.getElementById('addDirectMemberTeamContainer').innerHTML = '';
            resetMemberMembershipFields('addDirectMember');
        }

        function goToAddDirectMemberStep(step) {
            const step1 = document.getElementById('addDirectMemberStep1');
            const step2Form = document.getElementById('addDirectMemberForm');
            const btnBack = document.getElementById('btnBackToAddMemberStep1');
            const alertEl = document.getElementById('addDirectMemberModalAlert');
            if (alertEl) alertEl.style.display = 'none';

            if (step === 1) {
                step1.style.display = 'block';
                step2Form.style.display = 'none';
                if (btnBack) btnBack.style.display = 'none';
                setAdminShellFormChrome('Members', 'Add Member');
            } else {
                step1.style.display = 'none';
                step2Form.style.display = 'block';
                if (btnBack) btnBack.style.display = 'inline-flex';
            }
        }

        function syncMemberDeskFieldVisibility(root, type) {
            if (!root) return;
            const isBiz = type === 'business';
            // Business Desk Numbers + Desk Count only (Individual Desk lives with Aadhar/PAN uploads)
            root.querySelectorAll('.member-desk-biz').forEach((el) => {
                // Desk pair: span-8 subgrid (GSTIN+Rent footprint), not full-bleed
                el.style.display = isBiz ? 'grid' : 'none';
            });
        }

        function selectAddDirectMemberAccountType(type) {
            document.getElementById('addDirectMemberAccountType').value = type;
            const bizSection = document.getElementById('addDirectMemberBusinessFields');
            const indSection = document.getElementById('addDirectMemberIndividualFields');
            const addForm = document.getElementById('addDirectMemberForm');

            if (type === 'business') {
                setAdminShellFormChrome('Members', 'Business Account');
                bizSection.style.display = 'block';
                indSection.style.display = 'none';
            } else {
                setAdminShellFormChrome('Members', 'Individual Member');
                bizSection.style.display = 'none';
                indSection.style.display = 'block';
            }
            syncMemberDeskFieldVisibility(addForm, type);

            goToAddDirectMemberStep(2);
        }

        async function fetchUserById(id) {
            try {
                const res = await fetch(`${API_BASE}/admin/users/${id}`, { headers: authHeaders() });
                if (!res.ok) return null;
                const data = await res.json();
                return data.data || data.user || data || null;
            } catch {
                return null;
            }
        }

        async function openMemberFormPage(id = null, opts = {}) {
            const skipPush = opts.skipPush === true;
            showMemberFormPageUi();
            const targetPath = id ? `/members/${id}/edit` : '/members/new';
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) history.pushState(null, null, targetPath);
                else location.pathname = appUrl(targetPath);
            }

            const addPanel = document.getElementById('memberAddPanel');
            const editPanel = document.getElementById('memberEditPanel');
            const btnBack = document.getElementById('btnBackToAddMemberStep1');

            if (id) {
                addPanel.style.display = 'none';
                editPanel.style.display = 'block';
                if (btnBack) btnBack.style.display = 'none';
                setAdminShellFormChrome('Members', 'Edit Member');
                let user = allMembersCache.find(u => u.id === id || u.id === Number(id));
                if (!user) user = await fetchUserById(id);
                if (!user) {
                    showAlert('Member not found.', 'error');
                    closeMemberFormPage({ skipPush: false });
                    return;
                }
                populateEditUserForm(user);
            } else {
                addPanel.style.display = 'block';
                editPanel.style.display = 'none';
                resetAddDirectMemberFields();
                goToAddDirectMemberStep(1);
            }
            initUiSelectsIn(document.getElementById('memberFormPage'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('memberFormPage'));
        }

        function closeMemberFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideMemberFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-members');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('members');
            if (!skipPush && appPath() !== '/members') {
                if (history.pushState) history.pushState(null, null, '/members');
                else location.pathname = appUrl('/members');
            }
            loadMembers(currentMembersPage || 1);
        }

        function openAddDirectMemberModal() { return openMemberFormPage(null); }
        function closeAddDirectMemberModal() { closeMemberFormPage(); }

        function addDirectMemberTeamRow(name = '', email = '', phone = '') {
            const capacity = parseInt(document.getElementById('addDirectBizDeskCount')?.value || '0', 10) || 0;
            const container = document.getElementById('addDirectMemberTeamContainer');
            const used = container ? container.querySelectorAll('.additional-member-row').length : 0;
            if (capacity > 0 && used >= capacity) {
                showAlert(`Desk capacity is full (${capacity} seats). Increase desk count to add more members.`, 'error');
                return;
            }
            const div = document.createElement('div');
            div.className = 'additional-member-row';
            div.innerHTML = buildAdditionalMemberRowHtml({
                name,
                email,
                phone,
                oninput: 'updateDeskSeatHints()',
            });
            container.appendChild(div);
            initFormFloatFields();
            syncFormFloatFields(div);
            updateDeskSeatHints();
        }

        document.getElementById('addDirectMemberForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const accountType = document.getElementById('addDirectMemberAccountType').value;
            const token = localStorage.getItem('admin_token');
            const modalAlert = document.getElementById('addDirectMemberModalAlert');
            modalAlert.style.display = 'none';
            const root = '#memberFormPage';
            clearAllFormFieldErrors(root);
            if (!requireFormFields(root, [
                { id: 'addDirectMemberName', message: 'Name is required.' },
                { id: 'addDirectMemberEmail', message: 'Email is required.' },
            ])) return;

            const formData = new FormData();
            formData.append('role', 'member');
            formData.append('account_type', accountType);
            formData.append('name', document.getElementById('addDirectMemberName').value);
            const addPrefix = getPrefixValue('addDirectMemberPrefix');
if (addPrefix) formData.append('prefix', addPrefix);
            formData.append('email', document.getElementById('addDirectMemberEmail').value);

            const phoneVal = document.getElementById('addDirectMemberPhone').value.trim();
            if (phoneVal) formData.append('phone', phoneVal);
            const addGstin = (document.getElementById('addDirectMemberGstin')?.value || '').trim().toUpperCase();
            if (addGstin) formData.append('gstin', addGstin);
            const addBilling = (document.getElementById('addDirectMemberBillingAddress')?.value || '').trim();
            if (addBilling) formData.append('billing_address', addBilling);
            const addNotes = (document.getElementById('addDirectMemberNotes')?.value || '').trim();
            if (addNotes) formData.append('notes', addNotes);
            appendMemberMembershipFormData(formData, {
                joiningId: 'addDirectMemberJoiningDate',
                lastId: 'addDirectMemberLastDate',
                rentId: 'addDirectMemberRentAmount',
                gstId: 'addDirectMemberAutoRentGst',
                statusId: 'addDirectMemberStatus',
            });

            const pwdVal = document.getElementById('addDirectMemberPassword').value.trim();
            if (pwdVal) formData.append('password', pwdVal);

            if (accountType === 'business') {
                const deskNumbers = document.getElementById('addDirectBizDeskNumbers').value.trim();
                if (deskNumbers) formData.append('desk_number', deskNumbers);
                formData.append('desk_count', document.getElementById('addDirectBizDeskCount').value);

                const aadharPanFiles = document.getElementById('addDirectBizAadharPanCards').files;
                for (let i = 0; i < aadharPanFiles.length; i++) {
                    formData.append('aadhar_pan_cards[]', aadharPanFiles[i]);
                }

                const regCert = document.getElementById('addDirectBizRegisterCert').files[0];
                if (regCert) formData.append('register_certificate', regCert);

                const gstCert = document.getElementById('addDirectBizGstCert').files[0];
                if (gstCert) formData.append('gst_certificate', gstCert);

                const members = [];
                document.querySelectorAll('#addDirectMemberTeamContainer .additional-member-row').forEach(row => {
                    const mName = row.querySelector('.member-name').value.trim();
                    const mEmail = row.querySelector('.member-email').value.trim();
                    const mPhone = row.querySelector('.member-phone').value.trim();
                    if (mName || mEmail || mPhone) {
                        members.push({ name: mName, email: mEmail, phone: mPhone });
                    }
                });
                const deskCount = parseInt(document.getElementById('addDirectBizDeskCount')?.value || '0', 10) || 0;
                if (deskCount > 0 && members.length !== deskCount) {
                    const msg = `Business accounts require exactly ${deskCount} team member(s) to match desk count (got ${members.length}). The company contact does not count as a seat.`;
                    setFormFieldError(root, 'addDirectMemberTeam', msg);
                    return;
                }
                formData.append('additional_members', JSON.stringify(members));
            } else {
                const deskNo = document.getElementById('addDirectUserDeskNumber').value.trim();
                if (deskNo) formData.append('desk_number', deskNo);

                const aadhar = document.getElementById('addDirectUserAadharCard').files[0];
                if (aadhar) formData.append('aadhar_card', aadhar);

                const pan = document.getElementById('addDirectUserPanCard').files[0];
                if (pan) formData.append('pan_card', pan);
            }

            try {
                const res = await fetch(`${API_BASE}/admin/users`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (res.ok) {
                    showAlert('New member created successfully!', 'success');
                    closeAddDirectMemberModal();
                    loadMembers(1);
                } else if (applyMemberFormApiErrors(root, data, {
                    email: 'addDirectMemberEmail',
                    team: 'addDirectMemberTeam',
                    deskCount: 'addDirectBizDeskCount',
                })) {
                    return;
                } else {
                    let errMsg = data.message || 'Failed to create member.';
                    if (looksLikeSqlOrDuplicateMessage(errMsg) || (data.errors && Object.values(data.errors).flat().some(looksLikeSqlOrDuplicateMessage))) {
                        setFormFieldError(root, 'addDirectMemberEmail', 'This email is already registered.');
                        return;
                    }
                    if (data.errors) {
                        const errList = Object.values(data.errors).flat().join('<br>');
                        errMsg += '<br>' + errList;
                    }
                    modalAlert.innerHTML = errMsg;
                    modalAlert.style.display = 'block';
                }
            } catch (err) {
                modalAlert.innerText = 'Server error during member creation.';
                modalAlert.style.display = 'block';
            }
        });

        function goToMemberFromEnquiry(userId) {
            // Land on Members with the account's email in the kit Search box so the row is front and centre.
            const known = (allMembersCache || []).find(u => u.id === userId);
            switchTab('members');
            setTimeout(() => {
                const user = known || (allMembersCache || []).find(u => u.id === userId);
                const searchInput = document.getElementById('memberSearchInput');
                if (user && searchInput) {
                    searchInput.value = user.email || user.name || '';
                    syncListFilterFloat();
                    loadMembers(1);
                }
            }, 200);
        }

        async function loginAsUser(userId) {
            const token = localStorage.getItem('admin_token');
            if (!token) {
                showAlert('Admin authentication token missing.', 'error');
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/admin/users/${userId}/login-as`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await res.json();
                if (res.ok && data.token) {
                    localStorage.setItem('member_token', data.token);
                    localStorage.setItem('member_user', JSON.stringify(data.user));
                    showAlert(`Logged in as ${data.user.name}. Opening dashboard...`, 'success');
                    setTimeout(() => {
                        window.open(appUrl('/dashboard'), '_blank');
                    }, 600);
                } else {
                    showAlert(data.message || 'Failed to login as user.', 'error');
                }
            } catch (err) {
                showAlert('Error connecting to server.', 'error');
            }
        }

        // Testimonials Section
        let testimonialsCache = [];

        async function loadTestimonials() {
            const tbody = document.getElementById('testimonialsTableBody');
            if (tbody) tbody.innerHTML = kitTableStateRow(7, 'Loading testimonials…', 'loading');
            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/testimonials`, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('load failed');
                const result = await res.json();
                testimonialsCache = result.data || [];
            } catch (err) {
                if (tbody) tbody.innerHTML = kitTableStateRow(7, 'Could not load testimonials.', 'error', 'loadTestimonials()');
                return;
            }
            renderTestimonialsTable();
        }

        function testimonialSourceLabel(source) {
            const key = String(source || 'manual').trim().toLowerCase();
            if (key === 'manual') return 'Manual';
            if (key === 'google') return 'Google';
            if (key === 'facebook') return 'Facebook';
            if (key === 'website') return 'Website';
            if (key === 'other') return 'Other';
            return String(source || '').replace(/[-_]+/g, ' ') || '—';
        }

        function testimonialSourcePillHtml(source) {
            const key = String(source || 'manual').trim().toLowerCase() || 'manual';
            const label = escapeHtml(testimonialSourceLabel(key));
            // Kit LG no-dot chips — tones from admin-ds (.manual neutral, .google info, .facebook brand, .website success, .other warning)
            const known = key === 'manual' || key === 'google' || key === 'facebook' || key === 'website' || key === 'other';
            return `<span class="status-pill${known ? ' ' + escapeHtml(key) : ''}">${label}</span>`;
        }

        /** Client-side search over the (small) testimonials list; drives the topbar entries badge. */
        function renderTestimonialsTable() {
            const tbody = document.getElementById('testimonialsTableBody');
            if (!tbody) return;
            const q = (document.getElementById('testimonialSearchInput')?.value || '').trim().toLowerCase();
            const all = testimonialsCache || [];
            const data = q
                ? all.filter(t => [t.name, t.role, t.text, t.source].some(v => String(v || '').toLowerCase().includes(q)))
                : all;

            setListTotalBadge('testimonials', all.length);
            syncListFilterFloat();

            if (data.length === 0) {
                tbody.innerHTML = kitTableStateRow(7, q ? 'No testimonials match your search.' : 'No testimonials yet. Add your first one above.', 'empty');
                return;
            }

            const dash = '<span class="ds-cell-muted">—</span>';
            tbody.innerHTML = data.map(item => {
                const rating = Math.min(5, Math.max(0, parseInt(item.rating, 10) || 5));
                const stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                const addedDate = item.created_at ? new Date(item.created_at).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }) : '';
                const safeName = escapeHtml(item.name || '');

                return `
                    <tr>
                        <td class="details-col ds-col-name">
                            <div class="ds-table-name-cell">
                                <div class="ds-avatar ds-avatar-md" aria-hidden="true">${escapeHtml(kitInitials(item.name))}</div>
                                <div class="ds-table-name-stack">
                                    <button type="button" class="ds-cell-link ds-cell-primary" title="Edit testimonial" onclick="openEditTestimonialModal(${item.id})">${safeName}</button>
                                </div>
                            </div>
                        </td>
                        <td>${item.role ? escapeHtml(item.role) : dash}</td>
                        <td class="ds-cell-nowrap"><span class="ds-rating" role="img" aria-label="${rating} out of 5">${stars}</span></td>
                        <td class="ds-cell-nowrap">${testimonialSourcePillHtml(item.source)}</td>
                        <td class="ds-cell-wrap"><div class="testimonial-text-preview" title="${escapeHtml(item.text || '')}">${escapeHtml(item.text || '')}</div></td>
                        <td class="ds-cell-nowrap">${addedDate ? escapeHtml(addedDate) : dash}</td>
                        <td class="ds-col-actions">
                            <div class="action-btns">
                                <button type="button" class="icon-btn edit" title="Edit Testimonial" aria-label="Edit testimonial from ${safeName}" onclick="openEditTestimonialModal(${item.id})"><i class="fa-solid fa-pen"></i></button>
                                <button type="button" class="icon-btn delete" title="Delete Testimonial" aria-label="Delete testimonial from ${safeName}" onclick="deleteTestimonial(${item.id}, ${escapeHtml(JSON.stringify(item.name || ''))})"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Inline Add Testimonial Form Handler
        const addInlineForm = document.getElementById('addTestimonialInlineForm');
        if (addInlineForm) {
            addInlineForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const token = localStorage.getItem('admin_token');
                const res = await fetch(`${API_BASE}/admin/testimonials`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name: document.getElementById('t-name').value,
                        role: document.getElementById('t-role').value,
                        source: document.getElementById('t-source').value,
                        rating: parseInt(document.getElementById('t-rating').value),
                        text: document.getElementById('t-text').value,
                        is_active: 1
                    })
                });

                if (res.ok) {
                    showAlert('Testimonial added successfully!', 'success');
                    addInlineForm.reset();
                    loadTestimonials();
                } else {
                    showAlert('Failed to add testimonial.', 'error');
                }
            });
        }

        // Edit Testimonial Modal Handlers
        function openEditTestimonialModal(id) {
            const item = testimonialsCache.find(t => t.id === id);
            if (!item) return;

            document.getElementById('editTestiId').value = item.id;
            document.getElementById('editTestiName').value = item.name || '';
            document.getElementById('editTestiRole').value = item.role || '';
            document.getElementById('editTestiSource').value = item.source || 'manual';
            document.getElementById('editTestiRating').value = item.rating || 5;
            document.getElementById('editTestiStatus').value = item.is_active ? '1' : '0';
            document.getElementById('editTestiText').value = item.text || '';

            document.getElementById('editTestimonialModal').classList.add('open');
            document.getElementById('editTestimonialModal').style.display = 'flex';
            initUiSelectsIn(document.getElementById('editTestimonialModal'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('editTestimonialModal'));
            refreshUiSelect(document.getElementById('editTestiSource'));
            refreshUiSelect(document.getElementById('editTestiRating'));
            refreshUiSelect(document.getElementById('editTestiStatus'));
        }

        function closeEditTestimonialModal() {
            document.getElementById('editTestimonialModal').classList.remove('open');
            document.getElementById('editTestimonialModal').style.display = 'none';
        }

        const editTestiForm = document.getElementById('editTestimonialForm');
        if (editTestiForm) {
            editTestiForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('editTestiId').value;
                const token = localStorage.getItem('admin_token');
                const res = await fetch(`${API_BASE}/admin/testimonials/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name: document.getElementById('editTestiName').value,
                        role: document.getElementById('editTestiRole').value,
                        source: document.getElementById('editTestiSource').value,
                        rating: parseInt(document.getElementById('editTestiRating').value),
                        is_active: parseInt(document.getElementById('editTestiStatus').value),
                        text: document.getElementById('editTestiText').value
                    })
                });

                if (res.ok) {
                    showAlert('Testimonial updated successfully!', 'success');
                    closeEditTestimonialModal();
                    loadTestimonials();
                } else {
                    showAlert('Failed to update testimonial.', 'error');
                }
            });
        }

        async function deleteTestimonial(id, name, event) {
            if (event) event.preventDefault();

            const confirmed = await showConfirmModal('Delete Testimonial?', `Are you sure you want to delete testimonial from "${name}"?`);
            if (!confirmed) return;

            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/testimonials/bulk-delete`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: [id]
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    showAlert(`Testimonial from "${name}" deleted successfully.`, 'success');
                    loadTestimonials();
                } else {
                    showAlert(data.message || 'Failed to delete testimonial.', 'error');
                }
            } catch (err) {
                console.error('Delete testimonial network error:', err);
                showAlert('Network error while deleting testimonial.', 'error');
            }
        }

        // Member List & Management JS
        let currentMembersPage = 1;
        let membersDebounceTimer = null;
        let allMembersCache = [];

        function getNormalizedDocs(docsInput) {
            if (!docsInput) return [];
            let parsed = docsInput;
            if (typeof parsed === 'string') {
                try { parsed = JSON.parse(parsed); } catch (e) { return []; }
            }
            if (!parsed) return [];

            let docsArray = [];
            if (Array.isArray(parsed)) {
                docsArray = parsed;
            } else if (typeof parsed === 'object') {
                docsArray = Object.values(parsed);
            }

            let result = [];
            docsArray.forEach(d => {
                if (!d) return;
                if (typeof d === 'string') {
                    const path = d.startsWith('/storage/') ? d : '/storage/' + d.replace(/^\/+/, '');
                    const name = d.split('/').pop() || 'Document';
                    result.push({ id: '', name: name, path: path, type: 'document' });
                } else if (typeof d === 'object') {
                    if (d.path) {
                        const path = d.path.startsWith('/storage/') ? d.path : '/storage/' + d.path.replace(/^\/+/, '');
                        const name = d.name || d.type || d.path.split('/').pop() || 'Document';
                        result.push({ id: d.id || '', name: name, path: path, type: d.type || 'document' });
                    } else {
                        const sub = getNormalizedDocs(d);
                        result = result.concat(sub);
                    }
                }
            });
            return result;
        }

        const ATTACHED_DOCS_COLLAPSE_THRESHOLD = 4;

        function buildAttachedDocCardHtml(d, removeFnName) {
            const docId = d.id || '';
            const docName = d.name || 'Document';
            const docPath = d.path || '#';
            return `
                <div class="doc-item-card" data-doc-id="${escapeHtml(docId)}" role="listitem">
                    <div class="doc-icon-badge" aria-hidden="true">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div class="doc-details">
                        <span class="doc-name" title="${escapeHtml(docName)}">${escapeHtml(docName)}</span>
                    </div>
                    <div class="doc-actions">
                        <a href="${escapeHtml(appUrl(docPath))}" download="${escapeHtml(docName)}" target="_blank" rel="noopener" class="icon-btn download" title="Download / Open Document" aria-label="Download ${escapeHtml(docName)}">
                            <i class="fa-solid fa-download" aria-hidden="true"></i>
                        </a>
                        <button type="button" onclick="${removeFnName}('${escapeHtml(docId)}', '${escapeHtml(docPath)}', '${escapeHtml(docName)}', this)" class="icon-btn delete" title="Remove Document" aria-label="Remove ${escapeHtml(docName)}">
                            <i class="fa-solid fa-trash" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        function syncAttachedDocsPanel(sectionEl, containerEl, opts = {}) {
            if (!sectionEl || !containerEl) return;
            const count = containerEl.querySelectorAll('.doc-item-card').length;
            const countEl = sectionEl.querySelector('.attached-docs-count');
            if (countEl) countEl.textContent = String(count);

            const toggle = sectionEl.querySelector('.attached-docs-toggle');
            const collapsible = count > ATTACHED_DOCS_COLLAPSE_THRESHOLD;

            sectionEl.classList.toggle('is-collapsible', collapsible);

            if (!collapsible) {
                sectionEl.classList.add('is-expanded');
                sectionEl.classList.remove('is-collapsed');
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'true');
                    toggle.setAttribute('aria-disabled', 'true');
                    toggle.tabIndex = -1;
                }
                return;
            }

            if (toggle) {
                toggle.removeAttribute('aria-disabled');
                toggle.tabIndex = 0;
            }

            // Fresh render defaults to collapsed; keep state after in-panel deletes.
            if (opts.forceCollapsed || (!sectionEl.classList.contains('is-expanded') && !sectionEl.classList.contains('is-collapsed'))) {
                sectionEl.classList.remove('is-expanded');
                sectionEl.classList.add('is-collapsed');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            } else if (sectionEl.classList.contains('is-expanded')) {
                sectionEl.classList.remove('is-collapsed');
                if (toggle) toggle.setAttribute('aria-expanded', 'true');
            } else {
                sectionEl.classList.add('is-collapsed');
                sectionEl.classList.remove('is-expanded');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            }
        }

        function renderAttachedDocsList(sectionEl, containerEl, docsList, removeFnName) {
            if (!containerEl || !sectionEl) return 0;
            const docs = Array.isArray(docsList) ? docsList : [];
            containerEl.innerHTML = '';
            sectionEl.classList.remove('is-collapsible', 'is-expanded', 'is-collapsed');

            if (!docs.length) {
                sectionEl.style.display = 'none';
                const countEl = sectionEl.querySelector('.attached-docs-count');
                if (countEl) countEl.textContent = '0';
                return 0;
            }

            sectionEl.style.display = 'block';
            containerEl.innerHTML = docs.map(d => buildAttachedDocCardHtml(d, removeFnName)).join('');
            syncAttachedDocsPanel(sectionEl, containerEl, { forceCollapsed: true });
            return docs.length;
        }

        function toggleAttachedDocsPanel(btn) {
            const section = btn && btn.closest ? btn.closest('.attached-docs-panel') : null;
            if (!section || !section.classList.contains('is-collapsible')) return;
            const willExpand = !section.classList.contains('is-expanded');
            section.classList.toggle('is-expanded', willExpand);
            section.classList.toggle('is-collapsed', !willExpand);
            btn.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
        }

        function afterAttachedDocRemoved(sectionEl, containerEl) {
            if (!sectionEl || !containerEl) return;
            const remaining = containerEl.querySelectorAll('.doc-item-card').length;
            if (remaining === 0) {
                sectionEl.style.display = 'none';
                containerEl.innerHTML = '';
                sectionEl.classList.remove('is-collapsible', 'is-expanded', 'is-collapsed');
                const countEl = sectionEl.querySelector('.attached-docs-count');
                if (countEl) countEl.textContent = '0';
                return;
            }
            syncAttachedDocsPanel(sectionEl, containerEl);
        }

        function debounceLoadMembers() {
            clearTimeout(membersDebounceTimer);
            membersDebounceTimer = setTimeout(() => {
                loadMembers(1);
            }, 300);
        }

        /** Highlight the account-type tab that matches the (hidden) #memberTypeFilter value. */
        function syncMemberTypeTabsActive() {
            syncKitTabsActive('memberTypeTabs', 'memberTypeFilter', 'data-type');
        }

        /** Fill count pills from API `type_counts` (counts respect the search box, not the type tab). */
        function renderMemberTypeTabs(counts) {
            syncMemberTypeTabsActive();
            setKitTabCounts('memberTypeTabs', counts);
        }

        /** Tab click: keep #memberTypeFilter (and its change handler) as the single source of truth. */
        function setMemberTypeTab(type) {
            const sel = document.getElementById('memberTypeFilter');
            if (!sel) return;
            sel.value = type || '';
            syncMemberTypeTabsActive();
            loadMembers(1);
        }

        async function loadMembers(page = 1) {
            page = Math.max(1, Number(page) || 1);
            currentMembersPage = page;
            const token = localStorage.getItem('admin_token');
            if (!token) return;

            const searchInput = document.getElementById('memberSearchInput');
            const typeFilter = document.getElementById('memberTypeFilter');
            const perPageSel = document.getElementById('memberPerPageSelect');
            const search = searchInput ? searchInput.value.trim() : '';
            const accountType = typeFilter ? typeFilter.value : '';
            const isDeletedView = accountType === 'deleted';
            document.getElementById('tab-members')?.classList.toggle('is-deleted-view', isDeletedView);
            const perPage = perPageSel && perPageSel.value ? perPageSel.value : '25';

            const seq = ++listLoadSeq.members;
            let url = `${API_BASE}/admin/users?page=${page}&per_page=${encodeURIComponent(perPage)}`;
            if (isDeletedView) url += '&deleted=1';
            else if (accountType) url += `&account_type=${encodeURIComponent(accountType)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;

            const tbody = document.getElementById('membersTableBody');
            if (tbody) tbody.innerHTML = kitTableStateRow(9, 'Loading members…', 'loading');
            syncMemberTypeTabsActive();
            syncListFilterFloat();

            const paginationOff = { barId: 'membersPaginationBar', infoId: 'membersPaginationInfo', controlsId: 'membersPaginationControls', loader: 'loadMembers', result: null };

            try {
                const res = await fetch(url, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                if (seq !== listLoadSeq.members) return;
                if (!res.ok) {
                    if (tbody) tbody.innerHTML = kitTableStateRow(9, 'Could not load members.', 'error', `loadMembers(${page})`);
                    renderKitPagination(paginationOff);
                    return;
                }

                const result = await res.json();
                if (seq !== listLoadSeq.members) return;
                const users = result.data || [];
                allMembersCache = users;

                setListTotalBadge('members', result.total ?? users.length);
                renderMemberTypeTabs(result.type_counts);

                if (!tbody) return;

                if (users.length === 0) {
                  tbody.innerHTML = kitTableStateRow(9, isDeletedView ? 'No deleted members.' : 'No registered members found.', 'empty');
                    renderKitPagination({ ...paginationOff, result });
                    return;
                }

                tbody.innerHTML = users.map(user => {
                    const isBusiness = user.account_type === 'business';
                    const typeLabel = isBusiness ? 'Business Account' : 'Individual User';
                    const safeName = escapeHtml(user.name || '');

                    // Parse team members
                    const mList = isBusiness ? parseCompanyMembers(user) : [];

                    const deskCap = isBusiness ? (parseInt(user.desk_count || '0', 10) || 0) : 0;
                    const deskParts = [
                        user.desk_number ? `Desks: ${escapeHtml(user.desk_number)}` : null,
                        user.desk_count ? `Count: ${escapeHtml(String(user.desk_count))}` : null,
                        isBusiness && deskCap ? `Seats: ${mList.length}/${deskCap}` : null
                    ].filter(Boolean);
                    const deskInfo = deskParts.length
                        ? deskParts.map(part => `<span class="ds-cell-secondary ds-cell-desk-line">${part}</span>`).join('')
                        : '<span class="ds-cell-muted">Unassigned</span>';

                    const dash = '<span class="ds-cell-muted">—</span>';
                    const fmt = (v) => { const out = formatMemberListDate(v); return out === '—' ? dash : escapeHtml(out); };
                    const hasRentAmount = user.rent_amount != null && user.rent_amount !== '';
                    let rentLabel = dash;
                    if (hasRentAmount) {
                        const taxable = Math.round(Number(user.rent_amount) * 100) / 100;
                        const rentBase = `₹${taxable.toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: 2 })}`;
                        if (user.auto_rent_gst === true || user.auto_rent_gst === 1 || user.auto_rent_gst === '1') {
                            const cgst = Math.round(taxable * 0.09 * 100) / 100;
                            const sgst = Math.round(taxable * 0.09 * 100) / 100;
                            const gstTotal = Math.round((cgst + sgst) * 100) / 100;
                            const totalWithGst = Math.round((taxable + gstTotal) * 100) / 100;
                            rentLabel = `<div class="tx-amount-cell">
                                <span class="tx-amount-base">${rentBase}</span>
                                <div class="tx-gst-breakdown">
                                    <span class="tx-gst-amount">GST (18%): ₹${gstTotal.toFixed(2)}</span>
                                    <span class="tx-gst-total">Total: ₹${totalWithGst.toFixed(2)}</span>
                                </div>
                            </div>`;
                        } else {
                            rentLabel = rentBase;
                        }
                    }
                    const isActive = user.is_active !== false && user.is_active !== 0;
                    const statusBadge = isDeletedView ? `<span class="badge danger">Deleted</span>` : isActive
                        ? `<span class="badge success">Active</span>`
                        : `<span class="badge danger">Disabled</span>`;
                    const seatsFull = deskCap > 0 && mList.length >= deskCap;
                    const notes = user.notes ? String(user.notes) : '';

                    const rowId = `biz-members-${user.id}`;
const canExpand = isBusiness && mList.length > 0;   // only rows that have team-member data can expand

const mainRow = `
    <tr class="${canExpand ? 'biz-main-row' : ''}" ${canExpand ? `onclick="toggleNestedRow('${rowId}', this)" title="Click to expand/collapse team members"` : ''}>
        <td class="ds-col-toggle">
            ${canExpand
                ? `<button type="button" class="ds-expand-btn" id="icon-${rowId}" aria-label="Expand team members of ${safeName}" aria-expanded="false" onclick="event.stopPropagation(); toggleNestedRow('${rowId}', this.closest('tr'))"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>`
                : `<button type="button" class="ds-expand-btn" disabled aria-label="No team members" title="No team members"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>`}
        </td>
        
        <td class="details-col ds-col-name">
            
                                <div class="ds-table-name-cell">
                                    <div class="ds-avatar ds-avatar-md" aria-hidden="true">${escapeHtml(kitInitials(user.name))}</div>
                                    <div class="ds-table-name-stack">
                                
                                        <button type="button" class="ds-cell-link ds-cell-primary" title="Edit member" onclick="event.stopPropagation(); openEditUserModal(${user.id})">${safeName}</button>
                                        ${user.email ? `<span class="ds-cell-secondary" title="${escapeHtml(user.email)}">${escapeHtml(user.email)}</span>` : ''}
                                        ${user.phone ? `<span class="ds-cell-secondary ds-cell-phone" title="${escapeHtml(user.phone)}">${escapeHtml(user.phone)}</span>` : ''}
                                        ${notes ? `<span class="ds-cell-note" title="${escapeHtml(notes)}">${escapeHtml(notes.length > 50 ? notes.substring(0, 50) + '…' : notes)}</span>` : ''}
                                    </div>
                                </div>
                            </td>
                            <td class="ds-cell-nowrap"><span class="ds-cell-plain">${escapeHtml(typeLabel)}</span></td>
                            <td class="ds-cell-desk">${deskInfo}</td>
                            <td class="ds-cell-nowrap">${fmt(user.created_at)}</td>
                            <td class="ds-cell-nowrap">${fmt(user.joining_date)}</td>
                            <td class="ds-cell-nowrap">${fmt(user.last_date)}</td>
                            <td class="ds-cell-nowrap ds-cell-amount">${rentLabel}</td>
                            <td class="ds-cell-nowrap">${statusBadge}</td>
                            <td class="ds-col-actions" onclick="event.stopPropagation()">
                                <div class="action-btns">
                                     ${isDeletedView ? `<button type="button" class="icon-btn restore" title="Restore Member" aria-label="Restore ${safeName}" onclick="restoreUser(${user.id})"><i class="fa-solid fa-rotate-left"></i></button>` : ''}
                                    ${isBusiness ? `<button type="button" class="icon-btn add-user" title="Add Team Member" aria-label="Add team member to ${safeName}" onclick="openAddSingleTeamMemberModal(${user.id})" ${seatsFull ? 'disabled' : ''}><i class="fa-solid fa-user-plus"></i></button>` : ''}
                                    <button type="button" class="icon-btn login-as" title="Login As This Member" aria-label="Login as ${safeName}" onclick="loginAsUser(${user.id})" ${!isActive ? 'disabled' : ''}><i class="fa-solid fa-right-to-bracket"></i></button>
                                    <button type="button" class="icon-btn edit" title="Edit Member" aria-label="Edit ${safeName}" onclick="openEditUserModal(${user.id})"><i class="fa-solid fa-pen"></i></button>
                                    <button type="button" class="icon-btn delete" title="Delete Member" aria-label="Delete ${safeName}" onclick="deleteUser(${user.id})"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    `;

                    // If business account, append collapsible nested sub-row for team members
                    let nestedRow = '';
                    if (canExpand) {
                        const seatsMeta = deskCap
                            ? `<span class="nested-members-meta">${mList.length}/${deskCap} seats</span>`
                            : (mList.length ? `<span class="nested-members-meta">${mList.length}</span>` : '');
                        nestedRow = `
                            <tr class="nested-members-row" id="${rowId}" style="display: none;">
                                <td></td>
                                <td colspan="9" class="nested-members-cell">
                                    <div class="nested-members-container">
                                        <div class="nested-members-header">
                                            <span class="nested-members-title">Team members</span>
                                            ${seatsMeta}
                                        </div>
                                        ${mList.length === 0 ? '<div class="nested-members-empty">No team members yet. Use + in the row actions to add one.</div>' : `
                                        <table class="sub-members-table">
                                            <thead>
                                                
                                                <tr>
                                                    <th class="sub-col-index">#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Desk</th>
                                                    <th class="ds-col-actions">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${mList.map((m, idx) => `
                                                    <tr>
                                                        <td class="sub-col-index">${idx + 1}</td>
                                                        <td><span class="ds-cell-primary">${escapeHtml(m.name || 'Member')}</span></td>
                                                        <td>${m.email ? escapeHtml(m.email) : dash}</td>
                                                        <td>${m.phone ? escapeHtml(m.phone) : dash}</td>
                                                        <td>${m.desk_number ? escapeHtml(m.desk_number) : dash}</td>
                                                        <td class="ds-col-actions">
                                                            <div class="action-btns">
                                                                <button type="button" class="icon-btn edit" title="Edit Team Member" aria-label="Edit team member" onclick="openSingleTeamMemberModal(${user.id}, ${m.id})"><i class="fa-solid fa-pen"></i></button>
                                                                <button type="button" class="icon-btn delete" title="Delete Team Member" aria-label="Delete team member" onclick="deleteTeamMember(${user.id}, ${m.id})"><i class="fa-solid fa-trash"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                        `}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }

                    return mainRow + nestedRow;
                }).join('');

                renderMembersPagination(result);
            } catch (err) {
                console.error('Failed to load members:', err);
                if (tbody) tbody.innerHTML = kitTableStateRow(9, 'Could not load members.', 'error', `loadMembers(${page})`);
                renderKitPagination(paginationOff);
            }
        }

        function renderMembersPagination(data) {
            renderKitPagination({
                barId: 'membersPaginationBar',
                infoId: 'membersPaginationInfo',
                controlsId: 'membersPaginationControls',
                loader: 'loadMembers',
                result: data
            });
        }

        // ── EXPAND / COLLAPSE NESTED BUSINESS ROW ──────────────────────────
        function toggleNestedRow(rowId, triggerRow) {
            const nestedRow = document.getElementById(rowId);
            if (!nestedRow) return;
            const isOpen = nestedRow.style.display !== 'none';
            nestedRow.style.display = isOpen ? 'none' : 'table-row';
            triggerRow.classList.toggle('biz-row-expanded', !isOpen);
            triggerRow.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            const btn = triggerRow.querySelector('.ds-expand-btn');
            if (btn) btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        }

        // Team Member full-page form handlers
        function hideTeamMemberFormPageUi() {
            const page = document.getElementById('teamMemberFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showTeamMemberFormPageUi() {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('members');
            const page = document.getElementById('teamMemberFormPage');
            if (page) page.classList.add('is-open');
        }

        async function ensureMembersCacheLoaded() {
            if (Array.isArray(allMembersCache) && allMembersCache.length > 0) return;
            if (typeof loadMembers === 'function') {
                await loadMembers(currentMembersPage || 1);
            }
        }

        async function openEditTeamMemberFormPage(companyId, memberId, opts = {}) {
            const skipPush = opts.skipPush === true;
            await ensureMembersCacheLoaded();
            let company = allMembersCache.find(u => u.id === companyId || u.id === Number(companyId));
            if (!company) {
                company = await fetchUserById(companyId);
                if (company && typeof loadMembers === 'function') await loadMembers(currentMembersPage || 1);
                company = allMembersCache.find(u => u.id === companyId || u.id === Number(companyId)) || company;
            }
            if (!company) {
                showAlert('Company not found.', 'error');
                closeTeamMemberFormPage({ skipPush: false });
                return;
            }

            const mList = parseCompanyMembers(company);
            const member = mList.find(m => Number(m.id) === Number(memberId));
            if (!member) {
                showAlert('Team member not found.', 'error');
                closeTeamMemberFormPage({ skipPush: false });
                return;
            }

            document.getElementById('subMemberCompanyId').value = companyId;
            document.getElementById('subMemberId').value = member.id;
            document.getElementById('subMemberName').value = member.name || '';
            document.getElementById('subMemberEmail').value = member.email || '';
            document.getElementById('subMemberPhone').value = member.phone || '';
            document.getElementById('subMemberDeskNumber').value = member.desk_number || '';
            document.getElementById('subMemberAadhar').value = '';
            document.getElementById('subMemberPan').value = '';
            const formAlert = document.getElementById('singleTeamMemberModalAlert');
            if (formAlert) formAlert.style.display = 'none';
            clearAllFormFieldErrors('#teamMemberFormPage');

            window.removedMemberDocIds = [];
            const docsContainer = document.getElementById('subMemberExistingDocs');
            const docsSection = document.getElementById('subMemberDocsSection');
            if (docsContainer && docsSection) {
                renderAttachedDocsList(docsSection, docsContainer, getNormalizedDocs(member.documents), 'removeTeamMemberDoc');
            }

            document.getElementById('addSingleTeamMemberForm').style.display = 'none';
            document.getElementById('singleTeamMemberForm').style.display = 'block';
            setAdminShellFormChrome('Members', 'Edit Team Member');
            showTeamMemberFormPageUi();
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('teamMemberFormPage'));

            const targetPath = `/members/${companyId}/team-members/${memberId}/edit`;
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) history.pushState(null, null, targetPath);
                else location.pathname = appUrl(targetPath);
            }
        }

        function openSingleTeamMemberModal(companyId, memberId) {
            return openEditTeamMemberFormPage(companyId, memberId);
        }

        function closeTeamMemberFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideTeamMemberFormPageUi();
            document.getElementById('subMemberAadhar').value = '';
            document.getElementById('subMemberPan').value = '';
            document.getElementById('addSubMemberAadhar').value = '';
            document.getElementById('addSubMemberPan').value = '';
            window.removedMemberDocIds = [];
            const docsContainer = document.getElementById('subMemberExistingDocs');
            const docsSection = document.getElementById('subMemberDocsSection');
            if (docsContainer) docsContainer.innerHTML = '';
            if (docsSection) docsSection.style.display = 'none';
            clearAllFormFieldErrors('#teamMemberFormPage');

            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-members');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('members');
            if (!skipPush && appPath() !== '/members') {
                if (history.pushState) history.pushState(null, null, '/members');
                else location.pathname = appUrl('/members');
            }
            loadMembers(currentMembersPage || 1);
        }

        function closeSingleTeamMemberModal() { closeTeamMemberFormPage(); }

        function removeTeamMemberDoc(docId, docPath, docName, btnElement) {
            if (!window.removedMemberDocIds) window.removedMemberDocIds = [];
            if (docId) window.removedMemberDocIds.push(docId);
            if (docPath) window.removedMemberDocIds.push(docPath);
            if (docName) window.removedMemberDocIds.push(docName);

            const card = btnElement ? btnElement.closest('.doc-item-card, .doc-item-chip') : null;
            if (card) {
                card.style.opacity = '0.3';
                card.style.pointerEvents = 'none';
                setTimeout(() => {
                    card.remove();
                    afterAttachedDocRemoved(
                        document.getElementById('subMemberDocsSection'),
                        document.getElementById('subMemberExistingDocs')
                    );
                }, 200);
            }
        }

        function parseCompanyMembers(company) {
            if (!company) return [];
            const raw = company.team_members || company.teamMembers;
            if (!raw) return [];
            if (typeof raw === 'string') {
                try { return JSON.parse(raw); } catch (e) { return []; }
            }
            return Array.isArray(raw) ? raw.map(m => (m && typeof m === 'object') ? { ...m } : m) : [];
        }

        const singleTeamForm = document.getElementById('singleTeamMemberForm');
        if (singleTeamForm) {
            singleTeamForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const root = '#teamMemberFormPage';
                clearAllFormFieldErrors(root);
                const nameVal = (document.getElementById('subMemberName').value || '').trim();
                if (!nameVal) {
                    setFormFieldError(root, 'subMemberName', 'Member name is required.');
                    return;
                }

                const companyId = parseInt(document.getElementById('subMemberCompanyId').value);
                const memberId = parseInt(document.getElementById('subMemberId').value);
                const company = allMembersCache.find(u => u.id === companyId);
                if (!company || !memberId) return;

                const aadharFile = document.getElementById('subMemberAadhar').files[0];
                const panFile = document.getElementById('subMemberPan').files[0];
                const hasRemovals = window.removedMemberDocIds && window.removedMemberDocIds.length > 0;
                const needsMultipart = !!(aadharFile || panFile || hasRemovals);

                const token = localStorage.getItem('admin_token');
                const fd = new FormData();
                fd.append('name', nameVal);
                fd.append('email', document.getElementById('subMemberEmail').value.trim());
                fd.append('phone', document.getElementById('subMemberPhone').value.trim());
                fd.append('desk_number', document.getElementById('subMemberDeskNumber').value.trim());
                if (aadharFile) fd.append('aadhar_card', aadharFile);
                if (panFile) fd.append('pan_card', panFile);
                if (hasRemovals) {
                    fd.append('remove_document_ids', JSON.stringify(window.removedMemberDocIds));
                }

                try {
                    const res = await fetch(`${API_BASE}/admin/users/${companyId}/team-members/${memberId}`, {
                        method: needsMultipart ? 'POST' : 'PUT',
                        headers: needsMultipart
                            ? { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                            : {
                                'Authorization': `Bearer ${token}`,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                        body: needsMultipart
                            ? (() => { fd.append('_method', 'PUT'); return fd; })()
                            : JSON.stringify({
                                name: nameVal,
                                email: document.getElementById('subMemberEmail').value.trim(),
                                phone: document.getElementById('subMemberPhone').value.trim(),
                                desk_number: document.getElementById('subMemberDeskNumber').value.trim(),
                            })
                    });
                    const data = await res.json();
                    if (res.ok) {
                        showAlert('Team member updated successfully.', 'success');
                        closeTeamMemberFormPage();
                    } else {
                        document.getElementById('singleTeamMemberModalAlert').innerText = data.message || 'Update failed.';
                        document.getElementById('singleTeamMemberModalAlert').style.display = 'block';
                    }
                } catch (err) {
                    document.getElementById('singleTeamMemberModalAlert').innerText = 'Server error.';
                    document.getElementById('singleTeamMemberModalAlert').style.display = 'block';
                }
            });
        }

        async function openAddTeamMemberFormPage(companyId, opts = {}) {
            const skipPush = opts.skipPush === true;
            if (!companyId) return;

            await ensureMembersCacheLoaded();
            const company = allMembersCache.find(u => Number(u.id) === Number(companyId));
            const capacity = parseInt(company?.desk_count || '0', 10) || 0;
            const used = company ? parseCompanyMembers(company).length : 0;
            if (capacity > 0 && used >= capacity) {
                showAlert(`Desk capacity is full (${used}/${capacity} seats). Increase desk count before adding members.`, 'error');
                return;
            }

            document.getElementById('addSubMemberCompanyId').value = companyId;
            document.getElementById('addSubMemberName').value = '';
            document.getElementById('addSubMemberEmail').value = '';
            document.getElementById('addSubMemberPhone').value = '';
            document.getElementById('addSubMemberDeskNumber').value = '';
            document.getElementById('addSubMemberAadhar').value = '';
            document.getElementById('addSubMemberPan').value = '';
            const formAlert = document.getElementById('addSingleTeamMemberModalAlert');
            if (formAlert) formAlert.style.display = 'none';
            clearAllFormFieldErrors('#teamMemberFormPage');

            document.getElementById('addSingleTeamMemberForm').style.display = 'block';
            document.getElementById('singleTeamMemberForm').style.display = 'none';
            setAdminShellFormChrome('Members', 'Add Team Member');
            showTeamMemberFormPageUi();
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('teamMemberFormPage'));

            const targetPath = `/members/${companyId}/team-members/new`;
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) history.pushState(null, null, targetPath);
                else location.pathname = appUrl(targetPath);
            }
        }

        function openAddSingleTeamMemberModal(companyId) {
            return openAddTeamMemberFormPage(companyId);
        }

        function closeAddSingleTeamMemberModal() { closeTeamMemberFormPage(); }

        const addSingleTeamForm = document.getElementById('addSingleTeamMemberForm');
        if (addSingleTeamForm) {
            addSingleTeamForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const root = '#teamMemberFormPage';
                clearAllFormFieldErrors(root);
                const nameVal = (document.getElementById('addSubMemberName').value || '').trim();
                if (!nameVal) {
                    setFormFieldError(root, 'addSubMemberName', 'Member name is required.');
                    return;
                }

                const companyId = parseInt(document.getElementById('addSubMemberCompanyId').value);
                const aadharFile = document.getElementById('addSubMemberAadhar').files[0];
                const panFile = document.getElementById('addSubMemberPan').files[0];
                const token = localStorage.getItem('admin_token');
                const fd = new FormData();
                fd.append('name', nameVal);
                fd.append('email', document.getElementById('addSubMemberEmail').value.trim());
                fd.append('phone', document.getElementById('addSubMemberPhone').value.trim());
                fd.append('desk_number', document.getElementById('addSubMemberDeskNumber').value.trim());
                if (aadharFile) fd.append('aadhar_card', aadharFile);
                if (panFile) fd.append('pan_card', panFile);

                try {
                    const res = await fetch(`${API_BASE}/admin/users/${companyId}/team-members`, {
                        method: 'POST',
                        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
                        body: fd
                    });
                    const data = await res.json();
                    if (res.ok) {
                        showAlert('Team member added to company.', 'success');
                        closeTeamMemberFormPage();
                    } else {
                        document.getElementById('addSingleTeamMemberModalAlert').innerText = data.message || 'Failed to add team member.';
                        document.getElementById('addSingleTeamMemberModalAlert').style.display = 'block';
                    }
                } catch (err) {
                    document.getElementById('addSingleTeamMemberModalAlert').innerText = 'Server error.';
                    document.getElementById('addSingleTeamMemberModalAlert').style.display = 'block';
                }
            });
        }

        // Single Team Member Deletion
        async function deleteTeamMember(companyId, memberId) {
            const company = allMembersCache.find(u => u.id === companyId);
            if (!company) return;

            const mList = parseCompanyMembers(company);
            const member = mList.find(m => Number(m.id) === Number(memberId));
            const mName = member ? member.name : 'this member';
            const confirmed = await showConfirmModal(
                'Delete Team Member?',
                `Are you sure you want to remove "${mName}" from ${company.name}? This member's bookings will be archived (soft-deleted).`
            );
            if (!confirmed) return;

            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/users/${companyId}/team-members/${memberId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();
                if (res.ok) {
                    showAlert('Team member removed from company.', 'success');
                    loadMembers(currentMembersPage);
                } else {
                    showAlert(data.message || 'Failed to remove team member.', 'error');
                }
            } catch (err) {
                showAlert('Server error while removing team member.', 'error');
            }
        }

        // Edit Member form populate (used by openMemberFormPage)
        function populateEditUserForm(user) {
            document.getElementById('editUserId').value = user.id;
            document.getElementById('editUserName').value = user.name || '';
            setPrefixSelect('editUserPrefix', user.prefix || '');
            document.getElementById('editUserEmail').value = user.email || '';
            document.getElementById('editUserPhone').value = user.phone || '';
            document.getElementById('editUserGstin').value = user.gstin || '';
            document.getElementById('editUserBillingAddress').value = user.billing_address || '';
            document.getElementById('editUserNotes').value = user.notes || '';

            const accType = user.account_type || 'individual';
            document.getElementById('editUserAccountType').value = accType;

            document.getElementById('editBizDeskCount').value = user.desk_count || '1';
            document.getElementById('editBizDeskNumber').value = user.desk_number || '';
            document.getElementById('editIndDeskNumber').value = user.desk_number || '';

            const createdMin = toDateInputValue(user.created_at) || todayDateInputValue();
            setMemberDateInput('editUserJoiningDate', toDateInputValue(user.joining_date) || createdMin, createdMin);
            syncMemberLastDateMin('editUserJoiningDate', 'editUserLastDate');
            setMemberDateInput('editUserLastDate', toDateInputValue(user.last_date), null);
            const rentEl = document.getElementById('editUserRentAmount');
            if (rentEl) rentEl.value = user.rent_amount != null && user.rent_amount !== '' ? user.rent_amount : '';
            const gstEl = document.getElementById('editUserAutoRentGst');
            if (gstEl) gstEl.checked = !!user.auto_rent_gst;
            setMemberStatusValue(
                'editUserStatus',
                (user.is_active === false || user.is_active === 0) ? '0' : '1'
            );

            ['editBizAadharPanCards', 'editBizRegisterCert', 'editBizGstCert', 'editIndAadharCard', 'editIndPanCard'].forEach(fId => {
                const el = document.getElementById(fId);
                if (el) el.value = '';
            });

            document.getElementById('editUserModalAlert').style.display = 'none';

            const docsContainer = document.getElementById('editUserExistingDocs');
            const docsSection = document.getElementById('editUserDocsSection');
            window.removedDocIds = [];
            if (docsContainer && docsSection) {
                renderAttachedDocsList(docsSection, docsContainer, getNormalizedDocs(user.documents), 'removeExistingDoc');
            }

            const container = document.getElementById('editAdditionalMembersContainer');
            if (container) {
                container.innerHTML = '';
                const mList = parseCompanyMembers(user);
                if (mList.length > 0) {
                    mList.forEach(m => addEditMemberRow(m.name, m.email, m.phone, m.id || null));
                }
            }

            toggleEditUserAccountTypeFields();
            updateDeskSeatHints();
            syncSelectEmptyState(document.getElementById('editUserAccountType'));
            syncSelectEmptyState(document.getElementById('editBizDeskCount'));
        }

        function openEditUserModal(id) { return openMemberFormPage(id); }
        function closeEditUserModal() { closeMemberFormPage(); }

        function toggleEditUserAccountTypeFields() {
            const type = document.getElementById('editUserAccountType').value;
            const bizSec = document.getElementById('editBusinessFieldsSection');
            const indSec = document.getElementById('editIndividualFieldsSection');
            const docsSec = document.getElementById('editUserDocsSection');
            const editForm = document.getElementById('editUserForm');
            if (bizSec) bizSec.style.display = type === 'business' ? 'block' : 'none';
            if (indSec) indSec.style.display = type === 'individual' ? 'block' : 'none';
            syncMemberDeskFieldVisibility(editForm, type);

            // Keep attached-docs as a full-width row after Desk · Aadhar · PAN (Individual) or biz uploads.
            if (docsSec) {
                docsSec.classList.add('full-width');
                if (type === 'business' && bizSec) {
                    const bizGrid = bizSec.querySelector('.modal-form-grid');
                    if (bizGrid) bizGrid.append(docsSec);
                } else if (type === 'individual' && indSec) {
                    const indGrid = indSec.querySelector('.modal-form-grid');
                    if (indGrid) indGrid.append(docsSec);
                }
            }
        }

        function removeExistingDoc(docId, docPath, docName, btnElement) {
            if (!window.removedDocIds) window.removedDocIds = [];
            if (docId) window.removedDocIds.push(docId);
            if (docPath) window.removedDocIds.push(docPath);
            if (docName) window.removedDocIds.push(docName);

            const card = btnElement ? btnElement.closest('.doc-item-card, .doc-item-chip') : null;
            if (card) {
                card.style.opacity = '0.3';
                card.style.pointerEvents = 'none';
                setTimeout(() => {
                    card.remove();
                    afterAttachedDocRemoved(
                        document.getElementById('editUserDocsSection'),
                        document.getElementById('editUserExistingDocs')
                    );
                }, 200);
            }
        }

        function addEditMemberRow(name = '', email = '', phone = '', teamMemberId = null) {
            const container = document.getElementById('editAdditionalMembersContainer');
            if (!container) return;

            const capacity = parseInt(document.getElementById('editBizDeskCount')?.value || '0', 10) || 0;
            const usedRows = container.querySelectorAll('.additional-member-row').length;
            const isExisting = !!teamMemberId;
            // New blank rows only — block when seat capacity already filled (button stays clickable for this feedback).
            if (!isExisting && capacity > 0 && usedRows >= capacity) {
                showAlert(
                    `Desk capacity is full (${usedRows}/${capacity} seats). Increase Desk Count above, then click Add Team Member again.`,
                    'error'
                );
                return;
            }

            const div = document.createElement('div');
            div.className = 'additional-member-row';
            if (isExisting) {
                div.dataset.existingMember = '1';
                div.dataset.teamMemberId = String(teamMemberId);
            }
            div.innerHTML = buildAdditionalMemberRowHtml({
                name: escapeHtml(name || ''),
                email: escapeHtml(email || ''),
                phone: escapeHtml(phone || ''),
                nameClass: 'edit-member-name',
                emailClass: 'edit-member-email',
                phoneClass: 'edit-member-phone',
                oninput: 'updateDeskSeatHints()',
                // Always show Remove — including desk count 1 / over-capacity — so seats can be trimmed.
                showRemove: true,
                readOnly: isExisting,
            });
            container.appendChild(div);
            initFormFloatFields();
            syncFormFloatFields(div);
            updateDeskSeatHints();
        }

        const editUserForm = document.getElementById('editUserForm');
        if (editUserForm) {
            editUserForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('editUserId').value;
                const token = localStorage.getItem('admin_token');
                const accountType = document.getElementById('editUserAccountType').value;
                const errAlert = document.getElementById('editUserModalAlert');
                errAlert.style.display = 'none';
                const root = '#memberFormPage';
                clearAllFormFieldErrors(root);
                if (!requireFormFields(root, [
                    { id: 'editUserName', message: 'Name is required.' },
                    { id: 'editUserEmail', message: 'Email is required.' },
                ])) return;

                const deskNumber = accountType === 'business'
                    ? document.getElementById('editBizDeskNumber').value
                    : document.getElementById('editIndDeskNumber').value;

                const deskCount = accountType === 'business'
                    ? document.getElementById('editBizDeskCount').value
                    : null;

                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('name', document.getElementById('editUserName').value);
                formData.append('prefix', getPrefixValue('editUserPrefix'));
                formData.append('email', document.getElementById('editUserEmail').value);
                formData.append('phone', document.getElementById('editUserPhone').value);
                formData.append('gstin', (document.getElementById('editUserGstin')?.value || '').trim().toUpperCase());
                formData.append('billing_address', (document.getElementById('editUserBillingAddress')?.value || '').trim());
                formData.append('notes', (document.getElementById('editUserNotes')?.value || '').trim());
                formData.append('account_type', accountType);
                appendMemberMembershipFormData(formData, {
                    joiningId: 'editUserJoiningDate',
                    lastId: 'editUserLastDate',
                    rentId: 'editUserRentAmount',
                    gstId: 'editUserAutoRentGst',
                    statusId: 'editUserStatus',
                });
                if (deskNumber) formData.append('desk_number', deskNumber);
                if (deskCount) formData.append('desk_count', deskCount);
                if (window.removedDocIds && window.removedDocIds.length > 0) {
                    formData.append('remove_document_ids', JSON.stringify(window.removedDocIds));
                }

                let hasFiles = false;

                if (accountType === 'business') {
                    // Only NEW rows (not already-saved team members) are sent for create.
                    const newMembers = [];
                    document.querySelectorAll('#editAdditionalMembersContainer .additional-member-row:not([data-existing-member="1"])').forEach(row => {
                        const mName = (row.querySelector('.edit-member-name')?.value || '').trim();
                        const mEmail = (row.querySelector('.edit-member-email')?.value || '').trim();
                        const mPhone = (row.querySelector('.edit-member-phone')?.value || '').trim();
                        if (mName || mEmail || mPhone) {
                            newMembers.push({ name: mName, email: mEmail, phone: mPhone });
                        }
                    });
                    if (newMembers.length > 0) {
                        const cap = parseInt(deskCount || '0', 10) || 0;
                        const existingSeats = document.querySelectorAll('#editAdditionalMembersContainer .additional-member-row[data-existing-member="1"]').length;
                        if (cap > 0 && existingSeats + newMembers.length > cap) {
                            errAlert.innerText = `Desk capacity is ${cap}. You already have ${existingSeats} team member(s); cannot add ${newMembers.length} more. Increase desk count first.`;
                            errAlert.style.display = 'block';
                            return;
                        }
                        formData.append('additional_members', JSON.stringify(newMembers));
                    }

                    const bizAadharPan = document.getElementById('editBizAadharPanCards')?.files;
                    if (bizAadharPan && bizAadharPan.length > 0) {
                        hasFiles = true;
                        for (let i = 0; i < bizAadharPan.length; i++) {
                            formData.append('aadhar_pan_cards[]', bizAadharPan[i]);
                        }
                    }
                    const bizReg = document.getElementById('editBizRegisterCert')?.files[0];
                    if (bizReg) {
                        hasFiles = true;
                        formData.append('register_certificate', bizReg);
                    }
                    const bizGst = document.getElementById('editBizGstCert')?.files[0];
                    if (bizGst) {
                        hasFiles = true;
                        formData.append('gst_certificate', bizGst);
                    }
                } else {
                    const indAadhar = document.getElementById('editIndAadharCard')?.files[0];
                    if (indAadhar) {
                        hasFiles = true;
                        formData.append('aadhar_card', indAadhar);
                    }
                    const indPan = document.getElementById('editIndPanCard')?.files[0];
                    if (indPan) {
                        hasFiles = true;
                        formData.append('pan_card', indPan);
                    }
                }

                try {
                    const res = await fetch(`${API_BASE}/admin/users/${id}`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await res.json();
                    if (res.ok) {
                        const added = Array.isArray(data?.data?.team_members)
                            ? data.data.team_members.length
                            : (Array.isArray(data?.data?.teamMembers) ? data.data.teamMembers.length : null);
                        showAlert(
                            added != null
                                ? `Member details updated successfully! Team members: ${added}.`
                                : 'Member details updated successfully!',
                            'success'
                        );
                        closeEditUserModal();
                        loadMembers(currentMembersPage);
                    } else if (applyMemberFormApiErrors(root, data, {
                        email: 'editUserEmail',
                        deskCount: 'editBizDeskCount',
                    })) {
                        const teamErr = firstApiFieldError(data, 'additional_members')
                            || firstApiFieldError(data, 'team_members');
                        if (teamErr) {
                            errAlert.innerText = teamErr;
                            errAlert.style.display = 'block';
                        }
                    } else {
                        errAlert.innerText = data.message || 'Failed to update member.';
                        errAlert.style.display = 'block';
                    }
                } catch (err) {
                    errAlert.innerText = 'Server error while updating member.';
                    errAlert.style.display = 'block';
                }
            });
        }

        // Delete Member
        async function deleteUser(id) {
            const user = allMembersCache.find(u => u.id === id);
            const name = user ? user.name : 'this member';

            const confirmed = await showConfirmModal(
                `Delete Member Account?`,
                `Are you sure you want to delete "${name}"? This action cannot be undone.`
            );
            if (!confirmed) return;

            const token = localStorage.getItem('admin_token');
            try {
                const res = await fetch(`${API_BASE}/admin/users/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                if (res.ok) {
                    showAlert('Member deleted successfully.', 'success');
                    loadMembers(currentMembersPage);
                } else {
                    const data = await res.json();
                    showAlert(data.message || 'Failed to delete member.', 'error');
                }
            } catch (err) {
                showAlert('Error connecting to server.', 'error');
            }
        }

        async function restoreUser(id) {
            const user = allMembersCache.find(u => u.id === id);
            const name = user ? user.name : 'this member';
            const confirmed = await showConfirmModal(
                'Restore Member?',
                `Restore "${name}" along with the bookings, transactions and team members that were deleted with them?`,
                { confirmLabel: 'Restore', variant: 'primary' }
            );
            if (!confirmed) return;

            try {
                const res = await fetch(`${API_BASE}/admin/users/${id}/restore`, {
                    method: 'POST',
                    headers: authHeaders()
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    showAlert('Member restored successfully.', 'success');
                    loadMembers(currentMembersPage);
                } else {
                    showAlert(data.message || 'Failed to restore member.', 'error');
                }
            } catch (err) {
                showAlert('Error connecting to server.', 'error');
            }
        }

        // ===== BOOKINGS + TRANSACTIONS =====
        let roomsCache = [];
        let membersSelectCache = [];
        let bookingsCache = [];
        let transactionsCache = [];
        let currentBookingsPage = 1;
        let currentTransactionsPage = 1;
        let adminBusyRanges = [];
        let adminComplimentaryRemaining = null;
        let adminComplimentaryBlocked = false;
        let complimentaryAllowanceMinutes = 120;
        let complimentarySettingsLoadId = 0;
        let printingComplimentaryAllowancePages = 50;
        let printingComplimentarySettingsLoadId = 0;
        let adminPrintingComplimentaryRemaining = null;

        function formatComplimentaryHoursLabel(minutes) {
            const hours = Number(minutes) / 60;
            const rounded = Math.round(hours * 100) / 100;
            return `${rounded}h`;
        }

        function formatPrintingPagesLabel(pages) {
            return `${Number(pages) || 0}p`;
        }

        function updateComplimentarySettingsLabel(minutes) {
            complimentaryAllowanceMinutes = Number(minutes) || 120;
            const label = document.getElementById('complimentarySettingsLabel');
            if (label) label.textContent = formatComplimentaryHoursLabel(complimentaryAllowanceMinutes);
        }

        function updatePrintingComplimentarySettingsLabel(pages) {
            printingComplimentaryAllowancePages = Number(pages);
            if (!Number.isFinite(printingComplimentaryAllowancePages)) printingComplimentaryAllowancePages = 50;
            const label = document.getElementById('printingComplimentarySettingsLabel');
            if (label) label.textContent = formatPrintingPagesLabel(printingComplimentaryAllowancePages);
        }

        async function loadComplimentarySettings() {
            const loadId = ++complimentarySettingsLoadId;
            try {
                const res = await fetch(`${API_BASE}/admin/bookings/complimentary-settings`, {
                    headers: await authHeaders()
                });
                const data = await res.json();
                if (loadId !== complimentarySettingsLoadId) return;
                if (res.ok && data.data) {
                    updateComplimentarySettingsLabel(data.data.minutes);
                }
            } catch {
                // keep last known label
            }
        }

        async function loadPrintingComplimentarySettings() {
            const loadId = ++printingComplimentarySettingsLoadId;
            try {
                const res = await fetch(`${API_BASE}/admin/bookings/printing-complimentary-settings`, {
                    headers: await authHeaders()
                });
                const data = await res.json();
                if (loadId !== printingComplimentarySettingsLoadId) return;
                if (res.ok && data.data) {
                    updatePrintingComplimentarySettingsLabel(data.data.pages);
                }
            } catch {
                // keep last known label
            }
        }

        async function openComplimentarySettingsModal() {
            const err = document.getElementById('complimentarySettingsError');
            if (err) {
                err.style.display = 'none';
                err.textContent = '';
            }
            await loadComplimentarySettings();
            const input = document.getElementById('complimentaryHoursInput');
            if (input) {
                const hours = complimentaryAllowanceMinutes / 60;
                input.value = String(Math.round(hours * 100) / 100);
                // Programmatic value set must re-sync .is-filled or the float label overlaps the value.
                const floatField = input.closest('[data-float-field]');
                if (floatField) syncFloatFieldEl(floatField);
            }
            document.getElementById('complimentarySettingsModal')?.classList.add('open');
        }

        function closeComplimentarySettingsModal() {
            document.getElementById('complimentarySettingsModal')?.classList.remove('open');
        }

        async function openPrintingComplimentarySettingsModal() {
            const err = document.getElementById('printingComplimentarySettingsError');
            if (err) {
                err.style.display = 'none';
                err.textContent = '';
            }
            await loadPrintingComplimentarySettings();
            const input = document.getElementById('printingComplimentaryPagesInput');
            if (input) {
                input.value = String(printingComplimentaryAllowancePages);
                // Programmatic value set must re-sync .is-filled or the float label overlaps the value.
                const floatField = input.closest('[data-float-field]');
                if (floatField) syncFloatFieldEl(floatField);
            }
            document.getElementById('printingComplimentarySettingsModal')?.classList.add('open');
        }

        function closePrintingComplimentarySettingsModal() {
            document.getElementById('printingComplimentarySettingsModal')?.classList.remove('open');
        }

        document.getElementById('complimentarySettingsForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('complimentarySettingsError');
            if (err) {
                err.style.display = 'none';
                err.textContent = '';
            }
            const hours = Number(document.getElementById('complimentaryHoursInput')?.value);
            if (!Number.isFinite(hours) || hours < 0.25 || hours > 8) {
                if (err) {
                    err.textContent = 'Hours must be between 0.25 and 8.';
                    err.style.display = 'block';
                }
                return;
            }
            try {
                // Invalidate in-flight GETs so they cannot overwrite a fresh save.
                complimentarySettingsLoadId += 1;
                const res = await fetch(`${API_BASE}/admin/bookings/complimentary-settings`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify({ hours })
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Failed to save settings.');
                    if (err) {
                        err.textContent = msg;
                        err.style.display = 'block';
                    }
                    return;
                }
                updateComplimentarySettingsLabel(data.data?.minutes ?? Math.round(hours * 60));
                showAlert('Complimentary allowance updated.', 'success');
                closeComplimentarySettingsModal();
                if (isBookingFormPageOpen()) {
                    refreshAdminComplimentaryHint();
                }
            } catch {
                if (err) {
                    err.textContent = 'Server error while saving settings.';
                    err.style.display = 'block';
                }
            }
        });

        document.getElementById('printingComplimentarySettingsForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('printingComplimentarySettingsError');
            if (err) {
                err.style.display = 'none';
                err.textContent = '';
            }
            const pages = Number(document.getElementById('printingComplimentaryPagesInput')?.value);
            if (!Number.isFinite(pages) || pages < 0 || pages > 500 || !Number.isInteger(pages)) {
                if (err) {
                    err.textContent = 'Pages must be a whole number between 0 and 500.';
                    err.style.display = 'block';
                }
                return;
            }
            try {
                printingComplimentarySettingsLoadId += 1;
                const res = await fetch(`${API_BASE}/admin/bookings/printing-complimentary-settings`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify({ pages })
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Failed to save settings.');
                    if (err) {
                        err.textContent = msg;
                        err.style.display = 'block';
                    }
                    return;
                }
                updatePrintingComplimentarySettingsLabel(data.data?.pages ?? pages);
                showAlert('Printing complimentary allowance updated.', 'success');
                closePrintingComplimentarySettingsModal();
                if (isBookingFormPageOpen()) {
                    refreshAdminComplimentaryHint();
                }
            } catch {
                if (err) {
                    err.textContent = 'Server error while saving settings.';
                    err.style.display = 'block';
                }
            }
        });

        function formatIstDateTime(iso) {
            if (!iso) return '—';
            const d = new Date(iso);
            return d.toLocaleString('en-IN', {
                timeZone: 'Asia/Kolkata',
                day: '2-digit', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit', hour12: true
            });
        }

        function formatIstDate(iso) {
            if (!iso) return '—';
            return new Date(iso).toLocaleDateString('en-IN', {
                timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short', year: 'numeric'
            });
        }

        function istTodayYmd() {
            return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
        }

        function toIstDateParts(iso) {
            if (!iso) return { date: '', hm: '' };
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Kolkata',
                year: 'numeric', month: '2-digit', day: '2-digit',
                hour: '2-digit', minute: '2-digit', hour12: false
            }).formatToParts(new Date(iso));
            const get = (t) => parts.find(p => p.type === t)?.value || '';
            return {
                date: `${get('year')}-${get('month')}-${get('day')}`,
                hm: `${get('hour')}:${get('minute')}`,
            };
        }

        function adminIstRangeMs(dateStr, startHm, endHm) {
            const start = new Date(`${dateStr}T${startHm}:00+05:30`).getTime();
            const end = new Date(`${dateStr}T${endHm}:00+05:30`).getTime();
            return { start, end };
        }

        function adminRangesOverlap(aStart, aEnd, bStart, bEnd) {
            return aStart < bEnd && aEnd > bStart;
        }

        function adminSlotConflicts(dateStr, startHm, endHm, busyList = null) {
            const ranges = busyList || adminBusyRanges;
            const { start, end } = adminIstRangeMs(dateStr, startHm, endHm);
            return ranges.some(r => {
                const rs = new Date(r.starts_at).getTime();
                const re = new Date(r.ends_at).getTime();
                return adminRangesOverlap(start, end, rs, re);
            });
        }

        function adminBusyDayOccupied(dateStr, busyList = null) {
            const ranges = busyList || adminBusyRanges;
            const start = new Date(`${dateStr}T00:00:00+05:30`).getTime();
            const end = start + 24 * 60 * 60 * 1000;
            return ranges.some(r => {
                const rs = new Date(r.starts_at).getTime();
                const re = new Date(r.ends_at).getTime();
                return adminRangesOverlap(start, end, rs, re);
            });
        }

        function formatAdminBusyLabels(ranges) {
            return (ranges || []).map(r => {
                if (r.mode === 'full_day') return 'Full day already booked';
                const s = toIstDateParts(r.starts_at).hm;
                const e = toIstDateParts(r.ends_at).hm;
                if (s && e) return `${s}–${e}`;
                return `${formatIstDateTime(r.starts_at)} – ${formatIstDateTime(r.ends_at)}`;
            });
        }

        function adminTimeToMinutes(hm) {
            if (!hm || !/^\d{2}:\d{2}$/.test(hm)) return null;
            const [h, m] = hm.split(':').map(Number);
            return h * 60 + m;
        }

        function adminSelectedRangeValid() {
            const startHm = document.getElementById('bookingStartTime')?.value;
            const endHm = document.getElementById('bookingEndTime')?.value;
            const startMin = adminTimeToMinutes(startHm);
            const endMin = adminTimeToMinutes(endHm);
            if (startMin === null || endMin === null) return { ok: false, reason: 'missing' };
            if (startMin % 5 !== 0 || endMin % 5 !== 0) return { ok: false, reason: 'align' };
            if (endMin <= startMin) return { ok: false, reason: 'order' };
            if (endMin - startMin < 5) return { ok: false, reason: 'duration' };
            if (startMin < 10 * 60 || endMin > 20 * 60) return { ok: false, reason: 'hours' };
            return { ok: true, startHm, endHm };
        }

        async function loadRoomsForBookingUI() {
            try {
                const res = await fetch(`${API_BASE}/admin/rooms`, { headers: await authHeaders() });
                const data = await res.json();
                roomsCache = data.data || [];
                const filter = document.getElementById('bookingRoomFilter');
                const modalSelect = document.getElementById('bookingRoomId');
                if (filter) {
                    const current = filter.value;
                    filter.innerHTML = '<option value="">All Rooms</option>' + roomsCache.map(r =>
                        `<option value="${r.id}">${escapeHtml(r.name)}</option>`
                    ).join('');
                    filter.value = current;
                    refreshUiSelect(filter);
                }
                if (modalSelect) {
                    modalSelect.innerHTML = placeholderOptionHtml('Room') + roomsCache.map(r =>
                        `<option value="${r.id}">${escapeHtml(r.name)}</option>`
                    ).join('');
                    syncBookingSelectEmptyState(modalSelect);
                    if (window.UiSelect && modalSelect.classList.contains('js-ui-select')) {
                        UiSelect.refresh(modalSelect);
                    }
                }
                renderBookingWeekStrip();
            } catch (e) {
                showAlert('Failed to load rooms.', 'error');
            }
        }

        async function loadMembersForSelects() {
            if (membersSelectCache.length) return membersSelectCache;
            const res = await fetch(`${API_BASE}/admin/users?role=member&per_page=500`, { headers: await authHeaders() });
            const data = await res.json();
            membersSelectCache = data.data || [];
            populateTransactionMemberFilter();
            populateBookingMemberFilters();
            return membersSelectCache;
        }

        function populateMemberSelect(selectId, selectedId = '') {
            const el = document.getElementById(selectId);
            if (!el) return;
            const state = getMemberComboboxStateByValueId(selectId);
            if (state) {
                rebuildMemberComboboxSelect(state, selectedId || '');
                setMemberComboboxValue(selectId, String(selectedId || ''));
                return;
            }
            el.innerHTML = placeholderOptionHtml('Member') + membersSelectCache.map(u =>
                `<option value="${u.id}">${escapeHtml(u.name)} (${escapeHtml(u.email || '')})</option>`
            ).join('');
            if (selectedId) el.value = String(selectedId);
            syncSelectEmptyState(el);
        }

        function placeholderOptionHtml(label) {
            return `<option value="" disabled selected hidden>${escapeHtml(label)}</option>`;
        }

        function syncSelectEmptyState(selectEl) {
            if (!selectEl) return;
            if (!selectEl.value) selectEl.classList.add('is-empty');
            else selectEl.classList.remove('is-empty');
            if (window.UiSelect && selectEl.classList.contains('js-ui-select')) {
                UiSelect.refresh(selectEl);
            }
        }

        function syncBookingSelectEmptyState(selectEl) {
            syncSelectEmptyState(selectEl);
        }

        function initUiSelectsIn(root) {
            if (!root) return;
            if (window.UiSelect) UiSelect.enhanceAll(root, 'select.js-ui-select');
            if (window.UiDatePicker) UiDatePicker.enhanceAll(root);
        }

        function refreshUiSelect(el) {
            if (window.UiSelect && el && el.classList.contains('js-ui-select')) {
                UiSelect.refresh(el);
            }
        }

        function refreshUiDatePicker(el) {
            if (window.UiDatePicker && el) UiDatePicker.refresh(el);
        }

        function initBookingPageUiSelects() {
            initUiSelectsIn(document.getElementById('bookingFormPage'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('bookingFormPage'));
        }

        const memberComboboxInstances = new Map();
        const memberComboboxByValueId = new Map();

        function defaultMemberFilterFn(item, q) {
            return (item.name || '').toLowerCase().includes(q) ||
                (item.email || '').toLowerCase().includes(q);
        }

        function defaultMemberOptionHtml(item) {
            const email = item.email
                ? `<span class="member-email">${escapeHtml(item.email)}</span>`
                : '';
            return `<span>${escapeHtml(item.name || '')}</span>${email}`;
        }

        function getMemberComboboxState(rootIdOrValueId) {
            if (memberComboboxInstances.has(rootIdOrValueId)) {
                return memberComboboxInstances.get(rootIdOrValueId);
            }
            return getMemberComboboxStateByValueId(rootIdOrValueId);
        }

        function getMemberComboboxStateByValueId(valueId) {
            const rootId = memberComboboxByValueId.get(valueId);
            return rootId ? memberComboboxInstances.get(rootId) : null;
        }

        function resolveMemberComboboxItemValue(state, item) {
            return String(state.config.mapItemValue(item));
        }

        function findMemberComboboxItem(state, value) {
            if (!value && value !== 0) return null;
            const sid = String(value);
            return state.config.getItems().find(item => resolveMemberComboboxItemValue(state, item) === sid) || null;
        }

        function rebuildMemberComboboxSelect(state, selectedId) {
            const { select, config } = state;
            const current = selectedId !== undefined ? String(selectedId || '') : (select.value || '');
            const items = config.getItems() || [];
            const emptyOption = config.emptyAsPlaceholder
                ? placeholderOptionHtml(config.emptyOptionLabel)
                : `<option value="">${escapeHtml(config.emptyOptionLabel)}</option>`;
            select.innerHTML = emptyOption + items.map(item => {
                const val = resolveMemberComboboxItemValue(state, item);
                const label = config.getDisplayValue(item) || val;
                return `<option value="${escapeHtml(val)}">${escapeHtml(label)}</option>`;
            }).join('');
            if (current && [...select.options].some(o => o.value === current)) {
                select.value = current;
            } else {
                select.value = '';
            }
            syncSelectEmptyState(select);
        }

        function closeMemberCombobox(rootIdOrValueId) {
            const state = getMemberComboboxState(rootIdOrValueId);
            if (!state) return;
            state.list.classList.remove('is-open');
            state.list.hidden = true;
            state.input.setAttribute('aria-expanded', 'false');
            state.activeIndex = -1;
        }

        function renderMemberComboboxList(state, filterText = '') {
            const { list, select, config } = state;
            const q = (filterText || '').trim().toLowerCase();
            const selectedId = select.value || '';
            const selected = findMemberComboboxItem(state, selectedId);
            const showingSelectedName = selected && (filterText || '') === config.getDisplayValue(selected);
            const effectiveQ = showingSelectedName ? '' : q;
            const items = config.getItems() || [];
            state.filtered = !effectiveQ
                ? items.slice()
                : items.filter(item => config.filterFn(item, effectiveQ));

            if (!state.filtered.length) {
                list.innerHTML = `<li class="member-combobox-empty">${escapeHtml(config.emptyListLabel)}</li>`;
                state.activeIndex = -1;
                return;
            }

            list.innerHTML = state.filtered.map((item, idx) => {
                const val = resolveMemberComboboxItemValue(state, item);
                const active = idx === state.activeIndex ? ' is-active' : '';
                const selectedAttr = val === String(selectedId) ? ' aria-selected="true"' : ' aria-selected="false"';
                return `<li role="option" class="${active.trim()}" data-value="${escapeHtml(val)}" id="${escapeHtml(state.rootId)}Option${escapeHtml(val)}"${selectedAttr}>
                    ${config.getOptionHtml(item)}
                </li>`;
            }).join('');
        }

        function openMemberCombobox(rootIdOrValueId) {
            const state = getMemberComboboxState(rootIdOrValueId);
            if (!state) return;
            renderMemberComboboxList(state, state.input.value || '');
            state.list.hidden = false;
            state.list.classList.add('is-open');
            state.input.setAttribute('aria-expanded', 'true');
        }

        function setMemberComboboxValue(valueIdOrRootId, id = '') {
            const state = getMemberComboboxState(valueIdOrRootId);
            if (!state) return;
            const { input, select, root, config } = state;
            const sid = id ? String(id) : '';
            if (sid && ![...select.options].some(o => o.value === sid)) {
                const item = findMemberComboboxItem(state, sid);
                if (item) {
                    const opt = document.createElement('option');
                    opt.value = sid;
                    opt.textContent = config.getDisplayValue(item) || sid;
                    select.appendChild(opt);
                    select.value = sid;
                } else {
                    select.value = '';
                }
            } else {
                select.value = sid;
            }
            const item = findMemberComboboxItem(state, select.value);
            if (item && select.value === sid) {
                input.value = config.getDisplayValue(item) || '';
                root.classList.remove('is-empty');
            } else {
                input.value = '';
                select.value = '';
                root.classList.add('is-empty');
            }
            syncSelectEmptyState(select);
            closeMemberCombobox(state.rootId);
            const floatField = root.closest('[data-float-field]');
            if (floatField) syncFloatFieldEl(floatField);
        }

        function getMemberComboboxValue(valueId) {
            return document.getElementById(valueId)?.value || '';
        }

        function pickMemberComboboxValue(state, value) {
            setMemberComboboxValue(state.rootId, value);
            if (typeof state.config.onChange === 'function') {
                const item = findMemberComboboxItem(state, state.select.value);
                state.config.onChange(state.select.value, item);
            }
        }

        function highlightMemberComboboxOption(state, index) {
            if (!state.filtered.length) return;
            const max = state.filtered.length - 1;
            state.activeIndex = Math.max(0, Math.min(max, index));
            state.list.querySelectorAll('[role="option"]').forEach((el, i) => {
                el.classList.toggle('is-active', i === state.activeIndex);
            });
            const active = state.list.querySelector('[role="option"].is-active');
            if (active) active.scrollIntoView({ block: 'nearest' });
        }

        function initMemberCombobox(config) {
            const normalized = {
                getItems: () => membersSelectCache,
                filterFn: defaultMemberFilterFn,
                getOptionHtml: defaultMemberOptionHtml,
                getDisplayValue: (item) => item.name || '',
                mapItemValue: (item) => String(item.id),
                emptyOptionLabel: 'Member',
                emptyAsPlaceholder: false,
                emptyListLabel: 'No members found',
                placeholder: 'Search member…',
                onChange: null,
                ...config,
            };
            const { rootId, searchId, listId, valueId } = normalized;
            const root = document.getElementById(rootId);
            const input = document.getElementById(searchId);
            const list = document.getElementById(listId);
            const select = document.getElementById(valueId);
            if (!root || !input || !list || !select) return null;
            if (root.dataset.bound === '1') return memberComboboxInstances.get(rootId);

            root.dataset.bound = '1';
            if (normalized.placeholder) input.placeholder = normalized.placeholder;

            const state = {
                rootId,
                root,
                input,
                list,
                select,
                config: normalized,
                activeIndex: -1,
                filtered: [],
            };
            memberComboboxInstances.set(rootId, state);
            memberComboboxByValueId.set(valueId, rootId);

            input.addEventListener('focus', () => openMemberCombobox(rootId));
            input.addEventListener('click', () => openMemberCombobox(rootId));

            input.addEventListener('input', () => {
                const q = input.value;
                if (!q.trim()) {
                    if (select.value) {
                        select.value = '';
                        root.classList.add('is-empty');
                        syncSelectEmptyState(select);
                        if (typeof normalized.onChange === 'function') normalized.onChange('', null);
                    } else {
                        root.classList.add('is-empty');
                    }
                } else {
                    root.classList.remove('is-empty');
                    const selected = findMemberComboboxItem(state, select.value);
                    if (selected && q !== normalized.getDisplayValue(selected)) {
                        select.value = '';
                        syncSelectEmptyState(select);
                        if (typeof normalized.onChange === 'function') normalized.onChange('', null);
                    }
                }
                state.activeIndex = -1;
                openMemberCombobox(rootId);
            });

            input.addEventListener('keydown', (e) => {
                const listOpen = list.classList.contains('is-open');
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!listOpen) openMemberCombobox(rootId);
                    highlightMemberComboboxOption(state, state.activeIndex < 0 ? 0 : state.activeIndex + 1);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (!listOpen) openMemberCombobox(rootId);
                    highlightMemberComboboxOption(state, state.activeIndex < 0 ? 0 : state.activeIndex - 1);
                } else if (e.key === 'Enter') {
                    if (listOpen && state.activeIndex >= 0 && state.filtered[state.activeIndex]) {
                        e.preventDefault();
                        pickMemberComboboxValue(state, resolveMemberComboboxItemValue(state, state.filtered[state.activeIndex]));
                    }
                } else if (e.key === 'Escape') {
                    if (listOpen) {
                        e.preventDefault();
                        setMemberComboboxValue(rootId, select.value || '');
                    }
                }
            });

            list.addEventListener('mousedown', (e) => {
                const option = e.target.closest('[role="option"]');
                if (!option) return;
                e.preventDefault();
                pickMemberComboboxValue(state, option.getAttribute('data-value'));
            });

            document.addEventListener('click', (e) => {
                if (!root.contains(e.target)) closeMemberCombobox(rootId);
            });

            return state;
        }

        function initBookingMemberCombobox() {
            return initMemberCombobox({
                rootId: 'bookingMemberCombobox',
                searchId: 'bookingMemberSearch',
                listId: 'bookingMemberListbox',
                valueId: 'bookingUserId',
                emptyOptionLabel: 'Member',
                emptyAsPlaceholder: true,
                placeholder: 'Search member…',
                onChange: () => {
                    clearBookingFieldError('bookingUserId');
                    onBookingMemberChange();
                },
            });
        }

        function setBookingMemberComboboxValue(id = '') {
            setMemberComboboxValue('bookingUserId', id);
        }

        const TRANSACTION_OTHER_SENTINEL = '__other__';

        function isTransactionOtherSelected() {
            const search = document.getElementById('transactionMemberSearch');
            const selectVal = document.getElementById('transactionUserId')?.value || '';
            return search?.dataset?.other === '1' || selectVal === TRANSACTION_OTHER_SENTINEL;
        }

        function clearTransactionGuestDocsUi() {
            const docsInput = document.getElementById('transactionGuestDocs');
            if (docsInput) docsInput.value = '';
            window.removedTransactionDocIds = [];
            const docsSection = document.getElementById('transactionGuestDocsSection');
            const docsContainer = document.getElementById('transactionGuestExistingDocs');
            if (docsSection && docsContainer) {
                renderAttachedDocsList(docsSection, docsContainer, [], 'removeTransactionDoc');
            }
            const err = document.getElementById('transactionGuestDocsError');
            if (err) err.textContent = '';
            document.getElementById('transactionGuestDocsField')?.classList.remove('is-invalid');
        }

        function removeTransactionDoc(docId, docPath, docName, btnElement) {
            if (!window.removedTransactionDocIds) window.removedTransactionDocIds = [];
            if (docId) window.removedTransactionDocIds.push(docId);
            if (docPath) window.removedTransactionDocIds.push(docPath);
            if (docName) window.removedTransactionDocIds.push(docName);
            const card = btnElement && btnElement.closest ? btnElement.closest('.doc-item-card') : null;
            if (card) card.remove();
            const docsSection = document.getElementById('transactionGuestDocsSection');
            const docsContainer = document.getElementById('transactionGuestExistingDocs');
            if (docsSection && docsContainer) {
                syncAttachedDocsPanel(docsSection, docsContainer);
                if (!docsContainer.querySelectorAll('.doc-item-card').length) {
                    docsSection.style.display = 'none';
                }
            }
        }

        function syncTransactionGuestUi(isOther, opts = {}) {
            const field = document.getElementById('transactionGuestNameField');
            const spacer = document.getElementById('transactionGuestNameSpacer');
            const input = document.getElementById('transactionGuestName');
            const addressField = document.getElementById('transactionGuestAddressField');
            const addressInput = document.getElementById('transactionGuestAddress');
            const deskField = document.getElementById('transactionGuestDeskCountField');
            const deskInput = document.getElementById('transactionGuestDeskCount');
            const docsField = document.getElementById('transactionGuestDocsField');
            const search = document.getElementById('transactionMemberSearch');
            if (search) search.dataset.other = isOther ? '1' : '';
            if (field) field.style.display = isOther ? '' : 'none';
            if (spacer) spacer.style.display = isOther ? 'none' : '';
            if (addressField) addressField.style.display = isOther ? '' : 'none';
            if (deskField) deskField.style.display = isOther ? '' : 'none';
            if (docsField) docsField.style.display = isOther ? '' : 'none';
            if (!isOther && input) {
                input.value = '';
                const err = document.getElementById('transactionGuestNameError');
                if (err) err.textContent = '';
                input.closest('.modal-field')?.classList.remove('is-invalid');
            }
            if (!isOther && addressInput) {
                addressInput.value = '';
                const err = document.getElementById('transactionGuestAddressError');
                if (err) err.textContent = '';
                addressInput.closest('.modal-field')?.classList.remove('is-invalid');
            }
            if (!isOther && deskInput) {
                deskInput.value = '';
                const err = document.getElementById('transactionGuestDeskCountError');
                if (err) err.textContent = '';
                deskInput.closest('.modal-field')?.classList.remove('is-invalid');
            }
            if (!isOther) {
                clearTransactionGuestDocsUi();
            }
            if (isOther && opts.defaultRent) {
                const typeEl = document.getElementById('transactionType');
                if (typeEl) {
                    typeEl.value = 'rent';
                    syncSelectEmptyState(typeEl);
                    syncTransactionPeriodRequirements();
                }
            }
            updateTransactionGstPreview();
        }

        function initTransactionMemberCombobox() {
            const OTHER = TRANSACTION_OTHER_SENTINEL;
            return initMemberCombobox({
                rootId: 'transactionMemberCombobox',
                searchId: 'transactionMemberSearch',
                listId: 'transactionMemberListbox',
                valueId: 'transactionUserId',
                emptyOptionLabel: 'Member',
                emptyAsPlaceholder: true,
                placeholder: 'Search member or Other…',
                getItems: () => ([
                    { id: OTHER, name: 'Other', email: 'Guest (no member account)', _other: true },
                    ...membersSelectCache,
                ]),
                filterFn: (item, q) => {
                    if (item._other) {
                        return 'other'.includes(q) || 'guest'.includes(q) || (item.name || '').toLowerCase().includes(q);
                    }
                    return defaultMemberFilterFn(item, q);
                },
                getOptionHtml: (item) => {
                    if (item._other) {
                        return `<span><strong>Other</strong></span><span class="member-email">Guest (no member account)</span>`;
                    }
                    return defaultMemberOptionHtml(item);
                },
                onChange: (id) => {
                    const select = document.getElementById('transactionUserId');
                    syncSelectEmptyState(select);
                    const isOther = String(id) === OTHER;
                    if (id) {
                        const field = select?.closest('.modal-field');
                        if (field) field.classList.remove('is-invalid');
                        const err = document.getElementById('transactionUserIdError');
                        if (err) err.textContent = '';
                    }
                    syncTransactionGuestUi(isOther, { defaultRent: isOther && !document.getElementById('transactionId')?.value });
                    const gstinInput = document.getElementById('transactionBuyerGstin');
                    if (gstinInput) {
                        gstinInput.dataset.touched = '';
                        gstinInput.dataset.userId = '';
                    }
                    syncTransactionBuyerGstinUi();
                    updateTransactionGstPreview();
                },
            });
        }

        function getBookingCompanyFilterItems() {
            return membersSelectCache.filter(u => u.account_type === 'business');
        }

        function getBookingUserFilterItems() {
            const companyId = document.getElementById('bookingCompanyFilter')?.value || '';
            const items = [];
            if (companyId) {
                const company = membersSelectCache.find(u => String(u.id) === String(companyId));
                if (company) {
                    items.push({
                        id: 'self',
                        name: company.name || 'Company',
                        email: 'company',
                        _value: 'booked_for:self',
                    });
                    parseCompanyMembers(company).forEach((m) => {
                        items.push({
                            id: m.id,
                            name: (m && m.name) ? m.name : `Member ${m.id}`,
                            email: '',
                            _value: `booked_for:${m.id}`,
                        });
                    });
                }
            } else {
                membersSelectCache.filter(u => u.account_type !== 'business').forEach((u) => {
                    items.push({ ...u, _value: `member:${u.id}` });
                });
            }
            return items;
        }

        function initBookingFilterComboboxes() {
            initMemberCombobox({
                rootId: 'bookingCompanyCombobox',
                searchId: 'bookingCompanySearch',
                listId: 'bookingCompanyListbox',
                valueId: 'bookingCompanyFilter',
                getItems: getBookingCompanyFilterItems,
                emptyOptionLabel: 'All Companies',
                emptyListLabel: 'No companies found',
                placeholder: 'Search company…',
                onChange: () => onBookingCompanyFilterChange(),
            });
            initMemberCombobox({
                rootId: 'bookingUserCombobox',
                searchId: 'bookingUserSearch',
                listId: 'bookingUserListbox',
                valueId: 'bookingUserFilter',
                getItems: getBookingUserFilterItems,
                mapItemValue: (item) => item._value || String(item.id),
                emptyOptionLabel: 'All Users',
                emptyListLabel: 'No users found',
                placeholder: 'Search user…',
                onChange: () => loadBookings(1),
            });
        }

        function initTransactionMemberFilterCombobox() {
            return initMemberCombobox({
                rootId: 'transactionMemberComboboxFilter',
                searchId: 'transactionMemberFilterSearch',
                listId: 'transactionMemberFilterListbox',
                valueId: 'transactionMemberFilter',
                emptyOptionLabel: 'All Members',
                placeholder: 'Search member…',
                onChange: () => loadTransactions(1),
            });
        }

        function initAllMemberComboboxes() {
            initBookingMemberCombobox();
            initTransactionMemberCombobox();
            initBookingFilterComboboxes();
            initTransactionMemberFilterCombobox();
        }

        function populateTransactionMemberFilter() {
            const state = getMemberComboboxStateByValueId('transactionMemberFilter');
            if (state) {
                const current = state.select.value;
                rebuildMemberComboboxSelect(state, current);
                setMemberComboboxValue('transactionMemberFilter', state.select.value || '');
                return;
            }
            const el = document.getElementById('transactionMemberFilter');
            if (!el) return;
            const current = el.value;
            el.innerHTML = '<option value="">All Members</option>' + membersSelectCache.map(u =>
                `<option value="${u.id}">${escapeHtml(u.name)} (${escapeHtml(u.email || '')})</option>`
            ).join('');
            if (current && [...el.options].some(o => o.value === current)) el.value = current;
        }

        function populateBookingMemberFilters() {
            const companyState = getMemberComboboxStateByValueId('bookingCompanyFilter');
            if (companyState) {
                const current = companyState.select.value;
                rebuildMemberComboboxSelect(companyState, current);
                setMemberComboboxValue('bookingCompanyFilter', companyState.select.value || '');
            } else {
                const companyEl = document.getElementById('bookingCompanyFilter');
                if (companyEl) {
                    const current = companyEl.value;
                    const companies = getBookingCompanyFilterItems();
                    companyEl.innerHTML = '<option value="">All Companies</option>' + companies.map(u =>
                        `<option value="${u.id}">${escapeHtml(u.name)} (${escapeHtml(u.email || '')})</option>`
                    ).join('');
                    if (current && [...companyEl.options].some(o => o.value === current)) companyEl.value = current;
                }
            }
            populateBookingUserFilter();
        }

        function populateBookingUserFilter() {
            const userState = getMemberComboboxStateByValueId('bookingUserFilter');
            if (userState) {
                const current = userState.select.value;
                rebuildMemberComboboxSelect(userState, current);
                if (current && userState.select.value === current) {
                    setMemberComboboxValue('bookingUserFilter', current);
                } else {
                    setMemberComboboxValue('bookingUserFilter', '');
                }
                return;
            }
            const userEl = document.getElementById('bookingUserFilter');
            if (!userEl) return;
            const current = userEl.value;
            const items = getBookingUserFilterItems();
            userEl.innerHTML = '<option value="">All Users</option>' + items.map(item =>
                `<option value="${escapeHtml(item._value || item.id)}">${escapeHtml(item.name || '')}</option>`
            ).join('');
            if (current && [...userEl.options].some(o => o.value === current)) userEl.value = current;
            else userEl.value = '';
        }

        function onBookingCompanyFilterChange() {
            populateBookingUserFilter();
            loadBookings(1);
        }

        function resolveBookingFilterParams() {
            const companyId = document.getElementById('bookingCompanyFilter')?.value || '';
            const userVal = document.getElementById('bookingUserFilter')?.value || '';
            let userId = '';
            let bookedForName = '';

            if (companyId) {
                userId = companyId;
                if (userVal === 'booked_for:self') {
                    const company = membersSelectCache.find(u => String(u.id) === String(companyId));
                    bookedForName = company?.name || '';
                } else if (userVal.startsWith('booked_for:')) {
                    const memberId = userVal.slice('booked_for:'.length);
                    const company = membersSelectCache.find(u => String(u.id) === String(companyId));
                    const team = parseCompanyMembers(company);
                    bookedForName = team.find(m => String(m.id) === String(memberId))?.name || '';
                }
            } else if (userVal.startsWith('member:')) {
                userId = userVal.slice('member:'.length);
            }

            return { userId, bookedForName };
        }

        function clearMemberFilters() {
            const search = document.getElementById('memberSearchInput');
            const type = document.getElementById('memberTypeFilter');
            if (search) search.value = '';
            if (type) type.value = '';
            syncMemberTypeTabsActive();
            syncListFilterFloat();
            loadMembers(1);
        }

        function clearBookingFilters() {
            document.getElementById('bookingRoomFilter').value = '';
            setMemberComboboxValue('bookingCompanyFilter', '');
            populateBookingUserFilter();
            setMemberComboboxValue('bookingUserFilter', '');
            document.getElementById('bookingDateFrom').value = '';
            document.getElementById('bookingDateTo').value = '';
            const search = document.getElementById('bookingSearchInput');
            if (search) search.value = '';
            const statusFilter = document.getElementById('bookingStatusFilter');
            if (statusFilter) statusFilter.value = 'active';
            refreshUiSelect(document.getElementById('bookingRoomFilter'));
            syncBookingStatusTabsActive();
            syncListFilterFloat();
            loadBookings(1);
        }

        function filterBookingsToday() {
            const today = istTodayYmd();
            document.getElementById('bookingDateFrom').value = today;
            document.getElementById('bookingDateTo').value = today;
            syncListFilterFloat();
            loadBookings(1);
        }

        function applyBookingStatusSelectClass(select, status) {
            if (!select) return;
            const s = String(status || '').toLowerCase();
            select.setAttribute('data-status', s);
            select.classList.remove('status-pending', 'status-confirmed', 'status-cancelled', 'status-completed');
            if (['pending', 'confirmed', 'cancelled', 'completed'].includes(s)) {
                select.classList.add(`status-${s}`);
            }
            refreshUiSelect(select);
        }

        function bookingStatusCellHtml(b) {
            return BookingList.statusSelectHtml(b);
        }

        async function putBookingStatus(id, status) {
            const verb = status === 'confirmed' ? 'confirm'
                : status === 'cancelled' ? 'cancel'
                : 'update';
            try {
                // Status update only (PUT). Soft-delete is trash icon (DELETE).
                const res = await fetch(`${API_BASE}/admin/bookings/${id}`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify({ status })
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || `Failed to ${verb} booking.`);
                    showAlert(msg, 'error');
                    return false;
                }
                showAlert(
                    status === 'cancelled'
                        ? 'Booking cancelled (still available under Cancelled filter).'
                        : (status === 'confirmed' ? 'Booking confirmed & approved.' : `Booking ${status}.`),
                    'success'
                );
                loadBookings(currentBookingsPage || 1);
                return true;
            } catch {
                showAlert(`Failed to ${verb} booking.`, 'error');
                return false;
            }
        }

        async function onQuickAcceptBooking(id) {
            if (!id) return;
            await putBookingStatus(id, 'confirmed');
        }

        async function onBookingStatusChange(select) {
            if (!select) return;
            const id = select.getAttribute('data-booking-id');
            const prev = select.getAttribute('data-prev') || '';
            const newVal = select.value;
            if (!id || newVal === prev) return;

            // Optimistic color while confirming / awaiting API
            applyBookingStatusSelectClass(select, newVal);

            // Leaving cancelled (or setting pending/confirmed/completed) — no cancel modal.
            if (newVal === 'pending' || newVal === 'confirmed' || newVal === 'completed') {
                const ok = await putBookingStatus(id, newVal);
                if (ok) {
                    select.setAttribute('data-prev', newVal);
                    applyBookingStatusSelectClass(select, newVal);
                } else {
                    select.value = prev;
                    applyBookingStatusSelectClass(select, prev);
                }
                return;
            }

            if (newVal === 'cancelled') {
                const confirmed = await showConfirmModal(
                    'Cancel Booking?',
                    'This sets status to Cancelled and frees the slot. The booking is kept (not deleted). Use the trash icon to permanently delete.',
                    { confirmLabel: 'Cancel Booking', variant: 'danger' }
                );
                if (!confirmed) {
                    select.value = prev;
                    applyBookingStatusSelectClass(select, prev);
                    return;
                }
                const ok = await putBookingStatus(id, 'cancelled');
                if (ok) {
                    select.setAttribute('data-prev', 'cancelled');
                    applyBookingStatusSelectClass(select, 'cancelled');
                } else {
                    select.value = prev;
                    applyBookingStatusSelectClass(select, prev);
                }
            }
        }

        function clearTransactionFilters() {
            document.getElementById('transactionTypeFilter').value = '';
            document.getElementById('transactionStatusFilter').value = '';
            const search = document.getElementById('transactionSearchInput');
            if (search) search.value = '';
            refreshUiSelect(document.getElementById('transactionTypeFilter'));
            setMemberComboboxValue('transactionMemberFilter', '');
            populateTransactionMemberFilter();
            syncTransactionStatusTabsActive();
            syncListFilterFloat();
            loadTransactions(1);
        }

        function renderBookingWeekStrip() {
            const wrap = document.getElementById('bookingWeekStrip');
            if (!wrap) return;
            wrap.innerHTML = roomsCache.map(room => {
                const roomBookings = (bookingsCache || []).filter(b =>
                    b.room_id === room.id && b.status !== 'cancelled'
                ).sort((a, b) => new Date(a.starts_at) - new Date(b.starts_at));
                const rows = roomBookings.length
                    ? roomBookings.map(b => {
                        const forLabel = b.booked_for_name && b.booked_for_name !== b.user?.name
                            ? ` · for ${escapeHtml(b.booked_for_name)}`
                            : '';
                        const when = b.mode === 'page_usage'
                            ? `${formatIstDate(b.starts_at)} · ${Number(b.pages || 0)} pages`
                            : (b.mode === 'full_day' ? formatIstDate(b.starts_at) + ' (Full day)' : formatIstDateTime(b.starts_at));
                        return `<div class="booking-week-item">
                            <span class="ds-cell-primary">${escapeHtml(b.user?.name || 'Member')}</span>${forLabel}
                            <span class="ds-cell-secondary">${when}</span>
                        </div>`;
                    }).join('')
                    : `<div class="booking-week-empty">No active bookings loaded</div>`;
                return `<div class="booking-week-card">
                    <div class="booking-week-card-head">
                        <span class="booking-week-room"><i class="fa-solid fa-door-open" aria-hidden="true"></i> ${escapeHtml(room.name)}</span>
                        ${roomBookings.length ? `<span class="ds-tab-count">${roomBookings.length}</span>` : ''}
                    </div>
                    <div class="booking-week-list">${rows}</div>
                </div>`;
            }).join('');
        }

        function memberCellHtml(b) {
            return BookingList.memberCellHtml(b);
        }

        let bookingsDebounceTimer = null;
        function debounceLoadBookings() {
            clearTimeout(bookingsDebounceTimer);
            bookingsDebounceTimer = setTimeout(() => loadBookings(1), 300);
        }

        /** Highlight the status tab that matches the (hidden) #bookingStatusFilter value. */
        function syncBookingStatusTabsActive() {
            syncKitTabsActive('bookingStatusTabs', 'bookingStatusFilter', 'data-status');
        }

        /** Fill count pills from API `status_counts` (counts respect every filter except status). */
        function renderBookingStatusTabs(counts) {
            syncBookingStatusTabsActive();
            setKitTabCounts('bookingStatusTabs', counts);
        }

        /** Tab click: keep #bookingStatusFilter (and its change handler) as the single source of truth. */
        function setBookingStatusTab(status) {
            const sel = document.getElementById('bookingStatusFilter');
            if (!sel) return;
            sel.value = status || 'active';
            syncBookingStatusTabsActive();
            loadBookings(1);
        }

        async function loadBookings(page = 1) {
            page = Math.max(1, Number(page) || 1);
            currentBookingsPage = page;
            const perPage = document.getElementById('bookingPerPageSelect')?.value || '25';
            const seq = ++listLoadSeq.bookings;
            let url = `${API_BASE}/admin/bookings?page=${page}&per_page=${encodeURIComponent(perPage)}`;
            const roomId = document.getElementById('bookingRoomFilter')?.value;
            const from = document.getElementById('bookingDateFrom')?.value;
            const to = document.getElementById('bookingDateTo')?.value;
            const search = (document.getElementById('bookingSearchInput')?.value || '').trim();
            const status = document.getElementById('bookingStatusFilter')?.value || 'active';
            const { userId, bookedForName } = resolveBookingFilterParams();
            if (roomId) url += `&room_id=${encodeURIComponent(roomId)}`;
            if (userId) url += `&user_id=${encodeURIComponent(userId)}`;
            if (bookedForName) url += `&booked_for_name=${encodeURIComponent(bookedForName)}`;
            if (from) url += `&date_from=${encodeURIComponent(from)}`;
            if (to) url += `&date_to=${encodeURIComponent(to)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;
            url += `&status=${encodeURIComponent(status)}`;

            const tbody = document.getElementById('bookingsTableBody');
            if (tbody) tbody.innerHTML = kitTableStateRow(6, 'Loading bookings…', 'loading');
            syncBookingStatusTabsActive();
            syncListFilterFloat();

            const paginationOff = { barId: 'bookingsPaginationBar', infoId: 'bookingsPaginationInfo', controlsId: 'bookingsPaginationControls', loader: 'loadBookings', result: null };

            try {
                const res = await fetch(url, { headers: await authHeaders() });
                const result = await res.json();
                if (seq !== listLoadSeq.bookings) return;
                if (!res.ok) throw new Error(result.message || 'load failed');
                bookingsCache = result.data || [];
                setListTotalBadge('bookings', result.total ?? bookingsCache.length);
                renderBookingStatusTabs(result.status_counts);

                if (!bookingsCache.length) {
                    if (tbody) tbody.innerHTML = kitTableStateRow(6, 'No bookings found.', 'empty');
                } else {
                    const formatters = {
                        formatDate: formatIstDate,
                        formatDateTime: formatIstDateTime,
                        formatComplimentaryHours: formatComplimentaryHoursLabel,
                    };
                    tbody.innerHTML = bookingsCache.map(b => BookingList.renderRow(b, {
                        role: 'admin',
                        formatters,
                        formatComplimentaryHours: formatComplimentaryHoursLabel,
                    })).join('');
                    initUiSelectsIn(tbody);
                }

                renderBookingWeekStrip();
                renderKitPagination({ ...paginationOff, result });
            } catch (e) {
                showAlert('Failed to load bookings.', 'error');
                if (tbody) tbody.innerHTML = kitTableStateRow(6, 'Could not load bookings.', 'error', `loadBookings(${page})`);
                renderKitPagination(paginationOff);
            }
        }

        function getSelectedBookingMember() {
            const id = document.getElementById('bookingUserId')?.value;
            return membersSelectCache.find(u => String(u.id) === String(id)) || null;
        }

        function onBookingMemberChange() {
            refreshBookingBookedForOptions();
            refreshAdminComplimentaryHint();
        }

        function getSelectedAdminRoom() {
            const roomId = document.getElementById('bookingRoomId')?.value;
            return roomsCache.find(r => String(r.id) === String(roomId)) || null;
        }

        function isAdminPrintingRoom() {
            return getSelectedAdminRoom()?.slug === 'printing';
        }

        function isAdminConferenceComplimentaryEligible() {
            if (isAdminPrintingRoom()) return false;
            const mode = document.getElementById('bookingMode')?.value;
            if (mode !== 'time_slot' && mode !== 'full_day' && mode !== 'recurring') return false;
            return getSelectedAdminRoom()?.slug === 'conference';
        }

        function syncAdminPrintingFormVisibility() {
            const printing = isAdminPrintingRoom();
            const modeField = document.getElementById('bookingModeField');
            const calendarSection = document.getElementById('bookingCalendarSection');
            const pagesField = document.getElementById('bookingPagesField');
            const printingDateField = document.getElementById('bookingPrintingDateField');
            const printingHintWrap = document.getElementById('bookingPrintingCompHintWrap');
            const hintText = document.getElementById('bookingComplimentaryHintText');

            if (modeField) modeField.style.display = printing ? 'none' : '';
            if (calendarSection) calendarSection.style.display = printing ? 'none' : '';
            if (pagesField) pagesField.style.display = printing ? '' : 'none';
            if (printingDateField) printingDateField.style.display = printing ? '' : 'none';
            if (printingHintWrap) printingHintWrap.style.display = printing ? '' : 'none';
            if (hintText) {
                hintText.textContent = printing
                    ? 'Unchecked saves as Extra and does not consume complimentary pages.'
                    : 'Unchecked saves as Extra and does not consume complimentary minutes.';
            }

            if (printing) {
                const dateInput = document.getElementById('bookingDate');
                const printingDate = document.getElementById('bookingPrintingDate');
                if (printingDate && dateInput && !printingDate.value) {
                    printingDate.value = dateInput.value || istTodayYmd();
                    dateInput.value = printingDate.value;
                    adminSelectedDate = printingDate.value;
                }
            }
        }

        function onAdminPrintingDateChange() {
            const printingDate = document.getElementById('bookingPrintingDate')?.value;
            const dateInput = document.getElementById('bookingDate');
            if (dateInput) dateInput.value = printingDate || '';
            adminSelectedDate = printingDate || '';
            if (printingDate) adminSelectedDates = [printingDate];
            refreshAdminComplimentaryHint();
        }

        function adminBookingDurationMinutes() {
            const mode = document.getElementById('bookingMode')?.value;
            if (mode === 'full_day') return 24 * 60;
            const range = adminSelectedRangeValid();
            if (!range.ok) return null;
            return adminTimeToMinutes(range.endHm) - adminTimeToMinutes(range.startHm);
        }

        function onBookingComplimentaryToggle() {
            const compCb = document.getElementById('bookingIsComplimentary');
            if (compCb) compCb.dataset.userTouched = '1';
            refreshAdminComplimentaryHint();
        }

        function applyAdminSubmitDisabled() {
            const submitBtn = document.getElementById('bookingSubmitBtn');
            if (!submitBtn) return;
            const availabilityBlocked = submitBtn.dataset.availBlocked === '1';
            submitBtn.disabled = availabilityBlocked;
        }

        async function refreshAdminComplimentaryHint() {
            const hint = document.getElementById('bookingComplimentaryHint');
            const printingHint = document.getElementById('bookingPrintingComplimentaryHint');
            const compField = document.getElementById('bookingComplimentaryField');
            const compCb = document.getElementById('bookingIsComplimentary');
            adminComplimentaryRemaining = null;
            adminComplimentaryBlocked = false;
            adminPrintingComplimentaryRemaining = null;

            if (hint) {
                hint.style.display = 'none';
                hint.textContent = '';
                hint.classList.remove('is-ok', 'is-warn', 'is-error');
            }
            if (printingHint) {
                printingHint.style.display = 'none';
                printingHint.textContent = '';
                printingHint.classList.remove('is-ok', 'is-warn', 'is-error');
            }
            if (compField) compField.style.display = 'none';

            if (isAdminPrintingRoom()) {
                if (compField) compField.style.display = '';
                const userId = document.getElementById('bookingUserId')?.value;
                const date = document.getElementById('bookingPrintingDate')?.value
                    || document.getElementById('bookingDate')?.value;
                const editingId = document.getElementById('bookingId')?.value;
                const pages = Number(document.getElementById('bookingPages')?.value || 0);
                if (!userId || !date) {
                    applyAdminSubmitDisabled();
                    return;
                }
                try {
                    let url = `${API_BASE}/admin/bookings/printing-complimentary?user_id=${encodeURIComponent(userId)}&date=${encodeURIComponent(date)}`;
                    if (editingId) url += `&exclude_booking_id=${encodeURIComponent(editingId)}`;
                    const res = await fetch(url, { headers: await authHeaders() });
                    const data = await res.json();
                    const info = data.data || {};
                    adminPrintingComplimentaryRemaining = Number(info.remaining_pages ?? 0);
                } catch {
                    adminPrintingComplimentaryRemaining = null;
                }
                if (compCb && !editingId && compCb.dataset.userTouched !== '1' && adminPrintingComplimentaryRemaining !== null) {
                    compCb.checked = adminPrintingComplimentaryRemaining > 0;
                }
                if (printingHint && adminPrintingComplimentaryRemaining !== null) {
                    const wantComplimentary = !!compCb?.checked;
                    const willUse = (wantComplimentary && pages > 0)
                        ? Math.min(pages, adminPrintingComplimentaryRemaining)
                        : 0;
                    printingHint.textContent = `Complimentary left: ${adminPrintingComplimentaryRemaining}p; this log will use up to ${willUse}p free`;
                    printingHint.classList.add(willUse > 0 ? 'is-ok' : (adminPrintingComplimentaryRemaining <= 0 ? 'is-error' : 'is-warn'));
                    printingHint.style.display = 'block';
                }
                applyAdminSubmitDisabled();
                return;
            }

            if (!isAdminConferenceComplimentaryEligible()) {
                applyAdminSubmitDisabled();
                return;
            }

            if (compField) compField.style.display = '';

            const userId = document.getElementById('bookingUserId')?.value;
            const date = document.getElementById('bookingDate')?.value;
            const editingId = document.getElementById('bookingId')?.value;
            if (!userId || !date) {
                applyAdminSubmitDisabled();
                return;
            }

            try {
                let url = `${API_BASE}/admin/bookings/complimentary?user_id=${encodeURIComponent(userId)}&date=${encodeURIComponent(date)}`;
                if (editingId) url += `&exclude_booking_id=${encodeURIComponent(editingId)}`;
                const res = await fetch(url, { headers: await authHeaders() });
                const data = await res.json();
                const info = data.data || {};
                adminComplimentaryRemaining = Number(info.remaining_minutes ?? 0);
            } catch {
                adminComplimentaryRemaining = null;
            }

            const duration = adminBookingDurationMinutes();
            const dateCount = (!editingId && isAdminTimeSlotUiMode() && adminSelectedDates.length > 1)
                ? adminSelectedDates.length
                : 1;
            if (compCb && !editingId && compCb.dataset.userTouched !== '1' && adminComplimentaryRemaining !== null) {
                // Default checked when pool has minutes left AND duration ≥ 2h (full day counts).
                const durationOk = duration === null ? false : duration >= 120;
                compCb.checked = adminComplimentaryRemaining > 0 && durationOk;
            }

            if (hint && adminComplimentaryRemaining !== null) {
                const leftLabel = formatComplimentaryHoursLabel(adminComplimentaryRemaining);
                const wantComplimentary = !!compCb?.checked;
                const totalDuration = (duration !== null) ? duration * dateCount : null;
                const willUse = (wantComplimentary && totalDuration !== null)
                    ? Math.min(totalDuration, adminComplimentaryRemaining)
                    : 0;
                const useLabel = formatComplimentaryHoursLabel(willUse);
                const datesLabel = dateCount > 1 ? ` across ${dateCount} dates` : '';
                hint.textContent = `Complimentary left: ${leftLabel}; this booking${datesLabel} will use up to ${useLabel} free`;
                hint.classList.remove('is-ok', 'is-warn', 'is-error');
                hint.classList.add(willUse > 0 ? 'is-ok' : (adminComplimentaryRemaining <= 0 ? 'is-error' : 'is-warn'));
                hint.style.display = 'block';
            }

            applyAdminSubmitDisabled();
        }

        function refreshBookingBookedForOptions(selectedMemberId = null, selectedName = null) {
            const field = document.getElementById('bookingBookedForField');
            const select = document.getElementById('bookingBookedFor');
            const member = getSelectedBookingMember();
            if (!field || !select) return;

            if (!member || member.account_type !== 'business') {
                field.style.display = 'none';
                select.innerHTML = '';
                clearBookingFieldError('bookingBookedFor');
                return;
            }

            field.style.display = '';
            field.style.gridColumn = '1 / -1';
            const team = parseCompanyMembers(member);
            let html = placeholderOptionHtml('Booked for');
            team.forEach((m) => {
                const name = (m && m.name) ? m.name : `Member ${m.id}`;
                html += `<option value="${m.id}">${escapeHtml(name)}</option>`;
            });
            select.innerHTML = html;

            if (selectedMemberId !== null && selectedMemberId !== undefined && selectedMemberId !== '') {
                select.value = String(selectedMemberId);
            } else if (selectedName && selectedName === member.name) {
                select.value = '';
            } else if (selectedName) {
                const match = team.find(m => m && m.name === selectedName);
                if (match) select.value = String(match.id);
            }
            syncBookingSelectEmptyState(select);
        }

        function getBookingBookedForPayload() {
            const member = getSelectedBookingMember();
            if (!member || member.account_type !== 'business') {
                return { booked_for_name: member?.name || null, team_member_id: null };
            }
            const select = document.getElementById('bookingBookedFor');
            const val = select?.value;
            if (val === '' || val === null || val === undefined) {
                return { booked_for_name: member.name, team_member_id: null };
            }
            const team = parseCompanyMembers(member);
            const teamMember = team.find(m => String(m.id) === String(val));
            const name = teamMember?.name || null;
            return { booked_for_name: name, team_member_id: Number(val) };
        }

        function isAdminTimeSlotUiMode(mode = null) {
            const m = mode || document.getElementById('bookingMode')?.value;
            return m === 'time_slot' || m === 'recurring';
        }

        function isAdminMultiDateMode() {
            const editingId = document.getElementById('bookingId')?.value;
            return !editingId && isAdminTimeSlotUiMode() && !isAdminPrintingRoom();
        }

        function syncAdminBookingDateInput() {
            const dateInput = document.getElementById('bookingDate');
            if (dateInput) dateInput.value = adminSelectedDate || '';
        }

        function updateAdminMultiHelpersVisibility() {
            const helpers = document.getElementById('adminCalMultiHelpers');
            const cal = document.getElementById('adminCalContainer');
            if (!helpers) return;
            const show = isAdminMultiDateMode();
            helpers.style.display = show ? 'flex' : 'none';
            if (cal) cal.classList.toggle('cal-picker-with-helpers', show);
            if (show) {
                syncAdminRecurrenceWeekdayFromSelectedDate();
                adminSyncRecurrenceControls();
                if (typeof initUiSelectsIn === 'function') {
                    initUiSelectsIn(helpers);
                }
                ['adminDateSelectPreset', 'adminRecurrenceFrequency', 'adminRecurrenceWeekday'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el && typeof refreshUiSelect === 'function') refreshUiSelect(el);
                });
            }
        }

        function setAdminRecurrenceHint(message) {
            const el = document.getElementById('adminRecurrenceHint');
            if (!el) return;
            if (message) {
                el.textContent = message;
                el.style.display = 'block';
            } else {
                el.textContent = '';
                el.style.display = 'none';
            }
        }

        /** Sync weekday dropdown from selected date (no visible "From …" hint). */
        function syncAdminRecurrenceWeekdayFromSelectedDate() {
            const dateStr = adminSelectedDate;
            if (!dateStr) return;
            const parts = dateStr.split('-').map(Number);
            const dateObj = new Date(parts[0], parts[1] - 1, parts[2]);
            const weekdaySelect = document.getElementById('adminRecurrenceWeekday');
            if (weekdaySelect) {
                const jsDay = dateObj.getDay();
                if (jsDay >= 1 && jsDay <= 6) {
                    weekdaySelect.value = String(jsDay);
                }
            }
        }

        function adminSyncRecurrenceControls() {
            const freq = document.getElementById('adminRecurrenceFrequency')?.value || 'weekly';
            const weekdayEl = document.getElementById('adminRecurrenceWeekday');
            const countEl = document.getElementById('adminRecurrenceCount');
            const countLabel = document.getElementById('adminRecurrenceCountLabel');
            const caps = { weekly: 26, monthly: 12, yearly: 5 };
            const units = { weekly: 'weeks', monthly: 'months', yearly: 'years' };
            const unitTitles = {
                weekly: 'Number of weeks',
                monthly: 'Number of months',
                yearly: 'Number of years',
            };
            const max = caps[freq] || 26;
            const unit = units[freq] || 'weeks';
            const unitTitle = unitTitles[freq] || 'Number of weeks';
            if (weekdayEl) {
                const weekdayHost = weekdayEl.closest('.ui-select') || weekdayEl;
                weekdayHost.style.display = freq === 'weekly' ? '' : 'none';
            }
            if (countLabel) {
                countLabel.textContent = unit;
            }
            if (countEl) {
                countEl.max = String(max);
                let val = Number(countEl.value || 1);
                if (!Number.isFinite(val) || val < 1) val = 1;
                if (val > max) val = max;
                countEl.value = String(val);
                countEl.title = unitTitle;
                countEl.setAttribute('aria-label', unitTitle);
            }
        }

        function adminOnRecurrenceFrequencyChange() {
            adminSyncRecurrenceControls();
            adminApplyRecurrencePattern();
        }

        function adminOnRecurrenceWeekdayChange() {
            const freq = document.getElementById('adminRecurrenceFrequency')?.value || 'weekly';
            if (freq === 'weekly') {
                adminApplyRecurrencePattern();
            }
        }

        let adminRecurrenceCountTimer = null;
        function adminOnRecurrenceCountInput() {
            clearTimeout(adminRecurrenceCountTimer);
            adminRecurrenceCountTimer = setTimeout(() => {
                adminSyncRecurrenceControls();
                adminApplyRecurrencePattern();
            }, 300);
        }

        function adminBusyForDateFromCache(dateStr) {
            const roomId = document.getElementById('bookingRoomId')?.value;
            if (!roomId || !dateStr) return [];
            const monthStr = dateStr.slice(0, 7);
            const cacheKey = `${roomId}:${monthStr}`;
            return adminMonthCache[cacheKey]?.[dateStr] || [];
        }

        async function ensureAdminMonthsForDates(dates) {
            const roomId = document.getElementById('bookingRoomId')?.value;
            if (!roomId) return;
            const months = [...new Set((dates || []).filter(Boolean).map(d => d.slice(0, 7)))];
            await Promise.all(months.map(m => fetchAdminMonthAvailability(roomId, m)));
        }

        function adminDateSelectable(dateStr, monthDates = null) {
            const todayStr = istTodayYmd();
            if (!dateStr || dateStr < todayStr) return false;
            const parts = dateStr.split('-').map(Number);
            const cellDate = new Date(parts[0], parts[1] - 1, parts[2]);
            if (cellDate.getDay() === 0) return false;
            const busyList = monthDates
                ? (monthDates[dateStr] || [])
                : adminBusyForDateFromCache(dateStr);
            if (isAdminDayFullyCovered(busyList)) return false;
            return true;
        }

        async function adminClearSelectedDates() {
            if (!isAdminMultiDateMode()) return;
            const keep = adminSelectedDate && adminDateSelectable(adminSelectedDate)
                ? adminSelectedDate
                : istTodayYmd();
            adminSelectedDates = adminDateSelectable(keep) ? [keep] : [];
            adminSelectedDate = adminSelectedDates[0] || keep;
            setAdminRecurrenceHint('');
            adminResetDateSelectPreset();
            syncAdminBookingDateInput();
            syncAdminRecurrenceWeekdayFromSelectedDate();
            adminSelectedStartSlot = null;
            adminSelectedEndSlot = null;
            await refreshAdminBookingAvailability();
            await renderAdminCalendar();
            await refreshAdminComplimentaryHint();
        }

        async function adminApplyRecurrencePattern() {
            if (!isAdminMultiDateMode()) return;
            const freq = document.getElementById('adminRecurrenceFrequency')?.value || 'weekly';
            let count = Number(document.getElementById('adminRecurrenceCount')?.value || 1);
            if (!Number.isFinite(count) || count < 1) count = 1;
            const caps = { weekly: 26, monthly: 12, yearly: 5 };
            const maxCount = caps[freq] || 26;
            if (count > maxCount) count = maxCount;

            const todayStr = istTodayYmd();
            const anchor = adminSelectedDate && adminSelectedDate >= todayStr
                ? adminSelectedDate
                : todayStr;

            let candidates = [];
            if (freq === 'monthly') {
                candidates = BookingCalendar.buildMonthlyDates(anchor, count);
            } else if (freq === 'yearly') {
                candidates = BookingCalendar.buildYearlyDates(anchor, count);
            } else {
                const weekday = Number(document.getElementById('adminRecurrenceWeekday')?.value || 1);
                candidates = BookingCalendar.buildWeeklyDates(anchor, weekday, count);
            }

            await ensureAdminMonthsForDates(candidates);
            const selectable = candidates.filter(dateStr => adminDateSelectable(dateStr));
            const capped = BookingCalendar.capBulkDates(selectable);
            adminSelectedDates = capped.dates;
            if (!capped.dates.length) {
                setAdminRecurrenceHint('No selectable dates in that pattern (past, Sunday, or fully booked).');
            } else {
                setAdminRecurrenceHint('');
            }

            if (capped.dates.length) {
                adminSelectedDate = capped.dates[0];
            } else if (!adminSelectedDates.includes(adminSelectedDate)) {
                adminSelectedDate = adminSelectedDates[0] || adminSelectedDate;
            }
            syncAdminBookingDateInput();
            syncAdminRecurrenceWeekdayFromSelectedDate();
            adminSelectedStartSlot = null;
            adminSelectedEndSlot = null;
            await refreshAdminBookingAvailability();
            await renderAdminCalendar();
            await refreshAdminComplimentaryHint();
        }

        function adminResetDateSelectPreset() {
            const sel = document.getElementById('adminDateSelectPreset');
            if (!sel) return;
            const emptyOpt = sel.querySelector('option[value=""]');
            if (emptyOpt) {
                emptyOpt.disabled = false;
                sel.value = '';
                emptyOpt.disabled = true;
            } else {
                sel.value = '';
            }
            syncSelectEmptyState(sel);
        }

        function adminOnDateSelectPresetChange() {
            adminApplyDateSelectPreset();
        }

        /** Visible-month Mon–Sat selectable days (former Select Mon–Sat). */
        async function adminBuildSelectAllMonthDates() {
            const roomId = document.getElementById('bookingRoomId')?.value;
            const monthStr = `${adminCalYear}-${String(adminCalMonth + 1).padStart(2, '0')}`;
            let monthDates = {};
            if (roomId) {
                monthDates = await fetchAdminMonthAvailability(roomId, monthStr);
            }
            const daysInMonth = new Date(adminCalYear, adminCalMonth + 1, 0).getDate();
            const selected = [];
            for (let d = 1; d <= daysInMonth; d++) {
                const dateStr = `${adminCalYear}-${String(adminCalMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                if (adminDateSelectable(dateStr, monthDates)) {
                    selected.push(dateStr);
                }
            }
            return selected;
        }

        async function adminApplyDateSelectPreset() {
            if (!isAdminMultiDateMode()) return;
            const preset = document.getElementById('adminDateSelectPreset')?.value;
            if (!preset) return;

            const todayStr = istTodayYmd();
            const anchor = adminSelectedDate && adminSelectedDate >= todayStr
                ? adminSelectedDate
                : todayStr;

            let selectable = [];
            if (preset === 'all') {
                selectable = await adminBuildSelectAllMonthDates();
            } else {
                const candidates = BookingCalendar.buildRestOfPeriodDates(anchor, preset);
                await ensureAdminMonthsForDates(candidates);
                selectable = candidates.filter(dateStr => adminDateSelectable(dateStr));
            }

            const capped = BookingCalendar.capBulkDates(selectable);
            adminSelectedDates = capped.dates;
            if (!capped.dates.length) {
                setAdminRecurrenceHint('No selectable dates in that pattern (past, Sunday, or fully booked).');
            } else {
                setAdminRecurrenceHint('');
            }

            if (capped.dates.length) {
                if (preset === 'all') {
                    if (!capped.dates.includes(adminSelectedDate)) {
                        adminSelectedDate = capped.dates[0];
                    }
                } else {
                    adminSelectedDate = capped.dates.includes(anchor) ? anchor : capped.dates[0];
                }
            } else if (!adminSelectedDates.includes(adminSelectedDate)) {
                adminSelectedDate = adminSelectedDates[0] || adminSelectedDate;
            }

            // Keep selected preset label (Year / Month / …) visible on the closed trigger.
            const presetSel = document.getElementById('adminDateSelectPreset');
            if (presetSel) syncSelectEmptyState(presetSel);

            syncAdminBookingDateInput();
            syncAdminRecurrenceWeekdayFromSelectedDate();
            adminSelectedStartSlot = null;
            adminSelectedEndSlot = null;
            await refreshAdminBookingAvailability();
            await renderAdminCalendar();
            await refreshAdminComplimentaryHint();
        }

        async function refreshAdminBookingAvailability() {
            const hint = document.getElementById('bookingAvailabilityHint');
            const submitBtn = document.getElementById('bookingSubmitBtn');
            const roomId = document.getElementById('bookingRoomId')?.value;
            const mode = document.getElementById('bookingMode')?.value;
            const editingId = document.getElementById('bookingId')?.value;
            const date = adminSelectedDate || document.getElementById('bookingDate')?.value;
            if (!hint) return;

            adminBusyRanges = [];
            hint.style.display = 'none';
            hint.textContent = '';
            if (submitBtn) {
                submitBtn.dataset.availBlocked = '0';
            }

            const checkDates = (isAdminMultiDateMode() && adminSelectedDates.length)
                ? [...new Set(adminSelectedDates)].sort()
                : (date ? [date] : []);

            if (!roomId || !checkDates.length) {
                if (isAdminMultiDateMode() && !checkDates.length) {
                    if (submitBtn) submitBtn.dataset.availBlocked = '1';
                    hint.textContent = 'Select at least one date.';
                    hint.style.display = 'block';
                }
                applyAdminSubmitDisabled();
                return;
            }

            try {
                let url = `${API_BASE}/admin/bookings/availability?room_id=${encodeURIComponent(roomId)}&date=${encodeURIComponent(date)}`;
                if (editingId) {
                    url += `&exclude_booking_id=${encodeURIComponent(editingId)}`;
                }
                const res = await fetch(url, {
                    headers: await authHeaders()
                });
                const data = await res.json();
                adminBusyRanges = data.data || [];
            } catch {
                adminBusyRanges = [];
            }

            await ensureAdminMonthsForDates(checkDates);
            renderAdminTimeSlots();

            const labels = [];
            let availBlocked = false;
            if (adminBusyRanges.length && checkDates.length === 1) {
                labels.push('Already booked: ' + formatAdminBusyLabels(adminBusyRanges).join('; '));
            }

            if (mode === 'full_day') {
                if (adminBusyDayOccupied(date)) {
                    availBlocked = true;
                    labels.push('Selected date overlaps an existing booking.');
                }
            } else {
                const range = adminSelectedRangeValid();
                if (!range.ok) {
                    if (range.reason !== 'missing') availBlocked = true;
                    if (range.reason === 'order' || range.reason === 'duration') {
                        labels.push('End time must be at least 5 minutes after start.');
                    } else if (range.reason === 'align') {
                        labels.push('Times must use 5-minute steps.');
                    } else if (range.reason === 'hours') {
                        labels.push('Times must be within 10:00–20:00.');
                    }
                } else {
                    const conflictDates = [];
                    for (const d of checkDates) {
                        const busy = (d === date) ? adminBusyRanges : adminBusyForDateFromCache(d);
                        if (adminSlotConflicts(d, range.startHm, range.endHm, busy)) {
                            conflictDates.push(d);
                        }
                    }
                    if (conflictDates.length) {
                        availBlocked = true;
                        labels.push(
                            conflictDates.length === 1
                                ? 'Selected time overlaps an existing booking.'
                                : `Selected time overlaps on: ${conflictDates.join(', ')}.`
                        );
                    }
                }
            }

            if (submitBtn) submitBtn.dataset.availBlocked = availBlocked ? '1' : '0';
            applyAdminSubmitDisabled();

            if (labels.length) {
                hint.textContent = labels.join(' · ');
                hint.style.display = 'block';
            }
        }

        const adminBookingCal = BookingCalendar.create({
            prefix: 'admin',
            registerGlobals: false,
            dateInputId: 'bookingDate',
            startTimeInputId: 'bookingStartTime',
            endTimeInputId: 'bookingEndTime',
            getRoomId: () => document.getElementById('bookingRoomId')?.value,
            getMode: () => document.getElementById('bookingMode')?.value,
            isMultiSelect: () => isAdminMultiDateMode(),
            isDateSelectable: (dateStr) => {
                const todayStr = istTodayYmd();
                if (!dateStr || dateStr < todayStr) return false;
                const parts = dateStr.split('-').map(Number);
                const cellDate = new Date(parts[0], parts[1] - 1, parts[2]);
                if (cellDate.getDay() === 0) return false;
                const busyList = adminBookingCal.busyForDateFromCache(dateStr);
                if (BookingCalendar.isDayFullyCovered(busyList)) return false;
                return true;
            },
            slotConflicts: (dateStr, startHm, endHm) => adminSlotConflicts(dateStr, startHm, endHm),
            onBulkCapHint: (capped) => {
                if (!capped || !capped.dates || !capped.dates.length) {
                    setAdminRecurrenceHint('');
                    return;
                }
                setAdminRecurrenceHint('');
            },
            fetchMonth: async (roomId, monthStr) => {
                const editingId = document.getElementById('bookingId')?.value;
                let url = `${API_BASE}/admin/bookings/month-availability?room_id=${encodeURIComponent(roomId)}&month=${encodeURIComponent(monthStr)}`;
                if (editingId) url += `&exclude_booking_id=${encodeURIComponent(editingId)}`;
                try {
                    const res = await fetch(url, { headers: await authHeaders() });
                    const data = await res.json();
                    return data.data?.dates || {};
                } catch {
                    return {};
                }
            },
            onChange: async () => {
                pullAdminCalState();
                syncAdminBookingDateInput();
                syncAdminRecurrenceWeekdayFromSelectedDate();
                await refreshAdminBookingAvailability();
                await refreshAdminComplimentaryHint();
            },
        });

        let adminCalYear = adminBookingCal.year;
        let adminCalMonth = adminBookingCal.month;
        let adminSelectedDate = adminBookingCal.selectedDate;
        let adminSelectedDates = adminBookingCal.selectedDates;
        let adminSelectedStartSlot = adminBookingCal.selectedStartSlot;
        let adminSelectedEndSlot = adminBookingCal.selectedEndSlot;
        let adminSlotStepMinutes = adminBookingCal.slotStepMinutes;
        let adminMonthCache = adminBookingCal.monthCache;

        function pullAdminCalState() {
            adminCalYear = adminBookingCal.year;
            adminCalMonth = adminBookingCal.month;
            adminSelectedDate = adminBookingCal.selectedDate;
            adminSelectedDates = adminBookingCal.selectedDates;
            adminSelectedStartSlot = adminBookingCal.selectedStartSlot;
            adminSelectedEndSlot = adminBookingCal.selectedEndSlot;
            adminSlotStepMinutes = adminBookingCal.slotStepMinutes;
            adminMonthCache = adminBookingCal.monthCache;
        }

        function pushAdminCalState() {
            adminBookingCal.year = adminCalYear;
            adminBookingCal.month = adminCalMonth;
            adminBookingCal.selectedDate = adminSelectedDate;
            adminBookingCal.selectedDates = adminSelectedDates;
            adminBookingCal.selectedStartSlot = adminSelectedStartSlot;
            adminBookingCal.selectedEndSlot = adminSelectedEndSlot;
            adminBookingCal.slotStepMinutes = adminSlotStepMinutes;
            adminBookingCal.monthCache = adminMonthCache;
        }

        function clearAdminMonthCache() {
            adminBookingCal.clearMonthCache();
            adminMonthCache = adminBookingCal.monthCache;
        }

        function setAdminSlotStep(step) {
            pushAdminCalState();
            return adminBookingCal.setSlotStep(step);
        }

        async function fetchAdminMonthAvailability(roomId, monthStr) {
            pushAdminCalState();
            const dates = await adminBookingCal.fetchMonthAvailability(roomId, monthStr);
            pullAdminCalState();
            return dates;
        }

        function isAdminDayFullyCovered(busyList) {
            return BookingCalendar.isDayFullyCovered(busyList);
        }

        async function renderAdminCalendar() {
            pushAdminCalState();
            await adminBookingCal.render();
            pullAdminCalState();
        }

        function navAdminCalendar(delta) {
            pushAdminCalState();
            return adminBookingCal.nav(delta).then(pullAdminCalState);
        }

        async function selectAdminCalDate(dateStr, clickEvent) {
            pushAdminCalState();
            await adminBookingCal.selectDate(dateStr, clickEvent);
            pullAdminCalState();
        }

        function renderAdminTimeSlots() {
            pushAdminCalState();
            adminBookingCal.renderTimeSlots();
            pullAdminCalState();
        }

        function formatSlotRange(slotStart, slotEnd) {
            const [h1, m1] = slotStart.split(':').map(Number);
            const [h2, m2] = slotEnd.split(':').map(Number);
            const ampm1 = h1 >= 12 ? 'PM' : 'AM';
            const ampm2 = h2 >= 12 ? 'PM' : 'AM';
            const h1_12 = h1 % 12 === 0 ? 12 : h1 % 12;
            const h2_12 = h2 % 12 === 0 ? 12 : h2 % 12;
            const time1Str = `${h1_12}:${String(m1).padStart(2, '0')}`;
            const time2Str = `${h2_12}:${String(m2).padStart(2, '0')}`;
            if (ampm1 === ampm2) {
                return `${time1Str} - ${time2Str} ${ampm2}`;
            }
            return `${time1Str} ${ampm1} - ${time2Str} ${ampm2}`;
        }

        function format12HourSlot(hm) {
            return BookingCalendar.format12HourSlot(hm);
        }

        function adminAddMinutes(hm, mins) {
            return BookingCalendar.addMinutes(hm, mins);
        }

        function selectAdminSlot(slotTime) {
            pushAdminCalState();
            return Promise.resolve(adminBookingCal.selectSlot(slotTime)).then(pullAdminCalState);
        }

        async function onAdminRoomOrModeChange() {
            clearAdminMonthCache();
            syncAdminPrintingFormVisibility();
            if (isAdminPrintingRoom()) {
                const submitBtn = document.getElementById('bookingSubmitBtn');
                if (submitBtn) submitBtn.dataset.availBlocked = '0';
                const dateInput = document.getElementById('bookingDate');
                const printingDate = document.getElementById('bookingPrintingDate');
                if (printingDate && dateInput) {
                    if (!printingDate.value) printingDate.value = dateInput.value || istTodayYmd();
                    dateInput.value = printingDate.value;
                    adminSelectedDate = printingDate.value;
                    adminSelectedDates = [printingDate.value];
                }
                updateAdminMultiHelpersVisibility();
                await refreshAdminComplimentaryHint();
                return;
            }
            toggleBookingModeFields();
            const mode = document.getElementById('bookingMode')?.value;
            if (mode === 'full_day') {
                if (adminSelectedDate) {
                    adminSelectedDates = [adminSelectedDate];
                }
            } else if (!adminSelectedDates.length && adminSelectedDate) {
                adminSelectedDates = [adminSelectedDate];
            }
            syncAdminBookingDateInput();
            updateAdminMultiHelpersVisibility();
            pushAdminCalState();
            await refreshAdminBookingAvailability();
            await renderAdminCalendar();
            await refreshAdminComplimentaryHint();
        }

        function toggleBookingModeFields() {
            pushAdminCalState();
            adminBookingCal.toggleModeViews();
            updateAdminMultiHelpersVisibility();
        }

        async function fetchBookingById(id) {
            try {
                const res = await fetch(`${API_BASE}/admin/bookings/${id}`, { headers: await authHeaders() });
                if (!res.ok) return null;
                const data = await res.json();
                return data.data || null;
            } catch {
                return null;
            }
        }

        function clearBookingFieldError(fieldId) {
            clearFormFieldError('.booking-form-page', fieldId);
        }

        function setBookingFieldError(fieldId, message) {
            setFormFieldError('.booking-form-page', fieldId, message);
        }

        function clearAllBookingFieldErrors() {
            clearAllFormFieldErrors('.booking-form-page');
        }

        function validateBookingFormFields() {
            clearAllBookingFieldErrors();
            let ok = true;
            const userId = document.getElementById('bookingUserId')?.value;
            const roomId = document.getElementById('bookingRoomId')?.value;
            const mode = document.getElementById('bookingMode')?.value;
            const date = document.getElementById('bookingDate')?.value;
            const bookedForField = document.getElementById('bookingBookedForField');
            const printing = isAdminPrintingRoom();

            if (!userId) {
                setBookingFieldError('bookingUserId', 'Please select a member.');
                ok = false;
            }
            if (!roomId) {
                setBookingFieldError('bookingRoomId', 'Please select a room.');
                ok = false;
            }
            if (!printing && !mode) {
                setBookingFieldError('bookingMode', 'Please select a mode.');
                ok = false;
            }
            if (printing) {
                const pages = Number(document.getElementById('bookingPages')?.value);
                const printingDate = document.getElementById('bookingPrintingDate')?.value;
                if (!Number.isFinite(pages) || pages < 1) {
                    setBookingFieldError('bookingPages', 'Enter at least 1 page.');
                    ok = false;
                }
                if (!printingDate) {
                    setBookingFieldError('bookingPrintingDate', 'Please select a date.');
                    ok = false;
                }
            }
            if (bookedForField && bookedForField.style.display !== 'none') {
                const bookedFor = document.getElementById('bookingBookedFor');
                if (!bookedFor || bookedFor.options.length === 0) {
                    setBookingFieldError('bookingBookedFor', 'Please select who this is booked for.');
                    ok = false;
                }
            }

            if (!ok) return false;
            if (printing) return true;

            if (!idIsEditingBooking() && isAdminTimeSlotUiMode(mode) && (!adminSelectedDates.length && !date)) {
                const err = document.getElementById('bookingFormError');
                err.textContent = 'Please select at least one date.';
                err.style.display = 'block';
                return false;
            }
            if (!date && !adminSelectedDate) {
                const err = document.getElementById('bookingFormError');
                err.textContent = 'Please select a date.';
                err.style.display = 'block';
                return false;
            }
            if (isAdminTimeSlotUiMode(mode)) {
                const range = adminSelectedRangeValid();
                if (!range.ok) {
                    const err = document.getElementById('bookingFormError');
                    err.textContent = range.reason === 'hours'
                        ? 'Times must be within 10:00–20:00.'
                        : range.reason === 'align'
                            ? 'Times must use 5-minute steps.'
                            : 'Please choose a valid start and end time (at least 5 minutes).';
                    err.style.display = 'block';
                    return false;
                }
            }
            return true;
        }

        function idIsEditingBooking() {
            return !!document.getElementById('bookingId')?.value;
        }

        function isBookingFormPageOpen() {
            return !!document.getElementById('bookingFormPage')?.classList.contains('is-open');
        }

        function hideBookingFormPageUi() {
            const page = document.getElementById('bookingFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showBookingFormPageUi() {
            hideEnquiryFormPageUi();
            hideMemberFormPageUi();
            hideTransactionFormPageUi();
            hideCreateUserFormPageUi();
            hideTeamMemberFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('bookings');
            const page = document.getElementById('bookingFormPage');
            if (page) page.classList.add('is-open');
        }

        function setBookingTimeInput(el, value) {
            if (!el) return;
            if (window.UiTimePicker) {
                try {
                    UiTimePicker.setValue(el, value || '', { silent: true });
                    return;
                } catch (e) { /* fall through */ }
            }
            el.value = value || '';
        }

        function applyBookingFormDefaults(today, dateInput, startEl, endEl) {
            adminSelectedDate = today;
            adminSelectedDates = [today];
            dateInput.value = today;
            const todayParts = today.split('-');
            adminCalYear = Number(todayParts[0]);
            adminCalMonth = Number(todayParts[1]) - 1;
            adminSelectedStartSlot = null;
            adminSelectedEndSlot = null;
            setBookingTimeInput(startEl, '10:00');
            setBookingTimeInput(endEl, '20:00');
            refreshBookingBookedForOptions();
        }

        function applyBookingToForm(b, dateInput, startEl, endEl) {
            document.getElementById('bookingId').value = b.id;
            setAdminShellFormChrome('Booking', 'Edit Booking');
            populateMemberSelect('bookingUserId', b.user_id);
            document.getElementById('bookingRoomId').value = b.room_id;
            syncBookingSelectEmptyState(document.getElementById('bookingRoomId'));
            document.getElementById('bookingMode').value = b.mode === 'page_usage' ? '' : b.mode;
            syncBookingSelectEmptyState(document.getElementById('bookingMode'));
            document.getElementById('bookingNotes').value = b.notes || '';
            refreshBookingBookedForOptions(b.team_member_id, b.booked_for_name);
            const startParts = toIstDateParts(b.starts_at);
            const endParts = toIstDateParts(b.ends_at);
            adminSelectedDate = startParts.date;
            adminSelectedDates = [startParts.date];
            dateInput.value = startParts.date;
            const printingDate = document.getElementById('bookingPrintingDate');
            if (printingDate) printingDate.value = startParts.date;
            const pagesInput = document.getElementById('bookingPages');
            if (pagesInput) pagesInput.value = b.pages != null ? String(b.pages) : '';
            const dateParts = startParts.date.split('-');
            adminCalYear = Number(dateParts[0]);
            adminCalMonth = Number(dateParts[1]) - 1;
            if (b.mode === 'time_slot') {
                adminSelectedStartSlot = startParts.hm;
                adminSelectedEndSlot = endParts.hm;
                setBookingTimeInput(startEl, startParts.hm);
                setBookingTimeInput(endEl, endParts.hm);
            } else {
                adminSelectedStartSlot = null;
                adminSelectedEndSlot = null;
                setBookingTimeInput(startEl, '10:00');
                setBookingTimeInput(endEl, '20:00');
            }
            syncAdminPrintingFormVisibility();
        }

        async function openBookingFormPage(id = null, opts = {}) {
            const skipPush = opts.skipPush === true;
            showBookingFormPageUi();

            const targetPath = id ? `/bookings/${id}/edit` : '/bookings/new';
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) {
                    history.pushState(null, null, targetPath);
                } else {
                    location.pathname = appUrl(targetPath);
                }
            }

            await loadMembersForSelects();
            if (!roomsCache.length) await loadRoomsForBookingUI();
            populateMemberSelect('bookingUserId');
            document.getElementById('bookingFormError').style.display = 'none';
            document.getElementById('bookingFormError').textContent = '';
            clearAllBookingFieldErrors();
            document.getElementById('bookingForm').reset();
            setBookingMemberComboboxValue('');
            document.getElementById('bookingId').value = '';
            setAdminShellFormChrome('Booking', 'New Booking');
            const dateInput = document.getElementById('bookingDate');
            const startEl = document.getElementById('bookingStartTime');
            const endEl = document.getElementById('bookingEndTime');
            const today = istTodayYmd();
            clearAdminMonthCache();

            let booking = null;
            if (id) {
                booking = bookingsCache.find(x => x.id === id) || null;
                if (!booking) booking = await fetchBookingById(id);
                if (!booking) {
                    showAlert('Booking not found.', 'error');
                    closeBookingFormPage({ skipPush: false });
                    return;
                }
                applyBookingToForm(booking, dateInput, startEl, endEl);
            } else {
                applyBookingFormDefaults(today, dateInput, startEl, endEl);
                document.getElementById('bookingMode').value = 'full_day';
                syncBookingSelectEmptyState(document.getElementById('bookingMode'));
                syncBookingSelectEmptyState(document.getElementById('bookingRoomId'));
                setBookingMemberComboboxValue('');
                const printingDate = document.getElementById('bookingPrintingDate');
                if (printingDate) printingDate.value = today;
                const pagesInput = document.getElementById('bookingPages');
                if (pagesInput) pagesInput.value = '';
            }

            syncAdminPrintingFormVisibility();
            toggleBookingModeFields();
            updateAdminMultiHelpersVisibility();
            const compCb = document.getElementById('bookingIsComplimentary');
            if (compCb) {
                delete compCb.dataset.userTouched;
                if (id && booking) {
                    compCb.checked = !!booking.is_complimentary;
                    if ((booking.room?.slug === 'conference' && (booking.mode === 'time_slot' || booking.mode === 'full_day'))
                        || booking.room?.slug === 'printing') {
                        compCb.dataset.userTouched = '1';
                    }
                } else {
                    compCb.checked = true;
                }
            }
            if (!isAdminPrintingRoom()) {
                await refreshAdminBookingAvailability();
            }
            await refreshAdminComplimentaryHint();
            await renderAdminCalendar();
            initBookingPageUiSelects();
        }

        function closeBookingFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideBookingFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-bookings');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('bookings');

            if (!skipPush && appPath() !== '/bookings') {
                if (history.pushState) {
                    history.pushState(null, null, '/bookings');
                } else {
                    location.pathname = appUrl('/bookings');
                }
            }

            loadRoomsForBookingUI()
                .then(() => loadMembersForSelects())
                .then(() => Promise.all([
                    loadBookings(currentBookingsPage || 1),
                    loadComplimentarySettings(),
                    loadPrintingComplimentarySettings(),
                ]));
        }

        // Back-compat aliases (list/handlers may still reference modal names)
        async function openBookingModal(id = null) {
            return openBookingFormPage(id);
        }

        function closeBookingModal() {
            closeBookingFormPage();
        }

        document.getElementById('bookingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('bookingFormError');
            err.style.display = 'none';
            err.textContent = '';
            if (!validateBookingFormFields()) {
                return;
            }
            if (document.getElementById('bookingSubmitBtn')?.disabled) {
                err.textContent = 'This room is not available for the selected date/slot.';
                err.style.display = 'block';
                return;
            }
            const id = document.getElementById('bookingId').value;
            const printing = isAdminPrintingRoom();
            const mode = document.getElementById('bookingMode').value;
            const date = printing
                ? (document.getElementById('bookingPrintingDate')?.value || document.getElementById('bookingDate').value)
                : document.getElementById('bookingDate').value;
            const bookedFor = getBookingBookedForPayload();
            const storeMode = mode === 'recurring' ? 'time_slot' : mode;
            const multiDates = (!id && !printing && isAdminTimeSlotUiMode(mode) && adminSelectedDates.length >= 2)
                ? [...new Set(adminSelectedDates)].sort()
                : null;

            if (!printing && !id && isAdminTimeSlotUiMode(mode) && (!adminSelectedDates.length && !date)) {
                err.textContent = 'Please select at least one date.';
                err.style.display = 'block';
                return;
            }

            const payload = {
                user_id: Number(document.getElementById('bookingUserId').value),
                room_id: Number(document.getElementById('bookingRoomId').value),
                notes: document.getElementById('bookingNotes').value || null,
                booked_for_name: bookedFor.booked_for_name,
                team_member_id: bookedFor.team_member_id,
            };
            if (isAdminConferenceComplimentaryEligible() || printing) {
                payload.is_complimentary = !!document.getElementById('bookingIsComplimentary')?.checked;
            }

            let url = id ? `${API_BASE}/admin/bookings/${id}` : `${API_BASE}/admin/bookings`;
            let method = id ? 'PUT' : 'POST';

            if (printing) {
                payload.mode = 'page_usage';
                payload.date = date;
                payload.pages = Number(document.getElementById('bookingPages').value);
            } else if (mode === 'full_day') {
                payload.mode = 'full_day';
                payload.date = date;
            } else {
                const range = adminSelectedRangeValid();
                if (!range.ok) {
                    err.textContent = range.reason === 'hours'
                        ? 'Times must be within 10:00–20:00.'
                        : range.reason === 'align'
                            ? 'Times must use 5-minute steps.'
                            : 'Please choose a valid start and end time (at least 5 minutes).';
                    err.style.display = 'block';
                    return;
                }

                if (multiDates) {
                    const conflictDates = [];
                    await ensureAdminMonthsForDates(multiDates);
                    for (const d of multiDates) {
                        const busy = (d === adminSelectedDate) ? adminBusyRanges : adminBusyForDateFromCache(d);
                        if (adminSlotConflicts(d, range.startHm, range.endHm, busy)) {
                            conflictDates.push(d);
                        }
                    }
                    if (conflictDates.length) {
                        err.textContent = `Selected time overlaps on: ${conflictDates.join(', ')}.`;
                        err.style.display = 'block';
                        return;
                    }
                    payload.dates = multiDates;
                    payload.start_time = range.startHm;
                    payload.end_time = range.endHm;
                    url = `${API_BASE}/admin/bookings/bulk`;
                    method = 'POST';
                } else {
                    const singleDate = (adminSelectedDates.length === 1 ? adminSelectedDates[0] : date);
                    if (adminSlotConflicts(singleDate, range.startHm, range.endHm)) {
                        err.textContent = 'Selected time overlaps an existing booking.';
                        err.style.display = 'block';
                        return;
                    }
                    payload.mode = storeMode;
                    payload.starts_at = `${singleDate} ${range.startHm}:00`;
                    payload.ends_at = `${singleDate} ${range.endHm}:00`;
                }
            }

            try {
                const res = await fetch(url, {
                    method,
                    headers: await authHeaders(),
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Failed to save booking.');
                    err.textContent = msg;
                    err.style.display = 'block';
                    return;
                }
                let successMsg = 'Booking created.';
                if (id) {
                    successMsg = 'Booking updated.';
                } else if (multiDates) {
                    const n = Array.isArray(data.data) ? data.data.length : multiDates.length;
                    successMsg = `Created ${n} bookings.`;
                }
                showAlert(successMsg, 'success');
                closeBookingFormPage();
            } catch (ex) {
                err.textContent = 'Server error while saving booking.';
                err.style.display = 'block';
            }
        });

        async function deleteBooking(id) {
            const ok = await showConfirmModal('Delete Booking?', 'This will permanently delete the booking. Linked transactions will be unlinked.');
            if (!ok) return;
            const res = await fetch(`${API_BASE}/admin/bookings/${id}`, {
                method: 'DELETE',
                headers: await authHeaders()
            });
            if (res.ok) {
                showAlert('Booking deleted.', 'success');
                loadBookings(currentBookingsPage);
            } else {
                const data = await res.json();
                showAlert(data.message || 'Failed to delete booking.', 'error');
            }
        }

        function transactionTypeLabel(type) {
            if (type === 'rent') return 'Rent';
            if (type === 'deposit') return 'Deposit';
            return type || '—';
        }

        function transactionTypePillHtml(type) {
            const key = String(type || '').trim().toLowerCase();
            if (!key) return `<span class="ds-cell-muted">—</span>`;
            const label = escapeHtml(transactionTypeLabel(key));
            // Kit LG no-dot chips — colours from admin-ds status tones (.rent brand, .deposit info)
            const known = key === 'rent' || key === 'deposit';
            return `<span class="status-pill${known ? ' ' + escapeHtml(key) : ''}">${label}</span>`;
        }

        function formatTransactionPeriod(d) {
            if (!d?.period_start) return '—';
            const from = formatIstDate(d.period_start);
            if (!d.period_end) return `${from} – open`;
            return `${from} – ${formatIstDate(d.period_end)}`;
        }

        function formatTransactionDate(d) {
            if (!d?.paid_at) return '—';
            return formatIstDate(d.paid_at);
        }

        function formatTransactionAmount(d) {
            const rawAmount = Number(d?.amount ?? 0);
            const taxable = Number.isFinite(rawAmount) && rawAmount >= 0 ? Math.round(rawAmount * 100) / 100 : 0;
            const hasGst = (d?.type === 'rent' || d?.type === 'deposit') && (d?.gst_enabled === true || d?.gst_enabled === 1 || d?.gst_enabled === '1');

            if (!hasGst) {
                return `₹${escapeHtml(taxable.toFixed(2))}`;
            }

            const cgst = Math.round(taxable * 0.09 * 100) / 100;
            const sgst = Math.round(taxable * 0.09 * 100) / 100;
            const gstTotal = Math.round((cgst + sgst) * 100) / 100;
            const totalWithGst = Math.round((taxable + gstTotal) * 100) / 100;

            return `<div class="tx-amount-cell">
                <span class="tx-amount-base">₹${escapeHtml(taxable.toFixed(2))}</span>
                <div class="tx-gst-breakdown">
                    <span class="tx-gst-amount">GST (18%): ₹${escapeHtml(gstTotal.toFixed(2))}</span>
                    <span class="tx-gst-total">Total: ₹${escapeHtml(totalWithGst.toFixed(2))}</span>
                </div>
            </div>`;
        }

        function toDateInputValue(iso) {
            if (!iso) return '';
            const s = String(iso);
            return s.length >= 10 ? s.slice(0, 10) : s;
        }

        function todayDateInputValue() {
            const d = new Date();
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function formatMemberListDate(value) {
            if (!value) return '—';
            const d = new Date(value);
            if (Number.isNaN(d.getTime())) {
                const raw = toDateInputValue(value);
                if (!raw) return '—';
                const parts = raw.split('-');
                if (parts.length === 3) {
                    return new Date(`${raw}T00:00:00`).toLocaleDateString('en-GB', {
                        day: '2-digit', month: 'short', year: 'numeric'
                    });
                }
                return '—';
            }
            return d.toLocaleDateString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
        }

        function setMemberDateInput(id, value, minValue) {
            const el = document.getElementById(id);
            if (!el) return;
            if (minValue) el.min = minValue;
            el.value = value || '';
            syncTransactionDateEmptyState(el);
        }

        function syncMemberLastDateMin(joiningId, lastId) {
            const joining = document.getElementById(joiningId);
            const last = document.getElementById(lastId);
            if (!joining || !last) return;
            const today = todayDateInputValue();
            const joinVal = joining.value || today;
            const minLast = joinVal > today ? joinVal : today;
            last.min = minLast;
            if (last.value && last.value < minLast) {
                last.value = '';
                syncTransactionDateEmptyState(last);
            }
        }

        function resetMemberMembershipFields(prefix, { defaultActive = true } = {}) {
            const today = todayDateInputValue();
            const joiningId = `${prefix}JoiningDate`;
            const lastId = `${prefix}LastDate`;
            const joining = document.getElementById(joiningId);
            if (joining) {
                joining.min = today;
                joining.value = today;
                syncTransactionDateEmptyState(joining);
            }
            syncMemberLastDateMin(joiningId, lastId);
            setMemberDateInput(lastId, '', null);
            const rent = document.getElementById(`${prefix}RentAmount`);
            if (rent) rent.value = '';
            const gst = document.getElementById(`${prefix}AutoRentGst`);
            if (gst) gst.checked = false;
            setMemberStatusValue(`${prefix}Status`, defaultActive ? '1' : '0');
        }

        function syncMemberStatusSwitch(statusEl) {
            if (!statusEl) return;
            const wrap = statusEl.closest('.member-status-switch') || statusEl.closest('.member-gst-status-row');
            if (!wrap) return;
            const btn = wrap.querySelector('.ds-switch-btn');
            const state = wrap.querySelector('[data-status-state]');
            const on = String(statusEl.value) !== '0';
            if (btn) btn.setAttribute('aria-checked', on ? 'true' : 'false');
            if (state) state.textContent = on ? 'Active' : 'Disabled';
        }

        function toggleMemberStatusSwitch(btn) {
            if (!btn || btn.disabled) return;
            const wrap = btn.closest('.member-status-switch');
            const select = wrap?.querySelector('select');
            if (!select) return;
            const on = btn.getAttribute('aria-checked') !== 'true';
            select.value = on ? '1' : '0';
            syncMemberStatusSwitch(select);
        }

        function setMemberStatusValue(statusId, value) {
            const el = document.getElementById(statusId);
            if (!el) return;
            el.value = (value === '0' || value === 0 || value === false) ? '0' : '1';
            if (el.classList.contains('js-ui-select') && typeof refreshUiSelect === 'function') {
                refreshUiSelect(el);
            }
            if (typeof syncSelectEmptyState === 'function') syncSelectEmptyState(el);
            syncMemberStatusSwitch(el);
        }

        function appendMemberMembershipFormData(formData, ids) {
            const joining = document.getElementById(ids.joiningId)?.value || '';
            if (joining) formData.append('joining_date', joining);
            const last = document.getElementById(ids.lastId)?.value || '';
            formData.append('last_date', last);
            const rent = document.getElementById(ids.rentId)?.value;
            if (rent !== undefined && rent !== null && String(rent).trim() !== '') {
                formData.append('rent_amount', String(rent).trim());
            } else {
                formData.append('rent_amount', '');
            }
            formData.append('auto_rent_gst', document.getElementById(ids.gstId)?.checked ? '1' : '0');
            formData.append('is_active', document.getElementById(ids.statusId)?.value === '0' ? '0' : '1');
        }

        function syncTransactionDateEmptyState(input) {
            if (!input) return;
            const wrap = input.closest('.date-field');
            if (wrap) {
                if (input.value) wrap.classList.remove('is-empty');
                else wrap.classList.add('is-empty');
            }
            const floatField = input.closest('[data-float-field]');
            if (floatField) syncFloatFieldEl(floatField);
        }

        function syncAllTransactionDateEmptyStates() {
            ['transactionPaidAt', 'transactionPeriodStart', 'transactionPeriodEnd'].forEach((id) => {
                syncTransactionDateEmptyState(document.getElementById(id));
            });
        }

        function resolveTransactionMember(userId) {
            if (!userId) return null;
            const id = String(userId);
            if (id === TRANSACTION_OTHER_SENTINEL) return null;
            const fromSelect = (typeof membersSelectCache !== 'undefined' && Array.isArray(membersSelectCache))
                ? membersSelectCache.find(u => String(u.id) === id)
                : null;
            if (fromSelect) return fromSelect;
            return (Array.isArray(allMembersCache) ? allMembersCache : []).find(u => String(u.id) === id) || null;
        }

        function syncTransactionBuyerGstinUi() {
            const field = document.getElementById('transactionBuyerGstinField');
            const body = document.getElementById('transactionGstCardBody');
            const input = document.getElementById('transactionBuyerGstin');
            const type = document.getElementById('transactionType')?.value;
            const gstOn = !!document.getElementById('transactionGstEnabled')?.checked;
            const isOther = typeof isTransactionOtherSelected === 'function'
                ? isTransactionOtherSelected()
                : false;
            const show = (type === 'rent' || type === 'deposit') && gstOn;
            if (body) body.classList.toggle('is-open', show);
            if (field) field.style.display = show ? '' : 'none';
            if (!show) {
                if (input) {
                    input.value = '';
                    input.dataset.touched = '';
                    input.dataset.userId = '';
                    input.dataset.original = '';
                    input.dataset.guestOriginal = '';
                }
                return;
            }
            if (!input) return;
            if (isOther) {
                if (!input.dataset.touched || input.dataset.userId !== 'other') {
                    const guestGstin = (input.dataset.guestOriginal || '').trim().toUpperCase();
                    input.value = guestGstin;
                    input.dataset.userId = 'other';
                    input.dataset.touched = '';
                    input.dataset.original = guestGstin;
                }
                return;
            }
            const userId = Number(document.getElementById('transactionUserId')?.value);
            const user = userId ? resolveTransactionMember(userId) : null;
            const memberGstin = (user?.gstin || '').trim().toUpperCase();
            if (!input.dataset.touched || input.dataset.userId !== String(userId || '')) {
                input.value = memberGstin;
                input.dataset.userId = String(userId || '');
                input.dataset.touched = '';
                input.dataset.original = memberGstin;
                input.dataset.guestOriginal = '';
            }
        }

        function syncTransactionPeriodRequirements() {
            const type = document.getElementById('transactionType')?.value;
            const status = document.getElementById('transactionStatus')?.value;
            const startField = document.getElementById('transactionPeriodStartField');
            const endField = document.getElementById('transactionPeriodEndField');
            const startInput = document.getElementById('transactionPeriodStart');
            const endInput = document.getElementById('transactionPeriodEnd');
            const paidAtInput = document.getElementById('transactionPaidAt');
            const gstBlock = document.getElementById('transactionGstBlock');
            const gstCheckbox = document.getElementById('transactionGstEnabled');
            const rent = type === 'rent';
            const invoiceable = type === 'rent' || type === 'deposit';
            const paid = status === 'paid';

            if (startField) startField.style.display = rent ? '' : 'none';
            if (endField) endField.style.display = rent ? '' : 'none';
            if (startInput) {
                startInput.required = false;
                if (!rent) startInput.value = '';
            }
            if (endInput) {
                endInput.required = false;
                if (!rent) endInput.value = '';
            }
            if (paidAtInput) paidAtInput.required = paid;
            if (gstBlock) gstBlock.style.display = invoiceable ? '' : 'none';
            if (!invoiceable && gstCheckbox) gstCheckbox.checked = false;
            syncTransactionBuyerGstinUi();
            syncAllTransactionDateEmptyStates();
            updateTransactionGstPreview();
            syncTransactionInvoiceActions();
        }

        function onTransactionGstEnabledChange() {
            const gstInput = document.getElementById('transactionBuyerGstin');
            if (gstInput) gstInput.dataset.touched = '';
            syncTransactionPeriodRequirements();
        }

        function updateTransactionGstPreview() {
            const preview = document.getElementById('transactionGstPreview');
            if (!preview) return;
            const type = document.getElementById('transactionType')?.value;
            const gstOn = !!document.getElementById('transactionGstEnabled')?.checked;
            const amount = Number(document.getElementById('transactionAmount')?.value);
            if ((type !== 'rent' && type !== 'deposit') || !gstOn || !Number.isFinite(amount) || amount < 0) {
                preview.style.display = 'none';
                preview.innerHTML = '';
                return;
            }
            const taxable = Math.round(amount * 100) / 100;
            const cgst = Math.round(taxable * 0.09 * 100) / 100;
            const sgst = Math.round(taxable * 0.09 * 100) / 100;
            const total = Math.round((taxable + cgst + sgst) * 100) / 100;
            const userId = Number(document.getElementById('transactionUserId')?.value);
            const guestNameEl = document.getElementById('transactionGuestName');
            const guestName = (guestNameEl?.value || '').trim();
            const isOther = typeof isTransactionOtherSelected === 'function'
                ? isTransactionOtherSelected()
                : false;
            const user = userId && !isOther ? resolveTransactionMember(userId) : null;
            const gstinInput = (document.getElementById('transactionBuyerGstin')?.value || '').trim().toUpperCase();
            const memberSearchLabel = (document.getElementById('transactionMemberSearch')?.value || '').trim();
            let desks = 1;
            let billTo = '';
            let b2cHint = '';
            if (isOther) {
                const deskRaw = document.getElementById('transactionGuestDeskCount')?.value;
                const n = parseInt(deskRaw || '1', 10);
                desks = Number.isFinite(n) && n >= 1 ? Math.min(20, n) : 1;
                billTo = guestName || 'Guest';
                b2cHint = gstinInput ? gstinInput : 'B2C';
            } else if (user || userId) {
                if (user && (user.account_type || '') === 'business') {
                    const n = parseInt(user.desk_count || '1', 10);
                    desks = Number.isFinite(n) && n > 0 ? n : 1;
                }
                billTo = (user?.name || memberSearchLabel || 'Member');
                b2cHint = gstinInput ? gstinInput : 'B2C';
            }
            const unitRate = Math.round((taxable / desks) * 100) / 100;
            const billToLine = billTo
                ? `<span class="gst-preview-billto">Bill To: ${escapeHtml(billTo)} · ${escapeHtml(b2cHint)}</span>`
                : '';
            preview.style.display = 'block';
            preview.innerHTML = `<strong>GST preview (18%)</strong>${billToLine}<span class="gst-preview-metrics">Desks: ${desks} · Unit rate: ₹${unitRate.toFixed(2)} · Taxable: ₹${taxable.toFixed(2)} · CGST 9%: ₹${cgst.toFixed(2)} · SGST 9%: ₹${sgst.toFixed(2)} · <strong class="gst-preview-total">Total: ₹${total.toFixed(2)}</strong></span>`;
        }

        function syncTransactionInvoiceActions() {
            const wrap = document.getElementById('transactionInvoiceActions');
            const dlBtn = document.getElementById('transactionDownloadInvoiceBtn');
            const numEl = document.getElementById('transactionInvoiceNumber');
            const id = document.getElementById('transactionId')?.value;
            const type = document.getElementById('transactionType')?.value;
            const d = id ? transactionsCache.find(x => String(x.id) === String(id)) : null;
            const hasInvoice = !!(d && d.invoice);
            const show = (type === 'rent' || type === 'deposit') && !!id;

            if (wrap) wrap.style.display = show ? 'flex' : 'none';
            if (dlBtn) dlBtn.style.display = show ? 'inline-flex' : 'none';
            if (numEl) {
                if (hasInvoice) {
                    const invId = d.invoice.id != null ? ` #${d.invoice.id}` : '';
                    numEl.innerHTML = `Invoice: ${escapeHtml(d.invoice.invoice_number || '')}<span style="color:var(--muted-foreground);">${escapeHtml(invId)}</span>`;
                } else {
                    numEl.textContent = '';
                }
            }
        }

        async function openInvoiceSettingsModal() {
            const err = document.getElementById('invoiceSettingsError');
            if (err) { err.style.display = 'none'; err.textContent = ''; }
            try {
                const res = await fetch(`${API_BASE}/admin/gst-settings`, { headers: await authHeaders() });
                const data = await res.json();
                const s = data.data || {};
                document.getElementById('gstSupplierName').value = s.supplier_name || '';
                document.getElementById('gstSupplierGstin').value = s.supplier_gstin || '';
                document.getElementById('gstSupplierEmail').value = s.supplier_email || '';
                document.getElementById('gstSupplierAddress').value = s.supplier_address || '';
                const showSig = document.getElementById('gstShowSignature');
                if (showSig) {
                    showSig.checked = s.show_signature !== false;
                }
                const meta = document.getElementById('gstSettingsMeta');
                if (meta) {
                    meta.textContent = `Rate ${s.rate ?? 18}% (CGST ${s.cgst_rate ?? 9}% + SGST ${s.sgst_rate ?? 9}%) · SAC ${s.sac || '997212'} · FY ${s.financial_year || '—'} · Next # ${s.invoice_prefix || 'DC'}/${s.financial_year || '—'}/${String(s.next_seq || 1).padStart(4, '0')}`;
                }
            } catch {
                showAlert('Failed to load invoice settings.', 'error');
            }
            // Programmatic populate must re-sync .is-filled or float labels overlap values (incl. address textarea).
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('invoiceSettingsModal'));
            document.getElementById('invoiceSettingsModal')?.classList.add('open');
        }

        function closeInvoiceSettingsModal() {
            document.getElementById('invoiceSettingsModal')?.classList.remove('open');
        }

        document.getElementById('invoiceSettingsForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('invoiceSettingsError');
            if (err) { err.style.display = 'none'; err.textContent = ''; }
            const payload = {
                supplier_name: document.getElementById('gstSupplierName').value.trim(),
                supplier_gstin: (document.getElementById('gstSupplierGstin').value || '').trim().toUpperCase(),
                supplier_email: document.getElementById('gstSupplierEmail').value.trim() || null,
                supplier_address: document.getElementById('gstSupplierAddress').value.trim(),
                show_signature: !!document.getElementById('gstShowSignature')?.checked,
            };
            try {
                const res = await fetch(`${API_BASE}/admin/gst-settings`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Failed to save settings.');
                    if (err) { err.textContent = msg; err.style.display = 'block'; }
                    return;
                }
                showAlert('Invoice settings updated.', 'success');
                closeInvoiceSettingsModal();
            } catch {
                if (err) { err.textContent = 'Server error while saving settings.'; err.style.display = 'block'; }
            }
        });

        async function downloadInvoiceBlob(url, fallbackName) {
            const token = localStorage.getItem('admin_token');
            const res = await fetch(url, {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/pdf' }
            });
            if (!res.ok) {
                let msg = 'Failed to download invoice.';
                try {
                    const data = await res.json();
                    msg = data.message || msg;
                } catch {}
                throw new Error(msg);
            }
            const blob = await res.blob();
            const pdfBlob = blob.type === 'application/pdf'
                ? blob
                : new Blob([blob], { type: 'application/pdf' });
            const objectUrl = URL.createObjectURL(pdfBlob);
            const opened = window.open(objectUrl, '_blank');
            if (!opened) {
                // Popup blocked — fall back to download
                const a = document.createElement('a');
                a.href = objectUrl;
                a.download = fallbackName || 'invoice.pdf';
                document.body.appendChild(a);
                a.click();
                a.remove();
            }
            setTimeout(() => URL.revokeObjectURL(objectUrl), 60_000);
        }

        async function downloadTransactionInvoice(id = null) {
            const txId = id || document.getElementById('transactionId')?.value;
            if (!txId) return;
            const d = transactionsCache.find(x => String(x.id) === String(txId));
            const hadInvoice = !!(d && d.invoice);
            const name = d?.invoice?.invoice_number
                ? `Buddy-Location-Cowork-Tax-Invoice-${String(d.invoice.invoice_number).replaceAll('/', '-')}.pdf`
                : `invoice-${txId}.pdf`;
            try {
                await downloadInvoiceBlob(`${API_BASE}/admin/transactions/${txId}/invoice/download`, name);
                if (!hadInvoice) {
                    await loadTransactions(currentTransactionsPage);
                    if (document.getElementById('transactionId')?.value == txId) {
                        syncTransactionInvoiceActions();
                    }
                }
            } catch (e) {
                const msg = e.message || 'Failed to download invoice.';
                showAlert(msg, 'error');
                if (/gstin/i.test(msg)) {
                    openInvoiceSettingsModal();
                }
            }
        }

        function onTransactionStatusChange() {
            syncTransactionPeriodRequirements();
            const status = document.getElementById('transactionStatus')?.value;
            const paidAtInput = document.getElementById('transactionPaidAt');
            if (status === 'paid' && paidAtInput && !paidAtInput.value) {
                paidAtInput.value = istTodayYmd();
            }
        }

        let transactionsDebounceTimer = null;
        function debounceLoadTransactions() {
            clearTimeout(transactionsDebounceTimer);
            transactionsDebounceTimer = setTimeout(() => loadTransactions(1), 300);
        }

        /** Highlight the status tab that matches the (hidden) #transactionStatusFilter value. */
        function syncTransactionStatusTabsActive() {
            syncKitTabsActive('transactionStatusTabs', 'transactionStatusFilter', 'data-status');
        }

        /** Fill count pills from API `status_counts` (counts respect type / member / search, not the status tab). */
        function renderTransactionStatusTabs(counts) {
            syncTransactionStatusTabsActive();
            setKitTabCounts('transactionStatusTabs', counts);
        }

        /** Tab click: keep #transactionStatusFilter (and its change handler) as the single source of truth. */
        function setTransactionStatusTab(status) {
            const sel = document.getElementById('transactionStatusFilter');
            if (!sel) return;
            sel.value = status || '';
            syncTransactionStatusTabsActive();
            loadTransactions(1);
        }

        async function loadTransactions(page = 1) {
            page = Math.max(1, Number(page) || 1);
            currentTransactionsPage = page;
            const seq = ++listLoadSeq.transactions;
            const tbody = document.getElementById('transactionsTableBody');
            if (tbody) tbody.innerHTML = kitTableStateRow(8, 'Loading transactions…', 'loading');
            syncTransactionStatusTabsActive();
            const paginationOff = { barId: 'transactionsPaginationBar', infoId: 'transactionsPaginationInfo', controlsId: 'transactionsPaginationControls', loader: 'loadTransactions', result: null };
            try {
                await loadMembersForSelects();
            } catch (e) {
                showAlert('Failed to load transactions.', 'error');
                if (tbody) tbody.innerHTML = kitTableStateRow(8, 'Could not load transactions.', 'error', `loadTransactions(${page})`);
                renderKitPagination(paginationOff);
                return;
            }
            if (seq !== listLoadSeq.transactions) return;
            syncListFilterFloat();

            const perPage = document.getElementById('transactionPerPageSelect')?.value || '25';
            let url = `${API_BASE}/admin/transactions?page=${page}&per_page=${encodeURIComponent(perPage)}`;
            const type = document.getElementById('transactionTypeFilter')?.value;
            const status = document.getElementById('transactionStatusFilter')?.value;
            const userId = document.getElementById('transactionMemberFilter')?.value;
            const search = (document.getElementById('transactionSearchInput')?.value || '').trim();
            if (type) url += `&type=${encodeURIComponent(type)}`;
            if (status) url += `&status=${encodeURIComponent(status)}`;
            if (userId) url += `&user_id=${encodeURIComponent(userId)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;

            try {
                const res = await fetch(url, { headers: await authHeaders() });
                const result = await res.json();
                if (seq !== listLoadSeq.transactions) return;
                if (!res.ok) throw new Error(result.message || 'load failed');
                transactionsCache = result.data || [];
                setListTotalBadge('transactions', result.total ?? transactionsCache.length);
                renderTransactionStatusTabs(result.status_counts);

                if (!transactionsCache.length) {
                    tbody.innerHTML = kitTableStateRow(8, 'No transactions found.', 'empty');
                } else {
                    const dash = '<span class="ds-cell-muted">—</span>';
                    tbody.innerHTML = transactionsCache.map(d => {
                        let invoiceBtns = '';
                        let invoiceMeta = '';
                        if (d.type === 'rent' || d.type === 'deposit') {
                            invoiceBtns = `<button type="button" class="icon-btn invoice" title="Download invoice PDF" aria-label="Download invoice" onclick="downloadTransactionInvoice(${d.id})"><i class="fa-solid fa-file-arrow-down"></i></button>`;
                            if (d.invoice) {
                                const invNum = escapeHtml(d.invoice.invoice_number || '');
                                const invId = d.invoice.id != null ? ` <span class="ds-cell-muted">#${escapeHtml(String(d.invoice.id))}</span>` : '';
                                invoiceMeta = `<div class="ds-cell-secondary ds-cell-invoice-meta">${invNum}${invId}</div>`;
                            }
                        }
                        const isGuest = !d.user_id && !!d.guest_name;
                        const personName = isGuest ? d.guest_name : (d.user?.name || '—');
                        const safeName = escapeHtml(personName);
                        const memberCell = `<div class="ds-table-name-cell">
                                <div class="ds-avatar ds-avatar-md" aria-hidden="true">${escapeHtml(kitInitials(personName))}</div>
                                <div class="ds-table-name-stack">
                                    <span class="ds-cell-primary">${safeName}${isGuest ? ' <span class="badge closed">Other</span>' : ''}</span>
                                    ${isGuest ? '' : `<span class="ds-cell-secondary" title="${escapeHtml(d.user?.email || '')}">${escapeHtml(d.user?.email || '')}</span>`}
                                </div>
                            </div>`;
                        const period = formatTransactionPeriod(d);
                        const paidOn = formatTransactionDate(d);
                        return `<tr>
                            <td class="details-col ds-col-name">${memberCell}</td>
                            <td class="ds-cell-nowrap">${transactionTypePillHtml(d.type)}</td>
                            <td class="ds-cell-amount">${formatTransactionAmount(d)}</td>
                            <td class="ds-cell-nowrap">${paidOn === '—' ? dash : escapeHtml(paidOn)}</td>
                            <td class="ds-cell-nowrap">${period === '—' ? dash : escapeHtml(period)}</td>
                            <td class="ds-cell-nowrap">${typeof BookingList !== 'undefined' && BookingList.statusPillHtml ? BookingList.statusPillHtml(d.status || '—') : escapeHtml(d.status || '')}</td>
                            <td class="ds-cell-nowrap">${d.method ? `<span class="ds-cell-plain">${escapeHtml(d.method)}</span>` : dash}</td>
                            <td class="ds-col-actions">
                                <div class="action-btns">
                                    ${invoiceBtns}
                                    <button type="button" class="icon-btn edit" title="Edit" aria-label="Edit transaction for ${safeName}" onclick="openTransactionModal(${d.id})"><i class="fa-solid fa-pen"></i></button>
                                    <button type="button" class="icon-btn delete" title="Delete" aria-label="Delete transaction for ${safeName}" onclick="deleteTransaction(${d.id})"><i class="fa-solid fa-trash"></i></button>
                                </div>
                                ${invoiceMeta}
                            </td>
                        </tr>`;
                    }).join('');
                }

                renderKitPagination({ ...paginationOff, result });
                syncTransactionInvoiceActions();
            } catch (e) {
                showAlert('Failed to load transactions.', 'error');
                if (tbody) tbody.innerHTML = kitTableStateRow(8, 'Could not load transactions.', 'error', `loadTransactions(${page})`);
                renderKitPagination(paginationOff);
            }
        }

        function hideTransactionFormPageUi() {
            const page = document.getElementById('transactionFormPage');
            if (page) page.classList.remove('is-open');
        }

        function showTransactionFormPageUi() {
            hideBookingFormPageUi();
            hideEnquiryFormPageUi();
            hideMemberFormPageUi();
            hideCreateUserFormPageUi();
            hideTeamMemberFormPageUi();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('transactions');
            const page = document.getElementById('transactionFormPage');
            if (page) page.classList.add('is-open');
        }

        async function fetchTransactionById(id) {
            try {
                const res = await fetch(`${API_BASE}/admin/transactions/${id}`, { headers: await authHeaders() });
                if (!res.ok) return null;
                const data = await res.json();
                return data.data || data || null;
            } catch {
                return null;
            }
        }

        let transactionFormOpenSeq = 0;

        function resetTransactionFormFields() {
            const form = document.getElementById('transactionForm');
            if (form) form.reset();
            clearAllFormFieldErrors('#transactionFormPage');
            document.getElementById('transactionFormError').style.display = 'none';
            document.getElementById('transactionId').value = '';
            document.getElementById('transactionType').value = 'deposit';
            document.getElementById('transactionStatus').value = 'pending';
            document.getElementById('transactionAmount').value = '';
            document.getElementById('transactionMethod').value = '';
            document.getElementById('transactionNotes').value = '';
            document.getElementById('transactionPaidAt').value = istTodayYmd();
            document.getElementById('transactionPeriodStart').value = '';
            document.getElementById('transactionPeriodEnd').value = '';

            const gstCheckbox = document.getElementById('transactionGstEnabled');
            if (gstCheckbox) gstCheckbox.checked = false;
            const gstBody = document.getElementById('transactionGstCardBody');
            if (gstBody) gstBody.classList.remove('is-open');
            const gstinInput = document.getElementById('transactionBuyerGstin');
            if (gstinInput) {
                gstinInput.value = '';
                gstinInput.dataset.touched = '';
                gstinInput.dataset.userId = '';
                gstinInput.dataset.original = '';
                gstinInput.dataset.guestOriginal = '';
            }
            const preview = document.getElementById('transactionGstPreview');
            if (preview) {
                preview.style.display = 'none';
                preview.innerHTML = '';
            }
            const guestNameInput = document.getElementById('transactionGuestName');
            if (guestNameInput) guestNameInput.value = '';
            const guestAddressInput = document.getElementById('transactionGuestAddress');
            if (guestAddressInput) guestAddressInput.value = '';
            const guestDeskInput = document.getElementById('transactionGuestDeskCount');
            if (guestDeskInput) guestDeskInput.value = '';
            clearTransactionGuestDocsUi();

            setMemberComboboxValue('transactionUserId', '');
            syncTransactionGuestUi(false);
            syncSelectEmptyState(document.getElementById('transactionType'));
            syncSelectEmptyState(document.getElementById('transactionStatus'));
            syncSelectEmptyState(document.getElementById('transactionMethod'));
        }

        async function openTransactionFormPage(id = null, opts = {}) {
            const openSeq = ++transactionFormOpenSeq;
            const skipPush = opts.skipPush === true;
            showTransactionFormPageUi();
            const targetPath = id ? `/transactions/${id}/edit` : '/transactions/new';
            if (!skipPush && appPath() !== targetPath) {
                if (history.pushState) history.pushState(null, null, targetPath);
                else location.pathname = appUrl(targetPath);
            }

            // Reset synchronously before any await so prior GST UI cannot paint/stick.
            resetTransactionFormFields();
            setAdminShellFormChrome('Transactions', id ? 'Edit Transaction' : 'New Transaction');

            await loadMembersForSelects();
            if (openSeq !== transactionFormOpenSeq) return;

            populateMemberSelect('transactionUserId');
            if (openSeq !== transactionFormOpenSeq) return;

            if (id) {
                let d = transactionsCache.find(x => x.id === id || x.id === Number(id));
                if (!d) d = await fetchTransactionById(id);
                if (openSeq !== transactionFormOpenSeq) return;
                if (!d) {
                    showAlert('Transaction not found.', 'error');
                    closeTransactionFormPage({ skipPush: false });
                    return;
                }
                document.getElementById('transactionId').value = d.id;
                setAdminShellFormChrome('Transactions', 'Edit Transaction');
                const gstinInput = document.getElementById('transactionBuyerGstin');
                const guestNameInput = document.getElementById('transactionGuestName');
                const gstCheckbox = document.getElementById('transactionGstEnabled');
                if (!d.user_id && d.guest_name) {
                    populateMemberSelect('transactionUserId', TRANSACTION_OTHER_SENTINEL);
                    setMemberComboboxValue('transactionUserId', TRANSACTION_OTHER_SENTINEL);
                    syncTransactionGuestUi(true);
                    if (guestNameInput) guestNameInput.value = d.guest_name || '';
                    const guestAddressInput = document.getElementById('transactionGuestAddress');
                    if (guestAddressInput) guestAddressInput.value = d.guest_address || '';
                    const guestDeskInput = document.getElementById('transactionGuestDeskCount');
                    if (guestDeskInput) {
                        guestDeskInput.value = d.guest_desk_count != null ? String(d.guest_desk_count) : '';
                    }
                    window.removedTransactionDocIds = [];
                    const docsSection = document.getElementById('transactionGuestDocsSection');
                    const docsContainer = document.getElementById('transactionGuestExistingDocs');
                    if (docsSection && docsContainer) {
                        renderAttachedDocsList(docsSection, docsContainer, getNormalizedDocs(d.documents), 'removeTransactionDoc');
                    }
                    if (gstinInput) {
                        const guestGstin = (d.guest_gstin || '').trim().toUpperCase();
                        gstinInput.dataset.guestOriginal = guestGstin;
                        gstinInput.value = guestGstin;
                        gstinInput.dataset.userId = 'other';
                        gstinInput.dataset.touched = '';
                        gstinInput.dataset.original = guestGstin;
                    }
                } else {
                    populateMemberSelect('transactionUserId', d.user_id);
                    setMemberComboboxValue('transactionUserId', d.user_id || '');
                    syncTransactionGuestUi(false);
                    if (gstinInput) gstinInput.dataset.guestOriginal = '';
                    const memberGstin = (d.user?.gstin || '').trim().toUpperCase();
                    if (memberGstin && d.user_id && Array.isArray(membersSelectCache)) {
                        const cached = membersSelectCache.find(u => Number(u.id) === Number(d.user_id));
                        if (cached) cached.gstin = memberGstin;
                    }
                }
                document.getElementById('transactionType').value = d.type;
                document.getElementById('transactionAmount').value = d.amount;
                document.getElementById('transactionStatus').value = d.status;
                document.getElementById('transactionMethod').value = d.method || '';
                document.getElementById('transactionPaidAt').value = toDateInputValue(d.paid_at);
                document.getElementById('transactionPeriodStart').value = toDateInputValue(d.period_start);
                document.getElementById('transactionPeriodEnd').value = toDateInputValue(d.period_end);
                document.getElementById('transactionNotes').value = d.notes || '';
                if (gstCheckbox) gstCheckbox.checked = (d.type === 'rent' || d.type === 'deposit') && !!d.gst_enabled;
                syncSelectEmptyState(document.getElementById('transactionType'));
                syncSelectEmptyState(document.getElementById('transactionStatus'));
                syncSelectEmptyState(document.getElementById('transactionMethod'));
            }
            if (openSeq !== transactionFormOpenSeq) return;
            syncTransactionPeriodRequirements();
            syncAllTransactionDateEmptyStates();
            initUiSelectsIn(document.getElementById('transactionFormPage'));
            initFormFloatFields();
            syncFormFloatFields(document.getElementById('transactionFormPage'));
        }

        function closeTransactionFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideTransactionFormPageUi();
            resetTransactionFormFields();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabContent = document.getElementById('tab-transactions');
            if (tabContent) tabContent.classList.add('active');
            syncAdminShellChrome('transactions');
            if (!skipPush && appPath() !== '/transactions') {
                if (history.pushState) history.pushState(null, null, '/transactions');
                else location.pathname = appUrl('/transactions');
            }
            loadTransactions(currentTransactionsPage || 1);
        }

        async function openTransactionModal(id = null) {
            return openTransactionFormPage(id);
        }

        function closeTransactionModal() {
            closeTransactionFormPage();
        }

        document.getElementById('transactionForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('transactionFormError');
            err.style.display = 'none';
            const root = '#transactionFormPage';
            clearAllFormFieldErrors(root);
            const id = document.getElementById('transactionId').value;
            const type = document.getElementById('transactionType').value;
            const status = document.getElementById('transactionStatus').value;
            const paidAt = document.getElementById('transactionPaidAt').value || null;
            const periodStart = document.getElementById('transactionPeriodStart').value || null;
            const periodEnd = document.getElementById('transactionPeriodEnd').value || null;

            let ok = requireFormFields(root, [
                { id: 'transactionType', message: 'Type is required.' },
                { id: 'transactionAmount', message: 'Amount is required.' },
            ]);

            const isOther = isTransactionOtherSelected();
            const guestName = (document.getElementById('transactionGuestName')?.value || '').trim();
            const userIdRaw = document.getElementById('transactionUserId')?.value || '';

            if (isOther) {
                if (!guestName) {
                    setFormFieldError(root, 'transactionGuestName', 'Guest name is required.');
                    ok = false;
                }
            } else if (!userIdRaw || userIdRaw === TRANSACTION_OTHER_SENTINEL) {
                setFormFieldError(root, 'transactionUserId', 'Please select a member.');
                ok = false;
            }

            if (status === 'paid' && !paidAt) {
                setFormFieldError(root, 'transactionPaidAt', 'Date is required when status is Paid.');
                ok = false;
            }
            if (!ok) return;

            const gstEnabled = (type === 'rent' || type === 'deposit') && !!document.getElementById('transactionGstEnabled')?.checked;
            const buyerGstinEl = document.getElementById('transactionBuyerGstin');
            const buyerGstin = (buyerGstinEl?.value || '').trim().toUpperCase();

            if (gstEnabled) {
                if (!buyerGstin) {
                    setFormFieldError(root, 'transactionBuyerGstin', 'GSTIN is required when Apply GST is enabled.');
                    return;
                }
                if (!/^[0-9A-Z]{15}$/.test(buyerGstin)) {
                    setFormFieldError(root, 'transactionBuyerGstin', 'GSTIN must be 15 characters.');
                    return;
                }
            }

            try {
                // Sync member GSTIN before save so invoice generate snapshots the updated value
                if (!isOther && gstEnabled) {
                    const memberId = Number(userIdRaw);
                    const cached = resolveTransactionMember(memberId);
                    const original = (buyerGstinEl?.dataset?.original || cached?.gstin || '').trim().toUpperCase();
                    if (buyerGstin !== original) {
                        const userRes = await fetch(`${API_BASE}/admin/users/${memberId}`, {
                            method: 'PUT',
                            headers: await authHeaders(),
                            body: JSON.stringify({ gstin: buyerGstin || null }),
                        });
                        const userData = await userRes.json().catch(() => ({}));
                        if (!userRes.ok) {
                            const msg = userData.errors
                                ? Object.values(userData.errors).flat().join(' ')
                                : (userData.message || 'Failed to update member GSTIN.');
                            setFormFieldError(root, 'transactionBuyerGstin', msg);
                            return;
                        }
                        if (cached) cached.gstin = buyerGstin || null;
                        if (buyerGstinEl) buyerGstinEl.dataset.original = buyerGstin;
                        const listCached = (Array.isArray(allMembersCache) ? allMembersCache : [])
                            .find(u => Number(u.id) === memberId);
                        if (listCached) listCached.gstin = buyerGstin || null;
                    }
                }

                let res;
                if (isOther) {
                    const formData = new FormData();
                    if (id) formData.append('_method', 'PUT');
                    formData.append('guest_name', guestName);
                    formData.append('type', type);
                    formData.append('gst_enabled', gstEnabled ? '1' : '0');
                    formData.append('amount', String(Number(document.getElementById('transactionAmount').value)));
                    formData.append('status', status);
                    const methodVal = document.getElementById('transactionMethod').value || '';
                    if (methodVal) formData.append('method', methodVal);
                    if (paidAt) formData.append('paid_at', paidAt);
                    if (type !== 'deposit' && periodStart) formData.append('period_start', periodStart);
                    if (type !== 'deposit' && periodEnd) formData.append('period_end', periodEnd);
                    const notesVal = document.getElementById('transactionNotes').value || '';
                    if (notesVal) formData.append('notes', notesVal);
                    if (gstEnabled && buyerGstin) formData.append('guest_gstin', buyerGstin);
                    else formData.append('guest_gstin', '');
                    const guestAddress = (document.getElementById('transactionGuestAddress')?.value || '').trim();
                    formData.append('guest_address', guestAddress);
                    const guestDeskRaw = (document.getElementById('transactionGuestDeskCount')?.value || '').trim();
                    formData.append('guest_desk_count', guestDeskRaw);

                    const docsInput = document.getElementById('transactionGuestDocs');
                    if (docsInput && docsInput.files && docsInput.files.length > 0) {
                        for (let i = 0; i < docsInput.files.length; i++) {
                            formData.append('documents[]', docsInput.files[i]);
                        }
                    }
                    if (window.removedTransactionDocIds && window.removedTransactionDocIds.length > 0) {
                        formData.append('remove_document_ids', JSON.stringify(window.removedTransactionDocIds));
                    }

                    const token = localStorage.getItem('admin_token');
                    res = await fetch(id ? `${API_BASE}/admin/transactions/${id}` : `${API_BASE}/admin/transactions`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                } else {
                    const payload = {
                        type,
                        gst_enabled: gstEnabled,
                        amount: Number(document.getElementById('transactionAmount').value),
                        status,
                        method: document.getElementById('transactionMethod').value || null,
                        paid_at: paidAt,
                        period_start: type === 'deposit' ? null : periodStart,
                        period_end: type === 'deposit' ? null : periodEnd,
                        notes: document.getElementById('transactionNotes').value || null,
                        user_id: Number(userIdRaw),
                        guest_gstin: null,
                        guest_address: null,
                        guest_desk_count: null,
                    };
                    res = await fetch(id ? `${API_BASE}/admin/transactions/${id}` : `${API_BASE}/admin/transactions`, {
                        method: id ? 'PUT' : 'POST',
                        headers: await authHeaders(),
                        body: JSON.stringify(payload)
                    });
                }
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Failed to save transaction.');
                    err.textContent = msg;
                    err.style.display = 'block';
                    return;
                }
                showAlert(id ? 'Transaction updated.' : 'Transaction created.', 'success');
                closeTransactionModal();
                loadTransactions(currentTransactionsPage);
            } catch (ex) {
                err.textContent = 'Server error while saving transaction.';
                err.style.display = 'block';
            }
        });

        async function deleteTransaction(id) {
            const ok = await showConfirmModal('Delete Transaction?', 'This will permanently remove the transaction record.');
            if (!ok) return;
            const res = await fetch(`${API_BASE}/admin/transactions/${id}`, {
                method: 'DELETE',
                headers: await authHeaders()
            });
            if (res.ok) {
                showAlert('Transaction deleted.', 'success');
                loadTransactions(currentTransactionsPage);
            } else {
                const data = await res.json();
                showAlert(data.message || 'Failed to delete transaction.', 'error');
            }
        }

        wireFormFieldErrorClear('#enquiryFormPage');
        wireFormFieldErrorClear('#memberFormPage');
        wireFormFieldErrorClear('#createUserFormPage');
        wireFormFieldErrorClear('#transactionFormPage');
        wireFormFieldErrorClear('#teamMemberFormPage');
        wireFormFieldErrorClear('.booking-form-page');

        // =====================================================================

        // =====================================================================
        // AGREEMENT INLINE FORM JS
        // =====================================================================

        const AGR_OTHER_SENTINEL = '__agr_other__';

        // ── Validation helpers ─────────────────────────────────────────────

        function _agrSetError(fieldId, message) {
            setFormFieldError('#agreementInlineForm', fieldId, message);
        }

        function _agrClearError(fieldId) {
            clearFormFieldError('#agreementInlineForm', fieldId);
        }

        function _agrClearAllErrors() {
            clearAllFormFieldErrors('#agreementInlineForm');
        }

        // ── Auto-calc single rent ──────────────────────────────────────────

        function agrCalcSingleRent() {
            const total  = parseFloat(document.getElementById('agrTotalRent')?.value || '0');
            const desks  = parseInt(document.getElementById('agrDeskCount')?.value || '0');
            const hint   = document.getElementById('agrSingleRentHint');
            const single = document.getElementById('agrSingleRent');
            if (total > 0 && desks > 1) {
                const val = (total / desks).toFixed(2);
                if (single && !single.dataset.userEdited) single.value = val;
                if (hint) hint.textContent = `Suggested: \u20B9${total.toLocaleString('en-IN')} \xf7 ${desks} desks = \u20B9${Number(val).toLocaleString('en-IN')}`;
            } else {
                if (hint) hint.textContent = '';
            }
            if (single && typeof syncFloatFieldEl === 'function') {
                syncFloatFieldEl(single.closest('[data-float-field]'));
            }
        }

        document.getElementById('agrSingleRent')?.addEventListener('input', function () {
            this.dataset.userEdited = '1';
        });

        // ── Member combobox ────────────────────────────────────────────────

        function _initAgrMemberCombobox() {
            if (typeof initMemberCombobox !== 'function') return;
            initMemberCombobox({
                rootId:   'agrMemberCombobox',
                searchId: 'agrMemberSearch',
                listId:   'agrMemberListbox',
                valueId:  'agrUserId',
                emptyOptionLabel:   'Select Member',
                emptyAsPlaceholder: true,
                placeholder: 'Select Member or Other\u2026',
                getItems: () => [
                    { id: AGR_OTHER_SENTINEL, name: 'Other', email: 'Guest (no member account)', _other: true },
                    ...(Array.isArray(membersSelectCache) ? membersSelectCache : []),
                ],
                filterFn: (item, q) => {
                    if (item._other) return 'other'.includes(q.toLowerCase()) || 'guest'.includes(q.toLowerCase());
                    return defaultMemberFilterFn(item, q);
                },
                getOptionHtml: (item) => {
                    if (item._other) return `<span><strong>Other</strong></span><span class="member-email">Guest (no member account)</span>`;
                    return defaultMemberOptionHtml(item);
                },
                onChange: (id) => {
                    const isOther = String(id) === AGR_OTHER_SENTINEL;
                    const guestWrap = document.getElementById('agrGuestNameWrap');
                    if (guestWrap) guestWrap.style.display = isOther ? '' : 'none';
                    if (!isOther && id) {
                        const member = (Array.isArray(membersSelectCache) ? membersSelectCache : [])
                            .find(u => String(u.id) === String(id))
                            || (Array.isArray(allMembersCache) ? allMembersCache : [])
                            .find(u => String(u.id) === String(id));
                        if (member) {
                            const nameEl = document.getElementById('agrName');
                            if (nameEl && !nameEl.value) {
    nameEl.value = member.name || '';
}
if (!getPrefixValue('agrPrefix')) {
    setPrefixSelect('agrPrefix', member.prefix || '');
}
                            const addrEl = document.getElementById('agrAddress');
                            if (addrEl && !addrEl.value && member.billing_address) addrEl.value = member.billing_address;
                            const deskEl = document.getElementById('agrDeskCount');
                            if (deskEl && !deskEl.value && member.desk_count) {
                                deskEl.value = member.desk_count;
                                agrCalcSingleRent();
                            }
                        }
                    }
                    if (!isOther && !id) {
                        const gn = document.getElementById('agrGuestName');
                        if (gn) gn.value = '';
                    }
                    // Clear member error
                    const cb = document.getElementById('agrMemberCombobox');
                    if (cb) cb.closest('.modal-field')?.classList.remove('is-invalid');
                    const me = document.getElementById('agrMemberError');
                    if (me) me.textContent = '';
                    if (typeof syncFormFloatFields === 'function') {
                        syncFormFloatFields(document.getElementById('agreementInlineCard'));
                    }
                },
            });
        }

        // ── Load / populate form ───────────────────────────────────────────

        async function loadAgreements() {
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/last-saved`, { headers: await authHeaders() });
                if (!res.ok) return;
                const d = await res.json();
                _agrPopulateForm(d.data || {});
            } catch { /* silent */ }
            await loadMembersForSelects();
            _initAgrMemberCombobox();
            // Load signature state
            loadAgreementSignature();
            // Set today as default date if empty
            const dateEl = document.getElementById('agrDate');
            if (dateEl && !dateEl.value) {
                dateEl.value = new Date().toISOString().split('T')[0];
                if (typeof syncTransactionDateEmptyState === 'function') syncTransactionDateEmptyState(dateEl);
            }
            // Programmatic populate does not fire input/change — raise float labels for saved values
            if (typeof initFormFloatFields === 'function') initFormFloatFields();
            if (typeof syncFormFloatFields === 'function') {
                syncFormFloatFields(document.getElementById('agreementInlineCard'));
            }
        }

        // ── Signature upload / change / remove ─────────────────────────────
        async function loadAgreementSignature() {
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/signature`, { headers: await authHeaders() });
                if (!res.ok) return;
                const d = await res.json();
                _renderSignatureState(d.data && d.data.exists ? d.data.url : null);
            } catch { /* silent */ }
        }

        function _renderSignatureState(url) {
            const img   = document.getElementById('agrSignaturePreview');
            const none  = document.getElementById('agrSignatureNone');
            const rm     = document.getElementById('agrSignatureRemoveBtn');
            const label = document.getElementById('agrSignatureUploadLabel');
            if (url) {
                if (img)  { img.src = url; img.style.display = 'inline-block'; }
                if (none) none.style.display = 'none';
                if (rm)   rm.style.display = 'inline-flex';
                if (label) label.textContent = 'Change';
            } else {
                if (img)  { img.src = ''; img.style.display = 'none'; }
                if (none) none.style.display = 'inline';
                if (rm)   rm.style.display = 'none';
                if (label) label.textContent = 'Upload';
            }
        }

        document.getElementById('agrSignatureFile')?.addEventListener('change', async function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('signature', file);
            try {
                const token = localStorage.getItem('admin_token');
                const res = await fetch(`${API_BASE}/admin/agreements/signature`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
                    body: fd
                });
                const d = await res.json();
                if (!res.ok) {
                    const msg = d.errors ? Object.values(d.errors).flat().join(' ') : (d.message || 'Upload failed.');
                    showAlert(msg, 'error');
                    return;
                }
                _renderSignatureState(d.url);
                const cb = document.getElementById('agrShowSignature');
                if (cb) cb.checked = true;
                showAlert('Signature uploaded.', 'success');
            } catch {
                showAlert('Failed to upload signature.', 'error');
            } finally {
                this.value = '';
            }
        });

        async function removeAgreementSignature() {
            const confirmed = await showConfirmModal('Remove Signature', 'Remove the uploaded signature image?');
            if (!confirmed) return;
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/signature`, {
                    method: 'DELETE', headers: await authHeaders()
                });
                const d = await res.json();
                if (!res.ok) { showAlert(d.message || 'Failed to remove.', 'error'); return; }
                _renderSignatureState(null);
                showAlert('Signature removed.', 'success');
            } catch {
                showAlert('Failed to remove signature.', 'error');
            }
        }

        function _agrPopulateForm(saved) {
            const map = {
                agrName:           'name',
                agrAddress:        'address',
                agrDeskCount:      'desk_count',
                agrTotalRent:      'total_rent',
                agrSingleRent:     'single_rent',
                agrStartDate:      'start_date',
                agrSignatoryName:  'signatory_name',
            };
            Object.entries(map).forEach(([elId, key]) => {
                const el = document.getElementById(elId);
                if (el && saved[key] != null) {
                    el.value = saved[key];
                    if (elId.includes('Date') && typeof syncTransactionDateEmptyState === 'function') {
                        syncTransactionDateEmptyState(el);
                    }
                }
            });
            if (saved.agreement_date) {
                const el = document.getElementById('agrDate');
                if (el) {
                    el.value = saved.agreement_date;
                    if (typeof syncTransactionDateEmptyState === 'function') syncTransactionDateEmptyState(el);
                }
            }
            setPrefixSelect('agrPrefix', saved.prefix || '');
            const tplSel = document.getElementById('agrTemplateId');
            if (tplSel && saved.template_id) { tplSel.value = String(saved.template_id); refreshUiSelect(tplSel); }
            const sigCb = document.getElementById('agrShowSignature');
            if (sigCb && saved.show_signature != null) sigCb.checked = !!saved.show_signature;
            agrCalcSingleRent();
            if (typeof syncFormFloatFields === 'function') {
                syncFormFloatFields(document.getElementById('agreementInlineCard'));
            }
        }

        function _agrCollectFormData() {
            const isOther = document.getElementById('agrUserId')?.value === AGR_OTHER_SENTINEL;
            const nameVal = isOther
                ? (document.getElementById('agrGuestName')?.value || '').trim()
                : (document.getElementById('agrName')?.value || '').trim();
            const deskRaw   = document.getElementById('agrDeskCount')?.value;
            const totalRaw  = document.getElementById('agrTotalRent')?.value;
            const singleRaw = document.getElementById('agrSingleRent')?.value;
            return {
                template_id:    parseInt(document.getElementById('agrTemplateId')?.value) || null,
                user_id:        isOther ? null : (parseInt(document.getElementById('agrUserId')?.value) || null),
                name:           nameVal,
                prefix: getPrefixValue('agrPrefix') || null,
                agreement_date: document.getElementById('agrDate')?.value || '',
                address:        (document.getElementById('agrAddress')?.value || '').trim(),
                desk_count:     deskRaw   ? parseInt(deskRaw)      : null,
                total_rent:     totalRaw  ? parseFloat(totalRaw)   : null,
                single_rent:    singleRaw ? parseFloat(singleRaw)  : null,
                start_date:     document.getElementById('agrStartDate')?.value || '',
                show_signature: document.getElementById('agrShowSignature')?.checked || false,
                signatory_name: (document.getElementById('agrSignatoryName')?.value || '').trim() || null,
            };
        }

        function _agrValidate(data) {
            _agrClearAllErrors();
            let valid  = true;
            const isOther = document.getElementById('agrUserId')?.value === AGR_OTHER_SENTINEL;
            const hasUser = !!document.getElementById('agrUserId')?.value;

            if (!hasUser) {
                const cb = document.getElementById('agrMemberCombobox');
                if (cb) cb.closest('.modal-field')?.classList.add('is-invalid');
                const me = document.getElementById('agrMemberError');
                if (me) me.textContent = 'Please select a member or Other.';
                valid = false;
            }
            if (isOther && !(document.getElementById('agrGuestName')?.value || '').trim()) {
                _agrSetError('agrGuestName', 'Guest name is required.');
                valid = false;
            }
            if (!data.name)           { _agrSetError('agrName',      'Name is required.');           valid = false; }
            if (!data.agreement_date) { _agrSetError('agrDate',      'Agreement date is required.'); valid = false; }
            if (!data.address)        { _agrSetError('agrAddress',   'Address is required.');        valid = false; }
            if (!data.total_rent)     { _agrSetError('agrTotalRent', 'Total rent is required.');     valid = false; }
            if (!data.start_date)     { _agrSetError('agrStartDate', 'Start date is required.');     valid = false; }
            return valid;
        }

        // ── Save form data ─────────────────────────────────────────────────

        async function saveAgreementFormData() {
            const data = _agrCollectFormData();
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/last-saved`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify({ form_data: data })
                });
                const d = await res.json();
                if (!res.ok) { showAlert(d.message || 'Failed to save.', 'error'); return; }
                showAlert('Agreement form saved.', 'success');
            } catch {
                showAlert('Failed to save form data.', 'error');
            }
        }

        // ── Form submit → generate PDF → open new tab ─────────────────────

        document.getElementById('agreementInlineForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();
            const data = _agrCollectFormData();
            if (!_agrValidate(data)) return;

            const err = document.getElementById('agreementInlineError');
            if (err) { err.style.display = 'none'; err.textContent = ''; }

            const btn = document.getElementById('agrGenerateBtn');
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating\u2026'; }

            try {
                const res = await fetch(`${API_BASE}/admin/agreements/generate`, {
                    method: 'POST',
                    headers: await authHeaders(),
                    body: JSON.stringify(data)
                });
                const d = await res.json();
                if (!res.ok) {
                    const msg = d.errors
                        ? Object.values(d.errors).flat().join(' ')
                        : (d.message || 'Failed to generate agreement.');
                    if (err) { err.textContent = msg; err.style.display = 'block'; }
                    showAlert(msg, 'error');
                    return;
                }
                // Download and open the generated .pdf
                if (d.url) {
                    await _agrDownloadPdf(d.url, d.filename || 'Agreement.pdf');
                }
                showAlert('Agreement PDF generated successfully.', 'success');
            } catch {
                if (err) { err.textContent = 'Server error. Please try again.'; err.style.display = 'block'; }
                showAlert('Failed to generate agreement.', 'error');
            } finally {
                if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-file-export"></i> Generate Agreement'; }
            }
        });

        /** Open generated PDF in a new tab and trigger a download with the given filename. */
        async function _agrDownloadPdf(url, filename) {
            try {
                window.open(url, '_blank');
                const res = await fetch(url);
                if (res.ok) {
                    const blob = await res.blob();
                    const objectUrl = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = objectUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    setTimeout(() => URL.revokeObjectURL(objectUrl), 1500);
                }
            } catch {
                window.open(url, '_blank');
            }
        }



        // =====================================================================
        // EDIT AGREEMENT CONTENT PAGE JS
        // =====================================================================

        function hideEditAgreementContentPageUi() {
            const page = document.getElementById('editAgreementContentPage');
            if (page) page.classList.remove('is-open');
        }

        async function openEditAgreementContentPage(id = null, opts = {}) {
            hideAllAdminFormPages();
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            setActiveAdminNav('agreements');
            const dash = document.getElementById('dashboardSection');
            if (dash) dash.style.display = 'flex';
            const page = document.getElementById('editAgreementContentPage');
            if (page) page.classList.add('is-open');
            setAdminShellFormChrome('Agreement', 'Agreement Template');

            // Which template: 1) id from the URL / caller  2) the one used last  3) first in the dropdown
            const sel     = document.getElementById('agreementTemplateId');
            const firstId = (sel && sel.options.length) ? Number(sel.options[0].value) : null;
            const wanted  = Number(id) || agreementTemplateId || firstId;
            if (sel && wanted) { sel.value = String(wanted); refreshUiSelect(sel); }
            const ok = await loadAgreementTemplate(wanted, { skipPush: opts.skipPush === true, silent: wanted !== firstId });
            if (!ok && firstId && wanted !== firstId) {
                // unknown id in the URL -> fall back to the first template and fix the URL
                if (sel) { sel.value = String(firstId); refreshUiSelect(sel); }
                await loadAgreementTemplate(firstId, { replace: true });
            }
        }

        // ── Agreement templates (one row per type, loaded by id; the id is shown in the URL) ──
        let agreementTemplateId = null;
        let agreementTemplateNameSaved = '';

        function agreementTemplatePath(id) { return `/agreements/template/${id}/edit`; }

        /** Load one template into the editor and show its id in the URL (/agreements/template/{id}/edit). */
        async function loadAgreementTemplate(id, opts = {}) {
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/template?template_id=${encodeURIComponent(id || '')}`, { headers: await authHeaders() });
                const d   = await res.json();
                if (!res.ok) {
                    if (!opts.silent) showAlert(d.message || 'Failed to load template.', 'error');
                    return false;
                }
                agreementTemplateId = Number(d.data.id);
                agreementTemplateNameSaved = d.data.template_name || '';
                const nameInput = document.getElementById('agreementTemplateName');
                if (nameInput) {
                    nameInput.value = agreementTemplateNameSaved;
                    syncFormFloatFields(document.getElementById('editAgreementContentPage'));
                }

                const path = agreementTemplatePath(agreementTemplateId);
                if (appPath() !== path) {
                    if (history.pushState) {
                        if (opts.skipPush || opts.replace) history.replaceState(null, null, path);
                        else history.pushState(null, null, path);
                    } else {
                        location.pathname = appUrl(path);
                    }
                }
                const sel = document.getElementById('agreementTemplateId');
                if (sel && sel.value !== String(agreementTemplateId)) { sel.value = String(agreementTemplateId); refreshUiSelect(sel); }

                _initAgreementTinyMce(d.data.content || '');
                return true;
            } catch {
                if (!opts.silent) showAlert('Failed to load template.', 'error');
                return false;
            }
        }

        /** Dropdown changed: load that template (ask first if the current one has unsaved edits). */
        async function onAgreementTemplateChange(newId) {
            const sel = document.getElementById('agreementTemplateId');
            const ed  = (typeof tinymce !== 'undefined') ? tinymce.get('agreementTemplateEditor') : null;
            const nameNow = (document.getElementById('agreementTemplateName')?.value || '').trim();
            const nameDirty = nameNow !== agreementTemplateNameSaved;
            if (((ed && ed.isDirty()) || nameDirty) && !confirm('You have unsaved changes in this template. Switch anyway?')) {
                if (sel) { sel.value = String(agreementTemplateId); refreshUiSelect(sel); }
                return;
            }
            const ok = await loadAgreementTemplate(Number(newId));
            if (!ok && sel && agreementTemplateId) { sel.value = String(agreementTemplateId); refreshUiSelect(sel); }
        }

        function _initAgreementTinyMce(content) {
            if (typeof tinymce === 'undefined') {
                const ta = document.getElementById('agreementTemplateEditor');
                if (ta) ta.value = content || '';
                return;
            }
            const existing = tinymce.get('agreementTemplateEditor');
            if (existing) {
                existing.setContent(content || '');
                existing.setDirty(false);
                return;
            }
            tinymce.init({
                selector: '#agreementTemplateEditor',
                height: 580,
                menubar: 'file edit view insert format tools table',
                plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime table wordcount pagebreak',
                toolbar: 'undo redo | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | pagebreak | link table | forecolor backcolor | code',
                skin: 'oxide',
                content_css: 'default',
                content_style: 'body { font-family: "Caladea", Cambria, Georgia, serif; font-size: 14.5px; line-height: 1.5; padding: 36px 48px; max-width: 800px; margin: 16px auto; background: #ffffff; color: #111111; box-shadow: 0 0 12px rgba(0,0,0,0.12); border-radius: 4px; } p { margin-bottom: 12px; } .page-break, .mce-pagebreak { border-top: 2px dashed #9ca3af; margin: 28px 0; display: block; position: relative; } .page-break::before, .mce-pagebreak::before { content: "PAGE BREAK"; display: block; text-align: center; color: #9ca3af; font-size: 10px; font-family: sans-serif; letter-spacing: 1px; margin-top: -9px; background: #fff; width: 100px; margin-left: auto; margin-right: auto; }',
                promotion: false,
                branding: false,
                setup: function (editor) {
                    editor.on('init', function () {
                        editor.setContent(content || '');
                        editor.setDirty(false);
                    });
                }
            });
        }

        function closeEditAgreementContentPage() {
            if (typeof tinymce !== 'undefined') {
                const editor = tinymce.get('agreementTemplateEditor');
                if (editor) editor.destroy();
            }
            hideEditAgreementContentPageUi();
            switchTab('agreements');
        }

        function insertAgreementPlaceholder(token) {
            const fullToken = '{' + '{' + token + '}' + '}';
            if (typeof tinymce !== 'undefined' && tinymce.get('agreementTemplateEditor')) {
                tinymce.get('agreementTemplateEditor').insertContent(fullToken);
                return;
            }
            const ta = document.getElementById('agreementTemplateEditor');
            if (!ta) return;
            const start = ta.selectionStart;
            const end   = ta.selectionEnd;
            ta.value    = ta.value.substring(0, start) + fullToken + ta.value.substring(end);
            ta.selectionStart = ta.selectionEnd = start + fullToken.length;
            ta.focus();
        }

        // Wire placeholder buttons via data-token (avoids Blade brace interpolation)
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.placeholder-btn[data-token]');
            if (!btn) return;
            insertAgreementPlaceholder(btn.dataset.token);
        });

        async function resetAgreementTemplate() {
            if (!agreementTemplateId) { showAlert('No template selected.', 'error'); return; }
            const tplLabel = document.getElementById('agreementTemplateId')?.selectedOptions?.[0]?.text || 'this template';
            if (!confirm('Reset "' + tplLabel + '" to the default Leave & License Agreement? Any custom edits to this agreement type will be replaced.')) {
                return;
            }
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/template/reset`, {
                    method: 'POST',
                    headers: await authHeaders(),
                    body: JSON.stringify({ template_id: agreementTemplateId })
                });
                const d = await res.json();
                if (!res.ok) {
                    showAlert(d.message || 'Failed to reset template.', 'error');
                    return;
                }
                const content = (d.data && d.data.content) ? d.data.content : '';
                if (typeof tinymce !== 'undefined' && tinymce.get('agreementTemplateEditor')) {
                    tinymce.get('agreementTemplateEditor').setContent(content);
                } else {
                    const ta = document.getElementById('agreementTemplateEditor');
                    if (ta) ta.value = content;
                }
                showAlert('Agreement template reset to default.', 'success');
            } catch {
                showAlert('Failed to reset template.', 'error');
            }
        }

               /** Show a template's new name in both dropdowns (edit page + Generate Agreement form). */
               function updateAgreementTemplateLabels(id, name) {
            ['agreementTemplateId', 'agrTemplateId'].forEach((selId) => {
                const sel = document.getElementById(selId);
                const opt = sel ? sel.querySelector(`option[value="${id}"]`) : null;
                if (opt) {
                    opt.textContent = name;
                    refreshUiSelect(sel);
                }
            });
        }

        async function saveAgreementTemplate() {
            let content = '';
            if (typeof tinymce !== 'undefined' && tinymce.get('agreementTemplateEditor')) {
                content = tinymce.get('agreementTemplateEditor').getContent();
            } else {
                content = document.getElementById('agreementTemplateEditor')?.value || '';
            }
            if (!agreementTemplateId) { showAlert('No template selected.', 'error'); return; }

            const templateName = (document.getElementById('agreementTemplateName')?.value || '').trim();
            if (!templateName) { showAlert('Please enter a template name.', 'error'); return; }
            if (templateName.length > 100) { showAlert('Template name may not be longer than 100 characters.', 'error'); return; }
            if (!content.trim()) {
                showAlert('Please write some content before saving.', 'error');
                return;
            }
            try {
                const res = await fetch(`${API_BASE}/admin/agreements/template`, {
                    method: 'PUT',
                    headers: await authHeaders(),
                    body: JSON.stringify({ template_id: agreementTemplateId, template_name: templateName, content })
                });
                const d = await res.json();
                if (!res.ok) {
                    const msg = d.errors ? Object.values(d.errors).flat().join(' ') : (d.message || 'Failed to save template.');
                    showAlert(msg, 'error');
                    return;
                }
                agreementTemplateNameSaved = (d.data && d.data.template_name) ? d.data.template_name : templateName;
                updateAgreementTemplateLabels(agreementTemplateId, agreementTemplateNameSaved);
                showAlert('Agreement template saved successfully.', 'success');
                if (typeof tinymce !== 'undefined') tinymce.get('agreementTemplateEditor')?.setDirty(false);
            } catch {
                showAlert('Failed to save template.', 'error');
            }
        }
    </script>
</body>
</html>
