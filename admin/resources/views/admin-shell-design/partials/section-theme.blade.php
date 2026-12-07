<section class="kit-section" id="theme">
    <h2 class="kit-section-title">Theme</h2>
    <p class="kit-section-sub">Ink neutrals, live brand accent ramp, semantic colours, radius and shadows. ThemePicker in the topbar drives --accent-* / --brand*.</p>

    <div class="kit-card">
        <h3 class="kit-card-title">Ink Neutrals</h3>
        <div class="kit-swatch-row">
            @foreach ([['ink-100','#F9FAFB'],['ink-200','#F4F6F8'],['ink-300','#DFE3E8'],['ink-500','#919EAB'],['ink-600','#637381'],['ink-700','#454F5B'],['ink-800','#212B36']] as $s)
                <div class="kit-swatch">
                    <div class="kit-swatch-chip" style="background:{{ $s[1] }}"></div>
                    <div class="kit-swatch-meta">{{ $s[0] }}<br>{{ $s[1] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Brand Accent (live)</h3>
        <div class="kit-swatch-row" id="kitBrandSwatches">
            @foreach ([50,100,200,300,400,500,600,700,800,900] as $step)
                <div class="kit-swatch">
                    <div class="kit-swatch-chip" style="background:rgb(var(--accent-{{ $step }}))"></div>
                    <div class="kit-swatch-meta">brand-{{ $step }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Semantic</h3>
        <div class="kit-swatch-row">
            <div class="kit-swatch"><div class="kit-swatch-chip" style="background:var(--success)"></div><div class="kit-swatch-meta">success</div></div>
            <div class="kit-swatch"><div class="kit-swatch-chip" style="background:var(--warning)"></div><div class="kit-swatch-meta">warning</div></div>
            <div class="kit-swatch"><div class="kit-swatch-chip" style="background:var(--danger)"></div><div class="kit-swatch-meta">danger</div></div>
            <div class="kit-swatch"><div class="kit-swatch-chip" style="background:var(--info)"></div><div class="kit-swatch-meta">info</div></div>
        </div>
    </div>

    <div class="kit-card" data-kit-theme="typography-scale">
        <h3 class="kit-card-title">Typography Scale</h3>
        <dl class="kit-type-scale">
            <div class="kit-type-scale-row">
                <dt>Page Title</dt>
                <dd class="kit-type-page-title">Customers</dd>
            </div>
            <div class="kit-type-scale-row">
                <dt>Section Title</dt>
                <dd class="kit-type-section-title">Recent Activity</dd>
            </div>
            <div class="kit-type-scale-row">
                <dt>Body</dt>
                <dd class="kit-type-body">Your assistant answered 86 calls today.</dd>
            </div>
            <div class="kit-type-scale-row">
                <dt>Caption</dt>
                <dd class="kit-type-caption">Updated 5 Minutes Ago</dd>
            </div>
        </dl>
    </div>

    <div class="kit-theme-duo">
        <div class="kit-card" data-kit-theme="radius">
            <h3 class="kit-card-title">Radius</h3>
            <div class="kit-radius-row">
                <div class="kit-radius-item">
                    <div class="kit-radius-swatch kit-radius-control" aria-hidden="true"></div>
                    <p class="kit-radius-label">Control 8px</p>
                </div>
                <div class="kit-radius-item">
                    <div class="kit-radius-swatch kit-radius-card" aria-hidden="true"></div>
                    <p class="kit-radius-label">Card 16px</p>
                </div>
                <div class="kit-radius-item">
                    <div class="kit-radius-swatch kit-radius-full" aria-hidden="true"></div>
                    <p class="kit-radius-label">Full</p>
                </div>
            </div>
        </div>

        <div class="kit-card" data-kit-theme="shadows">
            <h3 class="kit-card-title">Shadows</h3>
            <div class="kit-shadow-row">
                <div class="kit-shadow-item">
                    <div class="kit-shadow-swatch kit-shadow-card" aria-hidden="true"></div>
                    <p class="kit-shadow-label">Card</p>
                </div>
                <div class="kit-shadow-item">
                    <div class="kit-shadow-swatch kit-shadow-dropdown" aria-hidden="true"></div>
                    <p class="kit-shadow-label">Dropdown</p>
                </div>
                <div class="kit-shadow-item">
                    <div class="kit-shadow-swatch kit-shadow-dialog" aria-hidden="true"></div>
                    <p class="kit-shadow-label">Dialog</p>
                </div>
                <div class="kit-shadow-item">
                    <div class="kit-shadow-swatch kit-shadow-raised" aria-hidden="true"></div>
                    <p class="kit-shadow-label">Raised</p>
                </div>
                <div class="kit-shadow-item">
                    <div class="kit-shadow-swatch kit-shadow-brand-glow" aria-hidden="true"></div>
                    <p class="kit-shadow-label">Brand Glow</p>
                </div>
            </div>
        </div>
    </div>
</section>
