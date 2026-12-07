<section class="kit-section" id="navigation">
    <h2 class="kit-section-title">Navigation</h2>
    <p class="kit-section-sub">Tabs, segmented toggles, settings-style side nav, and page headers.</p>

    <div class="kit-card">
        <h3 class="kit-card-title">Tabs</h3>
        <p class="kit-card-sub">Underline tabs with counts — default for switching a page's views.</p>
        <div class="ds-tabs" data-kit-tabs role="tablist" aria-label="Customer status">
            @foreach ([['all','All',25],['booked','Booked',5],['visited','Visited',4],['missed','Missed',4]] as $tab)
                <button
                    type="button"
                    class="ds-tab{{ $tab[0] === 'all' ? ' is-active' : '' }}"
                    role="tab"
                    data-tab-id="{{ $tab[0] }}"
                    aria-selected="{{ $tab[0] === 'all' ? 'true' : 'false' }}"
                >
                    {{ $tab[1] }}
                    <span class="ds-tab-count">{{ $tab[2] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Segmented toggle</h3>
        <p class="kit-card-sub">Small in-card toggles (medium and small sizes).</p>
        <div class="ds-segmented ds-segmented-md" data-kit-segmented="md" role="radiogroup" aria-label="Customer status segmented">
            @foreach ([['all','All',25],['booked','Booked',5],['visited','Visited',4],['missed','Missed',4]] as $tab)
                <button type="button" class="ds-segmented-btn{{ $tab[0] === 'all' ? ' is-active' : '' }}" role="radio" data-seg-id="{{ $tab[0] }}" aria-checked="{{ $tab[0] === 'all' ? 'true' : 'false' }}">
                    {{ $tab[1] }}<span class="ds-seg-count">({{ $tab[2] }})</span>
                </button>
            @endforeach
        </div>
        <div class="ds-segmented ds-segmented-sm" data-kit-segmented="sm" role="radiogroup" aria-label="Customer status segmented small" style="margin-top:12px">
            @foreach ([['all','All',25],['booked','Booked',5],['visited','Visited',4],['missed','Missed',4]] as $tab)
                <button type="button" class="ds-segmented-btn{{ $tab[0] === 'all' ? ' is-active' : '' }}" role="radio" data-seg-id="{{ $tab[0] }}" aria-checked="{{ $tab[0] === 'all' ? 'true' : 'false' }}">
                    {{ $tab[1] }}<span class="ds-seg-count">({{ $tab[2] }})</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="ds-nav-demo-grid">
        <div class="kit-card">
            <h3 class="kit-card-title">Side navigation</h3>
            <p class="kit-card-sub">Settings-style grouped nav with an active item.</p>
            <nav class="ds-sidenav" aria-label="Settings">
                <p class="ds-sidenav-group">Account</p>
                <button type="button" class="ds-sidenav-item is-active" aria-current="page"><i class="fa-solid fa-user" aria-hidden="true"></i> Profile</button>
                <button type="button" class="ds-sidenav-item"><i class="fa-solid fa-bell" aria-hidden="true"></i> Notifications</button>
                <p class="ds-sidenav-group">Workspace</p>
                <button type="button" class="ds-sidenav-item"><i class="fa-solid fa-building" aria-hidden="true"></i> Business</button>
                <button type="button" class="ds-sidenav-item"><i class="fa-solid fa-users" aria-hidden="true"></i> Team</button>
            </nav>
        </div>
        <div class="kit-card">
            <h3 class="kit-card-title">Page header</h3>
            <p class="kit-card-sub">Breadcrumb and back-link variants.</p>
            <div class="ds-page-header-demo">
                <header class="ds-page-header">
                    <nav class="ds-breadcrumb" aria-label="Breadcrumb">
                        <a href="#navigation">Customers</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Aarav Patel</span>
                    </nav>
                    <h2 class="ds-page-header-title">Aarav Patel</h2>
                    <p class="ds-page-header-sub">Customer since March 2025</p>
                </header>
                <header class="ds-page-header">
                    <a class="ds-page-back" href="#navigation"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to customers</a>
                    <h2 class="ds-page-header-title">Edit customer</h2>
                </header>
            </div>
        </div>
    </div>
</section>
