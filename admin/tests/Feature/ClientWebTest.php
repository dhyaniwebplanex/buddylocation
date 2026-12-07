<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClientWebTest extends TestCase
{
    public function test_client_dashboard_routes_return_client_dashboard_view(): void
    {
        $routes = [
            '/dashboard',
            '/dashboard/bookings',
            '/dashboard/bookings/new',
            '/dashboard/transactions',
            '/dashboard/profile',
            '/set-password',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            if ($route === '/set-password') {
                $response->assertViewIs('client.set-password');
            } else {
                $response->assertViewIs('client.dashboard');
            }
        }
    }

    public function test_client_dashboard_shares_admin_shell_markers(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('admin-shell', $content);
        $this->assertStringContainsString('admin-shell-nav-item', $content);
        $this->assertStringContainsString('admin-shell.css', $content);
        $this->assertStringContainsString('admin-ds.css', $content);
        $this->assertStringContainsString('admin-shell.js', $content);
        $this->assertStringNotContainsString('id="liveClock"', $content);
        $this->assertStringNotContainsString("AppTheme.startLiveClock", $content);
        $this->assertStringContainsString('app-shell.css', $content);
        $this->assertStringContainsString('app-data-table.css', $content);
        $this->assertStringContainsString('client-ds.css', $content);
        $this->assertStringContainsString('member-portal', $content);
        $this->assertStringContainsString('app-theme.js', $content);
        $this->assertStringContainsString('app-tokens.css', $content);
        $this->assertStringContainsString('member_theme', $content);
        $this->assertStringContainsString('member_shell_mini', $content);
        $this->assertStringContainsString('admin-shell-footer-user-chip', $content);
        $this->assertStringContainsString('showFooterUserChip', file_get_contents(resource_path('views/partials/admin-shell-open.blade.php')));
        $this->assertStringNotContainsString('id="portalTopbarCta"', $content);
        $this->assertStringContainsString('id="portalListBadge"', $content);
        $this->assertStringNotContainsString('admin-header', $content);
        $this->assertStringNotContainsString('header-tab-item', $content);
        $this->assertStringNotContainsString('body class="admin-app"', $content);
        $this->assertStringNotContainsString('class="admin-app"', $content);
    }

    public function test_client_dashboard_uses_design_kit_list_and_table_shell(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertMatchesRegularExpression('/<[^>]*\bid="teamMembersSection"[^>]*\bds-list-shell|<[^>]*\bds-list-shell[^>]*\bid="teamMembersSection"/', $content);
        $this->assertMatchesRegularExpression('/<[^>]*\bid="tab-bookings"[^>]*\bds-list-shell|<[^>]*\bds-list-shell[^>]*\bid="tab-bookings"/', $content);
        $this->assertMatchesRegularExpression('/<[^>]*\bid="tab-transactions"[^>]*\bds-list-shell|<[^>]*\bds-list-shell[^>]*\bid="tab-transactions"/', $content);
        $this->assertGreaterThanOrEqual(3, substr_count($content, 'table-wrap ds-table-card'));
        $this->assertGreaterThanOrEqual(3, substr_count($content, 'ds-table-scroll'));
        $this->assertGreaterThanOrEqual(3, substr_count($content, 'class="ds-table'));
        $this->assertStringContainsString('ds-table ds-table-transactions', $content);
        $this->assertStringContainsString('ds-cell-amount', $content);
        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertStringContainsString('.table-wrap:not(:has(.ds-table)) td', $clientDs);
        $this->assertStringContainsString('body.member-portal:not(:has(.admin-shell)) .ds-list-shell .ds-table td', $clientDs);
        $this->assertStringContainsString('ds-btn ds-btn-lg ds-btn-primary', $content);
        $this->assertStringContainsString('id="memberBookingStatusTabs"', $content);
        $this->assertStringContainsString('id="memberTxnStatusTabs"', $content);
        $this->assertStringContainsString('id="memberBookingSearch"', $content);
        $this->assertStringContainsString('id="memberTxnSearch"', $content);
        $this->assertStringContainsString('setMemberBookingStatusTab', $content);
        $this->assertStringContainsString('setMemberTxnStatusTab', $content);
        $this->assertStringContainsString("navigatePortal('/dashboard/bookings/new')", $content);
        $this->assertStringContainsString('toolbar-controls-bar ds-filter-bar ds-table-toolbar', $content);
        $this->assertStringContainsString('initUiSelectsIn(document)', $content);
        $this->assertStringContainsString('MEMBER_LIST_FLOAT_FIELD_SELECTOR', $content);
        $this->assertStringContainsString('initMemberListFloatFields', $content);
        $this->assertStringContainsString("clearMemberFloatSelect('memberTxnTypeFilter')", $content);
        $this->assertStringContainsString('ds-list-head', $content);
    }

    public function test_client_dashboard_info_row_has_email_contact_and_desk_count_helpers(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('id="memberInfoRow"', $content);
        $this->assertStringContainsString('id="infoEmail"', $content);
        $this->assertStringContainsString('id="infoPhone"', $content);
        $this->assertStringContainsString('id="infoDeskCount"', $content);
        $this->assertStringContainsString('formatDeskCountDisplay', $content);
        $this->assertStringContainsString('fillMemberInfoCards', $content);
        $this->assertStringContainsString('preferRoom', $content);
        $this->assertStringContainsString('type=printing', $content);
        $this->assertStringNotContainsString('ic-value muted', $content);
    }

    public function test_client_dashboard_has_profile_tab_and_edit_markers(): void
    {
        $response = $this->get('/dashboard/profile');
        $response->assertStatus(200);
        $response->assertViewIs('client.dashboard');
        $content = $response->getContent();

        $this->assertStringContainsString('id="headerUserChip"', $content);
        $this->assertStringContainsString('id="headerUserChipName"', $content);
        $this->assertStringContainsString('id="headerUserChipAvatar"', $content);
        $this->assertStringContainsString("navigatePortal('/dashboard/profile')", $content);
        $this->assertStringContainsString('header-user-chip-name', $content);
        $this->assertDoesNotMatchRegularExpression(
            '/class="header-tab-item[^"]*"[^>]*>\s*(?:<i[^>]*><\/i>\s*)?Profile\s*</',
            $content
        );
        $this->assertStringContainsString('id="tab-profile"', $content);
        $this->assertStringContainsString('id="profileForm"', $content);
        $this->assertStringContainsString('id="passwordForm"', $content);
        $this->assertStringContainsString('Edit profile', $content);
        $this->assertMatchesRegularExpression('/<[^>]*\bid="tab-profile"[^>]*\bds-form-page|<[^>]*\bds-form-page[^>]*\bid="tab-profile"/', $content);
        $this->assertMatchesRegularExpression(
            '/id="tab-profile"[^>]*portal-tab-panel|portal-tab-panel[^>]*id="tab-profile"/',
            $content
        );
        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertMatchesRegularExpression(
            '/body\.member-portal\s+\.portal-tab-panel\s*\{[^}]*display:\s*none\s*!important/s',
            $clientDs
        );
        $this->assertMatchesRegularExpression(
            '/body\.member-portal\s+\.portal-tab-panel\.is-active\s*\{[^}]*display:\s*block\s*!important/s',
            $clientDs
        );
        $adminDs = file_get_contents(public_path('assets/css/admin-ds.css'));
        $this->assertStringContainsString(
            '.admin-form-page.ds-inline-form-page:not(.portal-tab-panel)',
            $adminDs
        );
        $this->assertStringContainsString('admin-form-section-title', $content);
        $this->assertStringContainsString('booking-form-card profile-card', $content);
        $this->assertStringContainsString('ds-form-page-actions', $content);
        $this->assertStringContainsString('ds-field-span-2', $content);
        $this->assertStringNotContainsString('modal-field full-width', $content);
        $this->assertStringContainsString('ds-field-float', $content);
        $this->assertStringContainsString('ds-label-float', $content);
        $this->assertStringContainsString('ds-input', $content);
        $this->assertStringNotContainsString('input-icon-wrap', $content);
        $this->assertStringContainsString('field-error', $content);
        $this->assertStringContainsString('profileNameError', $content);
        $this->assertStringContainsString('profileEmailError', $content);
        $this->assertStringContainsString('profileCurrentPasswordError', $content);
        $this->assertStringContainsString('setProfileFieldError', $content);
        $this->assertStringContainsString('clearProfileFieldError', $content);
        $this->assertStringContainsString('syncUserChip', $content);
        $this->assertStringContainsString('id="profileAccountType"', $content);
        $this->assertStringContainsString('disabled', $content);
        $this->assertStringContainsString('teamDocCell', $content);
        $this->assertStringContainsString('aadhar_card', $content);
        $this->assertStringContainsString("return 'Company certificate'", $content);
        $this->assertStringContainsString("return 'GST certificate'", $content);
        $this->assertStringContainsString('applyMemberProfile', $content);
        $this->assertStringContainsString('/user/profile', $content);
        $this->assertStringContainsString('/user/password', $content);
    }

    public function test_client_dashboard_includes_booking_list_assets_and_complimentary_summary(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('booking-list.js', $content);
        $this->assertStringContainsString('app-data-table.css', $content);
        $this->assertStringContainsString('complimentaryRemaining', $content);
        $this->assertStringContainsString('Book Conference', $content);
        $this->assertStringContainsString('printingComplimentaryRemaining', $content);
        $this->assertStringContainsString('Log Printing', $content);
        $this->assertStringContainsString('member-dash-kpi-actions', $content);
        $this->assertStringNotContainsString('id="complimentaryCards"', $content);
        $this->assertStringContainsString('booking-comp-badge', file_get_contents(public_path('assets/js/booking-list.js')));
        $this->assertStringContainsString('function roomCellHtml', file_get_contents(public_path('assets/js/booking-list.js')));

        $tableCss = file_get_contents(public_path('assets/css/app-data-table.css'));
        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertStringNotContainsString('Complimentary utility CTAs stay navy/black', $clientDs);
        $this->assertStringNotContainsString('Complimentary CTAs: gold kit accent', $clientDs);
        $this->assertStringContainsString('Complimentary CTAs: indigo kit primary', $clientDs);
        $this->assertStringContainsString('body.member-portal .complimentary-summary__cta.ds-btn', $clientDs);
        $this->assertStringContainsString('body.member-portal:has(.admin-shell)', $clientDs);
        $this->assertStringContainsString('admin-shell-user-chip', $clientDs);
        $this->assertStringContainsString('admin-shell-footer-user-chip', $clientDs);
        $this->assertStringNotContainsString('body.member-portal .admin-header {', $clientDs);
        $this->assertStringNotContainsString('linear-gradient(135deg, var(--navy)', $clientDs);
        $this->assertStringContainsString('--brand: #4F46E5', $clientDs);
        $this->assertStringContainsString('--brand-600: #4F46E5', $clientDs);
        $this->assertStringContainsString('light indigo kit', $clientDs);
        $this->assertStringContainsString('body.member-portal #themeToggleBtn', $clientDs);
        $this->assertStringContainsString('admin-shell-dash', $content);
        $this->assertStringContainsString('id="memberDashKpiGrid"', $content);
        $this->assertStringContainsString('id="dashWeekChart"', $content);
        $this->assertStringContainsString('id="dashPipelineDonut"', $content);
        $this->assertStringContainsString('chart.js@', $content);
        $this->assertStringContainsString('/assets/js/admin-charts.js', $content);
        $this->assertStringContainsString('AdminCharts.renderWeekly', $content);
        $this->assertStringContainsString('loadMemberDashboard', $content);
        $this->assertStringContainsString('admin-logo-mark.svg', $content);
        $this->assertStringNotContainsString('buddy-location-logo.svg', $content);
        $this->assertStringContainsString('forceLight: true', $content);
        $this->assertStringContainsString('transactionTypePillHtml', $content);
        $this->assertStringContainsString('downloadMemberInvoice', $content);
        $this->assertStringContainsString('Download invoice PDF', $content);
        $this->assertStringContainsString('Design Kit light chrome', $clientDs);
        $this->assertStringContainsString('border-left: 3px solid var(--gold)', $clientDs);
        $this->assertDoesNotMatchRegularExpression(
            '/body\.member-portal \.welcome-card(?:\.ds-page-header)?\s*\{[^}]*linear-gradient\(135deg,\s*var\(--navy\)/s',
            $clientDs
        );
        $this->assertMatchesRegularExpression(
            '/\.status-pill \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;/s',
            $tableCss
        );
        $this->assertMatchesRegularExpression(
            '/body\.member-portal \.status-pill,\s*body\.member-portal \.booking-status-pill \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;/s',
            $clientDs
        );
        $this->assertMatchesRegularExpression(
            '/body\.member-portal \.entries-badge \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;/s',
            $clientDs
        );
        $this->assertStringNotContainsString('.status-pill::before', $tableCss);
        $this->assertStringNotContainsString('.booking-status-pill::before', $tableCss);
        $this->assertStringNotContainsString('.status-pill::before', $clientDs);
        $this->assertStringNotContainsString('.booking-status-pill::before', $clientDs);
        $this->assertStringContainsString('--navy: var(--brand-600)', $clientDs);
        $this->assertStringContainsString('--gold: var(--brand-600)', $clientDs);
        $this->assertStringNotContainsString('#c4975a', $clientDs);
        $this->assertStringNotContainsString('#091123', $clientDs);
        $this->assertStringNotContainsString('#d4b06a', $clientDs);
    }

    public function test_client_booking_form_has_conference_complimentary_hint_markers(): void
    {
        $response = $this->get('/dashboard/bookings/new');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('bookComplimentaryHint', $content);
        $this->assertStringContainsString('booking-complimentary-hint', $content);
        $this->assertStringContainsString('refreshMemberComplimentaryHint', $content);
        $this->assertStringContainsString('isMemberConferenceComplimentaryEligible', $content);
        $this->assertStringContainsString('bookPages', $content);
        $this->assertStringContainsString('isMemberPrintingRoom', $content);
        $this->assertStringContainsString('booking-list.js', $content);
        $this->assertStringContainsString('app-data-table.css', $content);
    }

    public function test_client_dashboard_has_booking_form_page_and_no_modal(): void
    {
        $response = $this->get('/dashboard/bookings/new');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertMatchesRegularExpression('/<[^>]*\bid="bookingFormPage"[^>]*\bbooking-form-page[^>]*\bds-form-page|<[^>]*\bbooking-form-page[^>]*\bds-form-page[^>]*\bid="bookingFormPage"/', $content);
        $this->assertStringContainsString('memberCalMonthTitle', $content);
        $this->assertStringContainsString('booking-calendar.js', $content);
        $this->assertStringContainsString('booking-calendar.css', $content);
        $this->assertStringContainsString('modal-form-grid', $content);
        $this->assertStringContainsString('ds-field-float', $content);
        $this->assertStringContainsString('ds-label-float', $content);
        $this->assertStringContainsString('ds-input', $content);
        $this->assertStringNotContainsString('input-icon-wrap', $content);
        $this->assertStringContainsString('booking-form-actions', $content);
        $this->assertStringNotContainsString('bookModal', $content);
        $this->assertStringNotContainsString('openBookModal', $content);
        $this->assertStringNotContainsString('booking-form-toolbar', $content);
        $this->assertStringContainsString('setMemberShellFormChrome', $content);
        $this->assertStringContainsString("setMemberShellFormChrome('Booking', 'New Booking')", $content);
        $this->assertStringContainsString('admin-shell-breadcrumb-parent', $content);
        $this->assertStringContainsString('admin-shell-breadcrumb-current', $content);
    }

    public function test_client_dashboard_has_theme_markers(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('member_theme', $content);
        $this->assertStringContainsString('data-theme', $content);
        $this->assertStringContainsString("data-theme', 'light'", $content);
        $this->assertStringContainsString('forceLight: true', $content);
        $this->assertStringContainsString("toggleBtnId: 'themeToggleBtn'", $content);
        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertStringContainsString('body.member-portal #themeToggleBtn', $clientDs);
        $this->assertStringContainsString('display: none !important', $clientDs);
    }

    public function test_client_login_bootstraps_theme_from_storage(): void
    {
        $login = $this->get('/login');
        $login->assertStatus(200);
        $login->assertViewIs('client.login');
        $loginContent = $login->getContent();

        $this->assertStringContainsString('data-theme="light"', $loginContent);
        $this->assertStringContainsString('class="auth-page"', $loginContent);
        $this->assertStringContainsString('body class="auth-page" data-theme="light"', $loginContent);
        $this->assertStringContainsString('<html lang="en" data-theme="light">', $loginContent);
        $this->assertStringNotContainsString("localStorage.getItem('admin_theme')", $loginContent);
        $this->assertStringContainsString("localStorage.getItem('member_theme')", $loginContent);
        $this->assertStringContainsString("setAttribute('data-theme'", $loginContent);
        $this->assertStringContainsString('app-tokens.css', $loginContent);
        $this->assertStringContainsString('client-ds.css', $loginContent);
        $this->assertStringContainsString('Navbar_logo.svg', $loginContent);
        $this->assertStringContainsString('logo-light', $loginContent);
        $this->assertStringNotContainsString('bootstrap.min.css', $loginContent);
        $this->assertStringNotContainsString('/css/style.css', $loginContent);
        $this->assertStringNotContainsString('<style>', $loginContent);

        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertStringContainsString('body.auth-page', $clientDs);
        $this->assertStringContainsString('box-sizing: border-box', $clientDs);
        $this->assertStringContainsString('max-width: 100%', $clientDs);
        $this->assertStringContainsString('.auth-logo .logo-light', $clientDs);
        $this->assertStringContainsString('display: block', $clientDs);
    }

    public function test_client_set_password_bootstraps_theme_and_overflow_fix(): void
    {
        $setPassword = $this->get('/set-password');
        $setPassword->assertStatus(200);
        $setPassword->assertViewIs('client.set-password');
        $content = $setPassword->getContent();

        $this->assertStringContainsString('data-theme="light"', $content);
        $this->assertStringContainsString('body class="auth-page" data-theme="light"', $content);
        $this->assertStringContainsString('<html lang="en" data-theme="light">', $content);
        $this->assertStringNotContainsString("localStorage.getItem('admin_theme')", $content);
        $this->assertStringContainsString("localStorage.getItem('member_theme')", $content);
        $this->assertStringContainsString("setAttribute('data-theme'", $content);
        $this->assertStringContainsString('app-tokens.css', $content);
        $this->assertStringContainsString('client-ds.css', $content);
        $this->assertStringContainsString('auth-card', $content);
        $this->assertStringContainsString('validate-set-password', $content);
        $this->assertStringContainsString('1 hour', $content);
        $this->assertStringContainsString('Navbar_logo.svg', $content);
        $this->assertStringContainsString('logo-light', $content);
        $this->assertStringNotContainsString('<style>', $content);
        $this->assertStringNotContainsString('48 hours', $content);
        $this->assertStringNotContainsString('Member Portal', $content);

        $clientDs = file_get_contents(public_path('assets/css/client-ds.css'));
        $this->assertStringContainsString('box-sizing: border-box', $clientDs);
        $this->assertStringContainsString('max-width: 100%', $clientDs);
        $this->assertStringContainsString('.auth-logo .logo-light', $clientDs);
    }

    public function test_admin_bookings_new_and_edit_use_shared_shell_and_calendar(): void
    {
        foreach (['/bookings/new', '/bookings/5/edit'] as $route) {
            $response = $this->get($route);
            $response->assertStatus(200)->assertViewIs('admin.index');
            $content = $response->getContent();

            $this->assertStringContainsString('booking-form-page', $content);
            $this->assertStringContainsString('adminCalMonthTitle', $content);
            $this->assertStringContainsString('booking-calendar.css', $content);
            $this->assertStringContainsString('booking-calendar.js', $content);
            $this->assertStringContainsString('app-shell.css', $content);
            $this->assertStringContainsString('app-theme.js', $content);
            $this->assertStringContainsString('modal-form-grid', $content);
            $this->assertStringContainsString('ds-field-float', $content);
            $this->assertStringContainsString('ds-label-float', $content);
        }
    }
}
