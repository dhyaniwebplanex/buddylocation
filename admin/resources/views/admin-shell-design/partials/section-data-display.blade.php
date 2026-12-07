<section class="kit-section" id="data-display">
    <h2 class="kit-section-title">Data display</h2>
    <p class="kit-section-sub">KPI tiles, charts, avatars, and skeleton placeholders (no spinners).</p>

    @include('admin-shell-design.partials.block-dashboard', ['donutSuffix' => 'display'])

    <div class="ds-display-grid">
        <div class="kit-card">
            <h3 class="kit-card-title">Avatars</h3>
            <p class="kit-card-sub">Initials fallback in each size.</p>
            @php
                $names = ['Priya Sharma', 'Arjun Mehta', 'Neha Patel', 'Rahul Verma', 'Sana Khan'];
            @endphp
            @foreach (['sm' => 28, 'md' => 36] as $size => $px)
                <div class="ds-avatar-row">
                    <span class="ds-avatar-size-label">{{ $size }}</span>
                    <div class="ds-avatar-row-inner">
                        @foreach ($names as $name)
                            @php
                                $parts = preg_split('/\s+/', trim($name));
                                $ini = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
                            @endphp
                            <span class="ds-avatar ds-avatar-{{ $size }}" title="{{ $name }}" aria-label="{{ $name }}">{{ $ini }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <div class="kit-card">
            <h3 class="kit-card-title">Skeletons</h3>
            <p class="kit-card-sub">The only loading state — placeholders shaped like the content.</p>
            <div class="ds-skeleton-demo">
                <div class="ds-skeleton-row">
                    <span class="ds-skeleton-label">text</span>
                    <div class="ds-skeleton-body">
                        <div class="ds-skel ds-skel-text"></div>
                        <div class="ds-skel ds-skel-text ds-skel-text-short"></div>
                    </div>
                </div>
                <div class="ds-skeleton-row">
                    <span class="ds-skeleton-label">row</span>
                    <div class="ds-skeleton-body"><div class="ds-skel ds-skel-row"></div></div>
                </div>
                <div class="ds-skeleton-row">
                    <span class="ds-skeleton-label">card</span>
                    <div class="ds-skeleton-body"><div class="ds-skel ds-skel-card"></div></div>
                </div>
                <div class="ds-skeleton-row">
                    <span class="ds-skeleton-label">avatar</span>
                    <div class="ds-skeleton-body"><div class="ds-skel ds-skel-avatar"></div></div>
                </div>
                <div class="ds-skeleton-row">
                    <span class="ds-skeleton-label">chip</span>
                    <div class="ds-skeleton-body"><div class="ds-skel ds-skel-chip"></div></div>
                </div>
            </div>
        </div>
    </div>
</section>
