{{-- AppShell OPEN (sidebar + topbar + content start). Close with admin-shell-close. --}}
{{-- Used by admin.index and member dashboard. --}}
@php
    $badge = $badge ?? 'Admin';
    $badgeId = $badgeId ?? 'adminShellBrandBadge';
    $logoHref = $logoHref ?? (($appBase ?? '') . '/');
    $logoTarget = $logoTarget ?? null;
    $logoOnclick = $logoOnclick ?? null;
    $logoAriaLabel = $logoAriaLabel ?? 'Go to Dashboard';
    $logoSrc = $logoSrc ?? (($appBase ?? '') . '/assets/images/logo/admin-logo-mark.svg');
    $logoAlt = $logoAlt ?? 'Buddy Location Logo';
    $topbarTitle = $topbarTitle ?? 'Dashboard';
    $topbarSubtitle = $topbarSubtitle ?? '';
    $topbarBadgeId = $topbarBadgeId ?? 'adminShellTopbarBadge';
    $logoutId = $logoutId ?? 'logoutBtn';
    $logoutOnclick = $logoutOnclick ?? null;
    $showSettings = $showSettings ?? true;
    $showTheme = $showTheme ?? true;
    $showClock = $showClock ?? false;
    $showUserChip = $showUserChip ?? false;
    $showFooterUserChip = $showFooterUserChip ?? false;
    $userChipId = $userChipId ?? 'headerUserChip';
    $userChipOnclick = $userChipOnclick ?? null;
    $userChipNameId = $userChipNameId ?? 'headerUserChipName';
    $userChipAvatarId = $userChipAvatarId ?? 'headerUserChipAvatar';
    $userChipName = $userChipName ?? 'Member';
    $userChipInitial = $userChipInitial ?? '?';
    $navItems = $navItems ?? [];
    $staticMode = !empty($staticMode);
    $miniKey = $miniKey ?? 'admin_shell_mini';
    $navAriaLabel = $navAriaLabel ?? 'Admin navigation';
    $topbarActionsHtml = $topbarActionsHtml ?? '';
