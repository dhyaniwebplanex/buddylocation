<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminWebTest extends TestCase
{
    public function test_login_page_returns_client_login_view(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200)
            ->assertViewIs('client.login');
    }

    public function test_admin_routes_return_admin_index_view(): void
    {
        $routes = [
            '/enquiries',
            '/enquiries/new',
            '/enquiries/5/edit',
            '/enquiries/5/create-user',
            '/members',
            '/members/new',
            '/members/5/team-members/new',
            '/members/5/team-members/9/edit',
            '/members/5/edit',
            '/testimonials',
            '/bookings',
            '/bookings/new',
            '/bookings/5/edit',
            '/transactions',
            '/transactions/new',
            '/transactions/5/edit',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200)
                ->assertViewIs('admin.index');
        }
    }

    public function test_admin_index_contains_client_side_login_redirect_logic(): void
    {
        $response = $this->get('/enquiries');

        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('redirectToLogin', $content);
        $this->assertStringContainsString('getSafeAdminRedirectPath', $content);
        $this->assertStringContainsString("'/login?redirect='", $content);
        $this->assertStringContainsString('handleUnauthorized', $content);
    }

    public function test_client_login_contains_safe_admin_redirect_logic(): void
    {
        $response = $this->get('/login?redirect=/enquiries');

        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('getSafeAdminRedirectPath', $content);
        $this->assertStringContainsString('getRedirectParam', $content);
        $this->assertStringContainsString('getAdminLandingUrl', $content);
    }

    public function test_legacy_admin_routes_redirect_to_new_clean_urls(): void
    {
        $this->get('/admin')->assertRedirect('/');
        $this->get('/admin/dashboard')->assertRedirect('/');
        $this->get('/admin/members')->assertRedirect('/members');
        $this->get('/admin/bookings')->assertRedirect('/bookings');
    }

    public function test_root_returns_admin_index_view(): void
    {
        $this->get('/')->assertStatus(200)->assertViewIs('admin.index');
    }

    public function test_admin_index_contains_shared_shell_markers(): void
    {
        $response = $this->get('/enquiries');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('app-shell.css', $content);
        $this->assertStringContainsString('app-tokens.css', $content);
        $this->assertStringContainsString('admin-ds.css', $content);
        $this->assertStringContainsString('admin-shell.css', $content);
        $this->assertStringContainsString('admin-app', $content);
        $this->assertStringContainsString('adminShell', $content);
        $this->assertStringContainsString('admin-shell-nav-item', $content);
        $this->assertStringContainsString('tab-dashboard', $content);
        $this->assertStringContainsString('admin-shell-dash', $content);
        $this->assertStringContainsString('loadAdminDashboard', $content);
        $this->assertStringContainsString('app-theme.js', $content);
        $this->assertStringContainsString('admin-shell.js', $content);
        $this->assertStringContainsString('adminShellCollapseBtn', $content);
        $this->assertStringContainsString('admin-shell-collapse-icon-left', $content);
        $this->assertStringContainsString('admin-shell-collapse-icon-right', $content);
        $this->assertStringContainsString("'name' => 'chevrons-left'", file_get_contents(resource_path('views/partials/admin-shell-open.blade.php')));
        $this->assertStringContainsString("'name' => 'chevrons-right'", file_get_contents(resource_path('views/partials/admin-shell-open.blade.php')));
        $this->assertStringContainsString('admin_shell_mini', $content);
        // Sidebar: brand role badge only — no middle identity card (avatar / name / role row)
        $this->assertStringContainsString('id="adminShellBrandBadge"', $content);
        $this->assertStringContainsString('admin-shell-brand-badge', $content);
        // Brand (logo + title + badge) → admin Dashboard tab; collapse chevron stays separate
        $this->assertStringContainsString('class="admin-shell-brand"', $content);
        $this->assertStringContainsString("event.preventDefault(); switchTab('dashboard')", $content);
        $this->assertStringContainsString('aria-label="Go to Dashboard"', $content);
        $this->assertStringNotContainsString("'logoTarget' => '_blank'", file_get_contents(resource_path('views/admin/index.blade.php')));
        $this->assertMatchesRegularExpression('/\.admin-shell-brand\s*\{[^}]*cursor:\s*pointer/s', file_get_contents(public_path('assets/css/admin-shell.css')));
        $this->assertStringContainsString('syncAdminShellUser', $content);
        $this->assertStringContainsString("user.role === 'superadmin'", $content);
        $this->assertStringContainsString('Super Admin', $content);
        $this->assertStringNotContainsString('admin-shell-account', $content);
        $this->assertStringNotContainsString('admin-shell-avatar', $content);
        $this->assertStringNotContainsString('admin-shell-account-name', $content);
        $this->assertStringNotContainsString("'badge' => 'ADMIN'", $content);
        $this->assertStringContainsString('Public+Sans', $content);
        $this->assertStringContainsString('dashKpiEnquiries', $content);
        $this->assertStringContainsString('chart-card-header', $content);
        // Dashboard charts — Chart.js area + donut (not CSS bar stubs)
        $this->assertStringContainsString('Weekly activity', $content);
        $this->assertStringContainsString('id="dashWeekChart"', $content);
        $this->assertStringContainsString('id="dashPipelineDonut"', $content);
        $this->assertStringContainsString('data-chart="area"', $content);
        $this->assertStringContainsString('data-chart="donut"', $content);
        $this->assertStringContainsString('chart.js@', $content);
        $this->assertStringContainsString('/assets/js/admin-charts.js', $content);
        $this->assertStringContainsString('AdminCharts.renderWeekly', $content);
        $this->assertStringContainsString('AdminCharts.renderPipeline', $content);
        $this->assertStringNotContainsString('id="dashWeekBars"', $content);
        $this->assertStringNotContainsString('id="dashPipelineBars"', $content);
        $this->assertStringNotContainsString('admin-shell-design/js/sample-charts.js', $content);
        $this->assertFileExists(public_path('assets/js/admin-charts.js'));
        $adminCharts = file_get_contents(public_path('assets/js/admin-charts.js'));
        $this->assertStringContainsString('tension', $adminCharts);
        $this->assertStringContainsString('doughnut', $adminCharts);
        $this->assertStringContainsString('donutCenter', $adminCharts);
        $this->assertStringNotContainsString('sample-accent-change', $adminCharts);
        $this->assertStringContainsString('openTransactionFormPage', $content);
        // Dashboard period filter (Today / Week / Month / Year / All) + action buttons
        $this->assertStringContainsString('id="dashPeriodTabs"', $content);
        foreach (['today', 'week', 'month', 'year', 'all'] as $period) {
            $this->assertStringContainsString('data-period="'.$period.'"', $content);
        }
        $this->assertStringContainsString('dash-period-tab is-active" role="tab" data-period="week"', $content);
        $this->assertStringContainsString('setDashPeriod', $content);
        $this->assertStringContainsString('dashBuildPeriod', $content);
        $this->assertStringContainsString('id="dashActivitySub"', $content);
        $this->assertStringContainsString('id="dashPipelineSub"', $content);
        $this->assertStringContainsString('id="dashKpiBookingsToday"', $content);
        // Clickable KPI cards: <button>s that open the matching tab with period/status filters
        $this->assertStringContainsString('function openDashKpi', $content);
        foreach (['enquiries', 'members', 'bookings', 'payments'] as $kpi) {
            $this->assertStringContainsString('class="dash-kpi-card dash-kpi-card--link" data-kpi="'.$kpi.'" onclick="openDashKpi(\''.$kpi.'\')"', $content);
        }
        $this->assertStringContainsString("switchTab('enquiries')", $content);
        $this->assertStringContainsString("switchTab('transactions')", $content);
        $this->assertStringContainsString("setVal('transactionStatusFilter', 'pending')", $content);
        $this->assertStringContainsString("setVal('bookingDateFrom', from)", $content);
        // Enquiries has no visible Created From/To inputs; the KPI period lives in JS state and is still sent as date_from/date_to
        $this->assertStringContainsString('enquiryPeriod = { from, to };', $content);
        $this->assertStringNotContainsString('id="filterCreatedFrom"', $content);
        $this->assertStringNotContainsString('id="filterCreatedTo"', $content);
        $this->assertStringContainsString('&date_from=${encodeURIComponent(createdFrom)}', $content);
        $this->assertStringContainsString('id="dashKpiEnquiries"', $content);
        $this->assertStringContainsString('id="dashKpiMembers"', $content);
        $this->assertStringContainsString('id="dashKpiPendingPayments"', $content);
        // Dashboard Recent Enquiries — Name+email stack, Number, Team size, Status chip
        $this->assertStringContainsString('id="dashRecentEnquiries"', $content);
        $this->assertStringContainsString('dash-table-enquiries', $content);
        $this->assertStringContainsString('<th>Number</th>', $content);
        $this->assertStringContainsString('<th>Team size</th>', $content);
        $this->assertStringContainsString('dash-person-stack', $content);
        $this->assertStringContainsString('dash-person-email', $content);
        $this->assertStringContainsString('dash-cell-number', $content);
        $this->assertStringContainsString('dash-cell-team', $content);
        $this->assertStringContainsString('e.team_size', $content);
        $this->assertStringContainsString('e.email', $content);
        $this->assertStringContainsString("emptyList('dashRecentEnquiries', period === 'all' ? 'No enquiries yet' : `No enquiries \${phrase}`, 4)", $content);
        $this->assertStringContainsString("emptyList('dashRecentEnquiries', 'Could not load enquiries', 4)", $content);
        $this->assertStringNotContainsString('<th>Contact</th>', $content);
        $shellCssRecent = file_get_contents(public_path('assets/css/admin-shell.css'));
        $this->assertStringContainsString('.dash-person-stack', $shellCssRecent);
        $this->assertStringContainsString('.dash-person-email', $shellCssRecent);
        $this->assertStringContainsString('.dash-table-enquiries', $shellCssRecent);
        foreach (['admin-shell.css', 'admin-ds.css'] as $css) {
            $this->assertStringContainsString('.dash-kpi-card--link:focus-visible', file_get_contents(public_path('assets/css/'.$css)));
        }
        $this->assertStringContainsString('class="dash-toolbar"', $content);
        $this->assertStringContainsString('onclick="openEnquiryFormPage()"', $content);
        $this->assertStringContainsString('onclick="openBookingFormPage()"', $content);
        $this->assertStringContainsString('class="ds-btn ds-btn-primary ds-btn-lg" onclick="openEnquiryFormPage()"', $content);
        $this->assertStringContainsString('class="ds-btn ds-btn-outline ds-btn-lg" onclick="openBookingFormPage()"', $content);
        $this->assertStringContainsString('class="ds-btn ds-btn-outline ds-btn-lg" onclick="openTransactionFormPage()"', $content);
        $adminDs = file_get_contents(public_path('assets/css/admin-ds.css'));
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ds-btn-primary', $adminDs);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ds-btn-outline', $adminDs);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ds-btn-danger', $adminDs);
        $this->assertStringContainsString('--brand-glow', $adminDs);
        $this->assertStringContainsString('--danger-glow', $adminDs);
        // Shared confirm modal uses kit outline + danger/primary (not legacy btn-danger / btn-modal-cancel)
        $this->assertStringContainsString('id="confirmModal"', $content);
        $this->assertStringContainsString('class="ds-btn ds-btn-outline ds-btn-lg" onclick="closeConfirmModal(false)"', $content);
        $this->assertStringContainsString('id="confirmModalBtn" class="ds-btn ds-btn-danger ds-btn-lg"', $content);
        $this->assertStringContainsString("btn.classList.toggle('ds-btn-danger', !isPrimary)", $content);
        $this->assertStringContainsString("btn.classList.toggle('ds-btn-primary', isPrimary)", $content);
        $this->assertStringContainsString('#confirmModal .ds-confirm-actions > .ds-btn', $adminDs);
        $this->assertStringNotContainsString('id="confirmModalBtn" class="btn-danger', $content);
        $this->assertStringNotContainsString('.admin-shell-dash .dash-actions .btn-add', $adminDs);
        $this->assertStringContainsString('.dash-period-tab', $adminDs);
        $this->assertStringContainsString('.dash-toolbar', $adminDs);
        $this->assertStringNotContainsString('dash-page-header', $content);
        $this->assertStringContainsString('admin_theme', $content);
        $this->assertStringContainsString('forceLight: true', $content);
        $this->assertStringContainsString("writeKeys: ['admin_theme']", $content);
        $this->assertStringNotContainsString('id="themeToggleBtn"', $content);
        $this->assertStringNotContainsString('DARK MODE OVERRIDES', $content);
        $this->assertStringNotContainsString('liveClock', $content);
        $this->assertStringNotContainsString('admin-shell-clock', $content);
        $this->assertStringNotContainsString('startLiveClock', $content);
        $this->assertFileExists(public_path('assets/js/admin-shell.js'));
        $shellCss = file_get_contents(public_path('assets/css/admin-shell.css'));
        $this->assertStringContainsString('is-mini', $shellCss);
        $this->assertStringContainsString('--sidebar-w', $shellCss);
        // Mini rail: brand above ChevronsRight (Rainstream flex-col); expanded shows left only
        $this->assertStringContainsString('.admin-shell.is-mini .admin-shell-brand-row', $shellCss);
        $this->assertStringContainsString('flex-direction: column', $shellCss);
        $this->assertStringContainsString('.admin-shell-collapse-btn .admin-shell-collapse-icon-right', $shellCss);
        $this->assertStringContainsString('.admin-shell.is-mini .admin-shell-collapse-btn .admin-shell-collapse-icon-left', $shellCss);
        $this->assertStringContainsString('.admin-shell.is-mini .admin-shell-collapse-btn .admin-shell-collapse-icon-right', $shellCss);
        $this->assertStringNotContainsString('[data-theme="dark"]', $shellCss);
        $dsCss = file_get_contents(public_path('assets/css/admin-ds.css'));
        $this->assertStringContainsString('--sidebar-w: 280px', $dsCss);
        $this->assertStringContainsString('--sidebar-mini-w: 88px', $dsCss);
        $this->assertStringContainsString('--ink-100:', $dsCss);
        $this->assertStringContainsString('Public Sans', $dsCss);
        $this->assertStringContainsString('color-scheme: light', $dsCss);
        $this->assertStringContainsString('html[data-theme="dark"] :is(body.admin-app, body.member-portal:has(.admin-shell))', $dsCss);
        $this->assertStringNotContainsString('background: #1f2937', $dsCss);
        $this->assertStringNotContainsString('background: #111827', $dsCss);
        $indexBlade = file_get_contents(resource_path('views/admin/index.blade.php'));
        $this->assertStringContainsString("'showTheme' => false", $indexBlade);
        // Phase 0 — fixed indigo brand on body.admin-app
        $this->assertStringContainsString('#4F46E5', $dsCss);
        $this->assertStringContainsString('--brand-600', $dsCss);
        // Phase 1 — Enquiries list + form chrome (IDs preserved)
        $this->assertStringContainsString('id="tab-enquiries"', $content);
        $this->assertStringContainsString('ds-list-shell', $content);
        $this->assertStringContainsString('ds-filter-bar', $content);
        $this->assertStringContainsString('id="perPageSelect"', $content);
        $this->assertStringContainsString('id="searchInput"', $content);
        // Enquiries filter row — one cohesive unit (single toolbar row: Show · Team size, Source, Follow-up date · Search)
        foreach (['filterStatus', 'filterTeam', 'filterSource', 'filterDate'] as $filterId) {
            $this->assertStringContainsString('id="'.$filterId.'"', $content);
        }
        $this->assertStringNotContainsString('id="clearFiltersBtn"', $content);
        $this->assertStringNotContainsString('filter-clear-btn', $content);
        $this->assertStringContainsString('perpage-filter-item filter-item', $content);
        $this->assertStringContainsString('filter-search-item', $content);
        $this->assertStringContainsString('ds-search-input-control', $content);
        $this->assertStringContainsString('.filter-search-item', $dsCss);
        $this->assertStringContainsString('.toolbar:has(+ .table-wrap.ds-table-card)', $dsCss);
        $this->assertStringNotContainsString('.ds-list-shell .filter-clear-btn', $dsCss);
        $this->assertStringContainsString('.ds-list-shell .ds-float-clear', $dsCss);
        $this->assertStringContainsString('.ds-list-shell .ds-float-field .input-icon-wrap.date-field', $dsCss);
        // Sample kit CSS/JS must never be linked from the live admin
        $this->assertStringNotContainsString('admin-shell-design/', $content);
        // Enquiries has no top KPI cards (those live on Dashboard only)
        foreach (['statTotal', 'statNew', 'statProgress', 'statConverted', 'fetchStats'] as $removed) {
            $this->assertStringNotContainsString($removed, $content);
        }
        $this->assertStringContainsString('id="enquiriesTableBody"', $content);
        $this->assertStringContainsString('ds-table-card', $content);
        $this->assertStringContainsString('loadEnquiries', $content);
        $this->assertStringContainsString('openEnquiryFormPage', $content);
        $this->assertStringContainsString('id="enquiryFormPage"', $content);
        $this->assertStringContainsString('setAdminShellFormChrome', $content);
        $this->assertStringContainsString("setAdminShellFormChrome('Enquiries', 'Add Enquiries')", $content);
        $this->assertStringContainsString("setAdminShellFormChrome('Enquiries', 'Edit Enquiry')", $content);
        // Form-page breadcrumb parent (e.g. Enquiries / Edit Enquiry) is clickable back to list
        $this->assertStringContainsString('function adminFormPageBackToList', $content);
        $this->assertStringContainsString('admin-shell-breadcrumb-parent', $content);
        $this->assertStringContainsString('ADMIN_SHELL_FORM_PARENT', $content);
        $this->assertStringContainsString("Enquiries: '/enquiries'", $content);
        $this->assertStringContainsString('closeEnquiryFormPage()', $content);
        $this->assertStringNotContainsString('enquiryPageSubtitle', $content);
        $this->assertStringNotContainsString('enquiryPageTitle', $content);
        // List-page topbar taglines removed — title + entries badge only (form breadcrumbs stay)
        foreach ([
            'Lead pipeline',
            'Companies & individuals',
            'Rooms & calendar',
            'Website reviews',
            'Deposits & rent',
            'Generate PDF agreements',
            'Enquiries, bookings and payments at a glance',
        ] as $removedTagline) {
            $this->assertStringNotContainsString($removedTagline, $content, "List tagline must be gone: {$removedTagline}");
        }
        $this->assertStringContainsString("dashboard: ['Dashboard', '']", $content);
        $this->assertStringContainsString("enquiries: ['Enquiries', '']", $content);
        $this->assertStringContainsString("members: ['Members', '']", $content);
        $this->assertMatchesRegularExpression(
            '/id="adminShellTopbarSubtitle"[^>]*\bhidden\b/',
            $content,
            'List topbar subtitle element must start hidden (no SSR tagline)'
        );
        // In-card Back + title toolbar removed from admin form pages (Cancel remains)
        $this->assertDoesNotMatchRegularExpression('/id="enquiryFormPage"[\s\S]*?booking-form-back/', $content);
        $this->assertDoesNotMatchRegularExpression('/id="bookingFormPage"[\s\S]*?booking-form-back/', $content);
        $this->assertDoesNotMatchRegularExpression('/id="memberFormPage"[\s\S]*?class="booking-form-back"/', $content);
        $this->assertStringContainsString('ds-form-page', $content);
        $this->assertStringContainsString('--ds-control-bd-hover', $dsCss);
        $this->assertStringContainsString('--ds-control-focus-halo', $dsCss);
        $this->assertStringContainsString('.ds-list-shell', $dsCss);
        $this->assertStringContainsString('ds-search-input', $dsCss);
        // Remaining tabs — shared list/form chrome (handlers preserved)
        $this->assertStringContainsString('id="tab-members"', $content);
        $this->assertStringContainsString('id="membersTableBody"', $content);
        $this->assertStringContainsString('loadMembers', $content);
        $this->assertStringContainsString('id="memberFormPage"', $content);
        $this->assertStringContainsString('id="tab-bookings"', $content);
        $this->assertStringContainsString('id="bookingsTableBody"', $content);
        $this->assertStringContainsString('loadBookings', $content);
        $this->assertStringContainsString('id="bookingFormPage"', $content);
        $this->assertStringContainsString('id="tab-transactions"', $content);
        $this->assertStringContainsString('id="transactionsTableBody"', $content);
        $this->assertStringContainsString('loadTransactions', $content);
        $this->assertStringContainsString('id="transactionFormPage"', $content);
        $this->assertStringContainsString('id="tab-testimonials"', $content);
        $this->assertStringContainsString('id="agreementInlineCard"', $content);
        $this->assertMatchesRegularExpression('/id="tab-members"[^>]*ds-list-shell/', $content);
        $this->assertMatchesRegularExpression('/id="tab-bookings"[^>]*ds-list-shell/', $content);
        $this->assertMatchesRegularExpression('/id="tab-transactions"[^>]*ds-list-shell/', $content);
        $this->assertMatchesRegularExpression('/id="memberFormPage"[^>]*ds-form-page/', $content);
        // Members Add/Edit kit footer + file drops (Individual + Business share one form page)
        $memberChunk = (string) preg_replace('/.*id="memberFormPage"/s', '', $content, 1);
        $memberChunk = (string) preg_replace('/id="tab-bookings".*/s', '', $memberChunk, 1);
        $this->assertStringContainsString('id="addDirectMemberForm"', $memberChunk);
        $this->assertStringContainsString('id="editUserForm"', $memberChunk);
        $this->assertMatchesRegularExpression(
            '/id="addDirectMemberForm"[\s\S]*?class="booking-form-actions ds-form-page-actions"[\s\S]*?onclick="closeMemberFormPage\(\)"[\s\S]*?Add Member<\/button>/',
            $memberChunk
        );
        $this->assertMatchesRegularExpression(
            '/id="editUserForm"[\s\S]*?class="booking-form-actions ds-form-page-actions"[\s\S]*?onclick="closeMemberFormPage\(\)"[\s\S]*?Save Changes<\/button>/',
            $memberChunk
        );
        // Member contact grid: Name/Email/Phone → Address/Notes → Type|Password/Join/Last → GSTIN/Rent/GST+Status → Desk/Count → Uploads
        $this->assertGreaterThanOrEqual(2, substr_count($memberChunk, 'member-contact-grid'));
        $this->assertGreaterThanOrEqual(2, substr_count($memberChunk, 'member-gst-status-row'));
        // Address/Notes halves only (Individual desk lives with Aadhar/PAN; biz desk pair uses member-desk-row)
        $this->assertGreaterThanOrEqual(4, substr_count($memberChunk, 'member-contact-half'));
        $this->assertGreaterThanOrEqual(2, substr_count($memberChunk, 'member-desk-row'));
        $this->assertGreaterThanOrEqual(12, substr_count($memberChunk, 'member-contact-quarter'));
        $this->assertStringNotContainsString('member-gst-cell', $memberChunk);
        $this->assertStringNotContainsString('member-status-cell', $memberChunk);
        $this->assertStringNotContainsString('member-desk-ind', $memberChunk);
        $this->assertMatchesRegularExpression(
            '/class="member-desk-row member-desk-biz"[^>]*>\s*<div class="modal-field[^"]*"[^>]*>[\s\S]*?id="addDirectBizDeskNumbers"[\s\S]*?id="addDirectBizDeskCount"/',
            $memberChunk,
            'Add Member desk pair must sit in member-desk-row (Desk Numbers + Desk Count only)'
        );
        $this->assertMatchesRegularExpression(
            '/class="member-desk-row member-desk-biz"[^>]*>\s*<div class="modal-field[^"]*"[^>]*>[\s\S]*?id="editBizDeskNumber"[\s\S]*?id="editBizDeskCount"/',
            $memberChunk,
            'Edit Member desk pair must sit in member-desk-row (Desk Numbers + Desk Count only)'
        );
        $this->assertMatchesRegularExpression(
            '/id="addDirectMemberName"[\s\S]*?id="addDirectMemberEmail"[\s\S]*?id="addDirectMemberPhone"[\s\S]*?id="addDirectMemberBillingAddress"[\s\S]*?id="addDirectMemberNotes"[\s\S]*?id="addDirectMemberPassword"[\s\S]*?id="addDirectMemberJoiningDate"[\s\S]*?id="addDirectMemberLastDate"[\s\S]*?id="addDirectMemberGstin"[\s\S]*?id="addDirectMemberRentAmount"[\s\S]*?member-gst-status-row[\s\S]*?id="addDirectMemberAutoRentGst"[\s\S]*?id="addDirectMemberStatusToggle"[\s\S]*?id="addDirectBizDeskNumbers"[\s\S]*?id="addDirectBizDeskCount"[\s\S]*?id="addDirectBizAadharPanCards"[\s\S]*?id="addDirectBizRegisterCert"[\s\S]*?id="addDirectBizGstCert"[\s\S]*?id="addDirectUserDeskNumber"[\s\S]*?id="addDirectUserAadharCard"[\s\S]*?id="addDirectUserPanCard"/',
            $memberChunk,
            'Add Member contact fields must follow approved row order; Individual Desk+Aadhar+PAN equal thirds'
        );
        $this->assertMatchesRegularExpression(
            '/id="editUserName"[\s\S]*?id="editUserEmail"[\s\S]*?id="editUserPhone"[\s\S]*?id="editUserBillingAddress"[\s\S]*?id="editUserNotes"[\s\S]*?id="editUserAccountType"[\s\S]*?id="editUserJoiningDate"[\s\S]*?id="editUserLastDate"[\s\S]*?id="editUserGstin"[\s\S]*?id="editUserRentAmount"[\s\S]*?member-gst-status-row[\s\S]*?id="editUserAutoRentGst"[\s\S]*?id="editUserStatusToggle"[\s\S]*?id="editBizDeskNumber"[\s\S]*?id="editBizDeskCount"[\s\S]*?id="editBizAadharPanCards"[\s\S]*?id="editBizRegisterCert"[\s\S]*?id="editBizGstCert"[\s\S]*?id="editIndDeskNumber"[\s\S]*?id="editIndAadharCard"[\s\S]*?id="editIndPanCard"/',
            $memberChunk,
            'Edit Member contact fields must follow approved row order; Individual Desk+Aadhar+PAN equal thirds'
        );
        // Individual Add/Edit: Desk · Aadhar · PAN share one 3-col modal-form-grid row (not desk alone then uploads)
        $this->assertMatchesRegularExpression(
            '/id="addDirectMemberIndividualFields"[^>]*>\s*<div class="modal-form-grid">\s*<div class="modal-field[^"]*"[^>]*>[\s\S]*?id="addDirectUserDeskNumber"[\s\S]*?id="addDirectUserAadharCard"[\s\S]*?id="addDirectUserPanCard"/',
            $memberChunk,
            'Add Individual must put Desk + Aadhar + PAN in one equal-thirds row'
        );
        $this->assertMatchesRegularExpression(
            '/id="editIndividualFieldsSection"[^>]*>\s*<div class="modal-form-grid">\s*<div class="modal-field[^"]*"[^>]*>[\s\S]*?id="editIndDeskNumber"[\s\S]*?id="editIndAadharCard"[\s\S]*?id="editIndPanCard"/',
            $memberChunk,
            'Edit Individual must put Desk + Aadhar + PAN in one equal-thirds row'
        );
        $this->assertMatchesRegularExpression(
            '/member-gst-status-row">\s*<label class="member-gst-check"[^>]*>[\s\S]*?<\/label>\s*<div class="member-status-switch">/',
            $memberChunk,
            'GST checkbox and Status toggle must share one third-cell side by side'
        );
        $this->assertStringContainsString('id="addDirectMemberStatus"', $memberChunk);
        $this->assertStringContainsString('id="editUserStatus"', $memberChunk);
        $this->assertStringContainsString('id="addDirectMemberStatusToggle"', $memberChunk);
        $this->assertStringContainsString('id="editUserStatusToggle"', $memberChunk);
        $this->assertStringContainsString('role="switch"', $memberChunk);
        $this->assertDoesNotMatchRegularExpression(
            '/id="addDirectMemberStatus"[^>]*js-ui-select/',
            $memberChunk,
            'Add Member Status must be a hidden select synced by the kit switch, not a ui-select'
        );
        $this->assertDoesNotMatchRegularExpression(
            '/id="editUserStatus"[^>]*js-ui-select/',
            $memberChunk,
            'Edit Member Status must be a hidden select synced by the kit switch, not a ui-select'
        );
        // Status switch helpers + always-on Remove live in page JS (outside memberFormPage chunk)
        $this->assertStringContainsString('function toggleMemberStatusSwitch', $content);
        $this->assertStringContainsString('function setMemberStatusValue', $content);
        $this->assertStringContainsString('function syncMemberStatusSwitch', $content);
        $this->assertStringContainsString('function removeAdditionalMemberRow', $content);
        $this->assertStringContainsString('removeAdditionalMemberRow(this)', $content);
        $this->assertStringContainsString('showRemove: true', $content);
        $this->assertStringNotContainsString('showRemove: !isExisting', $content);
        $this->assertStringContainsString('onclick="closeMemberFormPage()"', $memberChunk);
        $this->assertStringContainsString('id="addDirectUserAadharCard"', $memberChunk);
        $this->assertStringContainsString('id="addDirectUserPanCard"', $memberChunk);
        $this->assertStringContainsString('id="editIndAadharCard"', $memberChunk);
        $this->assertStringContainsString('ds-file-drop', $memberChunk);
        $this->assertStringContainsString('ds-file-native', $memberChunk);
        $this->assertStringContainsString('data-file-label', $memberChunk);
        $this->assertStringNotContainsString('Create Member</button>', $memberChunk);
        // Decorative section headers (icon + uppercase title + dashed rule) removed from Add/Edit
        $this->assertStringNotContainsString('admin-form-section-title', $memberChunk);
        $this->assertStringNotContainsString('Member Contact Details', $memberChunk);
        $this->assertStringNotContainsString('Business Details & Document Uploads', $memberChunk);
        $this->assertStringNotContainsString('Business Details & Documents', $memberChunk);
        $this->assertStringNotContainsString('fa-id-card', $memberChunk);
        $this->assertStringNotContainsString('fa-briefcase', $memberChunk);
        $this->assertStringNotContainsString('fa-users-gear', $memberChunk);
        // Upload dropzones keep float labels + Choose A File; under-dropzone helper copy removed
        $this->assertStringNotContainsString('Upload replacement or additional Aadhar/PAN documents.', $memberChunk);
        $this->assertStringNotContainsString('Upload replacement company registration certificate.', $memberChunk);
        $this->assertStringNotContainsString('Upload replacement GST registration certificate.', $memberChunk);
        $this->assertStringNotContainsString('Upload Aadhar or PAN card documents (select multiple if needed).', $memberChunk);
        $this->assertStringNotContainsString('Upload company registration certificate (PDF, PNG, or JPG).', $memberChunk);
        $this->assertStringNotContainsString('Upload GST registration certificate (PDF, PNG, or JPG).', $memberChunk);
        $this->assertStringContainsString('Choose A File', $memberChunk);
        $this->assertStringContainsString('for="editBizAadharPanCards"', $memberChunk);
        $this->assertStringContainsString('for="editBizRegisterCert"', $memberChunk);
        $this->assertStringContainsString('for="editBizGstCert"', $memberChunk);
        $this->assertStringContainsString('for="addDirectBizAadharPanCards"', $memberChunk);
        $this->assertStringContainsString('for="addDirectBizRegisterCert"', $memberChunk);
        $this->assertStringContainsString('for="addDirectBizGstCert"', $memberChunk);
        // Attached doc cards: 3-per-row grid (matches Choose-A-File), filename only (no type subtitle)
        $this->assertStringContainsString('id="editUserExistingDocs"', $memberChunk);
        $this->assertStringContainsString('doc-grid-container', $memberChunk);
        $this->assertStringContainsString('function buildAttachedDocCardHtml', $content);
        $this->assertStringContainsString('class="doc-name"', $content);
        $this->assertStringContainsString('class="icon-btn download"', $content);
        $this->assertStringContainsString('class="icon-btn delete"', $content);
        $this->assertStringNotContainsString('doc-type-badge', $content);
        $this->assertStringNotContainsString('function getDocTypeLabel', $content);
        $this->assertStringNotContainsString('Aadhar / PAN Card', $content);
        $shellCss = file_get_contents(public_path('assets/css/app-shell.css'));
        // Base (desktop) rule is 3-col; tablet media may still collapse to 2
        $this->assertMatchesRegularExpression(
            '/\/\* Match Choose-A-File row: 3 cards per row on desktop \*\/\s*\.doc-grid-container\s*\{[^}]*grid-template-columns:\s*repeat\(3,\s*minmax\(0,\s*1fr\)\)/s',
            $shellCss,
            'Attached docs grid must be 3 columns on desktop like upload dropzones'
        );
        // Doc card download/delete: kit ~36px icon-btn + ::before hover halo (Members table parity)
        $adminDsCss = file_get_contents(public_path('assets/css/admin-ds.css'));
        foreach ([
            '.doc-item-card .doc-actions .icon-btn::before',
            '.doc-item-card .doc-actions .icon-btn.download:hover::before',
            '.doc-item-card .doc-actions .icon-btn.delete:hover::before',
            'width: 36px',
        ] as $needle) {
            $this->assertStringContainsString($needle, $adminDsCss, "admin-ds.css missing attached-doc icon rule {$needle}");
        }
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.doc-item-card \.doc-actions \.icon-btn\s*\{[^}]*width:\s*36px/s',
            $adminDsCss,
            'Attached doc icon-btn must be kit 36px'
        );
        $this->assertStringNotContainsString('Save Member Changes</button>', $memberChunk);
        $this->assertMatchesRegularExpression('/id="bookingFormPage"[^>]*ds-form-page/', $content);
        $this->assertStringContainsString('cal-helper-control', $content);
        $this->assertStringContainsString('id="adminDateSelectPreset"', $content);
        $this->assertMatchesRegularExpression(
            '/id="adminDateSelectPreset"[^>]*class="[^"]*cal-helper-select[^"]*js-ui-select/',
            $content
        );
        $this->assertMatchesRegularExpression('/id="transactionFormPage"[^>]*ds-form-page/', $content);
        $this->assertMatchesRegularExpression('/id="enquiryFormPage"[^>]*ds-form-page/', $content);
        $this->assertMatchesRegularExpression('/id="createUserFormPage"[^>]*ds-form-page/', $content);
        $this->assertMatchesRegularExpression('/id="teamMemberFormPage"[^>]*ds-form-page/', $content);
        // Add/Edit Team Member: no decorative section headers; Name·Email·Phone then Desk·Aadhar·PAN (equal thirds)
        $teamMemberChunk = (string) preg_replace('/.*id="teamMemberFormPage"/s', '', $content, 1);
        $teamMemberChunk = (string) preg_replace('/id="settingsFormPage".*/s', '', $teamMemberChunk, 1);
        $this->assertStringContainsString('id="addSingleTeamMemberForm"', $teamMemberChunk);
        $this->assertStringContainsString('id="singleTeamMemberForm"', $teamMemberChunk);
        $this->assertStringNotContainsString('admin-form-section-title', $teamMemberChunk);
        $this->assertStringNotContainsString('Member Contact Details', $teamMemberChunk);
        $this->assertStringNotContainsString('Desk Assignment', $teamMemberChunk);
        $this->assertStringNotContainsString('fa-id-card', $teamMemberChunk);
        $this->assertStringNotContainsString('fa-fingerprint', $teamMemberChunk);
        $this->assertGreaterThanOrEqual(2, substr_count($teamMemberChunk, 'member-contact-grid'));
        $this->assertDoesNotMatchRegularExpression(
            '/id="addSubMemberName"[^>]*full-width|class="[^"]*full-width[^"]*"[^>]*>[\s\S]{0,80}?id="addSubMemberName"/',
            $teamMemberChunk,
            'Add Team Member Name must not be full-width (equal third with Email/Phone)'
        );
        $this->assertDoesNotMatchRegularExpression(
            '/id="addSubMemberDeskNumber"[^>]*full-width|class="[^"]*full-width[^"]*"[^>]*>[\s\S]{0,80}?id="addSubMemberDeskNumber"/',
            $teamMemberChunk,
            'Add Team Member Desk Number must not be full-width (equal third with Aadhar/PAN)'
        );
        $this->assertMatchesRegularExpression(
            '/id="addSingleTeamMemberForm"[\s\S]*?member-contact-grid[\s\S]*?id="addSubMemberName"[\s\S]*?id="addSubMemberEmail"[\s\S]*?id="addSubMemberPhone"[\s\S]*?id="addSubMemberDeskNumber"[\s\S]*?id="addSubMemberAadhar"[\s\S]*?id="addSubMemberPan"/',
            $teamMemberChunk,
            'Add Team Member fields must be Name·Email·Phone then Desk·Aadhar·PAN in one member-contact-grid'
        );
        $this->assertMatchesRegularExpression(
            '/id="singleTeamMemberForm"[\s\S]*?member-contact-grid[\s\S]*?id="subMemberName"[\s\S]*?id="subMemberEmail"[\s\S]*?id="subMemberPhone"[\s\S]*?id="subMemberDeskNumber"[\s\S]*?id="subMemberAadhar"[\s\S]*?id="subMemberPan"/',
            $teamMemberChunk,
            'Edit Team Member fields must be Name·Email·Phone then Desk·Aadhar·PAN in one member-contact-grid'
        );
        $this->assertMatchesRegularExpression(
            '/id="addSingleTeamMemberForm"[\s\S]*?class="booking-form-actions ds-form-page-actions"[\s\S]*?onclick="closeTeamMemberFormPage\(\)"[\s\S]*?Add to Company<\/button>/',
            $teamMemberChunk
        );
        $this->assertMatchesRegularExpression(
            '/id="singleTeamMemberForm"[\s\S]*?class="booking-form-actions ds-form-page-actions"[\s\S]*?onclick="closeTeamMemberFormPage\(\)"[\s\S]*?Update Team Member<\/button>/',
            $teamMemberChunk
        );
        $this->assertStringContainsString('ds-file-drop', $teamMemberChunk);
        $this->assertStringContainsString('ds-label-float', $teamMemberChunk);
        $this->assertStringContainsString('id="subMemberDocsSection"', $teamMemberChunk);
        $this->assertStringContainsString(':is(#memberFormPage, #teamMemberFormPage) .member-contact-grid', $adminDsCss);
        $this->assertMatchesRegularExpression('/id="settingsFormPage"[^>]*ds-form-page/', $content);
        $this->assertMatchesRegularExpression('/id="editAgreementContentPage"[^>]*ds-form-page/', $content);
        $this->assertStringContainsString('class="ds-template-editor"', $content);
        $this->assertStringContainsString('id="gstSupplierName"', $content);
        $this->assertStringContainsString('input-icon-wrap', $content); // list-filter date fields still use wrap
        $this->assertStringContainsString('ds-field-float', $content);
        $this->assertStringContainsString('ds-label-float', $content);
        $this->assertStringContainsString('class="ds-input"', $content);
        $enquiryChunk = (string) preg_replace('/.*id="enquiryFormPage"/s', '', $content, 1);
        $enquiryChunk = (string) preg_replace('/id="agreementInlineCard".*/s', '', $enquiryChunk, 1);
        $this->assertGreaterThanOrEqual(10, substr_count($enquiryChunk, 'ds-field-float'));
        $this->assertStringNotContainsString('input-icon-wrap', $enquiryChunk);
        $calCss = file_get_contents(public_path('assets/css/booking-calendar.css'));
        $this->assertStringContainsString('.cal-helper-control', $calCss);
        $this->assertStringContainsString('.cal-helper-control-icon', $calCss);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .cal-slot-chip.selected', $calCss);
        $this->assertStringContainsString('--brand-600', $calCss);
        $this->assertStringContainsString(
            '.cal-multi-helpers .ui-select--compact .ui-select-trigger',
            $adminDsCss,
            'admin-ds must pin calendar helper UiSelect height after generic form rules'
        );
        $this->assertStringContainsString(
            '.cal-multi-helpers-actions .ui-select--compact:has([id$="DateSelectPreset"]) .ui-select-trigger',
            $calCss
        );
        $uiSelectCss = file_get_contents(public_path('assets/css/ui-select.css'));
        $this->assertStringContainsString(
            '.cal-multi-helpers .ui-select--compact .ui-select-list [role="option"]',
            $uiSelectCss
        );
        $this->assertStringContainsString('min-width: max(100%, 10.5rem)', $uiSelectCss);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ui-select-trigger:focus', $uiSelectCss);
        $this->assertStringContainsString('--brand-600', $uiSelectCss);
        // Open select host elevation — panel must stack above sibling float fields / filters / table.
        // Field hosts get z-index:0 so notch labels (z-index ~95) cannot paint over open panels / topbar.
        $this->assertStringContainsString('.ds-field-float:has(.ui-select.is-open)', $uiSelectCss);
        $this->assertStringContainsString('.filter-item:has(.ui-select.is-open)', $uiSelectCss);
        $this->assertStringContainsString('.toolbar-controls-bar:has(.ui-select.is-open)', $uiSelectCss);
        $this->assertMatchesRegularExpression(
            '/\.ds-field-float,\s*\.ds-float-field[^\{]*\{[^}]*z-index:\s*0/s',
            $uiSelectCss
        );
        $this->assertStringContainsString('z-index: 50', $uiSelectCss);
        // Opaque listbox surface (no see-through Status/Address labels)
        $this->assertMatchesRegularExpression(
            '/\.ui-select-list\s*\{[^}]*background-color:\s*#fff/s',
            $uiSelectCss
        );
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.ui-select-list\s*\{[^}]*background-color:\s*#fff/s',
            $uiSelectCss
        );
        $this->assertStringContainsString('mix-blend-mode: normal', $uiSelectCss);
        // Design Kit listbox panel / option parity (shared filters + forms)
        $this->assertStringContainsString('border-radius: 12px', $uiSelectCss);
        $this->assertStringContainsString('padding: 8px 12px', $uiSelectCss);
        // Filter/form panels: column + gap so selected/hover pills don’t touch; compact/status keep gap: 0
        $this->assertStringContainsString('flex-direction: column', $uiSelectCss);
        $this->assertStringContainsString('gap: 8px', $uiSelectCss);
        $this->assertMatchesRegularExpression(
            '/\.ui-select-list\.is-open\s*\{[^}]*display:\s*flex/s',
            $uiSelectCss
        );
        $this->assertMatchesRegularExpression(
            '/\.ui-select--(?:compact|status)\s+\.ui-select-list[^\{]*\{[^}]*gap:\s*0/s',
            $uiSelectCss
        );
        $this->assertStringContainsString('var(--shadow-dropdown', $uiSelectCss);
        // Rainstream menu-option*: unselected hover = ink-500/8%; selected = brand-soft; text ink-800
        $this->assertStringContainsString('rgb(145 158 171 / 0.08)', $uiSelectCss);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ui-select-list [role="option"]:hover', $uiSelectCss);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ui-select-list [role="option"].is-selected', $uiSelectCss);
        $this->assertStringContainsString('var(--brand-soft', $uiSelectCss);
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.ui-select-list \[role="option"\]:hover[^{]*\{[^}]*background:\s*rgb\(145 158 171 \/ 0\.08\)/s',
            $uiSelectCss
        );
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.ui-select-list \[role="option"\]\.is-selected[^{]*\{[^}]*background:\s*var\(--brand-soft/s',
            $uiSelectCss
        );
        $dataTableCss = file_get_contents(public_path('assets/css/app-data-table.css'));
        $this->assertStringContainsString('ds-table-empty', $dataTableCss);
        $this->assertStringContainsString('ds-table-retry', $dataTableCss);
    }

    public function test_admin_shell_sample_route_returns_static_prototype(): void
    {
        $response = $this->get('/admin-shell-sample');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('admin-shell-design', $content);
        $this->assertStringContainsString('sample-theme.css', $content);
        $this->assertStringContainsString('sample-components.css', $content);
        $this->assertStringContainsString('sample-shell.css', $content);
        $this->assertStringContainsString('sample-accent.js', $content);
        $this->assertStringContainsString('sample-shell.js', $content);
        $this->assertStringContainsString('admin-shell-sample', $content);
        $this->assertStringContainsString('adminShell', $content);
        $this->assertStringContainsString('sampleCollapseBtn', $content);
        $this->assertStringContainsString('admin_shell_sample_mini', $content);
        $this->assertStringContainsString('sample-brand-mark', $content);
        $this->assertStringContainsString('logo-mark', $content);
        $this->assertStringContainsString('currentColor', $content);
        $this->assertStringContainsString('enquiryDonut', $content);
        $this->assertStringContainsString('sample-charts.js', $content);
        $this->assertStringContainsString('chart.js', $content);
        $this->assertStringContainsString('data-chart="area"', $content);
        $this->assertStringContainsString('data-chart="donut"', $content);
        $this->assertStringContainsString('data-primary', $content);
        $this->assertStringContainsString('data-secondary', $content);
        $this->assertFileExists(public_path('admin-shell-design/js/sample-charts.js'));
        $chartsJs = file_get_contents(public_path('admin-shell-design/js/sample-charts.js'));
        $this->assertStringContainsString('tension', $chartsJs);
        $this->assertStringContainsString('sample-accent-change', $chartsJs);
        $this->assertStringContainsString('#4F46E5', $content);
        $this->assertStringContainsString('--brand', $content);
        // Wave 0 — ThemePicker + accent
        $this->assertStringContainsString('sampleThemePicker', $content);
        $this->assertStringContainsString('admin_shell_sample_accent', $content);
        $this->assertStringContainsString('data-accent-hex', $content);
        $this->assertStringContainsString('--accent-', $content);
        $this->assertStringContainsString('id="theme"', $content);
        // Wave 1 — buttons
        $this->assertStringContainsString('ds-btn', $content);
        $this->assertStringContainsString('ds-btn-primary', $content);
        $this->assertStringContainsString('id="buttons"', $content);
        $this->assertStringContainsString('Icons And States', $content);
        $this->assertStringContainsString('Continue', $content);
        $this->assertStringContainsString('ds-btn-success', $content);
        $this->assertStringContainsString('Icon Buttons And Menus', $content);
        $this->assertStringContainsString('ds-icon-btn-info', $content);
        $this->assertStringContainsString('fa-solid fa-ban', $content);
        $this->assertStringContainsString('kit-icon-reference', $content);
        $this->assertStringContainsString('ds-icon-gallery', $content);
        $this->assertStringContainsString('fa-solid fa-inbox', $content);
        // Wave 2 — badges / feedback (Delight default = LG; SM/MD remain in Sizes demo)
        $this->assertStringContainsString('ds-badge', $content);
        $this->assertStringContainsString('ds-badge-md', $content);
        $this->assertStringContainsString('ds-badge-sm', $content);
        $this->assertStringContainsString('ds-badge-lg', $content);
        $this->assertStringContainsString('Default size is large', $content);
        $this->assertStringContainsString('use large everywhere', $content);
        $this->assertGreaterThan(
            substr_count($content, 'ds-badge-md'),
            substr_count($content, 'ds-badge-lg')
        );
        $this->assertStringContainsString('Status Action Dropdown', $content);
        $this->assertStringContainsString('data-status-select', $content);
        $this->assertStringContainsString('StatusSelect', $content);
        $this->assertStringContainsString('Status Badges', $content);
        $this->assertStringContainsString('Tone Badges', $content);
        $this->assertStringContainsString('Channel Badges', $content);
        $this->assertStringContainsString('ds-status-booked', $content);
        $this->assertStringContainsString('ds-channel-whatsapp', $content);
        $this->assertStringContainsString('Buddy enquiry statuses', $content);
        $this->assertStringContainsString('id="badges"', $content);
        $this->assertStringContainsString('id="feedback"', $content);
        $this->assertStringContainsString('kitModalBackdrop', $content);
        $this->assertStringContainsString('kitToastHost', $content);
        $this->assertStringContainsString('kitOpenConfirmBtn', $content);
        $this->assertStringContainsString('Success Toast', $content);
        $this->assertStringContainsString('id="navigation"', $content);
        $this->assertStringContainsString('data-kit-tabs', $content);
        $this->assertStringContainsString('Segmented toggle', $content);
        $this->assertStringContainsString('id="data-display"', $content);
        $this->assertSame(12, substr_count($content, 'kpi-card--interactive'));
        $shellCss = file_get_contents(public_path('admin-shell-design/css/sample-shell.css'));
        $this->assertStringContainsString('--shadow-raised', $shellCss);
        $this->assertStringContainsString('kpi-card--interactive:hover', $shellCss);
        $this->assertStringContainsString('ds-avatar-md', $content);
        $this->assertStringContainsString('ds-skel-card', $content);
        $this->assertStringContainsString('id="filters"', $content);
        $this->assertStringContainsString('kitFilterDemo', $content);
        $this->assertStringContainsString('kitAppliedPills', $content);
        $this->assertStringContainsString('id="form-page"', $content);
        $this->assertStringContainsString('id="responsive"', $content);
        $this->assertStringContainsString('ds-responsive-grid', $content);
        $this->assertStringContainsString('Assembled pages', $content);
        $this->assertStringContainsString('kitAssembledShellLink', $content);
        // Wave 3 — forms
        $this->assertStringContainsString('id="form-controls"', $content);
        $this->assertStringContainsString('kitFormDemo', $content);
        $this->assertStringContainsString('ds-field-float', $content);
        $this->assertStringContainsString('ds-label-float', $content);
        $this->assertStringContainsString('data-password-toggle', $content);
        $this->assertStringContainsString('Every control', $content);
        $this->assertStringContainsString('Helper Text Options', $content);
        $this->assertStringContainsString('id="kitHelperTextOptions"', $content);
        $this->assertStringContainsString('B · Tooltip', $content);
        $this->assertStringContainsString('ds-hint-chosen-badge', $content);
        $this->assertStringContainsString('ds-hint-tip-wrap', $content);
        $this->assertStringContainsString('This Field Is Required', $content);
        $this->assertStringContainsString('Used for appointment reminders', $content);
        $this->assertStringContainsString('ds-input', $content);
        $this->assertStringContainsString('data-kit-listbox', $content);
        $this->assertStringContainsString('ds-listbox-panel', $content);
        $this->assertStringContainsString('Choose A File', $content);
        $this->assertStringContainsString('ds-control-halo', $content);
        $this->assertStringContainsString('ds-check-mark', $content);
        $this->assertStringContainsString('ds-check-glyph-on', $content);
        $this->assertStringContainsString('id="kitCb"', $content);
        $this->assertStringContainsString('class="peer sr-only" type="checkbox" id="kitCb"', $content);
        $this->assertStringContainsString('ds-radio-dot', $content);
        $this->assertStringContainsString('ds-switch-btn', $content);
        $this->assertStringContainsString('fa-cloud-arrow-up', $content);
        // Wave 4 — table / pagination / filters
        $this->assertStringContainsString('id="data-table"', $content);
        $this->assertStringContainsString('kitTableToolbar', $content);
        $this->assertStringContainsString('kitTableSearch', $content);
        $this->assertStringContainsString('kitTableMode', $content);
        $this->assertStringContainsString('kitPaginationBar', $content);
        $this->assertStringContainsString('kitPageBtns', $content);
        $this->assertStringContainsString('kitEnquiryTable', $content);
        $this->assertStringContainsString('kitPageSizeListbox', $content);
        $this->assertStringContainsString('ds-page-size-select', $content);
        $this->assertStringContainsString('kitTableTabs', $content);
        $this->assertStringContainsString('kitTableSelectAll', $content);
        $this->assertStringContainsString('ds-table-footer', $content);
        $this->assertStringContainsString('Showing 0 to 0 of 0 entries', $content);
        $this->assertStringContainsString('Search Customers', $content);
        $this->assertStringContainsString('data-table-tab="booked"', $content);
        // Wave 5 — templates
        $this->assertStringContainsString('id="templates"', $content);
        $this->assertStringContainsString('tpl-dashboard', $content);
        $this->assertStringContainsString('tpl-form', $content);
        $this->assertFileExists(public_path('admin-shell-design/img/logo-mark.svg'));
        $this->assertFileExists(public_path('admin-shell-design/css/sample-theme.css'));
        $this->assertFileExists(public_path('admin-shell-design/css/sample-components.css'));
        $this->assertFileExists(public_path('admin-shell-design/js/sample-accent.js'));
        $logoSvg = file_get_contents(public_path('admin-shell-design/img/logo-mark.svg'));
        $this->assertStringContainsString('currentColor', $logoSvg);
        $themeCss = file_get_contents(public_path('admin-shell-design/css/sample-theme.css'));
        $this->assertStringContainsString('--brand', $themeCss);
        $this->assertStringContainsString('--accent-600', $themeCss);
        $this->assertStringContainsString('--sidebar-w: 280px', $themeCss);
        $shellCss = file_get_contents(public_path('admin-shell-design/css/sample-shell.css'));
        $this->assertStringContainsString('is-mini', $shellCss);
        $this->assertStringContainsString('.admin-shell.is-mini .sample-brand-row', $shellCss);
        $this->assertStringContainsString('flex-direction: column', $shellCss);
        $this->assertStringContainsString('.admin-shell.is-mini .sample-collapse-btn .sample-collapse-icon-right', $shellCss);
        $this->assertStringContainsString('--sidebar-mini-w', $themeCss);
        $compCss = file_get_contents(public_path('admin-shell-design/css/sample-components.css'));
        $this->assertStringContainsString('ds-btn-primary', $compCss);
        $this->assertStringContainsString('brand-glow', $compCss);
        $this->assertStringContainsString('ds-page-btn', $compCss);
        $this->assertStringContainsString('ds-badge-md', $compCss);
        $this->assertStringContainsString('ds-badge-lg', $compCss);
        // Default .ds-badge = LG metrics (32 / 6×12 / 14 / 700)
        $this->assertMatchesRegularExpression(
            '/body\.admin-shell-sample \.ds-badge \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;/s',
            $compCss
        );
        $this->assertStringContainsString('default lg', $compCss);
        $this->assertStringContainsString('ds-status-select', $compCss);
        $this->assertStringContainsString('.ds-status-select-trigger', $compCss);
        $this->assertStringContainsString('min-height: var(--form-input-h)', $compCss);
        $this->assertStringContainsString('ds-field-float', $compCss);
        $this->assertStringContainsString('ds-hint-options-grid', $compCss);
        $this->assertStringContainsString('ds-hint-tip-bubble', $compCss);
        $this->assertStringContainsString('ds-label-float', $compCss);
        $this->assertStringContainsString('ds-listbox-option', $compCss);
        $this->assertStringContainsString('ds-switch-track', $compCss);
        $this->assertStringContainsString('.group\\/control:hover', $compCss);
        $this->assertStringContainsString('.group\\/control:focus-visible', $compCss);
        $this->assertStringContainsString('ds-check-halo', $compCss);
        $this->assertStringContainsString('ds-check-glyph-on', $compCss);
        $this->assertStringContainsString('ds-switch-btn:hover:not(:disabled) .ds-switch-halo', $compCss);
        $this->assertStringContainsString('ds-tabs', $compCss);
        $this->assertStringContainsString('ds-toast-host', $compCss);
        $this->assertStringContainsString('ds-avatar-md', $compCss);
        $this->assertStringContainsString('ds-table-footer', $compCss);
        $this->assertStringContainsString('ds-page-size-select', $compCss);
        $this->assertStringContainsString('ds-cell-primary', $compCss);
        $this->assertStringContainsString('ds-table-name-cell', $compCss);
        $shellJs = file_get_contents(public_path('admin-shell-design/js/sample-shell.js'));
        $this->assertStringContainsString('ds-badge ds-badge-lg', $shellJs);
        $this->assertStringNotContainsString('ds-badge ds-badge-md', $shellJs);
        $this->assertStringContainsString('mountActionMenus', $shellJs);
        $this->assertStringContainsString('rowActionsHtml', $shellJs);
        $this->assertStringContainsString('pageWindow', $shellJs);
        $this->assertStringContainsString('ds-icon-btn-danger', $shellJs);
        $this->assertStringContainsString('initFloatFields', $shellJs);
        $this->assertStringContainsString('initHintTooltips', $shellJs);
        $this->assertStringContainsString('initKitListboxes', $shellJs);
        $this->assertStringContainsString('initSwitchControls', $shellJs);
        $this->assertStringContainsString('initKitToasts', $shellJs);
        $this->assertStringContainsString('initFilterDemo', $shellJs);
        $this->assertStringContainsString('showToast', $shellJs);
        $this->assertStringContainsString('is-filled', $shellJs);
        $accentJs = file_get_contents(public_path('admin-shell-design/js/sample-accent.js'));
        $this->assertStringContainsString('buildAccentRamp', $accentJs);
        $this->assertStringContainsString('admin_shell_sample_accent', $accentJs);
        $this->assertStringContainsString('adminShellTopbarTitle', $content);
        $this->assertStringNotContainsString('dash-page-header', $content);
        $this->assertSame(1, substr_count($content, 'id="adminShellTopbarTitle"'));
        $this->assertStringNotContainsString('Footer_logo.svg', $content);
        $this->assertStringNotContainsString('admin-shell-sample.css', $content);
    }

    public function test_live_admin_does_not_load_sample_only_theme_css(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('admin-shell-sample.css', $content);
        $this->assertStringNotContainsString('admin-shell-sample', $content);
        $this->assertStringNotContainsString('sample-theme.css', $content);
        $this->assertStringNotContainsString('sample-shell.css', $content);
        $this->assertStringNotContainsString('sample-components.css', $content);
        $this->assertStringNotContainsString('sample-accent.js', $content);
        $this->assertStringNotContainsString('sampleThemePicker', $content);
        $this->assertStringNotContainsString('admin-shell-design/css/', $content);
        $this->assertStringNotContainsString('admin-shell-design/js/', $content);
        $this->assertStringNotContainsString('data-kit-listbox', $content);
    }

    public function test_enquiries_list_uses_topbar_count_status_chips_and_stacked_filters(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();
        $css = file_get_contents(public_path('assets/css/admin-ds.css'));

        // Entries count moved into the shell topbar (single #totalBadge, beside the title); no list tagline under H1
        $this->assertSame(1, substr_count($content, 'id="totalBadge"'));
        $this->assertMatchesRegularExpression('/id="adminShellTopbarTitle"[^>]*>[^<]*<\/h1>\s*<span class="entries-badge admin-shell-topbar-badge" id="totalBadge"/', $content);
        $this->assertStringNotContainsString('Lead pipeline', $content);
        $this->assertMatchesRegularExpression('/id="adminShellTopbarSubtitle"[^>]*\bhidden\b/', $content);
        $this->assertStringContainsString('function setEnquiriesTotalBadge', $content);
        $this->assertStringContainsString('function syncEnquiriesTopbarBadge', $content);
        $this->assertStringContainsString('setEnquiriesTotalBadge(result.total ?? data.length)', $content);
        $this->assertStringNotContainsString("document.getElementById('totalBadge').innerText", $content);
        // Duplicate in-page "Enquiries <badge>" title row is gone
        $tabStart = strpos($content, 'id="tab-enquiries"');
        $tab = substr($content, $tabStart, strpos($content, '<!-- TABLE WRAP -->', $tabStart) - $tabStart);
        $this->assertStringNotContainsString('class="page-title"', $tab);
        $this->assertStringNotContainsString('entries-badge', $tab);
        $this->assertStringContainsString('class="btn-add" onclick="openEnquiryFormPage()"', $tab);
        $this->assertStringContainsString('id="bulkDeleteBtn"', $tab);

        // Status tabs: kit text tabs (underline + count pill), NOT bordered chips; hidden #filterStatus stays the source of truth
        $this->assertStringContainsString('id="enquiryStatusTabs"', $content);
        $this->assertStringContainsString('class="ds-tabs ds-table-tabs" id="enquiryStatusTabs"', $content);
        foreach (['', 'New', 'Active', 'Closed'] as $status) {
            $this->assertStringContainsString('data-status="'.$status.'" onclick="setEnquiryStatusTab(\''.$status.'\')"', $content);
            $this->assertStringContainsString('data-count-for="'.$status.'"', $content);
        }
        $this->assertStringNotContainsString('ds-status-tab', $content);
        $this->assertStringNotContainsString('ds-status-tab', $css);
        $this->assertMatchesRegularExpression('/<select id="filterStatus" class="ds-status-sync" hidden/', $content);
        $this->assertStringNotContainsString('<span class="filter-label">STATUS</span>', $tab);
        foreach (['function setEnquiryStatusTab', 'function renderEnquiryStatusTabs', 'result.status_counts', 'syncEnquiryStatusTabsActive();', "'#enquiryStatusTabs .ds-tab'"] as $needle) {
            $this->assertStringContainsString($needle, $content);
        }
        foreach (['.ds-list-shell .ds-tabs', '.ds-list-shell .ds-tab.is-active::after', '.ds-list-shell .ds-tab-count', '.ds-list-shell .ds-tab.is-active .ds-tab-count'] as $needle) {
            $this->assertStringContainsString($needle, $css);
        }
        // Underline tab: no border, no chip radius on .ds-tab; 2px brand underline on the active tab
        $tabRule = substr($css, strpos($css, ':is(body.admin-app, body.member-portal:has(.admin-shell)) .ds-list-shell .ds-tab {'));
        $tabRule = substr($tabRule, 0, strpos($tabRule, '}'));
        $this->assertStringContainsString('border: none;', $tabRule);
        $this->assertStringContainsString('background: transparent;', $tabRule);
        $this->assertStringNotContainsString('border-radius: 999px', $tabRule);
        $underline = substr($css, strpos($css, '.ds-tab.is-active::after {'));
        $underline = substr($underline, 0, strpos($underline, '}'));
        $this->assertStringContainsString('height: 2px;', $underline);
        $this->assertStringContainsString('background: var(--brand-600);', $underline);

        // Kit Data-table toolbar: ONE row — "Show" + page size left; Team size, Source, Follow-up date, then Search at the far right
        $this->assertStringContainsString('toolbar-controls-bar ds-filter-bar ds-table-toolbar', $tab);
        $this->assertStringContainsString('ds-table-toolbar-primary', $tab);
        $this->assertStringContainsString('class="ds-page-size-label" for="perPageSelect">Show</label>', $tab);
        $this->assertStringContainsString('ds-table-search', $tab);
        $this->assertStringContainsString('ds-table-toolbar-filters', $tab);
        $this->assertLessThan(strpos($tab, 'id="searchInput"'), strpos($tab, 'id="perPageSelect"'));
        $this->assertLessThan(strpos($tab, 'id="filterTeam"'), strpos($tab, 'id="perPageSelect"'));
        $this->assertLessThan(strpos($tab, 'id="filterSource"'), strpos($tab, 'id="filterTeam"'));
        $this->assertLessThan(strpos($tab, 'id="filterDate"'), strpos($tab, 'id="filterSource"'));
        $this->assertLessThan(strpos($tab, 'id="searchInput"'), strpos($tab, 'id="filterDate"'));
        $this->assertStringNotContainsString('Created From', $tab);
        $this->assertStringNotContainsString('Created To', $tab);
        $this->assertStringNotContainsString('filterCreated', $tab);
        $this->assertStringNotContainsString('ds-table-filters-inner', $tab);
        // Design Kit Filters: float-label wrappers (label on the top border), NOT labels stacked above the box
        foreach (['Team Size' => 'filterTeam', 'Source' => 'filterSource', 'Follow-up Date' => 'filterDate', 'Search' => 'searchInput'] as $label => $controlId) {
            $this->assertStringContainsString('<label class="ds-float-label" for="'.$controlId.'">'.$label.'</label>', $tab);
        }
        $this->assertStringNotContainsString('ds-label-stack', $tab);
        $this->assertStringNotContainsString('ds-field-stack', $tab);
        $this->assertSame(4, substr_count($tab, 'data-float-field'));
        $this->assertSame(1, substr_count($tab, 'ds-float-field-date'));
        $this->assertSame(3, substr_count($tab, 'ds-float-field-always'));
        $this->assertSame(3, substr_count($tab, 'class="ds-float-clear"'));
        $this->assertStringContainsString("onclick=\"clearFloatSelect('filterTeam')\"", $tab);
        $this->assertStringContainsString("onclick=\"clearFloatSelect('filterSource')\"", $tab);
        $this->assertStringContainsString("onclick=\"clearFloatDate('filterDate')\"", $tab);
        $this->assertStringContainsString('aria-label="Clear follow-up date"', $tab);
        $this->assertStringContainsString('placeholder="Name, email or phone"', $tab);
        // Date fields: calendar icon is rendered AFTER the input so it sits on the right
        $this->assertSame(1, substr_count($tab, 'class="fa-regular fa-calendar input-icon"'));
        $this->assertMatchesRegularExpression('/<input type="date" id="filterDate"[^>]*>\s*<i class="fa-regular fa-calendar input-icon"/', $tab);
        $this->assertStringContainsString('function syncEnquiryFilterFloat', $content);
        foreach (['.ds-table-toolbar', '.ds-table-toolbar-primary', '.ds-page-size-label', '.ds-table-search', '.ds-table-toolbar-filters', '.ds-float-field > .ds-float-label', '.ds-float-field.is-filled', '.ds-float-field-date:not(.is-filled):not(:focus-within)', '.ds-float-clear', 'right: 36px', 'right: 8px', 'padding: 0 52px 0 14px', 'gap: 16px', 'padding-right: 4.5rem'] as $needle) {
            $this->assertStringContainsString($needle, $css);
        }
        // Search inside filter clusters must not get margin-left:auto (dead mid-row space)
        $this->assertStringContainsString('.ds-table-toolbar-filters .filter-item.filter-search-item.ds-table-search', $css);
        $this->assertStringContainsString('margin-left: 0', $css);
        $this->assertStringContainsString('function clearFloatSelect', $content);
        $this->assertStringContainsString('function clearFloatDate', $content);
        $this->assertStringContainsString('function clearFilters', $content);
        $this->assertStringNotContainsString('id="clearFiltersBtn"', $content);
        $this->assertStringNotContainsString('filter-clear-btn', $content);
        $this->assertStringNotContainsString('.ds-label-stack', $css);
        $this->assertStringContainsString('width: 20rem;', $css);
        $this->assertStringContainsString('var(--brand-600)', $css);
        $this->assertStringNotContainsString('body.admin-shell-sample', $css);

        // IDs / handlers preserved; no sample kit assets on live /admin
        foreach (['filterStatus', 'filterTeam', 'filterSource', 'filterDate', 'searchInput', 'perPageSelect'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $content);
        }
        $this->assertStringContainsString('onkeyup="debounceSearch()"', $content);
        $this->assertStringContainsString('function applyFilters', $content);
        $this->assertStringContainsString("setVal('filterStatus', '')", $content);
        $this->assertStringNotContainsString('admin-shell-design/', $content);
        $this->assertStringNotContainsString('data-kit-listbox', $content);
        $this->assertStringNotContainsString('sample-components.css', $content);
    }

    public function test_enquiries_list_matches_design_kit_list_template(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();

        // Bulk bar: preserved ids/handlers + Clear (Archive intentionally omitted)
        $this->assertStringContainsString('id="enquiryBulkBar"', $content);
        $this->assertStringContainsString('class="ds-bulk-bar"', $content);
        $this->assertStringContainsString('id="bulkDeleteBtn"', $content);
        $this->assertStringContainsString('onclick="deleteSelectedEnquiries(event)"', $content);
        $this->assertStringContainsString('id="selectedCount"', $content);
        $this->assertStringContainsString('onclick="clearEnquirySelection()"', $content);
        $this->assertStringContainsString('function clearEnquirySelection()', $content);
        $this->assertStringContainsString('function syncEnquirySelectionUi()', $content);
        $this->assertStringContainsString('master.indeterminate', $content);
        $this->assertStringNotContainsString('>Archive<', $content);

        // Table chrome: slim 9-col kit list (Industry after Team size; no Address/Shift; Source stays in filters only)
        $this->assertStringContainsString('class="ds-table-scroll"', $content);
        $this->assertStringContainsString('id="selectAll" class="ds-table-check"', $content);
        $this->assertStringContainsString('row-checkbox ds-table-check', $content);
        $this->assertStringContainsString("classList.toggle('is-selected'", $content);
        $this->assertStringContainsString('ds-table-name-cell', $content);
        $this->assertStringContainsString('ds-cell-link ds-cell-primary', $content);
        $this->assertStringContainsString('ds-cell-plain', $content);
        $this->assertStringContainsString('ds-inline-date', $content);
        $this->assertStringContainsString('initUiSelectsIn(tbody)', $content);
        $this->assertStringContainsString("sortData('industry')", $content);
        $this->assertStringContainsString("sortData('date')", $content);
        $this->assertStringContainsString('updateCreatedAt(${item.id}, this.value)', $content);
        $this->assertStringContainsString('colspan="9"', $content);
        $this->assertStringContainsString('queueDescriptionAutosave(${item.id})', $content);
        $this->assertStringContainsString('flushDescriptionAutosave(${item.id})', $content);
        $this->assertStringContainsString('escapeHtml(item.description', $content);
        $this->assertStringContainsString('industryLabel', $content);
        $this->assertStringNotContainsString('class="btn-save-desc"', $content);
        $this->assertStringNotContainsString('ds-pill ds-pill-source', $content);
        $this->assertStringNotContainsString("sortData('source')", $content);
        $this->assertStringNotContainsString("sortData('address')", $content);
        $this->assertStringNotContainsString("sortData('shift_time')", $content);
        $this->assertStringNotContainsString('height: 34px; font-size: 12px; border-radius: 6px', $content);

        // Enquiries row render: name/phone/email stack without avatar initials; Industry cell (not Source)
        $loadStart = strpos($content, 'async function loadEnquiries');
        $this->assertNotFalse($loadStart);
        $loadEnd = strpos($content, 'function sortData(', $loadStart);
        $this->assertNotFalse($loadEnd);
        $loadChunk = substr($content, $loadStart, $loadEnd - $loadStart);
        $this->assertStringContainsString('ds-table-name-stack', $loadChunk);
        $this->assertStringContainsString('ds-cell-secondary ds-cell-phone', $loadChunk);
        $this->assertStringNotContainsString('ds-avatar', $loadChunk);
        $this->assertStringNotContainsString('enquiryInitials', $loadChunk);
        $this->assertStringContainsString('industryLabel', $loadChunk);
        // Industry + email/phone: ellipsis clamp with native title tooltip for full value
        $this->assertStringContainsString('ds-cell-plain ds-cell-ellipsis', $loadChunk);
        $this->assertStringContainsString('title="${industryLabel}"', $loadChunk);
        $this->assertStringContainsString('title="${escapeHtml(item.email)}"', $loadChunk);
        $this->assertStringContainsString('title="${escapeHtml(item.phone)}"', $loadChunk);
        $this->assertStringContainsString("onclick=\"sortData('industry')\">Industry", $content);
        $this->assertStringContainsString('id="filterSource"', $content);

        // Handlers still wired
        foreach ([
            'openEditModal(${item.id})',
            'deleteEnquiry(${item.id}, event)',
            'updateStatus(${item.id}, this.value)',
            'updateFollowUpDate(${item.id}, this.value)',
            'updateCreatedAt(${item.id}, this.value)',
            'function updateCreatedAt',
            'function saveDescription',
            'function queueDescriptionAutosave',
            'openCreateUserModal(${item.id})',
            'goToMemberFromEnquiry(${item.user_id})',
        ] as $handler) {
            $this->assertStringContainsString($handler, $content, "Missing handler {$handler}");
        }

        // Pagination: chevron prev/next, aria-current page pill, ellipsis window
        $this->assertStringContainsString('function enquiryPageWindow(', $content);
        $this->assertStringContainsString('aria-label="Previous page"', $content);
        $this->assertStringContainsString('aria-label="Next page"', $content);
        $this->assertStringContainsString('aria-current="page"', $content);
        $this->assertStringContainsString('fa-chevron-left', $content);

        // Live CSS carries the kit parity rules (no sample CSS linked)
        $css = file_get_contents(public_path('assets/css/admin-ds.css'));
        foreach ([
            '.ds-list-shell .ds-bulk-bar',
            '.ds-list-shell .ds-table-check:checked',
            '.ds-list-shell .ds-table-check:indeterminate',
            '.ds-list-shell .ds-table-scroll',
            '.ds-list-shell .ds-table tbody tr.is-selected td',
            '.ds-list-shell .ds-avatar-md',
            '.ds-list-shell .ds-cell-link',
            '.ds-list-shell .ds-cell-plain',
            '.ds-list-shell .ds-cell-ellipsis',
            '.ds-list-shell .ds-pill',
            '#tab-enquiries .ds-inline-date input[type="date"]',
            '#tab-enquiries .ds-inline-date .ui-date-picker .ds-input-date-display',
            '#tab-enquiries .desc-box textarea',
            '.ds-list-shell .action-btns .icon-btn.delete',
            'grid-template-columns: 1fr auto 1fr',
        ] as $needle) {
            $this->assertStringContainsString($needle, $css, "admin-ds.css missing {$needle}");
        }
        $this->assertStringNotContainsString('#tab-enquiries .btn-save-desc', $css);
        $this->assertStringContainsString('border-bottom: 1px dashed', $css);
        // Enquiries table: compact min-width + ellipsis (no 1600px forced H-scroll)
        $enqTableRule = substr($css, strpos($css, ':is(body.admin-app, body.member-portal:has(.admin-shell)) #tab-enquiries .ds-table-enquiries {'));
        $enqTableRule = substr($enqTableRule, 0, strpos($enqTableRule, '}'));
        $this->assertStringContainsString('min-width: 1080px', $enqTableRule);
        $this->assertStringContainsString('table-layout: fixed', $enqTableRule);
        $this->assertStringNotContainsString('min-width: 1600px', $css);
        $this->assertStringContainsString('text-overflow: ellipsis', $css);
        $this->assertStringContainsString('#tab-enquiries .details-col .ds-cell-secondary', $css);

        // Status panels float with fixed positioning inside the horizontal scroller
        $uiSelectJs = file_get_contents(public_path('assets/js/ui-select.js'));
        $this->assertStringContainsString("closest('.ds-table-scroll')", $uiSelectJs);
        $this->assertStringContainsString("list.style.position = 'fixed'", $uiSelectJs);

        $this->assertStringNotContainsString('admin-shell-design/', $content);
    }

    public function test_members_bookings_transactions_testimonials_agreements_match_design_kit(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();
        $css = file_get_contents(public_path('assets/css/admin-ds.css'));

        // ---- Every list tab: shared kit list chrome (tabs row / Show + Search toolbar / table card / pagination) ----
        foreach (['members', 'bookings', 'transactions', 'testimonials'] as $tab) {
            $this->assertMatchesRegularExpression('/id="tab-'.$tab.'"[^>]*ds-list-shell/', $content, "tab-{$tab} must be a ds-list-shell");
        }
        $this->assertGreaterThanOrEqual(5, substr_count($content, 'toolbar-controls-bar ds-filter-bar ds-table-toolbar'));
        $this->assertGreaterThanOrEqual(5, substr_count($content, 'table-wrap ds-table-card'));
        $this->assertGreaterThanOrEqual(5, substr_count($content, 'class="ds-table-scroll"'));
        $this->assertGreaterThanOrEqual(4, substr_count($content, 'ds-float-field ds-float-field-always" data-float-field'));
        $this->assertGreaterThanOrEqual(4, substr_count($content, 'ds-table-search'));
        $this->assertStringContainsString('class="pagination-bar ds-table-footer"', $content);
        $this->assertStringNotContainsString('statMembersTotal" class="stat', $content);
        $this->assertStringNotContainsString('class="stat-card', $content);

        // ---- Members: account-type tabs (hidden select stays the source of truth), kit rows, nested team table ----
        foreach ([
            'id="memberTypeTabs"', 'onclick="setMemberTypeTab(\'business\')"', 'id="memberTypeFilter" class="ds-status-sync"',
            'id="memberPerPageSelect"', 'id="memberSearchInput"', 'oninput="debounceLoadMembers()"',
            'id="statMembersTotal"', 'id="statMembersBusiness"', 'id="statMembersIndividual"',
            'class="ds-table ds-table-members"', 'id="membersTableBody"', 'id="membersPaginationBar"',
            'function renderMemberTypeTabs', 'result.type_counts', 'function setMemberTypeTab',
            'per_page=${encodeURIComponent(perPage)}', 'biz-toggle-icon', 'nested-members-container', 'sub-members-table',
            'class="icon-btn login-as"', 'class="icon-btn add-user"', 'badge success', 'ds-cell-plain', 'ds-cell-link ds-cell-primary',
            'openEditUserModal(${user.id})', 'loginAsUser(${user.id})', 'deleteUser(${user.id})', 'openAddSingleTeamMemberModal(${user.id})',
            'openSingleTeamMemberModal(${user.id}, ${m.id})', 'deleteTeamMember(${user.id}, ${m.id})', 'function loadMembers', 'function clearMemberFilters',
            'nested-members-title">Team members', 'nested-members-meta',
            'user.auto_rent_gst', 'tx-amount-cell', 'tx-gst-breakdown', 'GST (18%):', 'tx-gst-total',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Members tab missing {$needle}");
        }
        // Members list density: kit-plain secondary text; no sticky/envelope/phone icons; no nested essay CTA
        $this->assertSame(
            1,
            preg_match('/async function loadMembers\(page\s*=\s*1\)\s*\{[\s\S]*?function renderMembersPagination/', $content, $membersLoadMatch),
            'loadMembers body must be extractable for density checks'
        );
        $membersLoadChunk = $membersLoadMatch[0];
        $this->assertStringNotContainsString('fa-note-sticky', $membersLoadChunk);
        $this->assertStringNotContainsString('fa-envelope', $membersLoadChunk);
        $this->assertStringNotContainsString('fa-phone', $membersLoadChunk);
        $this->assertStringNotContainsString('fa-users-gear', $membersLoadChunk);
        $this->assertStringNotContainsString('Company Team Members', $membersLoadChunk);
        $this->assertStringNotContainsString('seats ·', $membersLoadChunk);
        $this->assertStringNotContainsString('seatsLeft', $membersLoadChunk);
        $this->assertStringNotContainsString('Add Member to ${safeName}', $membersLoadChunk);
        $this->assertStringNotContainsString('btn-secondary-outline ds-btn-sm', $membersLoadChunk);
        $this->assertStringContainsString('.nested-members-meta', $css);
        // Members / list-shell hover parity (row, nested isolate, kit icon ::before halo, no read-only badge hover)
        foreach ([
            '.ds-list-shell .ds-table > tbody > tr:hover > td',
            'tr.biz-row-expanded:hover > td',
            'tr.nested-members-row:hover > td',
            '.sub-members-table > tbody > tr:hover > td',
            '.action-btns .icon-btn::before',
            '.icon-btn.edit:hover::before',
            '.icon-btn.delete:hover::before',
            '.icon-btn.add-user:hover:not(:disabled)::before',
            '.icon-btn.login-as:hover:not(:disabled)::before',
            '.ds-list-shell .ds-cell-link:hover',
        ] as $needle) {
            $this->assertStringContainsString($needle, $css, "admin-ds.css missing hover rule {$needle}");
        }
        $this->assertStringNotContainsString('.badge:hover', $css);

        // ---- Bookings: status tabs + counts, float filters (room / company / user / dates), week boards, kit rows ----
        foreach ([
            'id="bookingStatusTabs"', 'onclick="setBookingStatusTab(\'pending\')"', 'id="bookingStatusFilter" class="ds-status-sync"',
            'id="bookingPerPageSelect"', 'id="bookingSearchInput"', 'oninput="debounceLoadBookings()"',
            'id="bookingRoomFilter"', 'id="bookingCompanyFilter"', 'id="bookingUserFilter"', 'id="bookingDateFrom"', 'id="bookingDateTo"',
            'ds-float-field-combobox', 'ds-float-field-date', "clearFloatSelect('bookingRoomFilter')", "clearFloatCombobox('bookingCompanyFilter')",
            "clearFloatDate('bookingDateFrom')", "clearFloatDate('bookingDateTo')",
            'onclick="filterBookingsToday()"', 'id="bookingWeekStrip" class="booking-week-strip"',
            'class="ds-table ds-table-bookings"', 'id="bookingsTableBody"', 'id="bookingsPaginationBar"',
            'function renderBookingStatusTabs', 'result.status_counts', 'function debounceLoadBookings', 'booking-week-card', 'function clearBookingFilters',
            'function loadBookings', 'BookingList.renderRow', 'id="complimentarySettingsBtn"', 'id="printingComplimentarySettingsBtn"',
            'id="complimentaryHoursInput"', 'id="printingComplimentaryPagesInput"',
            'function openComplimentarySettingsModal', 'function openPrintingComplimentarySettingsModal',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Bookings tab missing {$needle}");
        }
        // Complimentary settings modals populate inputs then must re-sync float .is-filled (avoid value/label overlap).
        $this->assertMatchesRegularExpression(
            '/function openComplimentarySettingsModal\(\)\s*\{[\s\S]*?complimentaryHoursInput[\s\S]*?closest\(\'\[data-float-field\]\'\)[\s\S]*?syncFloatFieldEl\(floatField\)/',
            $content,
            'Conference complimentary modal must syncFloatFieldEl after populate'
        );
        $this->assertMatchesRegularExpression(
            '/function openPrintingComplimentarySettingsModal\(\)\s*\{[\s\S]*?printingComplimentaryPagesInput[\s\S]*?closest\(\'\[data-float-field\]\'\)[\s\S]*?syncFloatFieldEl\(floatField\)/',
            $content,
            'Printing complimentary modal must syncFloatFieldEl after populate'
        );
        // Modal static labels must not override kit float-notch (.ds-label-float) styles.
        $this->assertStringContainsString(
            '.modal-overlay .modal-field > label:not(.sr-only):not(.modal-checkbox-label):not(.agr-checkbox-label):not(.ds-label-float)',
            $css,
            'Modal label rule must exclude .ds-label-float so filled float notch wins'
        );
        $bookingJs = file_get_contents(public_path('assets/js/booking-list.js'));
        foreach (['ds-table-name-cell', 'ds-avatar ds-avatar-md', 'ds-cell-primary', 'ds-col-actions', 'adminModeCellHtml', 'ds-cell-mode-text', 'booking-status-select js-ui-select'] as $needle) {
            $this->assertStringContainsString($needle, $bookingJs, "booking-list.js admin row missing {$needle}");
        }
        $this->assertStringNotContainsString('<span class="ds-pill">', $bookingJs, 'Booking Mode must be plain text, not ds-pill');
        $this->assertStringContainsString('booking-comp-badge ds-badge-sm', $bookingJs);
        // Member portal markup is untouched (plain pill + notes columns)
        $this->assertStringContainsString('bookedForCellHtml(b)', $bookingJs);
        $this->assertStringContainsString('statusPillHtml(b.status)', $bookingJs);

        // ---- Transactions: Pending / Paid tabs, float filters, kit rows, GST ids untouched ----
        foreach ([
            'id="transactionStatusTabs"', "onclick=\"setTransactionStatusTab('paid')\"", 'id="transactionStatusFilter" class="ds-status-sync"',
            'id="transactionPerPageSelect"', 'id="transactionSearchInput"', 'oninput="debounceLoadTransactions()"',
            'id="transactionTypeFilter"', 'id="transactionMemberFilter"', "clearFloatCombobox('transactionMemberFilter')",
            'class="ds-table ds-table-transactions"', 'id="transactionsTableBody"', 'id="transactionsPaginationBar"',
            'function renderTransactionStatusTabs', 'function debounceLoadTransactions', 'function clearTransactionFilters', 'function loadTransactions',
            'class="icon-btn invoice"', 'downloadTransactionInvoice(${d.id})', 'title="Download invoice PDF"',
            'openTransactionModal(${d.id})', 'deleteTransaction(${d.id})', 'formatTransactionAmount(d)', 'transactionTypePillHtml(d.type)',
            'id="transactionGstEnabled"',
            'id="invoiceSettingsModal"', 'function openInvoiceSettingsModal',
            'id="gstSupplierName"', 'id="gstSupplierGstin"', 'id="gstSupplierEmail"', 'id="gstSupplierAddress"',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Transactions tab missing {$needle}");
        }
        $this->assertStringNotContainsString('Issue invoice number / enable download', $content, 'Transactions must use direct invoice download only');
        // Type column: kit LG no-dot status chips (rent brand / deposit info), not plain cell text
        $typePillStart = strpos($content, 'function transactionTypePillHtml');
        $this->assertNotFalse($typePillStart, 'transactionTypePillHtml missing');
        $typePillChunk = substr($content, $typePillStart, 550);
        $this->assertStringContainsString('status-pill', $typePillChunk, 'transactionTypePillHtml must render status-pill chips');
        $this->assertStringContainsString("key === 'rent'", $typePillChunk);
        $this->assertStringContainsString("key === 'deposit'", $typePillChunk);
        $this->assertStringNotContainsString('ds-cell-plain', $typePillChunk, 'transactionTypePillHtml must not use ds-cell-plain');
        // Invoice Settings modal populates fields then must re-sync float .is-filled (avoid value/label overlap).
        $invoiceModalStart = strpos($content, 'id="invoiceSettingsModal"');
        $this->assertNotFalse($invoiceModalStart, 'Invoice Settings modal markup missing');
        $invoiceSettingsChunk = substr($content, $invoiceModalStart, 3500);
        $this->assertStringContainsString('data-float-field', $invoiceSettingsChunk);
        $this->assertStringContainsString('ds-label-float', $invoiceSettingsChunk);
        $this->assertStringContainsString('ds-textarea', $invoiceSettingsChunk);
        $this->assertStringContainsString('id="gstSupplierAddress"', $invoiceSettingsChunk);
        // Kit close: Lucide-style stroke SVG (not chunky &times; grey box); shared partial chrome.
        $this->assertStringContainsString('class="modal-close"', $invoiceSettingsChunk);
        $this->assertStringContainsString('onclick="closeInvoiceSettingsModal()"', $invoiceSettingsChunk);
        $this->assertStringContainsString('viewBox="0 0 24 24"', $invoiceSettingsChunk);
        $this->assertStringContainsString('d="M18 6 6 18"', $invoiceSettingsChunk);
        $this->assertStringNotContainsString('&times;', $invoiceSettingsChunk);
        $this->assertStringNotContainsString('>×<', $invoiceSettingsChunk);
        $this->assertMatchesRegularExpression(
            '/function openInvoiceSettingsModal\(\)\s*\{[\s\S]*?initFormFloatFields\(\);\s*syncFormFloatFields\(document\.getElementById\(\'invoiceSettingsModal\'\)\)/',
            $content,
            'Invoice Settings modal must syncFormFloatFields after populate'
        );
        // All headered admin overlays share the same SVG close (Edit Testimonial + complimentary + invoice).
        foreach ([
            'closeEditTestimonialModal()',
            'closeComplimentarySettingsModal()',
            'closePrintingComplimentarySettingsModal()',
            'closeInvoiceSettingsModal()',
        ] as $closeHandler) {
            $this->assertMatchesRegularExpression(
                '/class="modal-close"[^>]*onclick="'.preg_quote($closeHandler, '/').'"[\s\S]*?d="M18 6 6 18"/',
                $content,
                "Modal close for {$closeHandler} must use kit SVG X"
            );
        }
        $this->assertFileExists(resource_path('views/partials/admin-modal-close.blade.php'));
        // Site Settings / Google reCAPTCHA: populate (incl. ui-select + masked keys) then must re-sync float .is-filled.
        $settingsPageStart = strpos($content, 'id="settingsFormPage"');
        $this->assertNotFalse($settingsPageStart, 'Site Settings form page markup missing');
        $settingsPageChunk = substr($content, $settingsPageStart, 4500);
        $this->assertStringContainsString('Google reCAPTCHA', $settingsPageChunk);
        $this->assertStringContainsString('id="settingsRecaptchaEnabled"', $settingsPageChunk);
        $this->assertStringContainsString('id="settingsRecaptchaSecretKey"', $settingsPageChunk);
        $this->assertStringContainsString('data-float-field', $settingsPageChunk);
        $this->assertStringContainsString('ds-label-float', $settingsPageChunk);
        $this->assertStringContainsString('js-ui-select', $settingsPageChunk);
        $this->assertMatchesRegularExpression(
            '/function loadSettingsForm\(\)\s*\{[\s\S]*?settingsRecaptchaSecretKey[\s\S]*?initFormFloatFields\(\);\s*syncFormFloatFields\(document\.getElementById\(\'settingsFormPage\'\)\)/',
            $content,
            'Site Settings loadSettingsForm must syncFormFloatFields after populate'
        );
        $this->assertMatchesRegularExpression(
            '/function openSettingsPage\(\)\s*\{[\s\S]*?await loadSettingsForm\(\)/',
            $content,
            'openSettingsPage must await loadSettingsForm (shared populate+sync path)'
        );
        $this->assertMatchesRegularExpression(
            '/function openSettingsPage\(\)\s*\{[\s\S]*?setAdminShellFormChrome\(\'Settings\', \'Site Settings\', \'Dashboard\'\)/',
            $content,
            'Settings breadcrumb parent must be Dashboard (not Settings)'
        );
        $this->assertMatchesRegularExpression(
            '/function closeSettingsPage\(\)\s*\{[\s\S]*?switchTab\(\'dashboard\'\)/',
            $content,
            'Settings close / breadcrumb parent must open Dashboard'
        );
        $this->assertDoesNotMatchRegularExpression(
            '/setAdminShellFormChrome\(\'Settings\', \'Site Settings\'\)\s*;/',
            $content,
            'Settings must not use Settings as breadcrumb parent'
        );
        $this->assertStringContainsString('function syncSettingsMaskedKeyFloat', $content);
        $this->assertStringContainsString('el.placeholder = \' \'', $content);
        // ONE toolbar row: Show left · Type, Member, Search inline (no second full-width filter row)
        $txStart = strpos($content, 'id="tab-transactions"');
        $txEnd = strpos($content, 'id="transactionFormPage"', $txStart !== false ? $txStart : 0);
        $this->assertNotFalse($txStart);
        $this->assertNotFalse($txEnd);
        $txTab = substr($content, $txStart, $txEnd - $txStart);
        $this->assertStringContainsString('ds-toolbar-filters-inline', $txTab);
        $this->assertStringNotContainsString('ds-table-filters-inner', $txTab);
        $this->assertLessThan(strpos($txTab, 'id="transactionTypeFilter"'), strpos($txTab, 'id="transactionPerPageSelect"'));
        $this->assertLessThan(strpos($txTab, 'id="transactionMemberFilter"'), strpos($txTab, 'id="transactionTypeFilter"'));
        $this->assertLessThan(strpos($txTab, 'id="transactionSearchInput"'), strpos($txTab, 'id="transactionMemberFilter"'));

        // ---- Testimonials: kit form card + Data table with client search ----
        $testiStart = strpos($content, 'id="tab-testimonials"');
        $testiEnd = strpos($content, 'id="tab-members"', $testiStart !== false ? $testiStart : 0);
        $this->assertNotFalse($testiStart);
        $this->assertNotFalse($testiEnd);
        $testiTab = substr($content, $testiStart, $testiEnd - $testiStart);
        foreach ([
            'id="testimonialInlineCard"', 'id="addTestimonialInlineForm"', 'id="t-name"', 'id="t-text"',
            'id="testimonialSearchInput"', 'oninput="renderTestimonialsTable()"',
            'class="ds-table ds-table-testimonials"', 'id="testimonialsTableBody"', 'function renderTestimonialsTable',
            'ds-rating', 'testimonialSourcePillHtml(item.source)', 'openEditTestimonialModal(${item.id})', 'deleteTestimonial(${item.id},',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Testimonials tab missing {$needle}");
        }
        // No decorative ALL-CAPS section title; no duplicate list-shell "N testimonials" count (topbar badge only)
        $this->assertStringNotContainsString('admin-form-section-title', $testiTab);
        $this->assertStringNotContainsString('testimonialsCountLabel', $content);
        $this->assertStringNotContainsString('initial-avatar', $content);
        $this->assertStringNotContainsString('class="pill-source"', $content);
        $this->assertStringNotContainsString('ds-pill ds-pill-source', $content);
        // Source column: kit LG no-dot status chips (manual/google/facebook/website/other), not plain cell text
        $srcPillStart = strpos($content, 'function testimonialSourcePillHtml');
        $this->assertNotFalse($srcPillStart, 'testimonialSourcePillHtml missing');
        $srcPillChunk = substr($content, $srcPillStart, 700);
        $this->assertStringContainsString('status-pill', $srcPillChunk, 'testimonialSourcePillHtml must render status-pill chips');
        $this->assertStringContainsString("key === 'manual'", $srcPillChunk);
        $this->assertStringContainsString("key === 'google'", $srcPillChunk);
        $this->assertStringContainsString("key === 'facebook'", $srcPillChunk);
        $this->assertStringContainsString("key === 'website'", $srcPillChunk);
        $this->assertStringContainsString("key === 'other'", $srcPillChunk);
        $this->assertStringNotContainsString('ds-cell-plain', $srcPillChunk, 'testimonialSourcePillHtml must not use ds-cell-plain');
        // Inline add form: no dashed divider above the Save CTA
        $dsCss = file_get_contents(public_path('assets/css/admin-ds.css'));
        $this->assertStringContainsString('#tab-testimonials .ds-inline-form-page .booking-form-actions', $dsCss);
        $this->assertMatchesRegularExpression(
            '/#tab-testimonials \.ds-inline-form-page \.booking-form-actions\s*\{[^}]*border-top:\s*none;/s',
            $dsCss,
            'Testimonials add form must drop the dashed actions divider'
        );
        // Source chip tones live on kit status-pill classes
        $this->assertMatchesRegularExpression('/\.google\b/', $dsCss);
        $this->assertMatchesRegularExpression('/\.facebook\b/', $dsCss);
        $this->assertMatchesRegularExpression('/\.website\b/', $dsCss);
        $this->assertMatchesRegularExpression('/\.manual\b/', $dsCss);
        $this->assertMatchesRegularExpression('/\.other\b/', $dsCss);

        // ---- Agreements: kit form card, page actions, indigo checkbox, kit ds-btn CTAs (no section titles) ----
        $this->assertMatchesRegularExpression('/id="tab-agreements"[^>]*ds-agreements-page/', $content);
        $agrStart = strpos($content, 'id="tab-agreements"');
        $agrEnd = strpos($content, 'id="tab-testimonials"', $agrStart !== false ? $agrStart : 0);
        $this->assertNotFalse($agrStart);
        $this->assertNotFalse($agrEnd);
        $agrTab = substr($content, $agrStart, $agrEnd - $agrStart);
        foreach ([
            'class="ds-page-actions"', 'id="agreementInlineCard"', 'ds-form-page ds-inline-form-page', 'id="agreementInlineForm"',
            'id="agrShowSignature" class="ds-table-check"', 'ds-signature-row',
            'ds-btn ds-btn-outline ds-btn-lg btn-agreement-edit-content',
            'ds-btn ds-btn-outline ds-btn-sm', 'ds-btn ds-btn-danger-outline ds-btn-sm',
            'ds-btn ds-btn-outline ds-btn-lg', 'ds-btn ds-btn-primary ds-btn-lg',
            'onclick="saveAgreementFormData()"', 'id="agrGenerateBtn"', 'openEditAgreementContentPage()',
            'id="agrMemberCombobox"', 'data-member-combobox', 'for="agrShowSignature"',
            'syncFormFloatFields(document.getElementById(\'agreementInlineCard\'))',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Agreements tab missing {$needle}");
        }
        $this->assertStringNotContainsString('admin-form-section-title', $agrTab);
        $this->assertStringNotContainsString('Member Selection', $agrTab);
        $this->assertStringNotContainsString('Agreement Details', $agrTab);
        $this->assertStringNotContainsString('Rent &amp; Desk Details', $agrTab);
        $this->assertStringNotContainsString('btn-secondary-outline ds-btn-sm', $agrTab);
        // Legacy modal-field width/background must not target kit checkboxes (purple check-spam root cause)
        $this->assertDoesNotMatchRegularExpression(
            '/\.modal-field input:not\(\.cal-helper-count\):not\(\.ds-input\)\s*,/',
            $content,
            'modal-field input rule must exclude checkbox/radio so ds-table-check cannot stretch'
        );
        $this->assertStringContainsString(
            '.modal-field input:not(.cal-helper-count):not(.ds-input):not([type="checkbox"]):not([type="radio"]):not([type="file"])',
            $content
        );

        // ---- Topbar entries badge serves every list tab (not only Enquiries) ----
        foreach (['function setListTotalBadge', "setListTotalBadge('members'", "setListTotalBadge('bookings'", "setListTotalBadge('transactions'", "setListTotalBadge('testimonials'", 'function syncListFilterFloat', 'function renderKitPagination', 'function kitTableStateRow'] as $needle) {
            $this->assertStringContainsString($needle, $content, "Shared list JS missing {$needle}");
        }

        // ---- Live CSS carries the kit parity rules ----
        foreach ([
            '.ds-list-shell .ds-float-field',
            '.ds-list-shell .ds-table-toolbar-primary',
            '.ds-list-shell .booking-week-card', '#tab-members .nested-members-container', '#tab-members .sub-members-table',
            '#tab-members .biz-toggle-icon', '.ds-list-shell .ds-rating', '.ds-list-shell .ds-table-count-label',
            '.ds-float-field-combobox', '#tab-bookings .ds-table-filters-inner > .filter-today-btn', '.badge.ds-badge-dot::before',
            '.ds-agreements-page .ds-page-actions', 'input.ds-table-check:checked', 'background-repeat: no-repeat', '.ds-btn-danger-outline',
            '.ds-field-float .member-combobox-list', 'padding-right: 40px',
            '.ds-list-shell .ds-table td.ds-col-actions',
            'Shared form page system (.ds-form-page)',
            '.ds-form-step-toolbar',
            'Form-page float fields',
            '.ds-field.ds-field-float',
            '.ds-label-float',
            '.ds-form-page-actions',
            '.ds-file-drop',
            '.ds-file-native',
            '.ds-template-editor',
            '.modal-overlay .ds-modal-md .modal-form-grid',
            ':is(body.admin-app, body.member-portal:has(.admin-shell)) .modal-overlay .modal-close',
            ':is(body.admin-app, body.member-portal:has(.admin-shell)) .modal-overlay .modal-close svg',
            'Kit .ds-modal-close: transparent hit area',
            '.member-gst-status-row',
            '.member-contact-grid',
            '.member-contact-half',
            '.member-contact-quarter',
            '.member-desk-row',
            'repeat(12, minmax(0, 1fr))',
            'grid-column: span 4',
            'grid-column: span 6',
            'grid-column: span 8',
            'grid-template-columns: 1fr 1fr',
            '.ds-switch-btn',
            '.ds-switch-track',
            '.ds-switch-thumb',
            '.additional-member-row > .btn-remove-row',
            '--ds-control-bd:',
            '--ds-control-bd-hover:',
            '--ds-control-bd-focus:',
            '--ds-control-focus-halo:',
            /* Empty ui-select must not ghost under float labels (Room / Mode / Account Type) */
            '.ds-field-float:not(.is-filled) .ui-select-trigger.is-empty',
            'padding: 15px 14px',
        ] as $needle) {
            $this->assertStringContainsString($needle, $css, "admin-ds.css missing {$needle}");
        }

        $appShellCss = file_get_contents(public_path('assets/css/app-shell.css'));
        $this->assertStringContainsString(
            ':not(.ds-input)',
            $appShellCss,
            'app-shell D–XL input rule must exclude .ds-input so float padding is not zeroed'
        );
        $this->assertStringContainsString(
            'textarea:not(.ds-textarea)',
            $appShellCss,
            'app-shell D–XL textarea rule must exclude .ds-textarea'
        );

        foreach ([
            'function syncFormFloatFields',
            'function initFormFloatFields',
            'FORM_FLOAT_FIELD_SELECTOR',
            'function setAdminShellFormChrome',
            'function setActiveAdminNav',
            "setActiveAdminNav('members')",
            "setActiveAdminNav('enquiries')",
            "setActiveAdminNav('bookings')",
            "setActiveAdminNav('transactions')",
            'function adminFormPageBackToList',
            'admin-shell-breadcrumb-parent',
            'admin-shell-breadcrumb-current',
            'ADMIN_SHELL_FORM_PARENT',
            "setAdminShellFormChrome('Members', 'Add Member')",
            "setAdminShellFormChrome('Members', 'Edit Member')",
            "setAdminShellFormChrome('Members', 'Edit Team Member')",
            "setAdminShellFormChrome('Members', 'Add Team Member')",
            "setAdminShellFormChrome('Booking', 'New Booking')",
            "setAdminShellFormChrome('Booking', 'Edit Booking')",
            "setAdminShellFormChrome('Transactions',",
            "setAdminShellFormChrome('Settings', 'Site Settings', 'Dashboard')",
            "setAdminShellFormChrome('Agreement', 'Agreement Template')",
            "Dashboard: '/'",
            'is-breadcrumb',
            'closeMemberFormPage()',
            'closeBookingFormPage()',
            'closeTransactionFormPage()',
            'closeEditAgreementContentPage()',
            'closeSettingsPage()',
            'closeCreateUserFormPage()',
            'closeTeamMemberFormPage()',
            "syncFormFloatFields(document.getElementById('teamMemberFormPage'))",
            'ui-date-picker.css',
            'ui-date-picker.js',
            'UiDatePicker.enhanceAll',
        ] as $needle) {
            $this->assertStringContainsString($needle, $content, "Form float / topbar chrome JS missing {$needle}");
        }

        // Form pages must activate shell nav via data-tab (not legacy header-tab-item only)
        $this->assertMatchesRegularExpression(
            '/function showMemberFormPageUi\(\)\s*\{[\s\S]*?setActiveAdminNav\(\'members\'\)/',
            $content,
            'Member Add/Edit must set Members sidebar active via setActiveAdminNav'
        );
        $this->assertMatchesRegularExpression(
            '/function showTeamMemberFormPageUi\(\)\s*\{[\s\S]*?setActiveAdminNav\(\'members\'\)/',
            $content,
            'Add/Edit Team Member must keep Members sidebar active via setActiveAdminNav'
        );
        $this->assertDoesNotMatchRegularExpression(
            '/function showMemberFormPageUi\(\)\s*\{[\s\S]*?header-tab-item\[onclick\*=/',
            $content,
            'Member form opener must not rely only on removed header-tab-item selectors'
        );

        foreach ([
            '.admin-shell-breadcrumb-parent',
            '.admin-shell-breadcrumb-parent:hover',
            '.admin-shell-breadcrumb-current',
        ] as $needle) {
            $this->assertStringContainsString($needle, $css, "admin-ds.css missing breadcrumb {$needle}");
        }

        // Shared kit date picker (opaque panel + calendar popover) — Add/Edit + filter dates
        $dateCss = file_get_contents(public_path('assets/css/ui-date-picker.css'));
        $dateJs = file_get_contents(public_path('assets/js/ui-date-picker.js'));
        $this->assertStringContainsString('.ds-date-picker-panel', $dateCss);
        $this->assertMatchesRegularExpression(
            '/\.ds-date-picker-panel[^{]*\{[^}]*background-color:\s*#fff/s',
            $dateCss
        );
        $this->assertStringContainsString('mix-blend-mode: normal', $dateCss);
        $this->assertStringContainsString('data-date-picker', $dateJs);
        $this->assertStringContainsString('ui-date-native', $dateJs);
        $this->assertStringContainsString('ds-inline-date', $dateJs); // compact table cells get kit chrome
        $this->assertStringContainsString('is-compact', $dateJs);
        $this->assertStringContainsString('placeFloating', $dateJs);
        $this->assertStringContainsString('dateToIso', $dateJs);
        $this->assertStringContainsString('enhanceAll', $dateJs);
        $this->assertStringContainsString('clear: function', $dateJs);
        // Filter date clear X: filled padding leaves room beside the calendar adorn
        $this->assertStringContainsString('.ds-float-field-date.is-filled', $dateCss);
        $this->assertStringContainsString('padding-right: 4.5rem', $dateCss);
        // Compact table inline dates share kit chrome (not native mm/dd/yyyy)
        $this->assertStringContainsString('.ui-date-picker.is-compact .ds-input-date-display', $dateCss);
        $this->assertStringContainsString('.ds-inline-date .ui-date-picker .ds-input-date-display', $dateCss);
        $this->assertStringContainsString('function clearFloatDate', $content);

        // Opaque sticky topbar — scrolling form labels must not bleed through
        $shellCss = file_get_contents(public_path('assets/css/admin-shell.css'));
        $this->assertMatchesRegularExpression(
            '/\.admin-shell-topbar\s*\{[^}]*background-color:\s*#fff/s',
            $shellCss
        );
        $this->assertStringContainsString('backdrop-filter: none', $shellCss);
        $this->assertStringContainsString('z-index: 100', $shellCss);
        $this->assertStringNotContainsString('rgba(255, 255, 255, 0.92)', $shellCss);

        // Legacy stat cards / gold-era testimonial form + list chrome are gone; no sample kit assets on live
        $this->assertStringNotContainsString('.testimonial-form', $css);
        $this->assertStringNotContainsString('admin-shell-design/', $content);
        $this->assertStringNotContainsString('sample-components.css', $content);
    }

    public function test_live_admin_sidebar_uses_visible_icon_logo_asset(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();
        $this->assertStringContainsString('/assets/images/logo/admin-logo-mark.svg', $content);
        $this->assertStringNotContainsString('Footer_logo.svg', $content);
        $this->assertFileExists(public_path('assets/images/logo/admin-logo-mark.svg'));
        $svg = file_get_contents(public_path('assets/images/logo/admin-logo-mark.svg'));
        $this->assertStringNotContainsString('fill="white"', $svg);
        $this->assertStringNotContainsString('#FFFFFF', $svg);
    }

    public function test_admin_status_action_dropdowns_follow_design_kit_tones(): void
    {
        $content = $this->get('/enquiries')->assertStatus(200)->getContent();
        // Sample kit CSS is never loaded on live
        $this->assertStringNotContainsString('admin-shell-design/', $content);
        $this->assertStringNotContainsString('admin-shell-sample', $content);

        $ds = file_get_contents(public_path('assets/css/admin-ds.css'));
        $select = file_get_contents(public_path('assets/css/ui-select.css'));
        $js = file_get_contents(public_path('assets/js/ui-select.js'));

        // Semantic tone tokens, all scoped to body.admin-app — “bada” height = kit --form-input-h
        foreach (['--st-info:', '--st-warning:', '--st-success:', '--st-danger:', '--st-neutral:', '--st-h: var(--form-input-h)', '--st-w: 10rem'] as $token) {
            $this->assertStringContainsString($token, $ds);
        }
        // Enquiry New / Active / Closed (+ legacy), Booking, Transaction mappings
        foreach (['.st-New', '.st-Active', '.st-Closed', '.st-In-Progress', '.st-Converted', '.st-Rejected',
            '.status-pending', '.status-confirmed', '.status-completed', '.status-visited', '.status-cancelled', '.status-paid', '.status-refunded'] as $cls) {
            $this->assertStringContainsString($cls, $ds);
        }
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .status-pill', $ds);
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .badge', $ds);
        // Read-only status pills / badges use Design Kit badge LG (not StatusSelect 56px field)
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.status-pill,\s*:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.booking-status-pill,\s*:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.badge \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;[^}]*line-height:\s*20px;/s',
            $ds
        );
        // Kit Data Table status chips are text-only — no leading ::before dots on pills
        $this->assertStringNotContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .status-pill::before', $ds);
        $this->assertStringNotContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .booking-status-pill::before', $ds);
        // Opt-in .ds-badge-dot (when markup adds it) and StatusSelect option dots stay
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .badge.ds-badge-dot::before', $ds);
        $this->assertMatchesRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.badge\.ds-badge-dot::before \{[^}]*width:\s*8px;[^}]*height:\s*8px;/s',
            $ds
        );
        // Compact MD/SM pill chrome must not be the live default
        $this->assertStringNotContainsString('min-height: 26px', $ds);
        $this->assertDoesNotMatchRegularExpression(
            '/:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.status-pill,\s*:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.booking-status-pill,\s*:is\(body\.admin-app, body\.member-portal:has\(\.admin-shell\)\) \.badge \{[^}]*font-size:\s*12px;/s',
            $ds
        );

        // Dashboard status chips (.dash-chip) match kit badge LG — no leading dot
        $shellCss = file_get_contents(public_path('assets/css/admin-shell.css'));
        $this->assertMatchesRegularExpression(
            '/\.admin-shell-dash \.dash-chip \{[^}]*min-height:\s*32px;[^}]*padding:\s*6px 12px;[^}]*font-size:\s*14px;[^}]*font-weight:\s*700;/s',
            $shellCss
        );
        $this->assertStringNotContainsString('.admin-shell-dash .dash-chip::before', $shellCss);
        $this->assertStringNotContainsString('min-height: 26px', $shellCss);
        // Dashboard labels Title Case for kit presentation; API status values unchanged
        $this->assertStringContainsString('const dashStatusLabel', $content);
        $this->assertStringContainsString('dashStatusLabel(e.status)', $content);
        $this->assertStringContainsString('dashStatusLabel(b.status)', $content);

        // Dropdown chrome: kit large StatusSelect — soft field tint, grey chevron, dot options
        $this->assertStringContainsString(':is(body.admin-app, body.member-portal:has(.admin-shell)) .ui-select--status .ui-select-trigger', $select);
        $this->assertStringContainsString('var(--st-bg-hover)', $select);
        $this->assertStringContainsString('.ui-select--status .ui-select-list [role="option"]::before', $select);
        // Kit StatusSelect “bada” metrics: 10rem, 15/44/15/14 pad, 16px/400, ink-500 chevron, 12px panel
        $this->assertStringContainsString('width: var(--st-w, 10rem)', $select);
        $this->assertStringContainsString('padding: 15px 44px 15px 14px', $select);
        $this->assertStringContainsString('font-size: 16px', $select);
        $this->assertStringContainsString('min-height: var(--st-h, var(--form-input-h, 56px))', $select);
        $this->assertStringContainsString('border: 1px solid transparent', $select);
        $this->assertStringContainsString('background-color: var(--ink-500, #919eab)', $select);
        $this->assertStringContainsString('border-radius: 12px', $select);
        $this->assertStringContainsString('opacity: 1', $select); // disabled Visited stays clear
        // Old compact 30/40px chrome and legacy inline pill colours are gone
        $this->assertStringNotContainsString('min-width: 108px', $select);
        $this->assertStringNotContainsString('--st-h: 30px', $ds);
        $this->assertStringNotContainsString('--st-h: 40px', $ds);
        $this->assertStringNotContainsString('padding: 0 44px 0 14px', $select);
        $this->assertStringNotContainsString('.select-status-dropdown.st-New', $content);
        $this->assertStringNotContainsString('admin-shell-sample', $select);
        $this->assertStringNotContainsString('admin-shell-sample', $ds);

        // JS marks status selects (not compact) and colours their options
        $this->assertStringContainsString('ui-select--status', $js);
        $this->assertStringContainsString('statusClassFor', $js);
        // Status selects must not also get the old 32px compact chrome
        $this->assertDoesNotMatchRegularExpression(
            '/classList\.add\(\'ui-select--compact\'\)[\s\S]{0,200}select-status-dropdown|select-status-dropdown[\s\S]{0,200}classList\.add\(\'ui-select--compact\'\)/',
            $js
        );

        // Status selects are rendered by the live admin (Enquiries) and booking list
        $this->assertStringContainsString('select-status-dropdown js-ui-select', $content);
        $this->assertStringContainsString('badge success', $content);
        $this->assertStringContainsString('badge danger', $content);
        $this->assertStringContainsString('booking-status-select js-ui-select', file_get_contents(public_path('assets/js/booking-list.js')));
    }

    public function test_client_login_lands_on_admin_root_dashboard(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString("return getRedirectParam() || '/';", $content);
    }

    public function test_admin_business_document_upload_fields_have_visible_labels(): void
    {
        $routes = [
            '/enquiries/5/create-user',
            '/members/new',
            '/members/5/edit',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $content = $response->getContent();

            $this->assertStringContainsString('>GST certificate</label>', $content, "Missing GST certificate label on {$route}");
            $this->assertStringContainsString('>Company certificate</label>', $content, "Missing Company certificate label on {$route}");
            $this->assertStringContainsString('aria-label="GST certificate"', $content);
            $this->assertStringContainsString('aria-label="Company certificate"', $content);
            $this->assertStringContainsString('id="bizGstCert"', $content);
            $this->assertStringContainsString('id="bizRegisterCert"', $content);
            $this->assertStringContainsString('id="addDirectBizGstCert"', $content);
            $this->assertStringContainsString('id="addDirectBizRegisterCert"', $content);
            $this->assertStringContainsString('id="editBizGstCert"', $content);
            $this->assertStringContainsString('id="editBizRegisterCert"', $content);
        }
    }

    public function test_admin_additional_member_rows_style_email_and_tel_like_text(): void
    {
        $response = $this->get('/members/5/edit');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('buildAdditionalMemberRowHtml', $content);
        $this->assertStringContainsString('additional-member-row', $content);
        $this->assertStringContainsString('ds-field-float', $content);
        $this->assertStringContainsString('ds-label-float', $content);
        $this->assertStringContainsString('Member Email', $content);
        $this->assertStringContainsString('Member Phone', $content);
        $this->assertStringContainsString('class="ds-input ${emailClass}"', $content);
        $this->assertStringContainsString('class="ds-input ${phoneClass}"', $content);
        $this->assertStringContainsString('type="email"', $content);
        $this->assertStringContainsString('type="tel"', $content);
        $this->assertStringContainsString('function removeAdditionalMemberRow', $content);
        $this->assertStringContainsString('showRemove: true', $content);
        $this->assertStringContainsString('btn-remove-row', $content);
        $this->assertStringContainsString('Remove team member', $content);
        $this->assertStringContainsString('is-at-capacity', $content);
        $this->assertStringContainsString('updateDeskSeatHints', $content);
        // Add Team Member CTAs: kit outline lg (Cancel/Save scale), not tiny dashed pill
        $this->assertStringContainsString(
            'class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="editAddMemberTeamBtn"',
            $content
        );
        $this->assertStringContainsString(
            'class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="addDirectMemberTeamBtn"',
            $content
        );
        $this->assertStringContainsString(
            'class="ds-btn ds-btn-outline ds-btn-lg btn-add-member-row" id="createUserAddMemberBtn"',
            $content
        );
    }

    public function test_admin_bookings_includes_shared_list_assets_and_badge_classes(): void
    {
        $response = $this->get('/bookings');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('app-data-table.css', $content);
        $this->assertStringContainsString('booking-list.js', $content);
        $this->assertStringContainsString('BookingList.renderRow', $content);
        $this->assertStringContainsString('member-combobox', $content);
        $this->assertStringContainsString('printingComplimentarySettingsBtn', $content);
        $this->assertStringContainsString('booking-week-strip', $content);
        $this->assertStringContainsString('bookingPages', $content);

        $listJs = file_get_contents(public_path('assets/js/booking-list.js'));
        $this->assertStringContainsString('booking-comp-badge ds-badge-sm', $listJs);
        $this->assertStringContainsString('booking-extra-badge', $listJs);
        $this->assertStringContainsString('ds-cell-mode-text', $listJs);
        $this->assertStringNotContainsString('<span class="ds-pill">', $listJs);
        $this->assertStringContainsString('roomCellHtml', $listJs);
        $this->assertStringContainsString("slug === 'printing'", $listJs);

        $tableCss = file_get_contents(public_path('assets/css/app-data-table.css'));
        $this->assertStringContainsString('.booking-comp-badge', $tableCss);
        $this->assertStringContainsString('.booking-extra-badge', $tableCss);
        $this->assertStringContainsString('.booking-status-select', $tableCss);

        $adminDs = file_get_contents(public_path('assets/css/admin-ds.css'));
        $this->assertStringContainsString('.booking-comp-badge.ds-badge-sm', $adminDs);
        $this->assertMatchesRegularExpression(
            '/\.booking-comp-badge(?:\.ds-badge-sm)?[^{]*\{[^}]*min-height:\s*22px;/s',
            $adminDs,
            'Complimentary room badge must use kit SM metrics'
        );
        $this->assertStringContainsString('#tab-bookings .ds-table-bookings .ds-cell-mode-text', $adminDs);
    }

    public function test_old_marketing_routes_are_gone_now_that_the_website_is_static(): void
    {
        // The public website is static files at the domain root; this app only serves /admin.
        $this->get('/contact')->assertNotFound();
        $this->get('/amenities')->assertNotFound();
    }

    public function test_pages_load_the_base_path_shim_for_sub_folder_hosting(): void
    {
        foreach (['/', '/login', '/set-password', '/dashboard'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('w.appUrl = function', false)
                ->assertSee('w.appPath = function', false);
        }
    }
}
