/**
 * Shared booking list row helpers (admin + member portal).
 * Expects optional formatters from the host page.
 */
(function (global) {
    'use strict';

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatComplimentaryHoursLabel(minutes) {
        const hours = Number(minutes) / 60;
        const rounded = Math.round(hours * 100) / 100;
        return `${rounded}h`;
    }

    function formatSchedule(b, formatters) {
        const fmt = formatters || {};
        const dateFmt = typeof fmt.formatDate === 'function' ? fmt.formatDate : (v) => escapeHtml(v || '—');
        const dateTimeFmt = typeof fmt.formatDateTime === 'function' ? fmt.formatDateTime : dateFmt;
        if (b.mode === 'page_usage') {
            const pages = Number(b.pages ?? 0);
            const pagesLabel = `${pages} page${pages === 1 ? '' : 's'}`;
            return `${dateFmt(b.starts_at)} <span class="meta" style="color:var(--muted-foreground);">(${escapeHtml(pagesLabel)})</span>`;
        }
        if (b.mode === 'full_day') {
            return `${dateFmt(b.starts_at)} <span class="meta" style="color:var(--muted-foreground);">(Full day)</span>`;
        }
        return `${dateTimeFmt(b.starts_at)} → ${dateTimeFmt(b.ends_at)}`;
    }

    function initials(full) {
        const parts = String(full || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return '?';
        return ((parts[0][0] || '') + (parts.length > 1 ? (parts[parts.length - 1][0] || '') : '')).toUpperCase();
    }

    /** Admin list: Design Kit name cell (avatar + primary/secondary stack). */
    function memberCellHtml(b) {
        const rawName = b.user?.name || '';
        const company = escapeHtml(rawName || '—');
        const email = escapeHtml(b.user?.email || '');
        const bookedFor = b.booked_for_name
            ? `<span class="ds-cell-secondary ds-cell-bookedfor"><i class="fa-regular fa-user ds-cell-icon" aria-hidden="true"></i>Booked for: ${escapeHtml(b.booked_for_name)}</span>`
            : '';
        return `<td class="details-col ds-col-name">
                <div class="ds-table-name-cell">
                    <div class="ds-avatar ds-avatar-md" aria-hidden="true">${escapeHtml(initials(rawName))}</div>
                    <div class="ds-table-name-stack">
                        <span class="ds-cell-primary">${company}</span>
                        ${email ? `<span class="ds-cell-secondary" title="${email}">${email}</span>` : ''}
                        ${bookedFor}
                    </div>
                </div>
            </td>`;
    }

    function bookedForCellHtml(b) {
        const name = escapeHtml(b.booked_for_name || '—');
        return `<td class="details-col"><span class="meta">${name}</span></td>`;
    }

    function statusPillHtml(status) {
        const raw = String(status || '').trim();
        if (!raw || raw === '—') {
            return `<span class="status-pill">—</span>`;
        }
        const key = raw.toLowerCase();
        const knownChip = [
            'pending', 'confirmed', 'cancelled', 'completed',
            'paid', 'refunded',
        ].includes(key);
        const knownComp = raw === 'Available' || raw === 'Exhausted';
        const cls = knownChip ? key : (knownComp ? raw : '');
        const label = knownChip
            ? key.charAt(0).toUpperCase() + key.slice(1)
            : escapeHtml(raw);
        return `<span class="status-pill${cls ? ' ' + escapeHtml(cls) : ''}">${label}</span>`;
    }

    function statusSelectHtml(b) {
        const status = String(b.status || '').toLowerCase();
        const id = Number(b.id);
        const safeStatus = escapeHtml(status);
        let options = '';
        let disabled = '';

        const allowedStatuses = [
            { val: 'pending', label: 'Pending' },
            { val: 'confirmed', label: 'Confirmed' },
            { val: 'completed', label: 'Completed' },
            { val: 'cancelled', label: 'Cancelled' },
        ];

        if (allowedStatuses.some(s => s.val === status)) {
            options = allowedStatuses.map(s =>
                `<option value="${s.val}"${s.val === status ? ' selected' : ''}>${s.label}</option>`
            ).join('');
        } else {
            const label = status ? status.charAt(0).toUpperCase() + status.slice(1) : '—';
            options = `<option value="${safeStatus}" selected>${escapeHtml(label)}</option>`;
            disabled = ' disabled';
        }

        const statusClass = ['pending', 'confirmed', 'cancelled', 'completed'].includes(status)
            ? ` status-${status}`
            : '';

        return `<td>
                <select class="booking-status-select js-ui-select${statusClass}"
                    data-booking-id="${id}"
                    data-prev="${safeStatus}"
                    data-status="${safeStatus}"
                    onchange="onBookingStatusChange(this)"${disabled}>
                    ${options}
                </select>
            </td>`;
    }

    function roomCellHtml(b, opts) {
        const options = opts || {};
        const hoursFmt = typeof options.formatComplimentaryHours === 'function'
            ? options.formatComplimentaryHours
            : formatComplimentaryHoursLabel;
        const roomName = escapeHtml(b.room?.name || '—');
        const freeMins = Number(b.complimentary_minutes ?? 0);
        const pages = Number(b.pages ?? 0);
        const freePages = Number(b.complimentary_pages ?? 0);
        let badge = '';
        if (b.room?.slug === 'conference') {
            if (freeMins > 0) {
                const freeLabel = ` · ${hoursFmt(freeMins)} free`;
                badge = ` <span class="booking-comp-badge ds-badge-sm">Complimentary${escapeHtml(freeLabel)}</span>`;
            } else {
                badge = ' <span class="booking-extra-badge">Extra</span>';
            }
        } else if (b.room?.slug === 'printing') {
            if (freePages > 0) {
                const freeLabel = freePages < pages
                    ? ` · ${freePages}/${pages} free`
                    : ` · ${freePages} free`;
                badge = ` <span class="booking-comp-badge ds-badge-sm">Complimentary${escapeHtml(freeLabel)}</span>`;
                const extraPages = pages - freePages;
                if (extraPages > 0) {
                    badge += ' <span class="booking-extra-badge ds-badge-sm">Extra</span>';
                }
            } else {
                badge = ' <span class="booking-extra-badge">Extra</span>';
            }
        }
        if (options.admin) {
            const stackedBadge = badge ? badge.trimStart() : '';
            return stackedBadge
                ? `<td><div class="ds-table-name-stack ds-booking-room-stack"><span class="ds-cell-primary">${roomName}</span>${stackedBadge}</div></td>`
                : `<td><span class="ds-cell-primary">${roomName}</span></td>`;
        }
        return `<td>${roomName}${badge}</td>`;
    }

    function notesCellHtml(b, maxLen) {
        const limit = typeof maxLen === 'number' ? maxLen : 60;
        if (!b.notes) return '<td>—</td>';
        const text = String(b.notes);
        const truncated = text.length > limit ? text.substring(0, limit) + '…' : text;
        return `<td>${escapeHtml(truncated)}</td>`;
    }

    function modeCellHtml(b) {
        const mode = escapeHtml((b.mode || '').replace('_', ' '));
        return `<td style="text-transform:capitalize;">${mode || '—'}</td>`;
    }

    /** Admin list: booking mode as plain cell text (no pill/chip). */
    function adminModeCellHtml(b) {
        const mode = escapeHtml((b.mode || '').replace(/_/g, ' '));
        return `<td class="ds-cell-nowrap ds-cell-mode">${mode ? `<span class="ds-cell-mode-text">${mode}</span>` : '<span class="ds-cell-muted">—</span>'}</td>`;
    }

    function renderRow(b, opts) {
        const options = opts || {};
        const role = options.role === 'admin' ? 'admin' : 'member';
        const formatters = options.formatters || {};
        const schedule = formatSchedule(b, formatters);
        const room = roomCellHtml(b, {
            admin: role === 'admin',
            formatComplimentaryHours: options.formatComplimentaryHours || formatters.formatComplimentaryHours,
        });
        const mode = role === 'admin' ? adminModeCellHtml(b) : modeCellHtml(b);

        if (role === 'admin') {
            const isPending = String(b.status || '').toLowerCase() === 'pending';
            const who = escapeHtml(b.user?.name || 'booking');
            const acceptBtn = isPending
                ? `<button type="button" class="icon-btn accept" title="Accept / Confirm booking" aria-label="Confirm booking for ${who}" onclick="onQuickAcceptBooking(${Number(b.id)})"><i class="fa-solid fa-check"></i></button>`
                : '';
            const actions = options.actionsHtml != null
                ? options.actionsHtml
                : `<td class="ds-col-actions">
                                <div class="action-btns">
                                    ${acceptBtn}
                                    <button type="button" class="icon-btn edit" title="Edit" aria-label="Edit booking for ${who}" onclick="openBookingFormPage(${Number(b.id)})"><i class="fa-solid fa-pen"></i></button>
                                    <button type="button" class="icon-btn delete" title="Delete booking" aria-label="Delete booking for ${who}" onclick="deleteBooking(${Number(b.id)})"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>`;
            return `<tr>
                            ${memberCellHtml(b)}
                            ${room}
                            <td class="ds-cell-schedule">${schedule}</td>
                            ${mode}
                            ${statusSelectHtml(b)}
                            ${actions}
                        </tr>`;
        }

        return `<tr>
                        ${room}
                        <td>${schedule}</td>
                        ${mode}
                        <td>${statusPillHtml(b.status)}</td>
                        ${bookedForCellHtml(b)}
                        ${notesCellHtml(b)}
                    </tr>`;
    }

    global.BookingList = {
        escapeHtml,
        formatSchedule,
        memberCellHtml,
        bookedForCellHtml,
        statusPillHtml,
        statusSelectHtml,
        roomCellHtml,
        notesCellHtml,
        modeCellHtml,
        adminModeCellHtml,
        renderRow,
        formatComplimentaryHoursLabel,
    };
})(typeof window !== 'undefined' ? window : globalThis);
