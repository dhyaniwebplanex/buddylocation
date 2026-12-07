/**
 * Progressive-enhancement Design Kit date picker.
 * Keeps the native <input type="date"> for id / value (YYYY-MM-DD) / min / max / onchange.
 * Usage: UiDatePicker.enhance(input); UiDatePicker.refresh(input); UiDatePicker.enhanceAll(root);
 */
(function (global) {
    'use strict';

    const instances = new WeakMap();
    let openInstance = null;
    const valueDesc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');

    function closeOpen() {
        if (openInstance) openInstance.close();
    }

    function pad2(n) {
        return String(n).padStart(2, '0');
    }

    function dateMake(y, m0, d) {
        const date = new Date(2000, 0, 1);
        date.setFullYear(y, m0, d);
        return date;
    }

    function dateToIso(y, m0, d) {
        const date = dateMake(y, m0, d);
        return String(date.getFullYear()).padStart(4, '0') + '-' + pad2(date.getMonth() + 1) + '-' + pad2(date.getDate());
    }

    function dateFromIso(iso) {
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        if (!match) return null;
        const y = Number(match[1]);
        const m = Number(match[2]) - 1;
        const d = Number(match[3]);
        const dim = dateMake(y, m + 1, 0).getDate();
        if (m < 0 || m > 11 || d < 1 || d > dim) return null;
        return { y: y, m: m, d: d };
    }

    function dateTodayIso() {
        const now = new Date();
        return dateToIso(now.getFullYear(), now.getMonth(), now.getDate());
    }

    function formatDateDisplay(iso) {
        const p = dateFromIso(iso);
        return p ? pad2(p.d) + '/' + pad2(p.m + 1) + '/' + p.y : '';
    }

    function parseDateDisplay(text) {
        const match = /^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/.exec(String(text || '').trim());
        if (!match) return null;
        const d = Number(match[1]);
        const m = Number(match[2]) - 1;
        const y = Number(match[3]);
        const dim = dateMake(y, m + 1, 0).getDate();
        if (m < 0 || m > 11 || d < 1 || d > dim) return null;
        return dateToIso(y, m, d);
    }

    function dateMonthGrid(year, month0) {
        const lead = dateMake(year, month0, 1).getDay();
        const cells = [];
        for (let i = 0; i < 42; i++) {
            const date = dateMake(year, month0, i - lead + 1);
            cells.push({
                iso: dateToIso(date.getFullYear(), date.getMonth(), date.getDate()),
                day: date.getDate(),
                inMonth: date.getMonth() === month0,
            });
        }
        return cells;
    }

    function dateMonthLabel(year, month0) {
        return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(dateMake(year, month0, 1));
    }

    function dateMonthNames() {
        return Array.from({ length: 12 }, function (_, m) {
            return new Intl.DateTimeFormat('en-US', { month: 'short' }).format(dateMake(2024, m, 1));
        });
    }

    function dateWeekdayNames() {
        return Array.from({ length: 7 }, function (_, i) {
            return new Intl.DateTimeFormat('en-US', { weekday: 'narrow' }).format(dateMake(2023, 0, 1 + i));
        });
    }

    function dateAddMonthsIso(iso, delta) {
        const p = dateFromIso(iso);
        if (!p) return iso;
        const total = p.y * 12 + p.m + delta;
        const year = Math.floor(total / 12);
        const month = ((total % 12) + 12) % 12;
        const dim = dateMake(year, month + 1, 0).getDate();
        return dateToIso(year, month, Math.min(p.d, dim));
    }

    function isOutOfRange(iso, min, max) {
        if (min && iso < min) return true;
        if (max && iso > max) return true;
        return false;
    }

    function shouldEnhance(input) {
        if (!(input instanceof HTMLInputElement)) return false;
        if (input.type !== 'date') return false;
        if (input.dataset.uiDateSkip === '1') return false;
        if (input.closest('[data-date-picker], .ui-date-picker')) return false;
        // Admin form / filter / modal / compact table (.ds-inline-date) hosts
        return !!(
            input.closest('.ds-inline-date, .ds-field-float, .ds-float-field, .modal-field, .input-icon-wrap.date-field, .admin-form-page, .booking-form-page, .modal-overlay, .ds-list-shell')
        );
    }

    function syncFloatHost(root) {
        const field = root.closest('[data-float-field], .ds-field-float, .ds-float-field');
        if (!field) return;
        const hidden = root.querySelector('input[type="date"]');
        const filled = !!(hidden && String(hidden.value || '').trim());
        if (!field.classList.contains('ds-field-float-always') && !field.classList.contains('ds-float-field-always')) {
            field.classList.toggle('is-filled', filled);
        }
        if (typeof global.syncFloatFieldEl === 'function') {
            try { global.syncFloatFieldEl(field); } catch (e) { /* ignore */ }
        }
        if (typeof global.syncTransactionDateEmptyState === 'function' && hidden) {
            try { global.syncTransactionDateEmptyState(hidden); } catch (e) { /* ignore */ }
        }
    }

    function create(input) {
        if (!shouldEnhance(input)) return null;
        if (instances.has(input)) return instances.get(input);

        const root = document.createElement('div');
        root.className = 'ui-date-picker ds-date-picker';
        root.setAttribute('data-date-picker', '');
        root.setAttribute('data-date-picker-mounted', '1');
        // Compact table cells (.ds-inline-date) get kit chrome at a smaller control height
        const isInlineCompact = !!(input.closest('.ds-inline-date'));
        if (isInlineCompact) root.classList.add('is-compact');

        const wrap = document.createElement('div');
        wrap.className = 'ds-input-adorn-wrap';

        const display = document.createElement('input');
        display.type = 'text';
        display.className = 'ds-input ds-input-date-display';
        display.autocomplete = 'off';
        display.placeholder = 'DD/MM/YYYY';
        display.setAttribute('aria-haspopup', 'dialog');
        display.setAttribute('aria-expanded', 'false');
        if (input.id) {
            display.id = input.id + 'Display';
            const label = document.querySelector('label[for="' + CSS.escape(input.id) + '"]');
            if (label) {
                // Keep label → native id for a11y / tests; also wire click to display
                label.addEventListener('click', function (e) {
                    if (input.disabled || input.readOnly) return;
                    e.preventDefault();
                    display.focus();
                    api.open();
                });
            }
        }
        if (input.disabled) display.disabled = true;
        if (input.readOnly) display.readOnly = true;
        const aria = input.getAttribute('aria-label');
        if (aria) display.setAttribute('aria-label', aria);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'ds-input-adorn-btn ds-date-picker-btn';
        btn.tabIndex = -1;
        btn.setAttribute('aria-label', 'Open calendar');
        btn.title = 'Open calendar';
        btn.innerHTML = '<i class="fa-regular fa-calendar" aria-hidden="true"></i>';

        const panel = document.createElement('div');
        panel.className = 'ds-date-picker-panel';
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-label', 'Choose date');
        panel.hidden = true;

        const parent = input.parentNode;
        parent.insertBefore(root, input);
        root.appendChild(input);
        wrap.appendChild(display);
        wrap.appendChild(btn);
        wrap.appendChild(panel);
        root.appendChild(wrap);

        input.classList.add('ui-date-native', 'ds-date-picker-value');

        // If we were inside .input-icon-wrap.date-field, move picker to replace the wrap contents cleanly
        const iconWrap = root.parentElement;
        if (iconWrap && iconWrap.classList.contains('date-field')) {
            iconWrap.classList.add('is-ui-date-enhanced');
        }

        let draft = null;
        let monthView = false;
        let focusedIso = input.value && dateFromIso(input.value) ? input.value : dateTodayIso();
        const weekdays = dateWeekdayNames();
        const months = dateMonthNames();

        function readValue() {
            return valueDesc.get.call(input);
        }

        function writeValue(next, silent) {
            const prev = readValue();
            valueDesc.set.call(input, next || '');
            if (!silent && String(readValue()) !== String(prev)) {
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // Reflect programmatic `.value =` assignments onto the display
        Object.defineProperty(input, 'value', {
            configurable: true,
            enumerable: true,
            get: function () {
                return valueDesc.get.call(this);
            },
            set: function (v) {
                valueDesc.set.call(this, v == null ? '' : String(v));
                if (draft === null) display.value = formatDateDisplay(readValue());
                if (readValue() && dateFromIso(readValue())) focusedIso = readValue();
                syncFloatHost(root);
                if (!panel.hidden) renderPanel();
            },
        });

        function syncDisplayFromValue() {
            if (draft !== null) return;
            display.value = formatDateDisplay(readValue());
        }

        function setValueIso(next, silent) {
            if (next && isOutOfRange(next, input.min || '', input.max || '')) return;
            writeValue(next, silent);
            if (next && dateFromIso(next)) focusedIso = next;
            syncDisplayFromValue();
            syncFloatHost(root);
            if (!panel.hidden) renderPanel();
        }

        function commitDraft() {
            if (draft === null) return;
            const text = draft.trim();
            draft = null;
            if (text === '') {
                setValueIso('');
                return;
            }
            const parsed = parseDateDisplay(text);
            if (parsed !== null) setValueIso(parsed);
            else syncDisplayFromValue();
        }

        // Horizontally-scrolling tables (.ds-table-scroll) float the panel with position:fixed
        // so it is never clipped (same pattern as ui-select).
        function onFloatDismiss(e) {
            if (e && e.target && e.target.nodeType === 1 && root.contains(e.target)) return;
            closePanel();
        }

        function placeFloating() {
            const rect = display.getBoundingClientRect();
            const gap = 4;
            const spaceBelow = window.innerHeight - rect.bottom;
            const spaceAbove = rect.top;
            const dropup = spaceBelow < 280 && spaceAbove > spaceBelow;
            panel.style.position = 'fixed';
            panel.style.right = 'auto';
            panel.style.left = Math.round(rect.left) + 'px';
            panel.style.width = '296px';
            panel.style.maxWidth = 'calc(100vw - 2rem)';
            panel.style.zIndex = '200';
            if (dropup) {
                panel.style.top = 'auto';
                panel.style.bottom = Math.round(window.innerHeight - rect.top + gap) + 'px';
            } else {
                panel.style.bottom = 'auto';
                panel.style.top = Math.round(rect.bottom + gap) + 'px';
            }
            window.addEventListener('scroll', onFloatDismiss, true);
            window.addEventListener('resize', onFloatDismiss);
        }

        function clearFloating() {
            window.removeEventListener('scroll', onFloatDismiss, true);
            window.removeEventListener('resize', onFloatDismiss);
            ['position', 'left', 'right', 'top', 'bottom', 'width', 'maxWidth', 'zIndex'].forEach(function (p) {
                panel.style[p] = '';
            });
        }

        function closePanel() {
            panel.hidden = true;
            root.classList.remove('is-open');
            display.setAttribute('aria-expanded', 'false');
            monthView = false;
            clearFloating();
            if (openInstance === api) openInstance = null;
        }

        function openPanel() {
            if (input.disabled || input.readOnly || root.closest('.ds-field.is-disabled, .is-disabled')) return;
            closeOpen();
            commitDraft();
            focusedIso = readValue() && dateFromIso(readValue()) ? readValue() : dateTodayIso();
            monthView = false;
            renderPanel();
            panel.hidden = false;
            root.classList.add('is-open');
            display.setAttribute('aria-expanded', 'true');
            openInstance = api;
            if (root.closest('.ds-table-scroll')) placeFloating();
        }

        function renderPanel() {
            const focus = dateFromIso(focusedIso) || dateFromIso(dateTodayIso());
            const today = dateTodayIso();
            const selected = readValue();
            const min = input.min || '';
            const max = input.max || '';
            const y = focus.y;
            const m = focus.m;
            let html = '';
            html += '<div class="ds-date-picker-header">';
            html += '<button type="button" class="ds-date-picker-month-btn' + (monthView ? ' is-open' : '') + '" data-date-toggle-months aria-expanded="' + (monthView ? 'true' : 'false') + '">';
            html += (monthView ? String(y) : dateMonthLabel(y, m));
            html += ' <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>';
            html += '<div class="ds-date-picker-nav">';
            html += '<button type="button" class="ds-date-picker-nav-btn" data-date-nav="-1" aria-label="' + (monthView ? 'Previous year' : 'Previous month') + '"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>';
            html += '<button type="button" class="ds-date-picker-nav-btn" data-date-nav="1" aria-label="' + (monthView ? 'Next year' : 'Next month') + '"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>';
            html += '</div></div>';

            if (monthView) {
                html += '<div class="ds-date-picker-months">';
                months.forEach(function (name, month) {
                    html += '<button type="button" class="ds-date-picker-month-option' + (month === m ? ' is-selected' : '') + '" data-date-month="' + month + '" aria-pressed="' + (month === m ? 'true' : 'false') + '">' + name + '</button>';
                });
                html += '</div>';
            } else {
                html += '<div role="grid" aria-label="' + dateMonthLabel(y, m) + '">';
                html += '<div class="ds-date-picker-weekdays" role="row">';
                weekdays.forEach(function (name) {
                    html += '<span class="ds-date-picker-weekday" role="columnheader">' + name + '</span>';
                });
                html += '</div>';
                const cells = dateMonthGrid(y, m);
                for (let w = 0; w < 6; w++) {
                    html += '<div class="ds-date-picker-week" role="row">';
                    cells.slice(w * 7, w * 7 + 7).forEach(function (cell) {
                        let classes = 'ds-date-picker-day';
                        if (!cell.inMonth) classes += ' is-outside';
                        if (cell.iso === selected) classes += ' is-selected';
                        if (cell.iso === today) classes += ' is-today';
                        const disabled = isOutOfRange(cell.iso, min, max);
                        html += '<button type="button" class="' + classes + '" role="gridcell" data-date-iso="' + cell.iso + '" aria-selected="' + (cell.iso === selected ? 'true' : 'false') + '"' + (cell.iso === today ? ' aria-current="date"' : '') + (disabled ? ' disabled' : '') + '>' + cell.day + '</button>';
                    });
                    html += '</div>';
                }
                html += '</div>';
            }
            panel.innerHTML = html;
        }

        const api = {
            input: input,
            root: root,
            display: display,
            panel: panel,
            open: openPanel,
            close: closePanel,
            /** Clear value + display (fires change unless silent). Used by filter clear X. */
            clear: function (silent) {
                draft = null;
                closePanel();
                setValueIso('', !!silent);
            },
            refresh: function () {
                display.disabled = !!input.disabled;
                display.readOnly = !!input.readOnly;
                if (draft === null) syncDisplayFromValue();
                syncFloatHost(root);
                if (!panel.hidden) renderPanel();
            },
            destroy: function () {
                closePanel();
                if (valueDesc) {
                    Object.defineProperty(input, 'value', valueDesc);
                }
                parent.insertBefore(input, root);
                root.remove();
                input.classList.remove('ui-date-native', 'ds-date-picker-value');
                instances.delete(input);
            },
        };

        panel.addEventListener('mousedown', function (e) {
            e.preventDefault();
        });

        panel.addEventListener('click', function (e) {
            const toggle = e.target.closest('[data-date-toggle-months]');
            if (toggle) {
                monthView = !monthView;
                renderPanel();
                return;
            }
            const nav = e.target.closest('[data-date-nav]');
            if (nav) {
                const delta = Number(nav.getAttribute('data-date-nav')) * (monthView ? 12 : 1);
                focusedIso = dateAddMonthsIso(focusedIso, delta);
                renderPanel();
                return;
            }
            const monthOpt = e.target.closest('[data-date-month]');
            if (monthOpt) {
                const month = Number(monthOpt.getAttribute('data-date-month'));
                const fp = dateFromIso(focusedIso) || dateFromIso(dateTodayIso());
                const dim = dateMake(fp.y, month + 1, 0).getDate();
                focusedIso = dateToIso(fp.y, month, Math.min(fp.d, dim));
                monthView = false;
                renderPanel();
                return;
            }
            const dayBtn = e.target.closest('[data-date-iso]');
            if (dayBtn && !dayBtn.disabled) {
                setValueIso(dayBtn.getAttribute('data-date-iso'));
                closePanel();
                display.focus();
            }
        });

        display.addEventListener('input', function () {
            draft = display.value;
        });
        display.addEventListener('click', function () {
            openPanel();
        });
        display.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && draft !== null) {
                e.preventDefault();
                commitDraft();
            } else if (e.key === 'ArrowDown' && panel.hidden) {
                e.preventDefault();
                commitDraft();
                openPanel();
            } else if (e.key === 'Escape' && !panel.hidden) {
                e.preventDefault();
                closePanel();
            }
        });
        display.addEventListener('blur', function () {
            commitDraft();
        });

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (panel.hidden) openPanel();
            else closePanel();
            display.focus();
        });

        input.addEventListener('change', function () {
            if (draft === null) syncDisplayFromValue();
            syncFloatHost(root);
        });

        syncDisplayFromValue();
        syncFloatHost(root);
        instances.set(input, api);
        return api;
    }

    function enhance(input) {
        return create(input);
    }

    function refresh(input) {
        const api = instances.get(input);
        if (api) api.refresh();
    }

    function enhanceAll(root) {
        const scope = root || document;
        scope.querySelectorAll('input[type="date"]').forEach(function (el) {
            enhance(el);
        });
    }

    document.addEventListener('mousedown', function (e) {
        if (!openInstance) return;
        if (openInstance.root.contains(e.target)) return;
        closeOpen();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && openInstance) openInstance.close();
    });

    global.UiDatePicker = {
        enhance: enhance,
        refresh: refresh,
        enhanceAll: enhanceAll,
        get: function (input) {
            return instances.get(input) || null;
        },
    };
})(typeof window !== 'undefined' ? window : globalThis);
