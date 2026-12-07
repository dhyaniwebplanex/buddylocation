<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.app-base')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>My Dashboard | Buddy Location</title>
    <meta name="description" content="Manage your room bookings and transactions from your Buddy Location member dashboard.">
    <link rel="shortcut icon" href="{{ $appBase }}/assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="{{ $appBase }}/assets/libraries/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-tokens.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-shell.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/app-data-table.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/admin-ds.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/admin-shell.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/client-ds.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/booking-calendar.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/ui-select.css">
    <link rel="stylesheet" href="{{ $appBase }}/assets/css/ui-time-picker.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function() {
            try {
                // Light indigo kit only (admin parity); keep member_theme key for tests/compat
                localStorage.getItem('member_theme');
                document.documentElement.setAttribute('data-theme', 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
</head>
<body class="member-portal" data-theme="light">

    <div class="impersonate-banner" id="impersonateBanner">
        <i class="fa-solid fa-user-secret"></i>
        <span>You are viewing this dashboard as a member (Admin Impersonation Mode).</span>
        <a onclick="exitImpersonation()">Exit & Return to Admin</a>
    </div>

    @include('partials.admin-shell-open', [
        'badge' => 'MEMBER',
        'badgeId' => 'accountBadge',
        'logoHref' => ($appBase ?? '') . '/dashboard',
        'logoTarget' => null,
        'logoSrc' => ($appBase ?? '') . '/assets/images/logo/admin-logo-mark.svg',
        'logoOnclick' => "event.preventDefault(); navigatePortal('/dashboard')",
        'logoutId' => 'memberLogoutBtn',
        'logoutOnclick' => 'logout()',
        'showSettings' => false,
        'showTheme' => false,
        'showClock' => false,
        'showUserChip' => false,
        'showFooterUserChip' => true,
        'userChipId' => 'headerUserChip',
        'userChipOnclick' => "navigatePortal('/dashboard/profile')",
        'userChipNameId' => 'headerUserChipName',
        'userChipAvatarId' => 'headerUserChipAvatar',
        'miniKey' => 'member_shell_mini',
        'navAriaLabel' => 'Member navigation',
        'topbarTitle' => 'Dashboard',
        'topbarBadgeId' => 'portalListBadge',
        'navItems' => [
            ['tab' => 'overview', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'dataRoute' => '/dashboard', 'onclick' => "navigatePortal('/dashboard')", 'active' => true],
            ['tab' => 'bookings', 'label' => 'Bookings', 'icon' => 'calendar-check', 'dataRoute' => '/dashboard/bookings', 'onclick' => "navigatePortal('/dashboard/bookings')"],
            ['tab' => 'transactions', 'label' => 'Transactions', 'icon' => 'wallet', 'dataRoute' => '/dashboard/transactions', 'onclick' => "navigatePortal('/dashboard/transactions')"],
        ],
    ])

        <div class="alert-banner" id="alertBanner" role="alert"><i></i><span id="alertText"></span></div>

        <div id="portalMainTabs">
            <div class="portal-tab-panel is-active admin-shell-dash" id="tab-overview">
                <div class="dash-toolbar">
                    <div class="dash-actions">
                        <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" onclick="navigatePortal('/dashboard/bookings/new')"><i class="fa-solid fa-plus"></i> New Booking</button>
                        <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" onclick="navigatePortal('/dashboard/profile')"><i class="fa-solid fa-user-pen"></i> Edit profile</button>
                        <div id="setPwBannerWrap" class="is-hidden">
                            <a href="{{ $appBase }}/set-password" class="set-pw-btn ds-btn ds-btn-lg ds-btn-primary"><i class="fa-solid fa-lock"></i> Set Your Password</a>
                        </div>
                    </div>
                    <div class="dash-period" id="memberDashPeriodTabs" role="tablist" aria-label="Dashboard period">
                        <button type="button" class="dash-period-tab" role="tab" data-period="today" aria-selected="false" tabindex="-1" onclick="setMemberDashPeriod('today')">Today</button>
                        <button type="button" class="dash-period-tab is-active" role="tab" data-period="week" aria-selected="true" tabindex="0" onclick="setMemberDashPeriod('week')">Week</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="month" aria-selected="false" tabindex="-1" onclick="setMemberDashPeriod('month')">Month</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="year" aria-selected="false" tabindex="-1" onclick="setMemberDashPeriod('year')">Year</button>
                        <button type="button" class="dash-period-tab" role="tab" data-period="all" aria-selected="false" tabindex="-1" onclick="setMemberDashPeriod('all')">All</button>
                    </div>
                </div>

                <div id="parentCompanyCard" class="parent-company-card">
                    <div class="parent-company-card__label">
                        <i class="fa-solid fa-building"></i> Parent Business Account Information
                    </div>
                    <div class="parent-company-card__grid">
                        <div><span class="parent-company-card__meta">Company Name:</span> <strong id="parentCompName" class="parent-company-card__value">—</strong></div>
                        <div><span class="parent-company-card__meta">Company Email:</span> <strong id="parentCompEmail" class="parent-company-card__value parent-company-card__value--sm">—</strong></div>
                        <div><span class="parent-company-card__meta">Total Business Desks:</span> <strong id="parentCompDesks" class="parent-company-card__value parent-company-card__value--sm">—</strong></div>
                    </div>
                </div>

                <div class="dash-kpi-grid" id="memberDashKpiGrid">
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" onclick="navigatePortal('/dashboard/bookings')" title="View bookings">
                        <span class="kpi-card-top">
                            <span class="label kpi-label" id="memberKpiBookingsLabel">Bookings this week</span>
                            <span class="dash-kpi-icon tone-info"><i class="fa-solid fa-calendar-check"></i></span>
                        </span>
                        <span class="value kpi-value" id="memberKpiBookings">0</span>
                    </button>
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" onclick="navigatePortal('/dashboard/bookings')" title="Upcoming bookings">
                        <span class="kpi-card-top">
                            <span class="label kpi-label">Upcoming</span>
                            <span class="dash-kpi-icon tone-navy"><i class="fa-solid fa-clock"></i></span>
                        </span>
                        <span class="value kpi-value" id="memberKpiUpcoming">0</span>
                        <span class="dash-kpi-scope">From today</span>
                    </button>
                    <button type="button" class="dash-kpi-card dash-kpi-card--link" onclick="navigatePortal('/dashboard/transactions')" title="Pending payments">
                        <span class="kpi-card-top">
                            <span class="label kpi-label">Pending payments</span>
                            <span class="dash-kpi-icon tone-warning"><i class="fa-solid fa-wallet"></i></span>
                        </span>
                        <span class="value kpi-value" id="memberKpiPending">0</span>
                        <span class="dash-kpi-scope">All time</span>
                    </button>
                    <div class="dash-kpi-card">
                        <span class="kpi-card-top">
                            <span class="label kpi-label">Complimentary left</span>
                            <span class="dash-kpi-icon tone-success"><i class="fa-solid fa-gift"></i></span>
                        </span>
                        <span class="value kpi-value" id="memberKpiComp">—</span>
                        <span class="dash-kpi-scope" id="memberKpiCompScope">Conference · Printing</span>
                        <div class="member-dash-kpi-actions">
                            <button type="button" class="ds-btn ds-btn-sm ds-btn-primary" onclick="navigatePortal('/dashboard/bookings/new', { preferRoom: 'conference' })">Book Conference</button>
                            <button type="button" class="ds-btn ds-btn-sm ds-btn-outline" onclick="navigatePortal('/dashboard/bookings/new', { preferRoom: 'printing' })">Log Printing</button>
                        </div>
                    </div>
                </div>

                <div class="dash-charts-grid">
                    <div class="dash-card chart-card">
                        <div class="chart-card-header">
                            <div class="chart-card-icon"><i class="fa-solid fa-chart-area"></i></div>
                            <div>
                                <h3 class="chart-card-title" id="memberDashActivityTitle">Weekly activity</h3>
                                <p class="chart-card-sub" id="memberDashActivitySub">Your bookings in this period</p>
                            </div>
                        </div>
                        <div class="dash-chart-canvas-wrap" data-chart-card="area">
                            <canvas id="dashWeekChart" class="dash-chart-canvas" data-chart="area"
                                data-labels='["Mon","Tue","Wed","Thu","Fri","Sat","Sun"]'
                                data-primary='[0,0,0,0,0,0,0]'
                                data-secondary='[0,0,0,0,0,0,0]'
                                data-primary-label="Bookings"
                                data-secondary-label=""
                                role="img" aria-label="Booking activity area chart"></canvas>
                        </div>
                    </div>
                    <div class="dash-card chart-card">
                        <div class="chart-card-header">
                            <div class="chart-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                            <div>
                                <h3 class="chart-card-title">Booking status</h3>
                                <p class="chart-card-sub" id="memberDashPipelineSub">Confirmed, pending, cancelled · this week</p>
                            </div>
                        </div>
                        <div class="dash-chart-canvas-wrap dash-donut-wrap" data-chart-card="donut">
                            <canvas id="dashPipelineDonut" class="dash-chart-canvas" data-chart="donut"
                                data-labels='["Confirmed","Pending","Cancelled"]'
                                data-values='[0,0,0]'
                                role="img" aria-label="Booking status donut chart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="dash-card" style="margin-bottom:16px;">
                    <div class="dash-section-head">
                        <h3 id="memberUpcomingTitle">Upcoming Bookings</h3>
                        <a href="{{ $appBase }}/dashboard/bookings" class="dash-link" onclick="event.preventDefault(); navigatePortal('/dashboard/bookings')">View all</a>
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
                            <tbody id="memberUpcomingBookings"></tbody>
                        </table>
                    </div>
                </div>

                <div id="teamMembersSection" class="team-members-section ds-list-shell">
                    <div class="section-header">
                        <h2><i class="fa-solid fa-users section-title-icon"></i>Company Team Members</h2>
                    </div>
                    <div class="table-wrap ds-table-card">
                        <div class="ds-table-scroll">
                            <table class="ds-table">
                                <thead>
                                    <tr>
                                        <th>Member Name</th>
                                        <th>Contact Info</th>
                                        <th>Desk Number</th>
                                        <th>Aadhar Card</th>
                                        <th>PAN Card</th>
                                    </tr>
                                </thead>
                                <tbody id="teamMembersBody">
                                    <tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-users-slash"></i><p>No additional team members listed.</p></div></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Hidden hooks kept for complimentary loaders / tests that still reference IDs --}}
                <div class="is-hidden" aria-hidden="true">
                    <span id="welcomeText"></span>
                    <span id="welcomeSub"></span>
                    <span id="memberInfoRow"></span>
                    <span id="infoAccountType"></span>
                    <span id="infoDeskNumber"></span>
                    <span id="infoDeskCount"></span>
                    <span id="infoEmail"></span>
                    <span id="infoPhone"></span>
                    <span id="complimentaryRemaining"></span>
                    <span id="complimentaryUsed"></span>
                    <span id="complimentaryAllowance"></span>
                    <span id="complimentaryPeriod"></span>
                    <span id="complimentaryStatus"></span>
                    <span id="complimentarySubtitle"></span>
                    <span id="printingComplimentaryRemaining"></span>
                    <span id="printingComplimentaryUsed"></span>
                    <span id="printingComplimentaryAllowance"></span>
                    <span id="printingComplimentaryPeriod"></span>
                    <span id="printingComplimentaryStatus"></span>
                    <span id="printingComplimentarySubtitle"></span>
                </div>
            </div>

            <div class="portal-tab-panel ds-list-shell" id="tab-bookings">
                <div class="toolbar ds-list-head">
                    <div class="toolbar-header ds-list-tabs-row">
                        <nav class="ds-tabs ds-table-tabs" id="memberBookingStatusTabs" role="tablist" aria-label="Filter bookings by status">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-status="" onclick="setMemberBookingStatusTab('')">All <span class="ds-tab-count" data-count-for="">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="pending" onclick="setMemberBookingStatusTab('pending')">Pending <span class="ds-tab-count" data-count-for="pending">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="confirmed" onclick="setMemberBookingStatusTab('confirmed')">Confirmed <span class="ds-tab-count" data-count-for="confirmed">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="completed" onclick="setMemberBookingStatusTab('completed')">Completed <span class="ds-tab-count" data-count-for="completed">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="cancelled" onclick="setMemberBookingStatusTab('cancelled')">Cancelled <span class="ds-tab-count" data-count-for="cancelled">0</span></button>
                        </nav>
                        <div class="toolbar-header-actions">
                            <button type="button" class="btn-add ds-btn ds-btn-primary ds-btn-lg" onclick="navigatePortal('/dashboard/bookings/new')"><i class="fa-solid fa-plus"></i> New Booking</button>
                        </div>
                    </div>
                </div>
                <div class="toolbar">
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="memberBookingPerPage">Show</label>
                                <select id="memberBookingPerPage" class="js-ui-select" aria-label="Entries per page" onchange="setMemberBookingPerPage(this.value)">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                <label class="ds-float-label" for="memberBookingSearch">Search</label>
                                <div class="search-box ds-search-input">
                                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                    <input type="search" id="memberBookingSearch" class="ds-search-input-control" placeholder="Room, notes or booked for" aria-label="Search bookings" oninput="debounceMemberBookingSearch()" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                        <table class="ds-table">
                            <thead><tr><th>Room</th><th>Schedule</th><th>Mode</th><th>Status</th><th>Booked For</th><th>Notes</th></tr></thead>
                            <tbody id="bookingBody">
                                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>No bookings yet. Use + New Booking to reserve a room.</p></div></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="ds-table-footer" id="memberBookingPager" hidden></div>
            </div>

            <div class="portal-tab-panel ds-list-shell" id="tab-transactions">
                {{-- Admin parity: one toolbar — status tabs above, filter bar as table-card top (gap via .toolbar) --}}
                <div class="toolbar">
                    <div class="toolbar-header ds-list-tabs-row">
                        <nav class="ds-tabs ds-table-tabs" id="memberTxnStatusTabs" role="tablist" aria-label="Filter transactions by status">
                            <button type="button" class="ds-tab is-active" role="tab" aria-selected="true" data-status="" onclick="setMemberTxnStatusTab('')">All <span class="ds-tab-count" data-count-for="">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="pending" onclick="setMemberTxnStatusTab('pending')">Pending <span class="ds-tab-count" data-count-for="pending">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="paid" onclick="setMemberTxnStatusTab('paid')">Paid <span class="ds-tab-count" data-count-for="paid">0</span></button>
                            <button type="button" class="ds-tab" role="tab" aria-selected="false" data-status="refunded" onclick="setMemberTxnStatusTab('refunded')">Refunded <span class="ds-tab-count" data-count-for="refunded">0</span></button>
                        </nav>
                    </div>
                    <div class="toolbar-controls-bar ds-filter-bar ds-table-toolbar">
                        <div class="ds-table-toolbar-primary">
                            <div class="perpage-filter-item filter-item ds-page-size">
                                <label class="ds-page-size-label" for="memberTxnPerPage">Show</label>
                                <select id="memberTxnPerPage" class="js-ui-select" aria-label="Entries per page" onchange="setMemberTxnPerPage(this.value)">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <div class="ds-table-toolbar-filters ds-toolbar-filters-inline" role="group" aria-label="Transaction filters">
                                <div class="filter-item ds-float-field ds-float-field-always ds-float-field-select" data-float-field>
                                    <label class="ds-float-label" for="memberTxnTypeFilter">Type</label>
                                    <select id="memberTxnTypeFilter" class="js-ui-select" onchange="setMemberTxnTypeFilter(this.value)">
                                        <option value="">All Types</option>
                                        <option value="deposit">Deposit</option>
                                        <option value="rent">Rent</option>
                                    </select>
                                    <button type="button" class="ds-float-clear" tabindex="-1" aria-label="Clear type" onclick="clearMemberFloatSelect('memberTxnTypeFilter')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </div>
                                <div class="filter-item filter-search-item ds-table-search ds-float-field ds-float-field-always" data-float-field>
                                    <label class="ds-float-label" for="memberTxnSearch">Search</label>
                                    <div class="search-box ds-search-input">
                                        <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                                        <input type="search" id="memberTxnSearch" class="ds-search-input-control" placeholder="Method or invoice" aria-label="Search transactions" oninput="debounceMemberTxnSearch()" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-wrap ds-table-card">
                    <div class="ds-table-scroll">
                        <table class="ds-table ds-table-transactions">
                            <thead><tr><th>Type</th><th>Amount</th><th>Date</th><th>Period</th><th>Status</th><th>Method</th><th class="ds-col-actions">Actions</th></tr></thead>
                            <tbody id="transactionBody">
                                <tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-wallet"></i><p>No transactions recorded yet.</p></div></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="ds-table-footer" id="memberTxnPager" hidden></div>
            </div>


            <div class="portal-tab-panel member-form-page admin-form-page ds-form-page ds-inline-form-page" id="tab-profile">
                {{-- Single kit card; section titles + 3-col grids match admin member form --}}
                <div class="booking-form-card profile-card">
                    <section class="ds-form-section">
                        <h3 class="admin-form-section-title"><i class="fa-solid fa-id-card" aria-hidden="true"></i> Personal</h3>
                        <form id="profileForm" novalidate>
                            <div id="profileFormError" class="profile-form-error" role="alert"></div>
                            <div class="modal-form-grid">
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label for="profileName" class="ds-label-float">Full name</label>
                                    <input type="text" id="profileName" name="name" class="ds-input" required maxlength="255" autocomplete="name" placeholder="Full name" aria-label="Full name" oninput="clearProfileFieldError('profileName')">
                                    <div class="field-error" id="profileNameError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label for="profileEmail" class="ds-label-float">Email</label>
                                    <input type="email" id="profileEmail" name="email" class="ds-input" required maxlength="255" autocomplete="email" placeholder="Email" aria-label="Email" oninput="clearProfileFieldError('profileEmail')">
                                    <div class="field-error" id="profileEmailError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label for="profilePhone" class="ds-label-float">Phone</label>
                                    <input type="text" id="profilePhone" name="phone" class="ds-input" maxlength="50" autocomplete="tel" placeholder="Phone" aria-label="Phone" oninput="clearProfileFieldError('profilePhone')">
                                    <div class="field-error" id="profilePhoneError"></div>
                                </div>
                            </div>
                            <div id="profileBusinessFields" class="profile-business-fields is-hidden" style="margin-top: var(--form-field-gap, 20px);">
                                <div class="modal-form-grid">
                                    <div class="modal-field ds-field ds-field-float" data-float-field>
                                        <label for="profileGstin" class="ds-label-float">GSTIN</label>
                                        <input type="text" id="profileGstin" name="gstin" class="ds-input text-uppercase" maxlength="15" placeholder="15-character GSTIN" aria-label="GSTIN" oninput="clearProfileFieldError('profileGstin')">
                                        <div class="field-error" id="profileGstinError"></div>
                                    </div>
                                    <div class="modal-field ds-field ds-field-float ds-field-span-2" data-float-field>
                                        <label for="profileBillingAddress" class="ds-label-float">Billing address</label>
                                        <textarea id="profileBillingAddress" name="billing_address" class="ds-textarea" rows="3" maxlength="2000" placeholder="Billing address" aria-label="Billing address" oninput="clearProfileFieldError('profileBillingAddress')"></textarea>
                                        <div class="field-error" id="profileBillingAddressError"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="booking-form-actions ds-form-page-actions profile-form-actions">
                                <button type="submit" class="btn-modal-submit ds-btn ds-btn-lg ds-btn-primary" id="profileSaveBtn"><i class="fa-solid fa-check"></i> Save profile</button>
                            </div>
                        </form>
                    </section>

                    <section class="ds-form-section">
                        <h3 class="admin-form-section-title"><i class="fa-solid fa-building" aria-hidden="true"></i> Account</h3>
                        <div class="modal-form-grid">
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label for="profileAccountType" class="ds-label-float">Account type</label>
                                <input type="text" id="profileAccountType" class="ds-input" disabled placeholder="Account type" aria-label="Account type">
                            </div>
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label for="profileDeskNumber" class="ds-label-float">Desk number</label>
                                <input type="text" id="profileDeskNumber" class="ds-input" disabled placeholder="Desk number" aria-label="Desk number">
                            </div>
                            <div class="modal-field ds-field ds-field-float" data-float-field>
                                <label for="profileDeskCount" class="ds-label-float">Desk count</label>
                                <input type="text" id="profileDeskCount" class="ds-input" disabled placeholder="Desk count" aria-label="Desk count">
                            </div>
                        </div>
                    </section>

                    <section class="ds-form-section">
                        <h3 class="admin-form-section-title"><i class="fa-solid fa-folder-open" aria-hidden="true"></i> Documents</h3>
                        <p class="profile-docs-hint ds-field-hint">Uploaded by admin — view or download only.</p>
                        <ul class="profile-docs-list" id="profileDocumentsList">
                            <li class="profile-docs-empty">No documents uploaded.</li>
                        </ul>
                    </section>

                    <section class="ds-form-section ds-form-section-last">
                        <h3 class="admin-form-section-title"><i class="fa-solid fa-lock" aria-hidden="true"></i> Security</h3>
                        <form id="passwordForm" novalidate>
                            <div id="passwordFormError" class="profile-form-error" role="alert"></div>
                            <div class="modal-form-grid">
                                <div class="modal-field ds-field ds-field-float" id="profileCurrentPasswordWrap" data-float-field>
                                    <label for="profileCurrentPassword" class="ds-label-float">Current password</label>
                                    <input type="password" id="profileCurrentPassword" name="current_password" class="ds-input" autocomplete="current-password" placeholder="Current password" aria-label="Current password" oninput="clearProfileFieldError('profileCurrentPassword')">
                                    <div class="field-error" id="profileCurrentPasswordError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label for="profileNewPassword" class="ds-label-float">New password</label>
                                    <input type="password" id="profileNewPassword" name="password" class="ds-input" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" aria-label="New password" oninput="clearProfileFieldError('profileNewPassword')">
                                    <div class="field-error" id="profileNewPasswordError"></div>
                                </div>
                                <div class="modal-field ds-field ds-field-float" data-float-field>
                                    <label for="profileConfirmPassword" class="ds-label-float">Confirm new password</label>
                                    <input type="password" id="profileConfirmPassword" name="password_confirmation" class="ds-input" required minlength="8" autocomplete="new-password" placeholder="Confirm password" aria-label="Confirm new password" oninput="clearProfileFieldError('profileConfirmPassword')">
                                    <div class="field-error" id="profileConfirmPasswordError"></div>
                                </div>
                            </div>
                            <div class="booking-form-actions ds-form-page-actions profile-form-actions">
                                <button type="submit" class="btn-modal-submit ds-btn ds-btn-lg ds-btn-primary" id="passwordSaveBtn"><i class="fa-solid fa-check"></i> Update password</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>

        <div id="bookingFormPage" class="booking-form-page ds-form-page">
            <div class="booking-form-card">
                <form id="bookForm" novalidate>
                    <input type="hidden" id="bookDate">
                    {{-- Start/end times live in calendar Design Kit time pickers (bookStartTime / bookEndTime) --}}
                    <div id="bookFormError" class="booking-form-error"></div>
                    @include('partials.booking-form-fields', ['variant' => 'member'])
                    <div class="booking-form-actions">
                        <button type="button" class="btn-modal-cancel ds-btn ds-btn-lg ds-btn-secondary" onclick="closeBookingFormPage()">Cancel</button>
                        <button type="submit" class="btn-modal-submit ds-btn ds-btn-lg ds-btn-primary" id="bookSubmitBtn"><i class="fa-solid fa-check"></i> Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>

    @include('partials.admin-shell-close')

    <script src="{{ $appBase }}/assets/js/app-theme.js"></script>
    <script src="{{ $appBase }}/assets/js/admin-shell.js"></script>
    <script src="{{ $appBase }}/assets/js/ui-select.js"></script>
    <script src="{{ $appBase }}/assets/js/ui-time-picker.js"></script>
    <script src="{{ $appBase }}/assets/js/booking-list.js"></script>
    <script src="{{ $appBase }}/assets/js/booking-calendar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script src="{{ $appBase }}/assets/js/admin-charts.js"></script>
    <script>
        const API_BASE = `${window.location.origin}${window.APP_BASE}/api/v1`;

        AppTheme.init({ storageKey: 'member_theme', toggleBtnId: 'themeToggleBtn', forceLight: true, writeKeys: ['member_theme'] });

        let memberProfile = null;
        let memberRooms = [];
        let memberBusyRanges = [];
        let memberComplimentaryRemaining = null;
        let memberComplimentaryBlocked = false;
        let memberBookingsAll = [];
        let memberTransactionsAll = [];
        let memberBookingStatusFilter = '';
        let memberBookingSearch = '';
        let memberBookingPerPage = 25;
        let memberBookingPage = 1;
        let memberTxnStatusFilter = '';
        let memberTxnTypeFilter = '';
        let memberTxnSearch = '';
        let memberTxnPerPage = 25;
        let memberTxnPage = 1;
        let memberDashPeriod = 'week';
        let memberCompSummary = { conference: null, printing: null };

        function getToken() { return localStorage.getItem('member_token'); }
        function getUser() { try { return JSON.parse(localStorage.getItem('member_user')); } catch { return null; } }

        function setInfoText(id, value, opts = {}) {
            const el = document.getElementById(id);
            if (!el) return;
            const text = (value === null || value === undefined || value === '') ? '—' : String(value);
            el.textContent = text;
            if (opts.tooltip && text !== '—') {
                el.setAttribute('title', text);
            } else {
                el.removeAttribute('title');
            }
        }

        function isBusinessAccountOwner(u) {
            if (!u) return false;
            if (u.parent_company || u.is_team_member) return false;
            return u.account_type === 'business';
        }

        function formatDeskCountDisplay(u) {
            if (isBusinessAccountOwner(u)) {
                return u.desk_count ? `${u.desk_count} Desk(s)` : '—';
            }
            // Individual members and company team members: one seat
            return '1';
        }

        function fillMemberInfoCards(u) {
            if (!u) return;
            setInfoText('infoEmail', u.email || '', { tooltip: true });
            setInfoText('infoPhone', u.phone || '', { tooltip: true });
            setInfoText('infoDeskCount', formatDeskCountDisplay(u));
            if (u.desk_number) setInfoText('infoDeskNumber', u.desk_number, { tooltip: true });
            else setInfoText('infoDeskNumber', '—');
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function normalizeDocs(docsInput) {
            if (!docsInput) return [];
            let parsed = docsInput;
            if (typeof parsed === 'string') {
                try { parsed = JSON.parse(parsed); } catch (e) { return []; }
            }
            if (!parsed) return [];
            let docsArray = Array.isArray(parsed) ? parsed : (typeof parsed === 'object' ? Object.values(parsed) : []);
            const result = [];
            docsArray.forEach(d => {
                if (!d) return;
                if (typeof d === 'string') {
                    const path = d.startsWith('/storage/') ? d : '/storage/' + d.replace(/^\/+/, '');
                    result.push({ id: '', name: d.split('/').pop() || 'Document', path, type: 'document' });
                } else if (typeof d === 'object' && d.path) {
                    const path = d.path.startsWith('/storage/') ? d.path : '/storage/' + d.path.replace(/^\/+/, '');
                    result.push({ id: d.id || '', name: d.name || d.type || path.split('/').pop() || 'Document', path, type: d.type || 'document' });
                }
            });
            return result;
        }

        function findDocByType(docs, type) {
            const list = normalizeDocs(docs);
            return list.find(d => String(d.type || '').toLowerCase() === String(type).toLowerCase()) || null;
        }

        function teamDocCell(member, type) {
            const doc = findDocByType(member?.documents, type);
            if (doc && doc.path) {
                return `<a href="${escapeHtml(appUrl(doc.path))}" target="_blank" rel="noopener">View</a>`;
            }
            return '<span class="muted-text">Not uploaded</span>';
        }

        function getDocTypeLabel(type) {
            if (!type) return 'Attachment';
            const t = String(type).toLowerCase().replace(/_/g, ' ');
            if (t.includes('aadhar') && t.includes('pan')) return 'Aadhar / PAN Card';
            if (t.includes('aadhar')) return 'Aadhar Card';
            if (t.includes('pan')) return 'PAN Card';
            if (t.includes('register') || t.includes('registration')) return 'Company certificate';
            if (t.includes('gst')) return 'GST certificate';
            return t.replace(/\b\w/g, c => c.toUpperCase());
        }

        function accountTypeLabel(u) {
            if (!u) return '—';
            if (u.parent_company || u.is_team_member) return 'Company Team Member';
            return u.account_type === 'business' ? 'Business Account' : 'Individual Member';
        }

        function syncUserChip(u) {
            const name = (u && u.name) ? String(u.name).trim() : '';
            const nameEl = document.getElementById('headerUserChipName');
            const avatarEl = document.getElementById('headerUserChipAvatar');
            if (nameEl) nameEl.textContent = name || 'Member';
            if (avatarEl) avatarEl.textContent = name ? name.charAt(0).toUpperCase() : '?';
        }

        function setDisabledProfileValue(id, value) {
            const el = document.getElementById(id);
            if (!el) return;
            const text = (value === null || value === undefined || value === '') ? '—' : String(value);
            el.value = text;
        }

        function clearProfileFieldError(fieldId) {
            const control = document.getElementById(fieldId);
            const field = control ? control.closest('.modal-field') : null;
            if (field) field.classList.remove('is-invalid');
            const errEl = document.getElementById(`${fieldId}Error`);
            if (errEl) errEl.textContent = '';
        }

        function setProfileFieldError(fieldId, message) {
            const control = document.getElementById(fieldId);
            const field = control ? control.closest('.modal-field') : null;
            if (field) field.classList.add('is-invalid');
            const errEl = document.getElementById(`${fieldId}Error`);
            if (errEl) errEl.textContent = message || 'This field is required.';
        }

        function clearAllProfileFieldErrors(rootId) {
            const root = document.getElementById(rootId);
            if (!root) return;
            root.querySelectorAll('.modal-field.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            root.querySelectorAll('.field-error').forEach(el => { el.textContent = ''; });
        }

        const PROFILE_API_FIELD_MAP = {
            name: 'profileName',
            phone: 'profilePhone',
            email: 'profileEmail',
            gstin: 'profileGstin',
            billing_address: 'profileBillingAddress',
            current_password: 'profileCurrentPassword',
            password: 'profileNewPassword',
            password_confirmation: 'profileConfirmPassword',
        };

        function applyProfileApiErrors(errors) {
            let mapped = false;
            if (!errors || typeof errors !== 'object') return false;
            Object.entries(errors).forEach(([key, messages]) => {
                const fieldId = PROFILE_API_FIELD_MAP[key];
                if (!fieldId) return;
                const msg = Array.isArray(messages) ? messages[0] : messages;
                if (!msg) return;
                setProfileFieldError(fieldId, msg);
                mapped = true;
            });
            return mapped;
        }

        function fillProfileForm(u) {
            if (!u) return;
            const nameEl = document.getElementById('profileName');
            const phoneEl = document.getElementById('profilePhone');
            const emailEl = document.getElementById('profileEmail');
            const gstinEl = document.getElementById('profileGstin');
            const billingEl = document.getElementById('profileBillingAddress');
            if (nameEl) nameEl.value = u.name || '';
            if (phoneEl) phoneEl.value = u.phone || '';
            if (emailEl) emailEl.value = u.email || '';
            if (gstinEl) gstinEl.value = u.gstin || '';
            if (billingEl) billingEl.value = u.billing_address || '';

            const businessWrap = document.getElementById('profileBusinessFields');
            if (businessWrap) {
                businessWrap.classList.toggle('is-hidden', !isBusinessAccountOwner(u));
            }

            setDisabledProfileValue('profileAccountType', accountTypeLabel(u));
            setDisabledProfileValue('profileDeskNumber', u.desk_number || '—');
            setDisabledProfileValue('profileDeskCount', formatDeskCountDisplay(u));

            const docsList = document.getElementById('profileDocumentsList');
            if (docsList) {
                const docs = normalizeDocs(u.documents);
                if (docs.length === 0) {
                    docsList.innerHTML = '<li class="profile-docs-empty">No documents uploaded.</li>';
                } else {
                    docsList.innerHTML = docs.map(d => `
                        <li>
                            <span><strong>${escapeHtml(getDocTypeLabel(d.type))}</strong> — ${escapeHtml(d.name || 'Document')}</span>
                            <a href="${escapeHtml(appUrl(d.path))}" target="_blank" rel="noopener">View</a>
                        </li>
                    `).join('');
                }
            }

            const hasPassword = !(u.has_password === false || u.needs_password === true);
            const currentWrap = document.getElementById('profileCurrentPasswordWrap');
            const currentInput = document.getElementById('profileCurrentPassword');
            if (currentWrap) currentWrap.classList.toggle('is-hidden', !hasPassword);
            if (currentInput) {
                currentInput.required = hasPassword;
                if (!hasPassword) currentInput.value = '';
            }
            syncMemberFormFloatFields();
        }

        /** List toolbars (Bookings / Transactions): same selector + value semantics as admin kit lists. */
        const MEMBER_LIST_FLOAT_FIELD_SELECTOR = '.ds-list-shell .toolbar-controls-bar [data-float-field]';

        function syncMemberListFloatFieldEl(field) {
            if (!field || !field.hasAttribute('data-float-field')) return;
            const dateInput = field.querySelector('input[type="date"]');
            if (dateInput) {
                field.classList.toggle('is-filled', String(dateInput.value || '').trim() !== '');
                return;
            }
            const control = field.querySelector('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="file"]), select:not(.sr-only), textarea');
            if (!control) {
                field.classList.remove('is-filled');
                return;
            }
            field.classList.toggle('is-filled', String(control.value || '').trim() !== '');
        }

        function syncMemberListFilterFloat(root) {
            (root || document).querySelectorAll(MEMBER_LIST_FLOAT_FIELD_SELECTOR).forEach(syncMemberListFloatFieldEl);
        }

        function initMemberListFloatFields() {
            document.querySelectorAll(MEMBER_LIST_FLOAT_FIELD_SELECTOR).forEach((field) => {
                if (field.dataset.listFloatBound === '1') return;
                field.dataset.listFloatBound = '1';
                syncMemberListFloatFieldEl(field);
                field.addEventListener('focusin', () => field.classList.add('is-focused'));
                field.addEventListener('focusout', () => {
                    field.classList.remove('is-focused');
                    syncMemberListFloatFieldEl(field);
                });
            });
            syncMemberListFilterFloat();
        }

        function refreshMemberUiSelect(el) {
            if (window.UiSelect && el && el.classList.contains('js-ui-select')) {
                UiSelect.refresh(el);
            }
        }

        function clearMemberFloatSelect(id) {
            const el = document.getElementById(id);
            if (!el || !el.value) return;
            el.value = '';
            refreshMemberUiSelect(el);
            el.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function syncMemberFloatFieldEl(field) {
            if (!field || !field.hasAttribute('data-float-field')) return;
            const dateInput = field.querySelector('input[type="date"]');
            if (dateInput) {
                field.classList.toggle('is-filled', String(dateInput.value || '').trim() !== '');
                return;
            }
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
            // Selects: float when the selected option has visible text — including value=""
            // company defaults like "Company — Name" (empty value still shows a real label).
            if (control.tagName === 'SELECT') {
                const opt = control.selectedIndex >= 0 ? control.options[control.selectedIndex] : null;
                const label = opt ? String(opt.textContent || '').trim() : '';
                field.classList.toggle('is-filled', label.length > 0);
                return;
            }
            field.classList.toggle('is-filled', String(control.value || '').trim() !== '');
        }

        function syncMemberFormFloatFields(root) {
            (root || document).querySelectorAll('.ds-form-page [data-float-field]').forEach(syncMemberFloatFieldEl);
        }

        function initMemberFormFloatFields() {
            document.querySelectorAll('.ds-form-page [data-float-field]').forEach((field) => {
                if (field.dataset.floatBound === '1') return;
                field.dataset.floatBound = '1';
                syncMemberFloatFieldEl(field);
                field.addEventListener('focusin', () => field.classList.add('is-focused'));
                field.addEventListener('focusout', () => {
                    field.classList.remove('is-focused');
                    syncMemberFloatFieldEl(field);
                });
                field.addEventListener('input', () => syncMemberFloatFieldEl(field));
                field.addEventListener('change', () => syncMemberFloatFieldEl(field));
            });
            syncMemberFormFloatFields();
        }

        ['input', 'change'].forEach((evt) => document.addEventListener(evt, (e) => {
            if (!e.target || !e.target.closest) return;
            if (e.target.closest('.ds-list-shell [data-float-field]')) syncMemberListFilterFloat();
            const formField = e.target.closest('.ds-form-page [data-float-field]');
            if (formField) syncMemberFloatFieldEl(formField);
        }));

        function applyMemberProfile(u, opts = {}) {
            if (!u) return;
            memberProfile = u;
            if (opts.persist !== false) {
                try {
                    const stored = getUser() || {};
                    localStorage.setItem('member_user', JSON.stringify({
                        ...stored,
                        id: u.id,
                        name: u.name,
                        email: u.email,
                        phone: u.phone,
                        role: u.role,
                        account_type: u.account_type,
                        desk_number: u.desk_number,
                        desk_count: u.desk_count,
                        gstin: u.gstin,
                        billing_address: u.billing_address,
                        has_password: u.has_password,
                        needs_password: u.needs_password,
                    }));
                } catch {}
            }
            const welcome = document.getElementById('welcomeText');
            if (welcome && u.name) welcome.textContent = `Welcome, ${u.name}!`;
            syncUserChip(u);
            fillMemberInfoCards(u);
            fillProfileForm(u);

            const badge = document.getElementById('accountBadge');
            if (badge) {
                badge.textContent = u.account_type === 'business' ? 'COMPANY' : 'MEMBER';
            }

            if (u.parent_company || u.is_team_member) {
                document.getElementById('infoAccountType').textContent = 'Company Team Member';
            } else {
                document.getElementById('infoAccountType').textContent = accountTypeLabel(u);
                if (u.account_type === 'business') {
                    const teamSec = document.getElementById('teamMembersSection');
                    const teamBody = document.getElementById('teamMembersBody');
                    if (teamSec && teamBody) {
                        teamSec.classList.add('is-visible');
                        const members = Array.isArray(u.team_members) ? u.team_members : (Array.isArray(u.teamMembers) ? u.teamMembers : []);
                        if (members.length > 0) {
                            teamBody.innerHTML = members.map(m => `
                                <tr>
                                    <td><strong>${escapeHtml(m.name || '-')}</strong></td>
                                    <td>${m.email ? `<div><i class="fa-regular fa-envelope"></i> ${escapeHtml(m.email)}</div>` : ''}${m.phone ? `<div><i class="fa-solid fa-phone"></i> ${escapeHtml(m.phone)}</div>` : ''}</td>
                                    <td>${escapeHtml(m.desk_number || u.desk_number || '-')}</td>
                                    <td>${teamDocCell(m, 'aadhar_card')}</td>
                                    <td>${teamDocCell(m, 'pan_card')}</td>
                                </tr>
                            `).join('');
                        }
                    }
                }
            }

            if (u.has_password === false || u.needs_password === true) {
                const wrap = document.getElementById('setPwBannerWrap');
                if (wrap) wrap.classList.remove('is-hidden');
                const sub = document.getElementById('welcomeSub');
                if (sub) sub.textContent = 'Your account is active! Set a password to secure your login.';
            }
        }

        function syncBookingSelectEmptyState(selectEl) {
            if (!selectEl) return;
            const empty = !selectEl.value;
            selectEl.classList.toggle('is-empty', empty);
            if (window.UiSelect && selectEl.classList.contains('js-ui-select')) {
                UiSelect.refresh(selectEl);
            }
        }

        function initUiSelectsIn(root) {
            if (!window.UiSelect || !root) return;
            UiSelect.enhanceAll(root, 'select.js-ui-select');
        }

        function setPortalShellNav(navPath) {
            document.querySelectorAll('.admin-shell-nav-item[data-route]').forEach((btn) => {
                btn.classList.toggle('active', btn.getAttribute('data-route') === navPath);
            });
        }

        function setPortalListBadge(text) {
            const badge = document.getElementById('portalListBadge');
            if (!badge) return;
            if (!text) {
                badge.hidden = true;
                badge.textContent = '';
                return;
            }
            badge.hidden = false;
            badge.textContent = text;
        }

        function clearMemberShellFormChrome() {
            document.body.classList.remove('admin-form-open');
            const sub = document.getElementById('adminShellTopbarSubtitle');
            if (sub) {
                sub.classList.remove('is-breadcrumb');
                sub.removeAttribute('role');
                sub.removeAttribute('aria-label');
                sub.hidden = true;
                sub.replaceChildren();
            }
        }

        function setMemberShellFormChrome(section, crumb) {
            const title = document.getElementById('adminShellTopbarTitle');
            const sub = document.getElementById('adminShellTopbarSubtitle');
            const badge = document.getElementById('portalListBadge');
            if (title) title.textContent = section;
            if (badge) badge.hidden = true;
            if (!sub) return;
            sub.hidden = false;
            sub.classList.add('is-breadcrumb');
            sub.setAttribute('role', 'navigation');
            sub.setAttribute('aria-label', 'Breadcrumb');
            sub.replaceChildren();
            const parent = document.createElement('button');
            parent.type = 'button';
            parent.className = 'admin-shell-breadcrumb-parent';
            parent.textContent = section;
            parent.setAttribute('aria-label', `Back to ${section}`);
            parent.addEventListener('click', (e) => {
                e.preventDefault();
                closeBookingFormPage();
            });
            const sep = document.createTextNode(' / ');
            const current = document.createElement('span');
            current.className = 'admin-shell-breadcrumb-current';
            current.textContent = crumb;
            current.setAttribute('aria-current', 'page');
            sub.append(parent, sep, current);
            document.body.classList.add('admin-form-open');
        }

        function setPortalTopbarChrome({ title, badgeText }) {
            clearMemberShellFormChrome();
            const titleEl = document.getElementById('adminShellTopbarTitle');
            if (titleEl && title) titleEl.textContent = title;
            setPortalListBadge(badgeText || '');
        }

        function showPortalRoute(path, opts = {}) {
            const skipPush = opts.skipPush === true;
            const pathname = path || '/dashboard';

            if (pathname === '/dashboard/bookings/new' || pathname.startsWith('/dashboard/bookings/new')) {
                return openBookingFormPage({
                    skipPush: true,
                    preferRoom: opts.preferRoom || new URLSearchParams(pathname.split('?')[1] || window.location.search).get('type') || null,
                }).then(() => {
                    if (!skipPush && appPath() !== '/dashboard/bookings/new') {
                        const qs = opts.preferRoom === 'printing' ? '?type=printing' : '';
                        history.pushState(null, null, '/dashboard/bookings/new' + qs);
                    }
                });
            }

            hideBookingFormPageUi();
            const mainTabs = document.getElementById('portalMainTabs');
            if (mainTabs) mainTabs.classList.remove('is-hidden');

            document.querySelectorAll('.portal-tab-panel').forEach(p => p.classList.remove('is-active'));

            let panelId = 'tab-overview';
            let navPath = '/dashboard';
            let topbar = { title: 'Dashboard', badgeText: '' };
            if (pathname.startsWith('/dashboard/bookings')) {
                panelId = 'tab-bookings';
                navPath = '/dashboard/bookings';
                topbar = { title: 'Bookings', badgeText: '' };
            } else if (pathname.startsWith('/dashboard/transactions')) {
                panelId = 'tab-transactions';
                navPath = '/dashboard/transactions';
                topbar = { title: 'Transactions', badgeText: '' };
            } else if (pathname.startsWith('/dashboard/profile')) {
                panelId = 'tab-profile';
                navPath = '/dashboard';
                topbar = { title: 'My Profile', badgeText: '' };
            }

            const panel = document.getElementById(panelId);
            if (panel) panel.classList.add('is-active');
            setPortalShellNav(navPath);
            setPortalTopbarChrome(topbar);
            if (typeof closeAdminShellNav === 'function') closeAdminShellNav();

            if (!skipPush && appPath() !== pathname) {
                history.pushState(null, null, pathname);
            }

            if (panelId === 'tab-bookings') loadBookings();
            if (panelId === 'tab-transactions') loadTransactions();
            if (panelId === 'tab-overview') {
                loadMemberDashboard();
            }
            if (panelId === 'tab-profile' && memberProfile) {
                fillProfileForm(memberProfile);
            }
        }

        function navigatePortal(path, opts = {}) {
            showPortalRoute(path, { skipPush: false, ...opts });
        }


        function showAlert(msg, type = 'success') {
            const b = document.getElementById('alertBanner'), t = document.getElementById('alertText');
            b.className = `alert-banner show ${type}`;
            b.querySelector('i').className = type === 'success'
                ? 'fa-solid fa-circle-check'
                : (type === 'warning' ? 'fa-solid fa-circle-info' : 'fa-solid fa-circle-exclamation');
            t.textContent = msg;
            setTimeout(() => b.classList.remove('show'), 6000);
        }

        function logout() {
            const adminToken = localStorage.getItem('admin_token');
            const memberToken = getToken();
            if (adminToken && adminToken !== memberToken) {
                exitImpersonation();
                return;
            }
            if (memberToken) {
                fetch(`${API_BASE}/auth/logout`, { method: 'POST', headers: { 'Authorization': `Bearer ${memberToken}`, 'Accept': 'application/json' } }).catch(() => {});
            }
            localStorage.removeItem('member_token');
            localStorage.removeItem('member_user');
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
            window.location.href = appUrl('/login');
        }

        function exitImpersonation() {
            localStorage.removeItem('member_token');
            localStorage.removeItem('member_user');
            window.location.href = appUrl('/enquiries');
        }

        function formatDashDateTime(iso) {
            if (!iso) return '—';
            return new Date(iso).toLocaleString('en-IN', {
                timeZone: 'Asia/Kolkata',
                day: '2-digit', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit', hour12: true
            });
        }

        function formatDashDate(iso) {
            if (!iso) return '—';
            return new Date(iso).toLocaleDateString('en-IN', {
                timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short', year: 'numeric'
            });
        }

        function istTodayYmd() {
            return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
        }

        function toIstHm(iso) {
            if (!iso) return '';
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Kolkata',
                hour: '2-digit', minute: '2-digit', hour12: false
            }).formatToParts(new Date(iso));
            const get = (t) => parts.find(p => p.type === t)?.value || '';
            return `${get('hour')}:${get('minute')}`;
        }

        function formatMemberBusyLabels(ranges) {
            return (ranges || []).map(r => {
                if (r.mode === 'full_day') return 'Full day already booked';
                const s = toIstHm(r.starts_at);
                const e = toIstHm(r.ends_at);
                if (s && e) return `${s}–${e}`;
                return `${formatDashDateTime(r.starts_at)} – ${formatDashDateTime(r.ends_at)}`;
            });
        }

        function istRangeMs(dateStr, startHm, endHm) {
            // Build IST instants as Date via ISO with +05:30
            const start = new Date(`${dateStr}T${startHm}:00+05:30`).getTime();
            const end = new Date(`${dateStr}T${endHm}:00+05:30`).getTime();
            return { start, end };
        }

        function rangesOverlap(aStart, aEnd, bStart, bEnd) {
            return aStart < bEnd && aEnd > bStart;
        }

        function busyDayOccupied(dateStr) {
            const start = new Date(`${dateStr}T00:00:00+05:30`).getTime();
            const end = start + 24 * 60 * 60 * 1000;
            return memberBusyRanges.some(r => {
                const rs = new Date(r.starts_at).getTime();
                const re = new Date(r.ends_at).getTime();
                return rangesOverlap(start, end, rs, re);
            });
        }

        function slotConflicts(dateStr, startHm, endHm) {
            const { start, end } = istRangeMs(dateStr, startHm, endHm);
            return memberBusyRanges.some(r => {
                const rs = new Date(r.starts_at).getTime();
                const re = new Date(r.ends_at).getTime();
                return rangesOverlap(start, end, rs, re);
            });
        }

        function memberTimeToMinutes(hm) {
            if (!hm || !/^\d{2}:\d{2}$/.test(hm)) return null;
            const [h, m] = hm.split(':').map(Number);
            return h * 60 + m;
        }

        function memberSelectedRangeValid() {
            const startHm = document.getElementById('bookStartTime')?.value;
            const endHm = document.getElementById('bookEndTime')?.value;
            const startMin = memberTimeToMinutes(startHm);
            const endMin = memberTimeToMinutes(endHm);
            if (startMin === null || endMin === null) return { ok: false, reason: 'missing' };
            if (startMin % 5 !== 0 || endMin % 5 !== 0) return { ok: false, reason: 'align' };
            if (endMin <= startMin) return { ok: false, reason: 'order' };
            if (endMin - startMin < 5) return { ok: false, reason: 'duration' };
            if (startMin < 10 * 60 || endMin > 20 * 60) return { ok: false, reason: 'hours' };
            return { ok: true, startHm, endHm };
        }

        function setMemberBookingStatusTab(status) {
            memberBookingStatusFilter = status || '';
            memberBookingPage = 1;
            document.querySelectorAll('#memberBookingStatusTabs .ds-tab').forEach((btn) => {
                const on = (btn.getAttribute('data-status') || '') === memberBookingStatusFilter;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            renderMemberBookingsTable();
        }

        let memberBookingSearchTimer = null;
        function debounceMemberBookingSearch() {
            clearTimeout(memberBookingSearchTimer);
            memberBookingSearchTimer = setTimeout(() => {
                memberBookingSearch = (document.getElementById('memberBookingSearch')?.value || '').trim().toLowerCase();
                memberBookingPage = 1;
                renderMemberBookingsTable();
            }, 200);
        }

        function setMemberBookingPerPage(val) {
            memberBookingPerPage = Math.max(1, parseInt(val, 10) || 25);
            memberBookingPage = 1;
            renderMemberBookingsTable();
        }

        function filterMemberBookings(rows) {
            return (rows || []).filter((b) => {
                const st = String(b.status || '').toLowerCase();
                if (memberBookingStatusFilter && st !== memberBookingStatusFilter) return false;
                if (!memberBookingSearch) return true;
                const hay = [
                    b.room?.name, b.notes, b.booked_for_name, b.booked_for, b.mode, b.status,
                ].map((x) => String(x || '').toLowerCase()).join(' ');
                return hay.includes(memberBookingSearch);
            });
        }

        function updateMemberBookingTabCounts(rows) {
            const counts = { '': rows.length, pending: 0, confirmed: 0, completed: 0, cancelled: 0 };
            rows.forEach((b) => {
                const st = String(b.status || '').toLowerCase();
                if (counts[st] !== undefined) counts[st] += 1;
            });
            document.querySelectorAll('#memberBookingStatusTabs .ds-tab-count').forEach((el) => {
                const key = el.getAttribute('data-count-for') || '';
                el.textContent = String(counts[key] ?? 0);
            });
        }

        function renderMemberBookingsTable() {
            const tbody = document.getElementById('bookingBody');
            if (!tbody) return;
            updateMemberBookingTabCounts(memberBookingsAll);
            const filtered = filterMemberBookings(memberBookingsAll);
            if (document.getElementById('tab-bookings')?.classList.contains('is-active')) {
                setPortalListBadge(`${filtered.length} ${filtered.length === 1 ? 'entry' : 'entries'}`);
            }
            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>No bookings yet. Use + New Booking to reserve a room.</p></div></td></tr>';
                const pager = document.getElementById('memberBookingPager');
                if (pager) pager.hidden = true;
                return;
            }
            const start = (memberBookingPage - 1) * memberBookingPerPage;
            const pageRows = filtered.slice(start, start + memberBookingPerPage);
            const formatters = {
                formatDate: formatDashDate,
                formatDateTime: formatDashDateTime,
                formatComplimentaryHours: formatMemberComplimentaryHours,
            };
            tbody.innerHTML = pageRows.map(b => BookingList.renderRow(b, {
                role: 'member',
                formatters,
                formatComplimentaryHours: formatMemberComplimentaryHours,
            })).join('');
            const pager = document.getElementById('memberBookingPager');
            if (pager) {
                const totalPages = Math.max(1, Math.ceil(filtered.length / memberBookingPerPage));
                pager.hidden = totalPages <= 1;
                pager.innerHTML = totalPages <= 1 ? '' : `Showing ${start + 1}–${Math.min(start + memberBookingPerPage, filtered.length)} of ${filtered.length}`;
            }
        }

        async function loadBookings() {
            const token = getToken();
            if (!token) return;
            try {
                const res = await fetch(`${API_BASE}/user/bookings`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                memberBookingsAll = data.data || [];
                renderMemberBookingsTable();
            } catch {
                showAlert('Failed to load bookings.', 'error');
            }
        }

        function transactionTypeLabel(type) {
            if (type === 'rent') return 'Rent';
            if (type === 'deposit') return 'Deposit';
            return type || '—';
        }

        function transactionTypePillHtml(type) {
            const key = String(type || '').toLowerCase();
            if (key === 'rent') return '<span class="status-pill rent">Rent</span>';
            if (key === 'deposit') return '<span class="status-pill deposit">Deposit</span>';
            const label = transactionTypeLabel(type);
            return label === '—' ? '—' : `<span class="status-pill">${escapeHtml(label)}</span>`;
        }

        function formatTransactionPeriod(d) {
            if (!d?.period_start) return '—';
            const from = formatDashDate(d.period_start);
            if (!d.period_end) return `${from} – open`;
            return `${from} – ${formatDashDate(d.period_end)}`;
        }

        function formatTransactionDate(d) {
            if (!d?.paid_at) return '—';
            return formatDashDate(d.paid_at);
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

        function formatComplimentaryPeriod(info) {
            if (!info?.period_start) return '—';
            const from = formatDashDate(info.period_start + 'T00:00:00+05:30');
            const to = info.period_end
                ? formatDashDate(info.period_end + 'T00:00:00+05:30')
                : from;
            return `${from} – ${to}`;
        }

        async function loadComplimentarySummary() {
            const token = getToken();
            if (!token) return;
            try {
                const res = await fetch(`${API_BASE}/user/bookings/complimentary?date=${encodeURIComponent(istTodayYmd())}`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                const info = data.data || {};

                memberCompSummary.conference = info;
                document.getElementById('complimentaryPeriod').textContent = formatComplimentaryPeriod(info);
                document.getElementById('complimentaryAllowance').textContent = formatMemberComplimentaryHours(info.allowance_minutes ?? 0);
                document.getElementById('complimentaryUsed').textContent = formatMemberComplimentaryHours(info.used_minutes ?? 0);
                document.getElementById('complimentaryRemaining').textContent = formatMemberComplimentaryHours(info.remaining_minutes ?? 0);

                const remaining = Number(info.remaining_minutes ?? 0);
                const status = remaining > 0 ? 'Available' : 'Exhausted';
                document.getElementById('complimentaryStatus').innerHTML = BookingList.statusPillHtml(status);

                const subtitle = document.getElementById('complimentarySubtitle');
                if (subtitle) {
                    subtitle.classList.toggle('is-visible', memberProfile?.account_type === 'business');
                }
                updateMemberCompKpi();
            } catch {
                if (document.getElementById('tab-overview')?.classList.contains('is-active')) {
                    showAlert('Failed to load conference complimentary status.', 'error');
                }
            }
            await loadPrintingComplimentarySummary();
        }

        async function loadPrintingComplimentarySummary() {
            const token = getToken();
            if (!token) return;
            try {
                const res = await fetch(`${API_BASE}/user/bookings/printing-complimentary?date=${encodeURIComponent(istTodayYmd())}`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                const info = data.data || {};
                memberCompSummary.printing = info;

                document.getElementById('printingComplimentaryPeriod').textContent = formatComplimentaryPeriod(info);
                document.getElementById('printingComplimentaryAllowance').textContent = `${Number(info.allowance_pages ?? 0)}p`;
                document.getElementById('printingComplimentaryUsed').textContent = `${Number(info.used_pages ?? 0)}p`;
                document.getElementById('printingComplimentaryRemaining').textContent = `${Number(info.remaining_pages ?? 0)}p`;

                const remaining = Number(info.remaining_pages ?? 0);
                const status = remaining > 0 ? 'Available' : 'Exhausted';
                document.getElementById('printingComplimentaryStatus').innerHTML = BookingList.statusPillHtml(status);

                const subtitle = document.getElementById('printingComplimentarySubtitle');
                if (subtitle) {
                    subtitle.classList.toggle('is-visible', memberProfile?.account_type === 'business');
                }
                updateMemberCompKpi();
            } catch {
                if (document.getElementById('tab-overview')?.classList.contains('is-active')) {
                    showAlert('Failed to load printing complimentary status.', 'error');
                }
            }
        }

        function updateMemberCompKpi() {
            const conf = memberCompSummary.conference;
            const print = memberCompSummary.printing;
            const confLeft = conf ? formatMemberComplimentaryHours(conf.remaining_minutes ?? 0) : '—';
            const printLeft = print ? `${Number(print.remaining_pages ?? 0)}p` : '—';
            const kpi = document.getElementById('memberKpiComp');
            if (kpi) kpi.textContent = `${confLeft} · ${printLeft}`;
            const scope = document.getElementById('memberKpiCompScope');
            if (scope) scope.textContent = 'Conference · Printing';
        }

        async function downloadMemberInvoice(txId, invoiceNumber) {
            const token = getToken();
            if (!token || !txId) return;
            try {
                const res = await fetch(`${API_BASE}/user/transactions/${txId}/invoice/download`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/pdf' }
                });
                if (res.status === 401) { logout(); return; }
                if (!res.ok) {
                    let msg = 'Failed to download invoice.';
                    try { const data = await res.json(); msg = data.message || msg; } catch {}
                    showAlert(msg, 'error');
                    return;
                }
                const blob = await res.blob();
                const pdfBlob = blob.type === 'application/pdf'
                    ? blob
                    : new Blob([blob], { type: 'application/pdf' });
                const objectUrl = URL.createObjectURL(pdfBlob);
                const opened = window.open(objectUrl, '_blank');
                if (!opened) {
                    const a = document.createElement('a');
                    a.href = objectUrl;
                    a.download = invoiceNumber
                        ? `Buddy-Location-Cowork-Tax-Invoice-${String(invoiceNumber).replaceAll('/', '-')}.pdf`
                        : `invoice-${txId}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }
                setTimeout(() => URL.revokeObjectURL(objectUrl), 60_000);
            } catch {
                showAlert('Failed to download invoice.', 'error');
            }
        }


        function setMemberTxnStatusTab(status) {
            memberTxnStatusFilter = status || '';
            memberTxnPage = 1;
            document.querySelectorAll('#memberTxnStatusTabs .ds-tab').forEach((btn) => {
                const on = (btn.getAttribute('data-status') || '') === memberTxnStatusFilter;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            renderMemberTransactionsTable();
        }

        function setMemberTxnTypeFilter(val) {
            memberTxnTypeFilter = val || '';
            memberTxnPage = 1;
            renderMemberTransactionsTable();
        }

        function setMemberTxnPerPage(val) {
            memberTxnPerPage = Math.max(1, parseInt(val, 10) || 25);
            memberTxnPage = 1;
            renderMemberTransactionsTable();
        }

        let memberTxnSearchTimer = null;
        function debounceMemberTxnSearch() {
            clearTimeout(memberTxnSearchTimer);
            memberTxnSearchTimer = setTimeout(() => {
                memberTxnSearch = (document.getElementById('memberTxnSearch')?.value || '').trim().toLowerCase();
                memberTxnPage = 1;
                renderMemberTransactionsTable();
            }, 200);
        }

        function filterMemberTransactions(rows) {
            return (rows || []).filter((d) => {
                const st = String(d.status || '').toLowerCase();
                if (memberTxnStatusFilter && st !== memberTxnStatusFilter) return false;
                if (memberTxnTypeFilter && String(d.type || '').toLowerCase() !== memberTxnTypeFilter) return false;
                if (!memberTxnSearch) return true;
                const hay = [d.method, d.type, d.status, d.invoice?.invoice_number]
                    .map((x) => String(x || '').toLowerCase()).join(' ');
                return hay.includes(memberTxnSearch);
            });
        }

        function updateMemberTxnTabCounts(rows) {
            const counts = { '': rows.length, pending: 0, paid: 0, refunded: 0 };
            rows.forEach((d) => {
                const st = String(d.status || '').toLowerCase();
                if (counts[st] !== undefined) counts[st] += 1;
            });
            document.querySelectorAll('#memberTxnStatusTabs .ds-tab-count').forEach((el) => {
                const key = el.getAttribute('data-count-for') || '';
                el.textContent = String(counts[key] ?? 0);
            });
        }

        function renderMemberTransactionsTable() {
            const tbody = document.getElementById('transactionBody');
            if (!tbody) return;
            updateMemberTxnTabCounts(memberTransactionsAll);
            const filtered = filterMemberTransactions(memberTransactionsAll);
            if (document.getElementById('tab-transactions')?.classList.contains('is-active')) {
                setPortalListBadge(`${filtered.length} ${filtered.length === 1 ? 'entry' : 'entries'}`);
            }
            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-wallet"></i><p>No transactions recorded yet.</p></div></td></tr>';
                const pager = document.getElementById('memberTxnPager');
                if (pager) pager.hidden = true;
                return;
            }
            const start = (memberTxnPage - 1) * memberTxnPerPage;
            const pageRows = filtered.slice(start, start + memberTxnPerPage);
            tbody.innerHTML = pageRows.map(d => {
                const canDownload = d.type === 'rent' || d.type === 'deposit';
                const invNum = d.invoice?.invoice_number ? String(d.invoice.invoice_number).replace(/'/g, '') : '';
                const actions = canDownload
                    ? `<button type="button" class="icon-btn" title="Download invoice PDF" aria-label="Download invoice" onclick="downloadMemberInvoice(${d.id}, '${invNum}')"><i class="fa-solid fa-file-arrow-down"></i></button>`
                    : '—';
                return `<tr>
                    <td class="ds-cell-nowrap">${transactionTypePillHtml(d.type)}</td>
                    <td class="ds-cell-amount">${formatTransactionAmount(d)}</td>
                    <td class="ds-cell-nowrap">${formatTransactionDate(d)}</td>
                    <td>${formatTransactionPeriod(d)}</td>
                    <td class="ds-cell-nowrap">${BookingList.statusPillHtml(d.status || '—')}</td>
                    <td class="ds-cell-nowrap">${d.method || '—'}</td>
                    <td class="ds-col-actions col-actions">${actions}</td>
                </tr>`;
            }).join('');
            const pager = document.getElementById('memberTxnPager');
            if (pager) {
                const totalPages = Math.max(1, Math.ceil(filtered.length / memberTxnPerPage));
                pager.hidden = totalPages <= 1;
                pager.innerHTML = totalPages <= 1 ? '' : `Showing ${start + 1}–${Math.min(start + memberTxnPerPage, filtered.length)} of ${filtered.length}`;
            }
        }

        async function loadTransactions() {
            const token = getToken();
            if (!token) return;
            try {
                const res = await fetch(`${API_BASE}/user/transactions`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                memberTransactionsAll = data.data || [];
                renderMemberTransactionsTable();
            } catch {
                showAlert('Failed to load transactions.', 'error');
            }
        }

        const MEMBER_DASH_PHRASE = { today: 'today', week: 'this week', month: 'this month', year: 'this year', all: 'all time' };
        let memberDashLoadSeq = 0;

        function memberDashIsoDate(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function memberDashHourLabel(h) {
            if (h === 0) return '12a';
            if (h < 12) return `${h}a`;
            if (h === 12) return '12p';
            return `${h - 12}p`;
        }

        function memberDashBuildPeriod(period, now = new Date()) {
            const y = now.getFullYear();
            const m = now.getMonth();
            const dt = now.getDate();
            const monthShort = (d) => d.toLocaleString('en', { month: 'short' });
            let start, end, labels, idxOf, sumFrom = null, sumTo = null;

            if (period === 'today') {
                start = new Date(y, m, dt);
                end = new Date(y, m, dt + 1);
                labels = Array.from({ length: 24 }, (_, h) => memberDashHourLabel(h));
                idxOf = (d) => d.getHours();
                sumFrom = sumTo = memberDashIsoDate(start);
            } else if (period === 'month') {
                start = new Date(y, m, 1);
                end = new Date(y, m + 1, 1);
                const days = new Date(y, m + 1, 0).getDate();
                labels = Array.from({ length: days }, (_, i) => String(i + 1));
                idxOf = (d) => d.getDate() - 1;
                sumFrom = memberDashIsoDate(start);
                sumTo = memberDashIsoDate(new Date(y, m + 1, 0));
            } else if (period === 'year') {
                start = new Date(y, 0, 1);
                end = new Date(y + 1, 0, 1);
                labels = Array.from({ length: 12 }, (_, i) => monthShort(new Date(y, i, 1)));
                idxOf = (d) => d.getMonth();
                sumFrom = memberDashIsoDate(start);
                sumTo = memberDashIsoDate(new Date(y, 11, 31));
            } else if (period === 'all') {
                start = new Date(y, m - 11, 1);
                end = new Date(y, m + 1, 1);
                labels = Array.from({ length: 12 }, (_, i) => {
                    const d = new Date(y, m - 11 + i, 1);
                    return (i === 0 || d.getMonth() === 0) ? `${monthShort(d)} ’${String(d.getFullYear()).slice(2)}` : monthShort(d);
                });
                idxOf = (d) => (d.getFullYear() - start.getFullYear()) * 12 + d.getMonth() - start.getMonth();
            } else {
                period = 'week';
                const off = (now.getDay() + 6) % 7;
                start = new Date(y, m, dt - off);
                end = new Date(y, m, dt - off + 7);
                labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                idxOf = (d) => (d.getDay() + 6) % 7;
                sumFrom = memberDashIsoDate(start);
                sumTo = memberDashIsoDate(new Date(y, m, dt - off + 6));
            }
            return { period, start, end, labels, idxOf, sumFrom, sumTo };
        }

        function memberDashBucketCounts(items, getRaw, p) {
            const counts = new Array(p.labels.length).fill(0);
            (items || []).forEach((item) => {
                const raw = getRaw(item);
                if (!raw) return;
                const d = new Date(raw);
                if (Number.isNaN(d.getTime()) || d < p.start || d >= p.end) return;
                const idx = p.idxOf(d);
                if (idx >= 0 && idx < counts.length) counts[idx] += 1;
            });
            return counts;
        }

        function memberBookingInPeriod(b, p) {
            if (!p.sumFrom) return true;
            const raw = b.starts_at || b.date || b.booking_date;
            if (!raw) return false;
            const d = new Date(raw);
            if (Number.isNaN(d.getTime())) return false;
            return d >= p.start && d < p.end;
        }

        function setMemberDashPeriod(period) {
            memberDashPeriod = period || 'week';
            document.querySelectorAll('#memberDashPeriodTabs .dash-period-tab').forEach((btn) => {
                const on = (btn.getAttribute('data-period') || '') === memberDashPeriod;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
                btn.tabIndex = on ? 0 : -1;
            });
            loadMemberDashboard();
        }

        function applyMemberDashPeriodLabels(period) {
            const phrase = MEMBER_DASH_PHRASE[period] || MEMBER_DASH_PHRASE.week;
            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };
            setText('memberKpiBookingsLabel', period === 'all' ? 'Total bookings' : (period === 'today' ? "Today's bookings" : `Bookings ${phrase}`));
            const titles = { today: "Today's activity", week: 'Weekly activity', month: 'Monthly activity', year: 'Yearly activity', all: 'Activity overview' };
            setText('memberDashActivityTitle', titles[period] || titles.week);
            setText('memberDashActivitySub', period === 'all'
                ? 'Your bookings, last 12 months'
                : (period === 'today' ? 'Your bookings today, by hour' : `Your bookings ${phrase}`));
            setText('memberDashPipelineSub', `Confirmed, pending, cancelled · ${phrase}`);
            setText('memberUpcomingTitle', period === 'all' ? 'Upcoming Bookings' : `Upcoming · ${phrase}`);
        }

        async function loadMemberDashboard() {
            const seq = ++memberDashLoadSeq;
            const period = memberDashPeriod || 'week';
            const p = memberDashBuildPeriod(period);
            applyMemberDashPeriodLabels(period);

            if (!memberBookingsAll.length) {
                try { await loadBookings(); } catch (_) {}
            }
            if (!memberTransactionsAll.length) {
                try { await loadTransactions(); } catch (_) {}
            }
            try { await loadComplimentarySummary(); } catch (_) {}
            if (seq !== memberDashLoadSeq) return;

            const bookings = memberBookingsAll || [];
            const txns = memberTransactionsAll || [];
            const inPeriod = bookings.filter((b) => memberBookingInPeriod(b, p));
            const todayYmd = istTodayYmd();
            const todayStart = new Date(`${todayYmd}T00:00:00+05:30`).getTime();
            const upcoming = bookings.filter((b) => {
                const st = String(b.status || '').toLowerCase();
                if (st === 'cancelled') return false;
                const raw = b.starts_at || b.date || b.booking_date;
                if (!raw) return false;
                return new Date(raw).getTime() >= todayStart;
            }).sort((a, b) => {
                const da = new Date(a.starts_at || a.date || 0).getTime();
                const db = new Date(b.starts_at || b.date || 0).getTime();
                return da - db;
            });
            const pendingPay = txns.filter((t) => String(t.status || '').toLowerCase() === 'pending').length;

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = String(val);
            };
            setText('memberKpiBookings', inPeriod.length);
            setText('memberKpiUpcoming', upcoming.length);
            setText('memberKpiPending', pendingPay);
            updateMemberCompKpi();

            const bookingCounts = memberDashBucketCounts(bookings, (b) => b.starts_at || b.date || b.booking_date, p);
            let confirmed = 0, pending = 0, cancelled = 0;
            inPeriod.forEach((b) => {
                const st = String(b.status || '').toLowerCase();
                if (st === 'confirmed') confirmed += 1;
                else if (st === 'pending') pending += 1;
                else if (st === 'cancelled') cancelled += 1;
            });

            if (window.AdminCharts) {
                window.AdminCharts.renderWeekly({
                    labels: p.labels,
                    enquiries: [],
                    bookings: bookingCounts,
                    showEnquiries: false,
                    bookingLabel: 'Bookings',
                });
                window.AdminCharts.renderPipeline({
                    labels: ['Confirmed', 'Pending', 'Cancelled'],
                    values: [confirmed, pending, cancelled],
                });
            }

            const upcomingEl = document.getElementById('memberUpcomingBookings');
            if (upcomingEl) {
                const rows = upcoming.slice(0, 5);
                if (!rows.length) {
                    upcomingEl.innerHTML = '<tr><td colspan="3"><div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>No upcoming bookings.</p></div></td></tr>';
                } else {
                    upcomingEl.innerHTML = rows.map((b) => {
                        const room = escapeHtml(b.room?.name || b.room_name || '—');
                        const when = escapeHtml(formatDashDateTime(b.starts_at) || formatDashDate(b.date) || '—');
                        return `<tr>
                            <td>${room}</td>
                            <td>${when}</td>
                            <td>${BookingList.statusPillHtml(b.status || '—')}</td>
                        </tr>`;
                    }).join('');
                }
            }
        }

        async function loadMemberRooms() {
            const token = getToken();
            const res = await fetch(`${API_BASE}/user/rooms?active_only=1`, {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            if (res.status === 401) { logout(); return; }
            const data = await res.json();
            memberRooms = data.data || [];
            const sel = document.getElementById('bookRoom');
            sel.innerHTML = memberRooms.map(r => `<option value="${r.id}">${r.name}</option>`).join('')
                || '<option value="">No rooms available</option>';
            syncBookingSelectEmptyState(sel);
            if (window.UiSelect && sel.classList.contains('js-ui-select')) {
                UiSelect.refresh(sel);
            }
        }

        function memberSetFieldVisible(el, visible) {
            if (!el) return;
            el.classList.toggle('is-hidden', !visible);
        }

        function memberSetHintVisible(el, visible) {
            if (!el) return;
            el.classList.toggle('is-visible', visible);
            el.style.display = '';
        }

        function memberSetFormErrorVisible(el, visible) {
            if (!el) return;
            el.classList.toggle('is-visible', visible);
            el.style.display = '';
        }

        function setupBookedForOptions() {
            const group = document.getElementById('bookBookedForGroup');
            const select = document.getElementById('bookBookedFor');
            const u = memberProfile;
            if (!u || u.account_type !== 'business') {
                memberSetFieldVisible(group, false);
                select.innerHTML = '';
                return;
            }
            memberSetFieldVisible(group, true);
            const team = Array.isArray(u.team_members) ? u.team_members : (Array.isArray(u.teamMembers) ? u.teamMembers : []);
            let html = `<option value="">Company — ${u.name || 'Business'}</option>`;
            team.forEach((m) => {
                html += `<option value="${m.id}">${m?.name || ('Member ' + m.id)}</option>`;
            });
            select.innerHTML = html;
            syncBookingSelectEmptyState(select);
            if (window.UiSelect && select.classList.contains('js-ui-select')) {
                UiSelect.refresh(select);
            }
        }


        const memberBookingCal = BookingCalendar.create({
            prefix: 'member',
            registerGlobals: false,
            dateInputId: 'bookDate',
            startTimeInputId: 'bookStartTime',
            endTimeInputId: 'bookEndTime',
            getRoomId: () => document.getElementById('bookRoom')?.value,
            getMode: () => document.getElementById('bookMode')?.value,
            isMultiSelect: () => false,
            slotConflicts: (dateStr, startHm, endHm) => slotConflicts(dateStr, startHm, endHm),
            fetchMonth: async (roomId, monthStr) => {
                try {
                    const res = await fetch(`${API_BASE}/user/bookings/month-availability?room_id=${encodeURIComponent(roomId)}&month=${encodeURIComponent(monthStr)}`, {
                        headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
                    });
                    if (res.status === 401) { logout(); return {}; }
                    const data = await res.json();
                    return data.data?.dates || {};
                } catch {
                    return {};
                }
            },
            onChange: async () => {
                pullMemberCalState();
                await refreshMemberAvailability();
                await refreshMemberComplimentaryHint();
            },
        });

        let memberCalYear = memberBookingCal.year;
        let memberCalMonth = memberBookingCal.month;
        let memberSelectedDate = memberBookingCal.selectedDate;
        let memberSelectedStartSlot = memberBookingCal.selectedStartSlot;
        let memberSelectedEndSlot = memberBookingCal.selectedEndSlot;
        let memberSlotStepMinutes = memberBookingCal.slotStepMinutes;
        let memberMonthCache = memberBookingCal.monthCache;

        function pullMemberCalState() {
            memberCalYear = memberBookingCal.year;
            memberCalMonth = memberBookingCal.month;
            memberSelectedDate = memberBookingCal.selectedDate;
            memberSelectedStartSlot = memberBookingCal.selectedStartSlot;
            memberSelectedEndSlot = memberBookingCal.selectedEndSlot;
            memberSlotStepMinutes = memberBookingCal.slotStepMinutes;
            memberMonthCache = memberBookingCal.monthCache;
        }

        function pushMemberCalState() {
            memberBookingCal.year = memberCalYear;
            memberBookingCal.month = memberCalMonth;
            memberBookingCal.selectedDate = memberSelectedDate;
            memberBookingCal.selectedStartSlot = memberSelectedStartSlot;
            memberBookingCal.selectedEndSlot = memberSelectedEndSlot;
            memberBookingCal.slotStepMinutes = memberSlotStepMinutes;
            memberBookingCal.monthCache = memberMonthCache;
        }

        function clearMemberMonthCache() {
            memberBookingCal.clearMonthCache();
            memberMonthCache = memberBookingCal.monthCache;
        }

        function setMemberSlotStep(step) {
            pushMemberCalState();
            return memberBookingCal.setSlotStep(step);
        }

        function navMemberCalendar(delta) {
            pushMemberCalState();
            return memberBookingCal.nav(delta).then(pullMemberCalState);
        }

        async function selectMemberCalDate(dateStr) {
            pushMemberCalState();
            await memberBookingCal.selectDate(dateStr);
            pullMemberCalState();
        }

        function renderMemberTimeSlots() {
            pushMemberCalState();
            memberBookingCal.renderTimeSlots();
            pullMemberCalState();
        }

        async function renderMemberCalendar() {
            pushMemberCalState();
            await memberBookingCal.render();
            pullMemberCalState();
        }

        function selectMemberSlot(slotTime) {
            pushMemberCalState();
            return Promise.resolve(memberBookingCal.selectSlot(slotTime)).then(pullMemberCalState);
        }

        function memberAddMinutes(hm, mins) {
            return BookingCalendar.addMinutes(hm, mins);
        }

        function getSelectedMemberRoom() {
            const roomId = document.getElementById('bookRoom')?.value;
            return memberRooms.find(r => String(r.id) === String(roomId)) || null;
        }

        function isMemberPrintingRoom() {
            return getSelectedMemberRoom()?.slug === 'printing';
        }

        function isMemberConferenceComplimentaryEligible() {
            if (isMemberPrintingRoom()) return false;
            const mode = document.getElementById('bookMode')?.value;
            if (mode !== 'time_slot' && mode !== 'full_day') return false;
            return getSelectedMemberRoom()?.slug === 'conference';
        }

        function syncMemberPrintingFormVisibility() {
            const printing = isMemberPrintingRoom();
            const modeField = document.getElementById('bookModeField');
            const calendarSection = document.getElementById('bookCalendarSection');
            const pagesField = document.getElementById('bookPagesField');
            const printingDateField = document.getElementById('bookPrintingDateField');
            const printingHintWrap = document.getElementById('bookPrintingCompHintWrap');

            memberSetFieldVisible(modeField, !printing);
            memberSetFieldVisible(calendarSection, !printing);
            memberSetFieldVisible(pagesField, printing);
            memberSetFieldVisible(printingDateField, printing);
            memberSetFieldVisible(printingHintWrap, printing);

            if (printing) {
                const dateInput = document.getElementById('bookDate');
                const printingDate = document.getElementById('bookPrintingDate');
                if (printingDate && dateInput && !printingDate.value) {
                    printingDate.value = dateInput.value || istTodayYmd();
                    dateInput.value = printingDate.value;
                    memberSelectedDate = printingDate.value;
                }
            }
        }

        function onMemberPrintingDateChange() {
            const printingDate = document.getElementById('bookPrintingDate')?.value;
            const dateInput = document.getElementById('bookDate');
            if (dateInput) dateInput.value = printingDate || '';
            memberSelectedDate = printingDate || '';
            refreshMemberComplimentaryHint();
        }

        function memberBookingDurationMinutes() {
            const mode = document.getElementById('bookMode')?.value;
            if (mode === 'full_day') return 24 * 60;
            const range = memberSelectedRangeValid();
            if (!range.ok) return null;
            return memberTimeToMinutes(range.endHm) - memberTimeToMinutes(range.startHm);
        }

        function formatMemberComplimentaryHours(minutes) {
            const hours = Number(minutes) / 60;
            const rounded = Math.round(hours * 100) / 100;
            return `${rounded}h`;
        }

        function applyMemberSubmitDisabled() {
            const submitBtn = document.getElementById('bookSubmitBtn');
            if (!submitBtn) return;
            const availabilityBlocked = submitBtn.dataset.availBlocked === '1';
            submitBtn.disabled = availabilityBlocked;
        }

        async function refreshMemberComplimentaryHint() {
            const hint = document.getElementById('bookComplimentaryHint');
            const printingHint = document.getElementById('bookPrintingComplimentaryHint');
            memberComplimentaryRemaining = null;
            memberComplimentaryBlocked = false;
            if (hint) {
                memberSetHintVisible(hint, false);
                hint.textContent = '';
                hint.classList.remove('is-ok', 'is-warn', 'is-error');
            }
            if (printingHint) {
                memberSetHintVisible(printingHint, false);
                printingHint.textContent = '';
                printingHint.classList.remove('is-ok', 'is-warn', 'is-error');
            }

            if (isMemberPrintingRoom()) {
                const date = document.getElementById('bookPrintingDate')?.value
                    || document.getElementById('bookDate')?.value;
                const pages = Number(document.getElementById('bookPages')?.value || 0);
                if (!date) {
                    applyMemberSubmitDisabled();
                    return;
                }
                let remaining = null;
                try {
                    const res = await fetch(`${API_BASE}/user/bookings/printing-complimentary?date=${encodeURIComponent(date)}`, {
                        headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
                    });
                    if (res.status === 401) { logout(); return; }
                    const data = await res.json();
                    remaining = Number((data.data || {}).remaining_pages ?? 0);
                } catch {
                    remaining = null;
                }
                if (printingHint && remaining !== null) {
                    const willUse = pages > 0 ? Math.min(pages, remaining) : 0;
                    if (remaining <= 0) {
                        printingHint.textContent = 'Complimentary printing pages exhausted for this period — extra pages will still be logged.';
                        printingHint.classList.add('is-error');
                    } else {
                        printingHint.textContent = `Complimentary left: ${remaining}p; this log will use up to ${willUse}p free.`;
                        printingHint.classList.add(willUse > 0 ? 'is-ok' : 'is-warn');
                    }
                    memberSetHintVisible(printingHint, true);
                }
                applyMemberSubmitDisabled();
                return;
            }

            if (!isMemberConferenceComplimentaryEligible()) {
                applyMemberSubmitDisabled();
                return;
            }

            const date = document.getElementById('bookDate')?.value;
            if (!date) {
                applyMemberSubmitDisabled();
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/user/bookings/complimentary?date=${encodeURIComponent(date)}`, {
                    headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                const info = data.data || {};
                memberComplimentaryRemaining = Number(info.remaining_minutes ?? 0);
            } catch {
                memberComplimentaryRemaining = null;
            }

            if (hint && memberComplimentaryRemaining !== null) {
                const duration = memberBookingDurationMinutes();
                const leftLabel = formatMemberComplimentaryHours(memberComplimentaryRemaining);
                if (memberComplimentaryRemaining <= 0) {
                    hint.textContent = `Complimentary pool exhausted for this period — Conference bookings will be Extra.`;
                    hint.classList.add('is-error');
                } else if (duration !== null && duration < 120) {
                    hint.textContent = `Complimentary left: ${leftLabel}. Free minutes apply only for Conference bookings of 2h or more.`;
                    hint.classList.add('is-warn');
                } else if (duration !== null && duration >= 120) {
                    const willUse = Math.min(duration, memberComplimentaryRemaining);
                    const useLabel = formatMemberComplimentaryHours(willUse);
                    hint.textContent = `Complimentary left: ${leftLabel}; this booking will use up to ${useLabel} free.`;
                    hint.classList.add(willUse > 0 ? 'is-ok' : 'is-warn');
                } else {
                    hint.textContent = `Complimentary left: ${leftLabel}. Select a time of 2h or more to use free Conference minutes.`;
                    hint.classList.add('is-warn');
                }
                memberSetHintVisible(hint, true);
            }

            applyMemberSubmitDisabled();
        }

        async function refreshMemberAvailability() {
            const roomId = document.getElementById('bookRoom').value;
            const date = document.getElementById('bookDate').value;
            const mode = document.getElementById('bookMode').value;
            const hint = document.getElementById('bookAvailabilityHint');
            const submitBtn = document.getElementById('bookSubmitBtn');

            memberBusyRanges = [];
            if (hint) {
                memberSetHintVisible(hint, false);
                hint.textContent = '';
            }
            if (submitBtn) submitBtn.dataset.availBlocked = '0';

            if (!roomId || !date) {
                applyMemberSubmitDisabled();
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/user/bookings/availability?room_id=${encodeURIComponent(roomId)}&date=${encodeURIComponent(date)}`, {
                    headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                memberBusyRanges = data.data || [];
            } catch {
                memberBusyRanges = [];
            }

            renderMemberTimeSlots();

            const labels = [];
            let availBlocked = false;
            if (memberBusyRanges.length) {
                labels.push('Already booked: ' + formatMemberBusyLabels(memberBusyRanges).join('; '));
            }

            if (mode === 'full_day') {
                if (busyDayOccupied(date)) {
                    availBlocked = true;
                    labels.push('Selected date overlaps an existing booking.');
                }
            } else {
                const range = memberSelectedRangeValid();
                if (!range.ok) {
                    if (range.reason !== 'missing') availBlocked = true;
                    if (range.reason === 'order' || range.reason === 'duration') {
                        labels.push('End time must be at least 5 minutes after start.');
                    } else if (range.reason === 'align') {
                        labels.push('Times must use 5-minute steps.');
                    } else if (range.reason === 'hours') {
                        labels.push('Times must be within 10:00–20:00.');
                    }
                } else if (slotConflicts(date, range.startHm, range.endHm)) {
                    availBlocked = true;
                    labels.push('Selected time overlaps an existing booking.');
                }
            }

            if (submitBtn) submitBtn.dataset.availBlocked = availBlocked ? '1' : '0';
            applyMemberSubmitDisabled();

            if (hint && labels.length) {
                hint.textContent = labels.join(' · ');
                memberSetHintVisible(hint, true);
            }
        }

        async function onMemberRoomOrModeChange() {
            clearMemberMonthCache();
            syncMemberPrintingFormVisibility();
            if (isMemberPrintingRoom()) {
                const submitBtn = document.getElementById('bookSubmitBtn');
                if (submitBtn) submitBtn.dataset.availBlocked = '0';
                applyMemberSubmitDisabled();
                const dateInput = document.getElementById('bookDate');
                const printingDate = document.getElementById('bookPrintingDate');
                if (printingDate && dateInput) {
                    if (!printingDate.value) printingDate.value = dateInput.value || istTodayYmd();
                    dateInput.value = printingDate.value;
                    memberSelectedDate = printingDate.value;
                }
                await refreshMemberComplimentaryHint();
                return;
            }
            toggleMemberBookMode();
            pushMemberCalState();
            await refreshMemberAvailability();
            await renderMemberCalendar();
            await refreshMemberComplimentaryHint();
        }

        function toggleMemberBookMode() {
            pushMemberCalState();
            memberBookingCal.toggleModeViews();
        }

        function selectPreferredMemberRoom(preferRoom) {
            const sel = document.getElementById('bookRoom');
            if (!sel || !memberRooms.length) return;
            const want = String(preferRoom || '').toLowerCase();
            if (!want) return;
            const match = memberRooms.find(r => {
                const slug = String(r.slug || '').toLowerCase();
                const name = String(r.name || '').toLowerCase();
                if (want === 'printing') return slug === 'printing' || name.includes('print');
                if (want === 'conference') return slug.includes('conference') || name.includes('conference');
                return slug === want || name.includes(want);
            });
            if (match) sel.value = String(match.id);
        }

        async function openBookingFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            const preferRoom = opts.preferRoom
                || new URLSearchParams(window.location.search).get('type')
                || null;
            showBookingFormPageUi();
            if (!skipPush && appPath() !== '/dashboard/bookings/new') {
                const qs = preferRoom === 'printing' ? '?type=printing' : '';
                history.pushState(null, null, '/dashboard/bookings/new' + qs);
            }

            memberSetFormErrorVisible(document.getElementById('bookFormError'), false);
            document.getElementById('bookForm').reset();
            document.getElementById('bookMode').value = 'full_day';
            setupBookedForOptions();
            if (memberRooms.length) {
                document.getElementById('bookRoom').innerHTML = memberRooms.map(r => `<option value="${r.id}">${r.name}</option>`).join('');
                selectPreferredMemberRoom(preferRoom);
            }
            const startEl = document.getElementById('bookStartTime');
            const endEl = document.getElementById('bookEndTime');
            if (window.UiTimePicker) {
                try {
                    if (startEl) UiTimePicker.setValue(startEl, '10:00', { silent: true });
                    if (endEl) UiTimePicker.setValue(endEl, '20:00', { silent: true });
                } catch (e) {
                    if (startEl) startEl.value = '10:00';
                    if (endEl) endEl.value = '20:00';
                }
            } else {
                if (startEl) startEl.value = '10:00';
                if (endEl) endEl.value = '20:00';
            }
            const today = istTodayYmd();
            memberSelectedDate = today;
            const dateInput = document.getElementById('bookDate');
            dateInput.value = today;
            const printingDate = document.getElementById('bookPrintingDate');
            if (printingDate) printingDate.value = today;
            const pagesInput = document.getElementById('bookPages');
            if (pagesInput) pagesInput.value = '';
            syncMemberPrintingFormVisibility();
            toggleMemberBookMode();
            const todayParts = today.split('-');
            memberCalYear = Number(todayParts[0]);
            memberCalMonth = Number(todayParts[1]) - 1;
            memberSelectedStartSlot = null;
            memberSelectedEndSlot = null;
            clearMemberMonthCache();
            pushMemberCalState();

            if (!isMemberPrintingRoom()) {
                try { await refreshMemberAvailability(); } catch (_) {}
            }
            try { await refreshMemberComplimentaryHint(); } catch (_) {}
            if (!isMemberPrintingRoom()) {
                await renderMemberCalendar();
            }
            initUiSelectsIn(document.getElementById('bookingFormPage'));
            syncBookingSelectEmptyState(document.getElementById('bookRoom'));
            syncBookingSelectEmptyState(document.getElementById('bookMode'));
            syncBookingSelectEmptyState(document.getElementById('bookBookedFor'));
            initMemberFormFloatFields();
            syncMemberFormFloatFields(document.getElementById('bookingFormPage'));
        }

        function showBookingFormPageUi() {
            document.querySelectorAll('.portal-tab-panel').forEach(p => p.classList.remove('is-active'));
            setPortalShellNav('/dashboard/bookings');
            setMemberShellFormChrome('Booking', 'New Booking');
            const page = document.getElementById('bookingFormPage');
            if (page) page.classList.add('is-open');
            const mainTabs = document.getElementById('portalMainTabs');
            if (mainTabs) mainTabs.classList.add('is-hidden');
        }

        function hideBookingFormPageUi() {
            const page = document.getElementById('bookingFormPage');
            if (page) page.classList.remove('is-open');
            const mainTabs = document.getElementById('portalMainTabs');
            if (mainTabs) mainTabs.classList.remove('is-hidden');
        }

        function closeBookingFormPage(opts = {}) {
            const skipPush = opts.skipPush === true;
            hideBookingFormPageUi();
            showPortalRoute('/dashboard/bookings', { skipPush });
            loadBookings();
            loadComplimentarySummary();
        }

        document.getElementById('bookForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('bookFormError');
            memberSetFormErrorVisible(err, false);
            if (document.getElementById('bookSubmitBtn').disabled) {
                err.textContent = 'This room is not available for the selected date/slot.';
                memberSetFormErrorVisible(err, true);
                return;
            }
            const printing = isMemberPrintingRoom();
            const mode = document.getElementById('bookMode').value;
            const roomId = Number(document.getElementById('bookRoom').value);
            const date = printing
                ? (document.getElementById('bookPrintingDate')?.value || document.getElementById('bookDate').value)
                : document.getElementById('bookDate').value;
            const notes = document.getElementById('bookNotes').value.trim() || null;

            const payload = { room_id: roomId, notes };
            if (memberProfile?.account_type === 'business') {
                const bf = document.getElementById('bookBookedFor').value;
                if (bf === '') {
                    payload.booked_for_name = memberProfile.name;
                    payload.team_member_id = null;
                } else {
                    const team = Array.isArray(memberProfile.team_members) ? memberProfile.team_members : (Array.isArray(memberProfile.teamMembers) ? memberProfile.teamMembers : []);
                    const teamMember = team.find(m => String(m.id) === String(bf));
                    payload.team_member_id = Number(bf);
                    payload.booked_for_name = teamMember?.name || null;
                }
            }

            if (printing) {
                const pages = Number(document.getElementById('bookPages')?.value);
                if (!Number.isFinite(pages) || pages < 1) {
                    err.textContent = 'Enter at least 1 page.';
                    memberSetFormErrorVisible(err, true);
                    return;
                }
                if (!date) {
                    err.textContent = 'Please select a date.';
                    memberSetFormErrorVisible(err, true);
                    return;
                }
                payload.mode = 'page_usage';
                payload.date = date;
                payload.pages = pages;
            } else if (mode === 'full_day') {
                payload.mode = mode;
                payload.date = date;
            } else {
                payload.mode = mode;
                const range = memberSelectedRangeValid();
                if (!range.ok) {
                    err.textContent = range.reason === 'hours'
                        ? 'Times must be within 10:00–20:00.'
                        : range.reason === 'align'
                            ? 'Times must use 5-minute steps.'
                            : 'Please choose a valid start and end time (at least 5 minutes).';
                    memberSetFormErrorVisible(err, true);
                    return;
                }
                if (slotConflicts(date, range.startHm, range.endHm)) {
                    err.textContent = 'Selected time overlaps an existing booking.';
                    memberSetFormErrorVisible(err, true);
                    return;
                }
                payload.starts_at = `${date} ${range.startHm}:00`;
                payload.ends_at = `${date} ${range.endHm}:00`;
            }

            try {
                const res = await fetch(`${API_BASE}/user/bookings`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${getToken()}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                if (!res.ok) {
                    err.textContent = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Failed to create booking.');
                    memberSetFormErrorVisible(err, true);
                    return;
                }
                showAlert('Booking submitted — pending admin approval.');
                closeBookingFormPage();
                loadBookings();
                loadComplimentarySummary();
            } catch {
                err.textContent = 'Network error. Please try again.';
                memberSetFormErrorVisible(err, true);
            }
        });

        document.getElementById('profileForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('profileFormError');
            const btn = document.getElementById('profileSaveBtn');
            if (err) { err.classList.remove('is-visible'); err.textContent = ''; }
            clearAllProfileFieldErrors('profileForm');

            const payload = {
                name: (document.getElementById('profileName')?.value || '').trim(),
                phone: (document.getElementById('profilePhone')?.value || '').trim() || null,
                email: (document.getElementById('profileEmail')?.value || '').trim(),
            };
            if (isBusinessAccountOwner(memberProfile)) {
                payload.gstin = (document.getElementById('profileGstin')?.value || '').trim().toUpperCase() || null;
                payload.billing_address = (document.getElementById('profileBillingAddress')?.value || '').trim() || null;
            }

            let ok = true;
            if (!payload.name) {
                setProfileFieldError('profileName', 'Full name is required.');
                ok = false;
            }
            if (!payload.email) {
                setProfileFieldError('profileEmail', 'Email is required.');
                ok = false;
            }
            if (!ok) return;

            if (btn) btn.disabled = true;
            try {
                const res = await fetch(`${API_BASE}/user/profile`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${getToken()}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                if (!res.ok) {
                    const mapped = applyProfileApiErrors(data.errors);
                    if (!mapped && err) {
                        err.textContent = data.message || 'Failed to update profile.';
                        err.classList.add('is-visible');
                    }
                    return;
                }
                applyMemberProfile(data.user || data.data || memberProfile);
                showAlert(data.message || 'Profile updated successfully.');
            } catch {
                if (err) { err.textContent = 'Network error. Please try again.'; err.classList.add('is-visible'); }
            } finally {
                if (btn) btn.disabled = false;
            }
        });

        document.getElementById('passwordForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('passwordFormError');
            const btn = document.getElementById('passwordSaveBtn');
            if (err) { err.classList.remove('is-visible'); err.textContent = ''; }
            clearAllProfileFieldErrors('passwordForm');

            const password = document.getElementById('profileNewPassword')?.value || '';
            const passwordConfirmation = document.getElementById('profileConfirmPassword')?.value || '';
            const payload = {
                password,
                password_confirmation: passwordConfirmation,
            };
            const hasPassword = !(memberProfile?.has_password === false || memberProfile?.needs_password === true);
            if (hasPassword) {
                payload.current_password = document.getElementById('profileCurrentPassword')?.value || '';
            }

            let ok = true;
            if (hasPassword && !payload.current_password) {
                setProfileFieldError('profileCurrentPassword', 'Current password is required.');
                ok = false;
            }
            if (!password) {
                setProfileFieldError('profileNewPassword', 'New password is required.');
                ok = false;
            } else if (password.length < 8) {
                setProfileFieldError('profileNewPassword', 'Password must be at least 8 characters.');
                ok = false;
            }
            if (!passwordConfirmation) {
                setProfileFieldError('profileConfirmPassword', 'Please confirm your new password.');
                ok = false;
            } else if (password && passwordConfirmation && password !== passwordConfirmation) {
                setProfileFieldError('profileConfirmPassword', 'Passwords do not match.');
                ok = false;
            }
            if (!ok) return;

            if (btn) btn.disabled = true;
            try {
                const res = await fetch(`${API_BASE}/user/password`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${getToken()}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                if (res.status === 401) { logout(); return; }
                const data = await res.json();
                if (!res.ok) {
                    const mapped = applyProfileApiErrors(data.errors);
                    if (!mapped && err) {
                        err.textContent = data.message || 'Failed to update password.';
                        err.classList.add('is-visible');
                    }
                    return;
                }
                applyMemberProfile(data.user || data.data || { ...memberProfile, has_password: true, needs_password: false });
                document.getElementById('passwordForm')?.reset();
                const setWrap = document.getElementById('setPwBannerWrap');
                if (setWrap) setWrap.classList.add('is-hidden');
                const sub = document.getElementById('welcomeSub');
                if (sub) sub.textContent = 'Track your room bookings and transactions from here.';
                showAlert(data.message || 'Password updated successfully.');
            } catch {
                if (err) { err.textContent = 'Network error. Please try again.'; err.classList.add('is-visible'); }
            } finally {
                if (btn) btn.disabled = false;
            }
        });

        // Init
        document.addEventListener('DOMContentLoaded', async () => {
            AppTheme.init({ storageKey: 'member_theme', toggleBtnId: 'themeToggleBtn', forceLight: true, writeKeys: ['member_theme'] });
            const token = getToken();
            const user = getUser();
            if (!token || !user) { window.location.href = appUrl('/login'); return; }
            if (user.role !== 'member') { window.location.href = appUrl('/login'); return; }

            const adminToken = localStorage.getItem('admin_token');
            if (adminToken && adminToken !== token) {
                document.getElementById('impersonateBanner').classList.add('show');
            }

            document.getElementById('welcomeText').textContent = `Welcome, ${user.name}!`;
            syncUserChip(user);

            if (user.parent_company || user.is_team_member) {
                const pc = user.parent_company || {};
                document.getElementById('parentCompanyCard').classList.add('is-visible');
                document.getElementById('parentCompName').textContent = pc.name || 'Business Account';
                document.getElementById('parentCompEmail').textContent = pc.email || '—';
                document.getElementById('parentCompDesks').textContent = (pc.desk_count || '—') + ' Desk(s)';
                document.getElementById('infoAccountType').textContent = 'Company Team Member';
            } else {
                document.getElementById('infoAccountType').textContent = user.account_type === 'business' ? 'Business Account' : 'Individual Member';
            }

            fillMemberInfoCards(user);
            fillProfileForm(user);
            initUiSelectsIn(document);
            initMemberListFloatFields();
            initMemberFormFloatFields();

            try {
                const meRes = await fetch(`${API_BASE}/auth/me`, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (meRes.ok) {
                    const meData = await meRes.json();
                    const u = meData.user;
                    applyMemberProfile(u, { persist: true });
                    if (u.has_password === false || u.needs_password === true) {
                        showAlert('Please set your password to fully secure your account.', 'warning');
                    }
                }
            } catch {}

            try { await loadMemberRooms(); } catch {}
            loadBookings();
            loadTransactions();

            window.addEventListener('popstate', () => {
                showPortalRoute(appPath(), { skipPush: true });
            });
            showPortalRoute(appPath(), { skipPush: true });
        });

    </script>
</body>
</html>
