/**
 * Progressive-enhancement custom select (keeps native <select> for value/validation).
 * Usage: UiSelect.enhance(selectEl); UiSelect.refresh(selectEl); UiSelect.enhanceAll(root);
 */
(function (global) {
    'use strict';

    const instances = new WeakMap();
    let openInstance = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function isListableOption(opt) {
        if (!opt || opt.disabled) return false;
        if (opt.hidden) return false;
        if (opt.value === '' && (opt.disabled || opt.hidden)) return false;
        // Placeholder rows: empty value + disabled/hidden already excluded; empty value
        // that is intentionally selectable (filters) still listable.
        return true;
    }

    function closeOpen() {
        if (openInstance) openInstance.close();
    }

    function create(selectEl) {
        if (!(selectEl instanceof HTMLSelectElement)) return null;
        if (instances.has(selectEl)) return instances.get(selectEl);

        const wrap = document.createElement('div');
        wrap.className = 'ui-select';
        // Status action dropdowns (Enquiries / Bookings / …): Design Kit large StatusSelect
        // (“bada” / --form-input-h) — do NOT also mark compact (old 32px chrome).
        const isStatusSelect = selectEl.classList.contains('select-status-dropdown') ||
            selectEl.classList.contains('booking-status-select');
        if (isStatusSelect) {
            wrap.classList.add('ui-select--status');
        } else if (
            selectEl.classList.contains('cal-helper-select') ||
            selectEl.classList.contains('cal-step-select')
        ) {
            wrap.classList.add('ui-select--compact');
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'ui-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const list = document.createElement('ul');
        list.className = 'ui-select-list';
        list.setAttribute('role', 'listbox');
        list.hidden = true;

        const parent = selectEl.parentNode;
        parent.insertBefore(wrap, selectEl);
        wrap.appendChild(selectEl);
        wrap.appendChild(trigger);
        wrap.appendChild(list);

        selectEl.classList.add('ui-select-native');
        selectEl.tabIndex = -1;
        selectEl.setAttribute('aria-hidden', 'true');

        let activeIndex = -1;

        const api = {
            select: selectEl,
            wrap,
            trigger,
            list,
            refresh() {
                rebuildList();
                syncTrigger();
            },
            open() {
                if (selectEl.disabled) return;
                closeOpen();
                rebuildList();

                // Compute dropup if space below is tight
                const rect = trigger.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;
                if (spaceBelow < 180 && spaceAbove > spaceBelow) {
                    wrap.classList.add('ui-select--dropup');
                } else {
                    wrap.classList.remove('ui-select--dropup');
                }

                // Horizontally-scrolling tables (.ds-table-scroll) float the panel with position:fixed
                // so it is never clipped and the scroll position is not reset.
                const floatHost = wrap.closest('.ds-table-scroll');
                const tableWrap = wrap.closest('.table-wrap');
                if (tableWrap && !floatHost) {
                    tableWrap.classList.add('has-open-select');
                }

                list.hidden = false;
                list.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                wrap.classList.add('is-open');
                openInstance = api;
                if (floatHost) placeFloating();
                const selectedBtn = list.querySelector('[role="option"][aria-selected="true"]');
                const items = [...list.querySelectorAll('[role="option"]')];
                activeIndex = selectedBtn ? items.indexOf(selectedBtn) : 0;
                highlightActive();
            },
            close() {
                list.hidden = true;
                list.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                wrap.classList.remove('is-open');
                wrap.classList.remove('ui-select--dropup');
                const tableWrap = wrap.closest('.table-wrap');
                if (tableWrap) {
                    tableWrap.classList.remove('has-open-select');
                }
                clearFloating();
                activeIndex = -1;
                if (openInstance === api) openInstance = null;
            },
            toggle() {
                if (list.classList.contains('is-open')) api.close();
                else api.open();
            },
            destroy() {
                api.close();
                wrap.parentNode?.insertBefore(selectEl, wrap);
                wrap.remove();
                selectEl.classList.remove('ui-select-native');
                selectEl.removeAttribute('aria-hidden');
                selectEl.tabIndex = 0;
                instances.delete(selectEl);
            },
        };

        // ---- Floating panel (inside .ds-table-scroll) ----
        function onFloatDismiss(e) {
            if (e && e.target && e.target.nodeType === 1 && list.contains(e.target)) return;
            api.close();
        }

        function placeFloating() {
            const rect = trigger.getBoundingClientRect();
            // Design Kit status panel sits 6px below the field; other selects 4px.
            const gap = isStatusSelect ? 6 : 4;
            list.style.position = 'fixed';
            list.style.right = 'auto';
            list.style.left = `${Math.round(rect.left)}px`;
            list.style.minWidth = `${Math.round(rect.width)}px`;
            if (wrap.classList.contains('ui-select--dropup')) {
                list.style.top = 'auto';
                list.style.bottom = `${Math.round(window.innerHeight - rect.top + gap)}px`;
            } else {
                list.style.bottom = 'auto';
                list.style.top = `${Math.round(rect.bottom + gap)}px`;
            }
            window.addEventListener('scroll', onFloatDismiss, true);
            window.addEventListener('resize', onFloatDismiss);
        }

        function clearFloating() {
            window.removeEventListener('scroll', onFloatDismiss, true);
            window.removeEventListener('resize', onFloatDismiss);
            ['position', 'left', 'right', 'top', 'bottom', 'minWidth'].forEach((p) => { list.style[p] = ''; });
        }

        function stripStatusClasses(el) {
            if (!el) return;
            [...el.classList].forEach((c) => {
                if (/^st-/.test(c) || /^status-/.test(c)) el.classList.remove(c);
            });
        }

        // Colour class for a status value (Enquiry: st-New; Booking: status-pending). '' when not a status select.
        function statusClassFor(value) {
            const raw = String(value ?? '').trim();
            if (!raw) return '';
            if (selectEl.classList.contains('select-status-dropdown')) {
                return `st-${raw.replace(/\s+/g, '-')}`;
            }
            if (selectEl.classList.contains('booking-status-select')) {
                return `status-${raw.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`;
            }
            return '';
        }

        function syncStatusColorClasses() {
            stripStatusClasses(trigger);

            // Prefer live value for colored list-status selects so color updates on change.
            if (isStatusSelect) {
                const cls = statusClassFor(selectEl.value);
                if (cls) trigger.classList.add(cls);
                return;
            }

            [...selectEl.classList].forEach((c) => {
                if (/^st-/.test(c) || /^status-/.test(c)) trigger.classList.add(c);
            });
        }

        function syncTrigger() {
            const opt = selectEl.options[selectEl.selectedIndex];
            const label = opt ? opt.text : '';
            const empty = !selectEl.value;
            trigger.textContent = label || (selectEl.getAttribute('aria-label') || 'Select');
            trigger.classList.toggle('is-empty', empty);
            wrap.classList.toggle('is-empty', empty);
            wrap.classList.toggle('is-disabled', !!selectEl.disabled);
            trigger.disabled = !!selectEl.disabled;
            syncStatusColorClasses();
        }

        function rebuildList() {
            const frag = document.createDocumentFragment();
            [...selectEl.options].forEach((opt, idx) => {
                if (!isListableOption(opt)) return;
                const li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.dataset.value = opt.value;
                li.dataset.index = String(idx);
                li.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
                if (opt.selected) li.classList.add('is-selected');
                li.textContent = opt.text;
                if (isStatusSelect) {
                    const optCls = statusClassFor(opt.value);
                    if (optCls) li.classList.add(optCls);
                }
                li.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    pick(opt.value);
                });
                frag.appendChild(li);
            });
            list.innerHTML = '';
            list.appendChild(frag);
        }

        function pick(value) {
            const prev = selectEl.value;
            selectEl.value = value;
            // Force select matching option (disabled empty can't be set via value in some browsers)
            const match = [...selectEl.options].find(o => o.value === value && !o.disabled);
            if (match) {
                [...selectEl.options].forEach(o => { o.selected = o === match; });
            }
            syncTrigger();
            api.close();
            const forceReselect = selectEl.getAttribute('data-reselect-fires-change') === '1';
            if (forceReselect || String(selectEl.value) !== String(prev)) {
                selectEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        function highlightActive() {
            const items = [...list.querySelectorAll('[role="option"]')];
            items.forEach((el, i) => el.classList.toggle('is-active', i === activeIndex));
            const active = items[activeIndex];
            if (active) active.scrollIntoView({ block: 'nearest' });
        }

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            api.toggle();
        });

        trigger.addEventListener('keydown', (e) => {
            const open = list.classList.contains('is-open');
            const items = [...list.querySelectorAll('[role="option"]')];
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!open) {
                    api.open();
                    return;
                }
                if (!items.length) return;
                if (e.key === 'ArrowDown') activeIndex = Math.min(items.length - 1, activeIndex + 1);
                else activeIndex = Math.max(0, activeIndex - 1);
                highlightActive();
            } else if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (!open) {
                    api.open();
                    return;
                }
                const item = items[activeIndex];
                if (item) pick(item.dataset.value);
            } else if (e.key === 'Escape') {
                if (open) {
                    e.preventDefault();
                    api.close();
                }
            }
        });

        selectEl.addEventListener('change', () => {
            syncTrigger();
            rebuildList();
        });

        // When options replaced via innerHTML, caller should UiSelect.refresh(select)
        const mo = new MutationObserver(() => {
            rebuildList();
            syncTrigger();
        });
        mo.observe(selectEl, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['disabled', 'hidden', 'selected', 'value', 'class', 'data-status'],
        });

        rebuildList();
        syncTrigger();
        instances.set(selectEl, api);
        return api;
    }

    function enhance(selectEl) {
        return create(selectEl);
    }

    function refresh(selectEl) {
        const api = instances.get(selectEl);
        if (api) api.refresh();
    }

    function enhanceAll(root, selector = 'select.js-ui-select') {
        const scope = root || document;
        scope.querySelectorAll(selector).forEach((el) => enhance(el));
    }

    document.addEventListener('click', (e) => {
        if (!openInstance) return;
        if (openInstance.wrap.contains(e.target)) return;
        closeOpen();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && openInstance) openInstance.close();
    });

    global.UiSelect = {
        enhance,
        refresh,
        enhanceAll,
        get(selectEl) {
            return instances.get(selectEl) || null;
        },
    };
})(typeof window !== 'undefined' ? window : globalThis);
