<section class="kit-section" id="responsive">
    <h2 class="kit-section-title">Responsive</h2>
    <p class="kit-section-sub">Breakpoints and mobile-first layout guidance.</p>

    <div class="ds-alert ds-alert-info">
        <div>
            <strong>Design mobile first</strong>
            <p style="margin:6px 0 0;font-size:13px">Start from a single column, add columns at sm / lg, keep tables horizontally scrollable and toolbars wrapping. Resize the window to see the grid below reflow.</p>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Active breakpoint</h3>
        <div class="ds-bp-list">
            <p class="ds-bp-line ds-bp-base"><span class="ds-applied-pill">Base</span> Under 640px</p>
            <p class="ds-bp-line ds-bp-sm"><span class="ds-applied-pill">SM</span> 640px and up</p>
            <p class="ds-bp-line ds-bp-md"><span class="ds-applied-pill">MD</span> 768px and up</p>
            <p class="ds-bp-line ds-bp-lg"><span class="ds-applied-pill">LG</span> 1024px and up</p>
            <p class="ds-bp-line ds-bp-xl"><span class="ds-applied-pill">XL</span> 1280px and up</p>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Responsive grid</h3>
        <p class="kit-card-sub">1 column, 2 from sm, 4 from lg.</p>
        <div class="ds-responsive-grid">
            @foreach ([1 => 'Under 640px', 2 => '640px and up', 3 => '768px and up', 4 => '1024px and up'] as $n => $detail)
                <div class="ds-responsive-grid-cell">
                    <p class="ds-responsive-grid-num">{{ $n }}</p>
                    <p class="ds-responsive-grid-detail">{{ $detail }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
