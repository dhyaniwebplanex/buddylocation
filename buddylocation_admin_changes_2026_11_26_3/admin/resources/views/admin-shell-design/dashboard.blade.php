@php
    $navItems = [
        ['tab' => 'kit', 'label' => 'Design Kit', 'icon' => 'fa-solid fa-palette', 'active' => true],
        ['tab' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-solid fa-chart-pie'],
        ['tab' => 'enquiries', 'label' => 'Enquiries', 'icon' => 'fa-solid fa-briefcase'],
        ['tab' => 'members', 'label' => 'Members', 'icon' => 'fa-solid fa-users'],
        ['tab' => 'testimonials', 'label' => 'Testimonials', 'icon' => 'fa-solid fa-star'],
        ['tab' => 'bookings', 'label' => 'Booking', 'icon' => 'fa-solid fa-calendar-check'],
        ['tab' => 'transactions', 'label' => 'Transactions', 'icon' => 'fa-solid fa-wallet'],
        ['tab' => 'agreements', 'label' => 'Agreement', 'icon' => 'fa-solid fa-file-lines'],
    ];
    $presets = [
        ['id' => 'indigo', 'hex' => '#4F46E5'],
        ['id' => 'red', 'hex' => '#FF4842'],
        ['id' => 'blue', 'hex' => '#1890FF'],
        ['id' => 'green', 'hex' => '#00AB55'],
        ['id' => 'orange', 'hex' => '#FB8C00'],
        ['id' => 'teal', 'hex' => '#0D9488'],
    ];
@endphp

<div class="admin-shell" id="adminShell" data-mini-key="admin_shell_sample_mini">
    <div class="backdrop" id="sampleBackdrop" aria-hidden="true"></div>

    <aside class="sample-sidebar" id="sampleSidebar" aria-label="Admin navigation">
        <div class="sample-brand-row">
            <a href="#" class="sample-brand" onclick="return false;">
                <span class="sample-brand-mark" data-logo="logo-mark" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="40" height="40" fill="none" aria-hidden="true">
                        <rect x="4" y="4" width="40" height="40" rx="10" fill="currentColor" opacity="0.12"/>
                        <path fill="currentColor" d="M24 10c-6.6 0-12 5.4-12 12 0 4.4 2.4 8.2 6 10.2V36h4v-3.2c.7.1 1.3.2 2 .2s1.3-.1 2-.2V36h4v-3.8c3.6-2 6-5.8 6-10.2 0-6.6-5.4-12-12-12zm0 4c4.4 0 8 3.6 8 8s-3.6 8-8 8-8-3.6-8-8 3.6-8 8-8z"/>
                        <circle cx="24" cy="22" r="3.5" fill="currentColor"/>
                    </svg>
                </span>
                <span class="sample-brand-text">
                    <span class="sample-brand-name">Buddy Location</span>
                    <span class="sample-brand-badge">ADMIN</span>
                </span>
            </a>
            <button type="button" class="sample-collapse-btn" id="sampleCollapseBtn" title="Collapse sidebar" aria-label="Collapse sidebar">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="sample-account">
            <div class="sample-account-avatar">AD</div>
            <div class="sample-account-meta">
                <div class="sample-account-name">Admin User</div>
                <div class="sample-account-role">Buddy Location Admin</div>
            </div>
        </div>

        <nav class="sample-nav" aria-label="Primary">
            @foreach ($navItems as $item)
                <button
                    type="button"
                    class="sample-nav-item{{ !empty($item['active']) ? ' is-active' : '' }}"
                    data-tooltip="{{ $item['label'] }}"
                    onclick="sampleNav('{{ $item['tab'] }}', this)"
                >
                    <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
                    <span class="sample-nav-label">{{ $item['label'] }}</span>
                </button>
            @endforeach
        </nav>

        <div class="sample-sidebar-footer">
            <button type="button" class="sample-nav-item" data-tooltip="Settings" onclick="sampleNav('settings', this)">
                <i class="fa-solid fa-gear" aria-hidden="true"></i>
                <span class="sample-nav-label">Settings</span>
            </button>
            <button type="button" class="sample-nav-item" id="sampleLogoutBtn" data-tooltip="Logout">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span class="sample-nav-label">Logout</span>
            </button>
        </div>
    </aside>

    <div class="sample-main">
        <header class="sample-topbar">
            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <button type="button" class="sample-icon-btn sample-menu-btn" id="sampleMenuBtn" aria-label="Open menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="sample-topbar-titles">
                    <h1 class="sample-topbar-title" id="adminShellTopbarTitle">Design Kit</h1>
                    <p class="sample-topbar-subtitle" id="adminShellTopbarSubtitle">Theme, building blocks, and page templates (sample only)</p>
                </div>
            </div>
            <div class="sample-topbar-actions">
                <div class="sample-theme-picker" id="sampleThemePicker" role="radiogroup" aria-label="Brand accent" data-accent-storage="admin_shell_sample_accent">
                    <span class="sample-theme-picker-label">Theme</span>
                    <div class="sample-theme-swatches">
                        @foreach ($presets as $p)
                            <button
                                type="button"
                                class="sample-theme-swatch{{ $p['id'] === 'indigo' ? ' is-selected' : '' }}"
                                style="background:{{ $p['hex'] }}"
                                data-accent-hex="{{ $p['hex'] }}"
                                role="radio"
                                aria-checked="{{ $p['id'] === 'indigo' ? 'true' : 'false' }}"
                                title="{{ ucfirst($p['id']) }}"
                                aria-label="{{ ucfirst($p['id']) }} accent"
                            ></button>
                        @endforeach
                        <label
                            class="sample-theme-custom"
                            id="sampleAccentCustomWrap"
                            title="Custom Colour"
                            style="background: conic-gradient(red, yellow, lime, cyan, blue, magenta, red)"
                        >
                            <span class="sr-only">Custom Colour</span>
                            <input type="color" id="sampleAccentCustom" value="#4F46E5" aria-label="Custom Colour">
                        </label>
                    </div>
                </div>
                <button type="button" class="sample-icon-btn" id="sampleThemeBtn" title="Toggle light/dark" aria-label="Toggle light/dark">
                    <i class="fa-solid fa-moon"></i>
                </button>
            </div>
        </header>

        <main class="sample-content">
            {{-- Design Preview–style kit (default) --}}
            <section class="sample-panel is-active" data-panel="kit" id="panel-kit">
                @include('admin-shell-design.partials.kit-nav')
                @include('admin-shell-design.partials.section-assembled')
                @include('admin-shell-design.partials.section-theme')
                @include('admin-shell-design.partials.section-buttons')
                @include('admin-shell-design.partials.section-forms')
                @include('admin-shell-design.partials.section-badges')
                @include('admin-shell-design.partials.section-navigation')
                @include('admin-shell-design.partials.section-data-display')
                @include('admin-shell-design.partials.section-feedback')
                @include('admin-shell-design.partials.section-filters')
                @include('admin-shell-design.partials.section-table')
                @include('admin-shell-design.partials.section-templates')
                @include('admin-shell-design.partials.section-form-page')
                @include('admin-shell-design.partials.section-responsive')
            </section>

            <section class="sample-panel" data-panel="dashboard" id="panel-dashboard">
                @include('admin-shell-design.partials.block-dashboard', ['donutSuffix' => 'main'])
            </section>

            <section class="sample-panel" data-panel="enquiries" id="panel-enquiries">
                <div class="kit-card">
                    <div class="ds-list-header">
                        <div>
                            <h2>Enquiries</h2>
                            <p>List template stub — full interactive demo in Design Kit → Data Table</p>
                        </div>
                        <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" id="kitJumpTableBtn"><i class="fa-solid fa-table"></i> Open table demo</button>
                    </div>
                </div>
            </section>

            @foreach (['members' => 'Members', 'testimonials' => 'Testimonials', 'bookings' => 'Booking', 'transactions' => 'Transactions', 'agreements' => 'Agreement', 'settings' => 'Settings'] as $key => $label)
                <section class="sample-panel" data-panel="{{ $key }}" id="panel-{{ $key }}">
                    <div class="placeholder-card">
                        <p>{{ $label }} sample panel — building blocks live in Design Kit.</p>
                    </div>
                </section>
            @endforeach
        </main>
    </div>
</div>