@endphp
<div class="admin-shell" id="adminShell" data-mini-key="{{ $miniKey }}">
    <div class="admin-shell-backdrop" id="adminShellBackdrop" onclick="typeof closeAdminShellNav === 'function' && closeAdminShellNav()"></div>

    <aside class="admin-shell-sidebar" id="adminShellSidebar" aria-label="{{ $navAriaLabel }}">
        <div class="admin-shell-brand-row">
            <a href="{{ $logoHref }}"
               @if($logoTarget) target="{{ $logoTarget }}" @endif
               class="admin-shell-brand"
               aria-label="{{ $logoAriaLabel }}"
               @if($logoOnclick) onclick="{!! $logoOnclick !!}" @endif>
                <img src="{{ $logoSrc }}" alt="" width="40" height="40" decoding="async" aria-hidden="true">
                <span class="admin-shell-brand-text">
                    <span class="admin-shell-brand-name">Buddy Location</span>
                    <span class="admin-shell-brand-badge" id="{{ $badgeId }}">{{ $badge }}</span>
                </span>
            </a>
            <button type="button"
                    class="admin-shell-collapse-btn"
                    id="adminShellCollapseBtn"
                    title="Collapse sidebar"
                    aria-label="Collapse sidebar">
                <span class="admin-shell-collapse-icon admin-shell-collapse-icon-left" aria-hidden="true">@include('admin-shell-design.partials.sample-nav-icon', ['name' => 'chevrons-left'])</span>
                <span class="admin-shell-collapse-icon admin-shell-collapse-icon-right" aria-hidden="true">@include('admin-shell-design.partials.sample-nav-icon', ['name' => 'chevrons-right'])</span>
            </button>
        </div>

        <nav class="admin-shell-nav" id="adminShellNav">
            @foreach($navItems as $item)
                @if(!empty($item['dividerBefore']))
                    <div class="admin-shell-nav-divider" role="separator" aria-hidden="true"></div>
                @endif
                <button type="button"
                        class="admin-shell-nav-item{{ !empty($item['active']) ? ' active' : '' }}"
                        data-tab="{{ $item['tab'] ?? '' }}"
                        @if(!empty($item['dataRoute'])) data-route="{{ $item['dataRoute'] }}" @endif
                        data-tooltip="{{ $item['label'] ?? '' }}"
                        @if(!empty($item['onclick'])) onclick="{{ $item['onclick'] }}" @endif>
                    @if(!empty($item['icon']))
                        @include('admin-shell-design.partials.sample-nav-icon', ['name' => $item['icon']])
                    @endif
                    <span class="admin-shell-nav-label">{{ $item['label'] ?? '' }}@if(in_array($item['tab'] ?? '', ['enquiries', 'bookings'], true))<span class="admin-shell-nav-circle is-zero" data-circle-count="{{ $item['tab'] }}">0</span>@endif</span>
                    @if(!empty($item['badge']))
                    <span class="admin-shell-nav-count" data-new-count="{{ $item['badge'] }}" hidden>0</span>
                @endif
            </button>
        @endforeach
        </nav>

        <div class="admin-shell-sidebar-footer">
            @if($showFooterUserChip)
                <button type="button"
                        class="admin-shell-nav-item admin-shell-footer-user-chip"
                        id="{{ $userChipId }}"
                        data-tooltip="{{ $userChipName }}"
                        @if($userChipOnclick) onclick="{{ $userChipOnclick }}" @endif
                        aria-label="Open profile">
                    <span class="header-user-chip-avatar admin-shell-footer-avatar" id="{{ $userChipAvatarId }}">{{ $userChipInitial }}</span>
                    <span class="admin-shell-nav-label header-user-chip-name" id="{{ $userChipNameId }}">{{ $userChipName }}</span>
                </button>
            @endif
            @if($showSettings)
                <button type="button"
                        class="admin-shell-nav-item"
                        id="settingsBtn"
                        data-tooltip="Settings"
                        @if(!$staticMode) onclick="openSettingsPage()" @endif>
                    @include('admin-shell-design.partials.sample-nav-icon', ['name' => 'settings'])
                    <span class="admin-shell-nav-label">Settings</span>
                </button>
            @endif
            <button type="button"
                    class="admin-shell-nav-item"
                    id="{{ $logoutId }}"
                    data-tooltip="Logout"
                    @if($logoutOnclick) onclick="{{ $logoutOnclick }}"
                    @elseif($staticMode) onclick="alert('Sample only — logout not wired')"
                    @endif>
                @include('admin-shell-design.partials.sample-nav-icon', ['name' => 'log-out'])
                <span class="admin-shell-nav-label">Logout</span>
            </button>
        </div>
    </aside>

    <div class="admin-shell-main">
        <header class="admin-shell-topbar" id="adminShellTopbar">
            <div class="admin-shell-topbar-left">
                <button type="button"
                        class="admin-shell-menu-btn"
                        id="adminShellMenuBtn"
                        aria-label="Toggle navigation"
                        aria-controls="adminShellSidebar"
                        aria-expanded="false"
                        onclick="typeof toggleAdminShellNav === 'function' && toggleAdminShellNav()">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
                <div class="admin-shell-topbar-titles">
                    <div class="admin-shell-topbar-title-row">
                        <h1 class="admin-shell-topbar-title" id="adminShellTopbarTitle">{{ $topbarTitle }}</h1>
                        <span class="entries-badge admin-shell-topbar-badge" id="{{ $topbarBadgeId }}" aria-live="polite" hidden></span>
                    </div>
                    @if($topbarSubtitle !== '')
                        <p class="admin-shell-topbar-subtitle" id="adminShellTopbarSubtitle">{{ $topbarSubtitle }}</p>
                    @else
                        <p class="admin-shell-topbar-subtitle" id="adminShellTopbarSubtitle" hidden></p>
                    @endif
                </div>
            </div>
            @if($showTheme || $showClock || $showUserChip || $topbarActionsHtml !== '')
                <div class="admin-shell-topbar-actions" id="adminShellTopbarActions">
                    @if($topbarActionsHtml !== '')
                        {!! $topbarActionsHtml !!}
                    @endif
                    @if($showClock)
                        <div class="admin-shell-topbar-clock clock">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                            <span id="liveClock">-- --- ----, --:-- --</span>
                        </div>
                    @endif
                    @if($showUserChip)
                        <button type="button"
                                class="header-user-chip admin-shell-user-chip"
                                id="{{ $userChipId }}"
                                @if($userChipOnclick) onclick="{{ $userChipOnclick }}" @endif
                                aria-label="Open profile">
                            <span class="header-user-chip-avatar" id="{{ $userChipAvatarId }}">{{ $userChipInitial }}</span>
                            <span class="header-user-chip-name" id="{{ $userChipNameId }}">{{ $userChipName }}</span>
                        </button>
                    @endif
                    @if($showTheme)
                        <button type="button"
                                id="themeToggleBtn"
                                class="btn-logout"
                                onclick="typeof toggleTheme === 'function' ? toggleTheme() : (function(){ var t=document.documentElement.getAttribute('data-theme')==='dark'?'light':'dark'; document.documentElement.setAttribute('data-theme',t); document.body.setAttribute('data-theme',t); try{localStorage.setItem('admin_theme',t)}catch(e){} var s=document.querySelector('#themeToggleBtn span'); if(s) s.textContent=t==='dark'?'Light':'Theme'; })()">
                            <i class="fa-solid fa-moon" aria-hidden="true"></i>
                            <span>Theme</span>
                        </button>
                    @endif
                </div>
            @endif
        </header>

        <div class="admin-shell-content admin-content" id="adminShellContent">
