@php
    $donutSuffix = $donutSuffix ?? 'main';
    $weekLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    // Dual series like DS "Calls This Week" — Enquiries + Bookings
    $weekEnquiries = [28, 52, 41, 78, 60, 34, 22];
    $weekBookings = [18, 30, 26, 48, 40, 22, 12];
    $pipelineLabels = ['New', 'Active', 'Closed'];
    $pipelineValues = [36, 24, 68];
@endphp

<div class="dash-actions">
    <button type="button" class="ds-btn ds-btn-primary ds-btn-lg"><i class="fa-solid fa-plus"></i> Add Enquiry</button>
    <button type="button" class="ds-btn ds-btn-outline ds-btn-lg"><i class="fa-solid fa-calendar-plus"></i> New Booking</button>
</div>

<div class="kpi-row">
    {{-- Sample KPI tiles — linked anchors get DS hover lift (kpi-card--interactive). --}}
    <a class="kpi-card kpi-card--interactive" href="#kitTableCard" aria-label="Open enquiries — view filtered list">
        <div class="kpi-card-top">
            <span class="kpi-label">Open enquiries</span>
            <span class="kpi-icon"><i class="fa-solid fa-briefcase"></i></span>
        </div>
        <div class="kpi-value">24</div>
        <div class="kpi-delta up">+12% vs last week</div>
    </a>
    <a class="kpi-card kpi-card--interactive" href="#data-display" aria-label="Active members — view data display">
        <div class="kpi-card-top">
            <span class="kpi-label">Active members</span>
            <span class="kpi-icon"><i class="fa-solid fa-users"></i></span>
        </div>
        <div class="kpi-value">86</div>
        <div class="kpi-delta up">+3 this month</div>
    </a>
    <a class="kpi-card kpi-card--interactive" href="#templates" aria-label="Bookings today — view templates">
        <div class="kpi-card-top">
            <span class="kpi-label">Bookings today</span>
            <span class="kpi-icon"><i class="fa-solid fa-calendar-check"></i></span>
        </div>
        <div class="kpi-value">11</div>
        <div class="kpi-delta down">−2 vs yesterday</div>
    </a>
    <a class="kpi-card kpi-card--interactive" href="#data-table" aria-label="Collected MTD — view data table">
        <div class="kpi-card-top">
            <span class="kpi-label">Collected (MTD)</span>
            <span class="kpi-icon"><i class="fa-solid fa-wallet"></i></span>
        </div>
        <div class="kpi-value">₹4.2L</div>
        <div class="kpi-delta up">On track</div>
    </a>
</div>

{{-- Data Display charts grid — DS PreviewCharts 2×2: Area, Bar, Donut, Empty --}}
<div class="charts-row">
    <div class="chart-card">
        <div class="chart-card-header">
            <div class="chart-card-icon"><i class="fa-solid fa-chart-area"></i></div>
            <div>
                <h2 class="chart-card-title">Weekly activity</h2>
                <p class="chart-card-sub">Enquiries and bookings opened this week</p>
            </div>
        </div>
        <div class="area-chart-wrap sample-chart-canvas-wrap" data-chart-card="area">
            <canvas
                id="sampleAreaChart-{{ $donutSuffix }}"
                class="sample-area-canvas"
                data-chart="area"
                data-labels='@json($weekLabels)'
                data-primary='@json($weekEnquiries)'
                data-secondary='@json($weekBookings)'
                data-primary-label="Enquiries"
                data-secondary-label="Bookings"
                role="img"
                aria-label="Weekly activity area chart"
            ></canvas>
        </div>
    </div>

    <div class="chart-card">
        <div class="chart-card-header">
            <div class="chart-card-icon"><i class="fa-solid fa-chart-column"></i></div>
            <div>
                <h2 class="chart-card-title">Appointments this week</h2>
                <p class="chart-card-sub">Bar chart, two series</p>
            </div>
        </div>
        <div class="sample-chart-canvas-wrap" data-chart-card="bar">
            <canvas
                id="sampleBarChart-{{ $donutSuffix }}"
                class="sample-bar-canvas"
                data-chart="bar"
                data-labels='@json($weekLabels)'
                data-primary='@json($weekEnquiries)'
                data-secondary='@json($weekBookings)'
                data-primary-label="Calls"
                data-secondary-label="Appointments"
                role="img"
                aria-label="Appointments this week bar chart"
            ></canvas>
        </div>
    </div>

    <div class="chart-card">
        <div class="chart-card-header">
            <div class="chart-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
            <div>
                <h2 class="chart-card-title">Enquiry Pipeline</h2>
                <p class="chart-card-sub">Status mix (sample)</p>
            </div>
        </div>
        <div class="donut-wrap sample-chart-canvas-wrap sample-donut-canvas-wrap" data-chart-card="donut">
            <canvas
                id="enquiryDonut-{{ $donutSuffix }}"
                class="sample-donut-canvas enquiryDonut"
                data-chart="donut"
                data-labels='@json($pipelineLabels)'
                data-values='@json($pipelineValues)'
                role="img"
                aria-label="Enquiry pipeline donut chart"
            ></canvas>
        </div>
    </div>

    <div class="chart-card">
        <div class="chart-card-header">
            <div class="chart-card-icon"><i class="fa-solid fa-chart-column"></i></div>
            <div>
                <h2 class="chart-card-title">Revenue By Month</h2>
                <p class="chart-card-sub">Empty data state</p>
            </div>
        </div>
        <div class="chart-card-empty" role="status" aria-label="Revenue By Month — no data yet">
            <div class="chart-card-empty-icon" aria-hidden="true"><i class="fa-solid fa-chart-column"></i></div>
            <p class="chart-card-empty-title">No Data Yet</p>
            <p class="chart-card-empty-hint">Charts appear once there is activity in this period.</p>
        </div>
    </div>
</div>
