/**
 * Design Kit time picker (sample `.ds-time-picker` / Visit time).
 * Hidden value is 24h HH:mm. Display is 12h "hh:mm AM".
 * Usage: UiTimePicker.mount(root); UiTimePicker.mountAll(scope);
 *        UiTimePicker.setValue(hiddenOrRoot, '14:35'); UiTimePicker.refresh(hiddenOrRoot);
 */
(function (global) {
    'use strict';

    const instances = new WeakMap();
    let openInstance = null;

    function $all(sel, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(sel));
    }

    function closeOpen(except) {
        if (openInstance && openInstance !== except) openInstance.close();
    }

    function timePad2(n) {
        return String(n).padStart(2, '0');
    }

    function timeFrom24(value) {
        const match = /^([01]\d|2[0-3]):([0-5]\d)$/.exec(value || '');
        if (!match) return null;
        const hour = Number(match[1]);
        return {
            h12: hour % 12 === 0 ? 12 : hour % 12,
            minute: Number(match[2]),
            period: hour < 12 ? 'AM' : 'PM',
        };
    }

    function timeTo24(h12, minute, period) {
        const hour = (h12 % 12) + (period === 'PM' ? 12 : 0);
        return timePad2(hour) + ':' + timePad2(minute);
    }

    function formatTime12(value) {
        const parts = timeFrom24(value);
        return parts ? timePad2(parts.h12) + ':' + timePad2(parts.minute) + ' ' + parts.period : '';
    }

    function parseTimeText(text) {
        const trimmed = String(text || '').trim().replace(/\./g, '');
        const match = /^(\d{1,2})(?::(\d{2}))?\s*(?:([ap])m?)?$/i.exec(trimmed);
        if (!match) return null;
        const hour = Number(match[1]);
        const minute = match[2] === undefined ? 0 : Number(match[2]);
        if (minute > 59) return null;
        if (match[3]) {
            if (hour < 1 || hour > 12) return null;
            return timeTo24(hour, minute, match[3].toLowerCase() === 'p' ? 'PM' : 'AM');
        }
        if (match[2] === undefined || hour > 23) return null;
        return timePad2(hour) + ':' + timePad2(minute);
    }

    function minuteOptions(step, current) {
        const safeStep = Math.min(Math.max(Math.floor(step) || 1, 1), 60);
        const minutes = [];
        for (let i = 0; i < 60; i += safeStep) minutes.push(i);
        if (current !== undefined && minutes.indexOf(current) === -1) minutes.push(current);
        minutes.sort(function (a, b) { return a - b; });
        return minutes;
    }

    function resolveRoot(target) {
        if (!target) return null;
        if (target.nodeType === 1) {
            if (target.matches && target.matches('[data-time-picker]')) return target;
            if (target.classList && target.classList.contains('ds-time-picker-value')) {
                return target.closest('[data-time-picker]');
            }
            return target.closest ? target.closest('[data-time-picker]') : null;
        }
        return null;
    }

    function syncFloatHost(root) {
        const field = root.closest('[data-float-field], .ds-field-float, .ds-float-field');
        if (!field) return;
        const hidden = root.querySelector('.ds-time-picker-value');
        const filled = !!(hidden && String(hidden.value || '').trim());
        if (!field.classList.contains('ds-field-float-always') && !field.classList.contains('ds-float-field-always')) {
            field.classList.toggle('is-filled', filled);
        }
        if (typeof global.syncFloatFieldEl === 'function') {
            try { global.syncFloatFieldEl(field); } catch (e) { /* ignore */ }
        }
    }

    function mount(root) {
        if (!root || root.nodeType !== 1) return null;
        if (root.getAttribute('data-time-picker-mounted') === '1') {
            return instances.get(root) || null;
        }

        const hidden = root.querySelector('.ds-time-picker-value');
        const display = root.querySelector('.ds-input-time-display');
        const panel = root.querySelector('.ds-time-picker-panel');
        const btn = root.querySelector('.ds-time-picker-btn');
        const wrap = root.querySelector('.ds-input-adorn-wrap');
        if (!hidden || !display || !panel || !wrap) return null;

        root.setAttribute('data-time-picker-mounted', '1');

        const minuteStep = parseInt(root.getAttribute('data-minute-step') || '5', 10);
        const hourList = panel.querySelector('[data-time-col="hour"] .ds-time-picker-list');
        const minuteList = panel.querySelector('[data-time-col="minute"] .ds-time-picker-list');
        const periodList = panel.querySelector('[data-time-col="period"] .ds-time-picker-list');
        if (!hourList || !minuteList || !periodList) return null;

        const HOURS = [];
        for (let h = 1; h <= 12; h++) HOURS.push(h);
        const PERIODS = ['AM', 'PM'];
        const DEFAULT_PARTS = { h12: 12, minute: 0, period: 'AM' };
        let draft = null;
        let suppressChange = false;

        const api = {
            root: root,
            hidden: hidden,
            display: display,
            close: closePanel,
            open: openPanel,
            refresh: function () {
                syncDisplayFromValue();
                refreshSelection();
                syncFloatHost(root);
            },
            setValue: function (next, opts) {
                setValue24(next || '', !!(opts && opts.silent));
            },
            getValue: function () {
                return hidden.value || '';
            },
        };

        function applyParts(next) {
            const base = timeFrom24(hidden.value) || DEFAULT_PARTS;
            const merged = {
                h12: next.h12 !== undefined ? next.h12 : base.h12,
                minute: next.minute !== undefined ? next.minute : base.minute,
                period: next.period !== undefined ? next.period : base.period,
            };
            setValue24(timeTo24(merged.h12, merged.minute, merged.period));
        }

        function syncDisplayFromValue() {
            if (draft !== null) return;
            display.value = formatTime12(hidden.value);
        }

        function setValue24(next, silent) {
            const prev = hidden.value;
            hidden.value = next || '';
            syncDisplayFromValue();
            if (!silent && hidden.value !== prev) {
                suppressChange = true;
                hidden.dispatchEvent(new Event('change', { bubbles: true }));
                suppressChange = false;
            }
            syncFloatHost(root);
            refreshSelection();
        }

        function makeOption(list, label, valueKey, selected, onPick) {
            const opt = document.createElement('button');
            opt.type = 'button';
            opt.className = 'ds-time-picker-option';
            opt.setAttribute('role', 'option');
            opt.textContent = label;
            opt.setAttribute('data-value', String(valueKey));
            opt.setAttribute('aria-selected', selected ? 'true' : 'false');
            if (selected) opt.classList.add('is-selected');
            opt.addEventListener('mousedown', function (e) { e.preventDefault(); });
            opt.addEventListener('click', function () { onPick(valueKey); });
            list.appendChild(opt);
            return opt;
        }

        function refreshSelection() {
            const p = timeFrom24(hidden.value);
            const hasVal = !!hidden.value;
            const mins = minuteOptions(minuteStep, hasVal && p ? p.minute : undefined);
            hourList.innerHTML = '';
            minuteList.innerHTML = '';
            periodList.innerHTML = '';
            HOURS.forEach(function (hr) {
                makeOption(hourList, timePad2(hr), hr, hasVal && p && p.h12 === hr, function (v) {
                    applyParts({ h12: v });
                });
            });
            mins.forEach(function (mn) {
                makeOption(minuteList, timePad2(mn), mn, hasVal && p && p.minute === mn, function (v) {
                    applyParts({ minute: v });
                });
            });
            PERIODS.forEach(function (pd) {
                makeOption(periodList, pd, pd, hasVal && p && p.period === pd, function (v) {
                    applyParts({ period: v });
                });
            });
        }

        function scrollSelectedIntoView() {
            $all('.ds-time-picker-list', panel).forEach(function (list) {
                const sel = list.querySelector('.is-selected');
                if (sel && typeof sel.scrollIntoView === 'function') {
                    sel.scrollIntoView({ block: 'nearest' });
                }
            });
        }

        function bindScroll(col, dir) {
            const list = col.querySelector('.ds-time-picker-list');
            const scrollBtn = col.querySelector(dir > 0 ? '.ds-time-picker-scroll-down' : '.ds-time-picker-scroll-up');
            if (!list || !scrollBtn) return;
            scrollBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                list.scrollBy({ top: dir * 72, behavior: 'smooth' });
            });
        }

        $all('.ds-time-picker-col[data-time-col="hour"], .ds-time-picker-col[data-time-col="minute"]', panel).forEach(function (col) {
            bindScroll(col, -1);
            bindScroll(col, 1);
        });

        function closePanel() {
            panel.hidden = true;
            root.classList.remove('is-open');
            display.setAttribute('aria-expanded', 'false');
            if (openInstance === api) openInstance = null;
        }

        function openPanel() {
            if (root.closest('.ds-field.is-disabled') || hidden.disabled || display.disabled) return;
            commitDraft();
            closeOpen(api);
            refreshSelection();
            panel.hidden = false;
            root.classList.add('is-open');
            display.setAttribute('aria-expanded', 'true');
            openInstance = api;
            scrollSelectedIntoView();
        }

        function commitDraft() {
            if (draft === null) return;
            const text = draft.trim();
            draft = null;
            if (text === '') {
                setValue24('');
                return;
            }
            const parsed = parseTimeText(text);
            if (parsed !== null) setValue24(parsed);
            else syncDisplayFromValue();
        }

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

        if (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (panel.hidden) openPanel();
                else closePanel();
                display.focus();
            });
        }

        hidden.addEventListener('change', function () {
            if (suppressChange) return;
            if (draft === null) syncDisplayFromValue();
            refreshSelection();
            syncFloatHost(root);
        });

        refreshSelection();
        syncDisplayFromValue();
        syncFloatHost(root);
        instances.set(root, api);
        instances.set(hidden, api);
        return api;
    }

    function mountAll(scope) {
        const root = scope || document;
        $all('[data-time-picker]', root).forEach(function (el) {
            mount(el);
        });
    }

    function get(target) {
        const root = resolveRoot(target) || target;
        return instances.get(root) || null;
    }

    function refresh(target) {
        const api = get(target);
        if (api) api.refresh();
    }

    function setValue(target, value24, opts) {
        let api = get(target);
        if (!api) {
            const root = resolveRoot(target);
            if (root) api = mount(root);
        }
        if (api) api.setValue(value24, opts);
        else if (target && target.classList && target.classList.contains('ds-time-picker-value')) {
            target.value = value24 || '';
        }
    }

    document.addEventListener('mousedown', function (e) {
        if (!openInstance) return;
        if (openInstance.root.contains(e.target)) return;
        openInstance.close();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && openInstance) openInstance.close();
    });

    global.UiTimePicker = {
        mount: mount,
        mountAll: mountAll,
        refresh: refresh,
        setValue: setValue,
        getValue: function (target) {
            const api = get(target);
            return api ? api.getValue() : '';
        },
        get: get,
        format12: formatTime12,
        parse: parseTimeText,
    };
})(typeof window !== 'undefined' ? window : globalThis);
