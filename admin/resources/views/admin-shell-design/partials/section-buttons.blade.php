<section class="kit-section" id="buttons">
    <h2 class="kit-section-title">Buttons</h2>
    <p class="kit-section-sub">Primary glow on md/lg (off on hover), secondary soft elevation, semantic fills, ghost/link. Sizes sm/md/lg — sm never glows.</p>

    <div class="kit-card">
        <h3 class="kit-card-title">Variant × size</h3>
        <div class="ds-btn-matrix">
            @foreach ([
                'primary' => 'primary',
                'secondary' => 'outline',
                'success' => 'success',
                'danger' => 'danger',
                'ghost' => 'ghost',
            ] as $label => $variantClass)
                <div class="ds-btn-row">
                    <span class="ds-btn-row-label">{{ $label }}</span>
                    @foreach (['sm','md','lg'] as $size)
                        <button type="button" class="ds-btn ds-btn-{{ $variantClass }} ds-btn-{{ $size }}">{{ ucfirst($label) }} {{ strtoupper($size) }}</button>
                    @endforeach
                </div>
            @endforeach
            <div class="ds-btn-row">
                <span class="ds-btn-row-label">link</span>
                <button type="button" class="ds-btn ds-btn-link">Link action</button>
            </div>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Icons And States</h3>
        <p class="kit-card-sub">Large CTAs with coloured halo (primary / danger / success) and soft elevation on secondary.</p>
        <div class="ds-btn-row ds-btn-row-states">
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg"><i class="fa-solid fa-plus"></i> Add Enquiry</button>
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg"><i class="fa-solid fa-download"></i> Export</button>
            <button type="button" class="ds-btn ds-btn-ghost ds-btn-lg">Continue <i class="fa-solid fa-arrow-right"></i></button>
            <button type="button" class="ds-btn ds-btn-danger ds-btn-lg"><i class="fa-solid fa-trash"></i> Delete</button>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" disabled>Disabled</button>
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" disabled>Disabled</button>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg is-loading" disabled><span class="ds-spinner" aria-hidden="true"></span> Saving…</button>
            <button type="button" class="ds-btn ds-btn-success ds-btn-lg is-loading" disabled><span class="ds-spinner" aria-hidden="true"></span> Saving…</button>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Icon Buttons And Menus</h3>
        <p class="kit-card-sub">Coloured by action, same-colour halo on hover</p>
        <div class="ds-icon-btn-demo">
            {{-- fa-solid on interactive controls (Rainstream DS / live admin); fa-regular only on small badge adornments elsewhere. --}}
            @php
                $iconActions = [
                    ['label' => 'View', 'icon' => 'fa-solid fa-eye', 'tone' => 'info'],
                    ['label' => 'Edit', 'icon' => 'fa-solid fa-pen', 'tone' => 'success'],
                    ['label' => 'Call', 'icon' => 'fa-solid fa-phone', 'tone' => 'accent'],
                    ['label' => 'Archive', 'icon' => 'fa-solid fa-box-archive', 'tone' => 'warning'],
                    ['label' => 'Delete', 'icon' => 'fa-solid fa-trash', 'tone' => 'danger'],
                    ['label' => 'Block', 'icon' => 'fa-solid fa-ban', 'tone' => 'neutral'],
                ];
            @endphp
            @foreach ($iconActions as $action)
                <div class="ds-icon-btn-stack">
                    <button type="button" class="ds-icon-btn ds-icon-btn-md ds-icon-btn-{{ $action['tone'] }}" title="{{ $action['label'] }}" aria-label="{{ $action['label'] }}">
                        <span class="ds-icon-glyph" aria-hidden="true"><i class="{{ $action['icon'] }}"></i></span>
                    </button>
                    <span class="ds-icon-btn-label">{{ $action['label'] }}</span>
                </div>
            @endforeach
            <div class="ds-icon-btn-stack">
                <button type="button" class="ds-icon-btn ds-icon-btn-md ds-icon-btn-danger" title="Delete" aria-label="Delete" disabled>
                    <span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-trash"></i></span>
                </button>
                <span class="ds-icon-btn-label">Disabled</span>
            </div>
            <div class="ds-icon-btn-stack">
                <button type="button" class="ds-icon-btn ds-icon-btn-sm ds-icon-btn-success" title="Edit" aria-label="Edit">
                    <span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-pen"></i></span>
                </button>
                <span class="ds-icon-btn-label">Small</span>
            </div>
            <div class="ds-icon-btn-stack">
                <div class="ds-action-menu" data-action-menu>
                    <button type="button" class="ds-icon-btn ds-icon-btn-md ds-icon-btn-neutral ds-action-menu-trigger" title="More Actions" aria-label="More Actions" aria-haspopup="menu" aria-expanded="false">
                        <span class="ds-icon-glyph" aria-hidden="true"><i class="fa-solid fa-ellipsis-vertical"></i></span>
                    </button>
                    <div class="ds-action-menu-panel" role="menu" aria-label="More Actions" hidden>
                        <button type="button" class="ds-action-menu-item" role="menuitem">
                            <span class="ds-action-menu-icon ds-icon-btn-success"><i class="fa-solid fa-pen"></i></span>
                            Edit
                        </button>
                        <button type="button" class="ds-action-menu-item" role="menuitem">
                            <span class="ds-action-menu-icon ds-icon-btn-neutral"><i class="fa-solid fa-copy"></i></span>
                            Duplicate
                        </button>
                        <button type="button" class="ds-action-menu-item" role="menuitem">
                            <span class="ds-action-menu-icon ds-icon-btn-warning"><i class="fa-solid fa-box-archive"></i></span>
                            Archive
                        </button>
                        <button type="button" class="ds-action-menu-item ds-action-menu-item-danger" role="menuitem">
                            <span class="ds-action-menu-icon ds-icon-btn-danger"><i class="fa-solid fa-trash"></i></span>
                            Delete
                        </button>
                    </div>
                </div>
                <span class="ds-icon-btn-label">Menu</span>
            </div>
        </div>
    </div>

    <div class="kit-card" id="kit-icon-reference">
        <h3 class="kit-card-title">Admin icon reference</h3>
        <p class="kit-card-sub">Copy these Font Awesome classes on real Buddy pages — same set as shell nav, tables, and CTAs.</p>
        <div class="ds-icon-gallery">
            @foreach ([
                ['Enquiries', 'fa-solid fa-briefcase'],
                ['Members', 'fa-solid fa-users'],
                ['Booking', 'fa-solid fa-calendar-check'],
                ['Transactions', 'fa-solid fa-wallet'],
                ['Agreement', 'fa-solid fa-file-lines'],
                ['Testimonials', 'fa-solid fa-star'],
                ['Dashboard', 'fa-solid fa-chart-pie'],
                ['Add', 'fa-solid fa-plus'],
                ['Export', 'fa-solid fa-download'],
                ['View row', 'fa-solid fa-eye'],
                ['Edit row', 'fa-solid fa-pen'],
                ['Delete row', 'fa-solid fa-trash'],
                ['More menu', 'fa-solid fa-ellipsis-vertical'],
                ['Search', 'fa-solid fa-magnifying-glass'],
                ['Upload', 'fa-solid fa-cloud-arrow-up'],
                ['Empty list', 'fa-solid fa-inbox'],
            ] as $ref)
                <div class="ds-icon-gallery-item">
                    <i class="{{ $ref[1] }}" aria-hidden="true"></i>
                    <span class="ds-icon-gallery-label">{{ $ref[0] }}</span>
                    <code class="ds-icon-gallery-code">{{ $ref[1] }}</code>
                </div>
            @endforeach
        </div>
    </div>
</section>
