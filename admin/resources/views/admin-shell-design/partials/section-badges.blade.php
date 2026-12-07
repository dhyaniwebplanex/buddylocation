@php
    $allBadgeStatuses = [
        'booked', 'confirmed', 'rescheduled', 'visited', 'completed', 'active', 'pending',
        'missed', 'escalated', 'cancelled', 'discontinued', 'failed', 'in_progress', 'no-appointment', 'unknown',
    ];
    $statusLabels = [
        'booked' => 'Booked', 'confirmed' => 'Confirmed', 'rescheduled' => 'Rescheduled', 'visited' => 'Visited',
        'completed' => 'Completed', 'active' => 'Active', 'pending' => 'Pending', 'missed' => 'Missed',
        'escalated' => 'Escalated', 'cancelled' => 'Cancelled', 'discontinued' => 'Discontinued', 'failed' => 'Failed',
        'in_progress' => 'In Progress', 'no-appointment' => 'No Appointment', 'unknown' => 'Unknown',
    ];
    $appointmentOptions = ['booked', 'confirmed', 'rescheduled', 'visited', 'cancelled', 'missed'];
    $followupOptions = ['pending', 'booked', 'visited', 'missed', 'discontinued'];
    $previewChannels = [
        'voice' => 'Voice', 'whatsapp' => 'WhatsApp', 'ui' => 'UI', 'campaign' => 'Campaign',
    ];
@endphp

<section class="kit-section" id="badges">
    <h2 class="kit-section-title">Badges</h2>
    <p class="kit-section-sub">Status pills and inline status updates. Default size is large (Buddy override — use LG everywhere).</p>

    <div class="kit-card">
        <h3 class="kit-card-title">Status Action Dropdown</h3>
        <p class="kit-card-sub">Inline table status update (<code>StatusSelect</code>). Field tint and option colours (dot + text) follow the status.</p>
        <div style="overflow-x: auto;">
            <table class="ds-badge-demo-table">
                <thead>
                    <tr>
                        <th>Context</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ds-cell-muted" style="font-weight: 600; color: var(--ink-800);">Appointment</td>
                        <td>
                            <div class="ds-status-select" data-status-select data-value="cancelled" data-options="{{ implode(',', $appointmentOptions) }}"></div>
                        </td>
                        <td class="ds-cell-muted">Open the menu — each option keeps a colour dot and matching text.</td>
                    </tr>
                    <tr>
                        <td class="ds-cell-muted" style="font-weight: 600; color: var(--ink-800);">Follow-Up</td>
                        <td>
                            <div class="ds-status-select" data-status-select data-value="pending" data-options="{{ implode(',', $followupOptions) }}"></div>
                        </td>
                        <td class="ds-cell-muted">Same control with follow-up status options.</td>
                    </tr>
                    <tr>
                        <td class="ds-cell-muted" style="font-weight: 600; color: var(--ink-800);">Disabled</td>
                        <td>
                            <div class="ds-status-select" data-status-select data-value="visited" data-options="{{ implode(',', $appointmentOptions) }}" data-disabled="true"></div>
                        </td>
                        <td class="ds-cell-muted">While a save is in progress.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Status Badges</h3>
        <div class="ds-badge-row">
            @foreach ($allBadgeStatuses as $status)
                <span class="ds-badge ds-badge-lg ds-status-{{ $status }}">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
            @endforeach
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Tone Badges</h3>
        <p class="kit-card-sub">Semantic tones for statuses not keyed by name — default size is large.</p>
        <div class="ds-badge-row">
            <span class="ds-badge ds-badge-lg ds-badge-neutral">Archived</span>
            <span class="ds-badge ds-badge-lg ds-badge-success">Active</span>
            <span class="ds-badge ds-badge-lg ds-badge-warning">Trial</span>
            <span class="ds-badge ds-badge-lg ds-badge-danger">Suspended</span>
            <span class="ds-badge ds-badge-lg ds-badge-info">Pending</span>
            <span class="ds-badge ds-badge-lg ds-badge-accent">Featured</span>
            <span class="ds-badge ds-badge-lg ds-badge-warning"><i class="fa-regular fa-clock" aria-hidden="true"></i> Expiring</span>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Channel Badges</h3>
        <div class="ds-badge-row">
            @foreach ($previewChannels as $key => $label)
                <span class="ds-badge ds-badge-lg ds-channel-{{ $key }}">{{ $label }}</span>
            @endforeach
            <span class="ds-badge-muted" aria-hidden="true">—</span>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Sizes</h3>
        <p class="kit-card-sub">Small / Medium / Large (default) — use large everywhere unless dense chrome needs sm.</p>
        @foreach (['sm', 'md', 'lg'] as $size)
            <div class="ds-badge-size-row">
                <span class="ds-badge-size-label">{{ $size }}</span>
                <span class="ds-badge ds-badge-{{ $size }} ds-status-booked">Booked</span>
                <span class="ds-badge ds-badge-{{ $size }} ds-status-visited">Visited</span>
                <span class="ds-badge ds-badge-{{ $size }} ds-badge-warning"><i class="fa-regular fa-clock" aria-hidden="true"></i> Expiring</span>
                <span class="ds-badge ds-badge-{{ $size }} ds-channel-whatsapp">WhatsApp</span>
            </div>
        @endforeach
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Buddy enquiry statuses</h3>
        <div class="ds-badge-row">
            <span class="ds-badge ds-badge-lg ds-badge-accent">New</span>
            <span class="ds-badge ds-badge-lg ds-badge-info">Active</span>
            <span class="ds-badge ds-badge-lg ds-badge-success">Closed</span>
            <span class="ds-badge ds-badge-lg ds-badge-warning">Follow-up</span>
            <span class="ds-badge ds-badge-lg ds-badge-danger">Lost</span>
        </div>
    </div>
</section>
