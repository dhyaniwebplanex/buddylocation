/**
 * Shared booking calendar (admin + client portal).
 * Usage: const cal = BookingCalendar.create({ prefix: 'admin'|'member', ... })
 */
(function (global) {
    'use strict';

    function todayYmd() {
        return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
    }

    function format12HourSlot(hm) {
        const [h, m] = hm.split(':').map(Number);
        const ampm = h >= 12 ? 'PM' : 'AM';
        const h12 = h % 12 === 0 ? 12 : h % 12;
        return `${h12}:${String(m).padStart(2, '0')} ${ampm}`;
    }

    function addMinutes(hm, mins) {
        const [h, m] = hm.split(':').map(Number);
        const total = h * 60 + m + mins;
        const newH = Math.floor(total / 60);
        const newM = total % 60;
        return `${String(newH).padStart(2, '0')}:${String(newM).padStart(2, '0')}`;
    }

    function isDayFullyCovered(busyList) {
        if (!busyList || !busyList.length) return false;
        if (busyList.some(b => b.mode === 'full_day')) return true;
        let currentMin = 10 * 60;
        const endMin = 20 * 60;
        while (currentMin < endMin) {
            const nextMin = currentMin + 30;
            const curHm = `${String(Math.floor(currentMin / 60)).padStart(2, '0')}:${String(currentMin % 60).padStart(2, '0')}`;
            const nxtHm = `${String(Math.floor(nextMin / 60)).padStart(2, '0')}:${String(nextMin % 60).padStart(2, '0')}`;
            const covered = busyList.some(b => {
                if (b.mode === 'full_day') return true;
                return b.start_time < nxtHm && b.end_time > curHm;
            });
            if (!covered) return false;
            currentMin = nextMin;
        }
        return true;
    }

    function capitalize(s) {
        return s ? s.charAt(0).toUpperCase() + s.slice(1) : s;
    }

    function parseYmd(dateStr) {
        const parts = String(dateStr || '').split('-').map(Number);
        if (parts.length !== 3 || parts.some(n => !Number.isFinite(n))) return null;
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function formatYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function daysInMonth(year, monthIndex) {
        return new Date(year, monthIndex + 1, 0).getDate();
    }

    /**
     * Inclusive YMD range from a to b (order-independent).
     * @returns {string[]}
     */
    function ymdRangeInclusive(fromStr, toStr) {
        const a = parseYmd(fromStr);
        const b = parseYmd(toStr);
        if (!a || !b) return [];
        const start = a <= b ? a : b;
        const end = a <= b ? b : a;
        const out = [];
        const cur = new Date(start.getFullYear(), start.getMonth(), start.getDate());
        while (cur <= end) {
            out.push(formatYmd(cur));
            cur.setDate(cur.getDate() + 1);
        }
        return out;
    }

    /**
     * Weekly dates starting at/after anchorYmd on target weekday (1=Mon..6=Sat).
     * @param {string} anchorYmd
     * @param {number} weekday 1–6
     * @param {number} count
     * @returns {string[]}
     */
    function buildWeeklyDates(anchorYmd, weekday, count) {
        const n = Math.max(0, Math.min(Number(count) || 0, 26));
        const wd = Number(weekday);
        if (!n || !(wd >= 1 && wd <= 6)) return [];
        const start = parseYmd(anchorYmd);
        if (!start) return [];
        const targetJsDay = wd; // Mon=1..Sat=6 matches JS getDay for those days
        const cur = new Date(start.getFullYear(), start.getMonth(), start.getDate());
        while (cur.getDay() !== targetJsDay) {
            cur.setDate(cur.getDate() + 1);
        }
        const out = [];
        for (let i = 0; i < n; i++) {
            out.push(formatYmd(cur));
            cur.setDate(cur.getDate() + 7);
        }
        return out;
    }

    /**
     * Monthly dates: same day-of-month as anchor; clamp to last day if missing.
     * @param {string} anchorYmd
     * @param {number} count 1–12
     * @returns {string[]}
     */
    function buildMonthlyDates(anchorYmd, count) {
        const n = Math.max(0, Math.min(Number(count) || 0, 12));
        const start = parseYmd(anchorYmd);
        if (!start || !n) return [];
        const dayOfMonth = start.getDate();
        const out = [];
        for (let i = 0; i < n; i++) {
            const y = start.getFullYear();
            const m = start.getMonth() + i;
            const year = y + Math.floor(m / 12);
            const monthIndex = ((m % 12) + 12) % 12;
            const dim = daysInMonth(year, monthIndex);
            const day = Math.min(dayOfMonth, dim);
            out.push(formatYmd(new Date(year, monthIndex, day)));
        }
        return out;
    }

    /**
     * Yearly dates: same month+day each year; Feb 29 → Feb 28 in non-leap years.
     * @param {string} anchorYmd
     * @param {number} count 1–5
     * @returns {string[]}
     */
    function buildYearlyDates(anchorYmd, count) {
        const n = Math.max(0, Math.min(Number(count) || 0, 5));
        const start = parseYmd(anchorYmd);
        if (!start || !n) return [];
        const monthIndex = start.getMonth();
        const dayOfMonth = start.getDate();
        const out = [];
        for (let i = 0; i < n; i++) {
            const year = start.getFullYear() + i;
            const dim = daysInMonth(year, monthIndex);
            const day = Math.min(dayOfMonth, dim);
            out.push(formatYmd(new Date(year, monthIndex, day)));
        }
        return out;
    }

    /**
     * Deduplicate and sort bulk dates. No hard length cap (API accepts any count).
     * @returns {{ dates: string[], truncated: false, max: null, originalCount: number }}
     */
    function capBulkDates(dates) {
        const sorted = [...new Set((dates || []).filter(Boolean))].sort();
        return {
            dates: sorted,
            truncated: false,
            max: null,
            originalCount: sorted.length,
        };
    }

    /**
     * Rolling week end: same weekday one week after ymd (inclusive range end).
     * @param {string} ymd
     * @returns {string|null}
     */
    function endOfBusinessWeekYmd(ymd) {
        const d = parseYmd(ymd);
        if (!d) return null;
        d.setDate(d.getDate() + 7);
        return formatYmd(d);
    }

    /**
     * Rolling month end: same day-of-month one month after ymd (clamp missing days).
     * @param {string} ymd
     * @returns {string|null}
     */
    function endOfMonthYmd(ymd) {
        const d = parseYmd(ymd);
        if (!d) return null;
        const dayOfMonth = d.getDate();
        const m = d.getMonth() + 1;
        const year = d.getFullYear() + Math.floor(m / 12);
        const monthIndex = m % 12;
        const day = Math.min(dayOfMonth, daysInMonth(year, monthIndex));
        return formatYmd(new Date(year, monthIndex, day));
    }

    /**
     * Rolling year end: same month+day one year after ymd (Feb 29 → Feb 28 in non-leap).
     * @param {string} ymd
     * @returns {string|null}
     */
    function endOfYearYmd(ymd) {
        const d = parseYmd(ymd);
        if (!d) return null;
        const year = d.getFullYear() + 1;
        const monthIndex = d.getMonth();
        const dayOfMonth = d.getDate();
        const day = Math.min(dayOfMonth, daysInMonth(year, monthIndex));
        return formatYmd(new Date(year, monthIndex, day));
    }

    /**
     * Inclusive forward dates from anchor through rolling period end (week|month|year).
     * Week: anchor → same weekday +7 days. Month/year: same day one unit ahead (clamped).
     * @param {string} anchorYmd
     * @param {'week'|'month'|'year'} period
     * @returns {string[]}
     */
    function buildRestOfPeriodDates(anchorYmd, period) {
        if (!anchorYmd || !period) return [];
        let end = null;
        if (period === 'week') end = endOfBusinessWeekYmd(anchorYmd);
        else if (period === 'month') end = endOfMonthYmd(anchorYmd);
        else if (period === 'year') end = endOfYearYmd(anchorYmd);
        else return [];
        if (!end) return [];
        const a = parseYmd(anchorYmd);
        const e = parseYmd(end);
        if (!a || !e || e < a) return [];
        return ymdRangeInclusive(anchorYmd, end);
    }

    function create(options) {
        const prefix = options.prefix || 'admin';
        const Cap = capitalize(prefix);
        const ids = {
            monthTitle: `${prefix}CalMonthTitle`,
            daysGrid: `${prefix}CalDaysGrid`,
            rightPanel: `${prefix}CalRightPanel`,
            dayTitle: `${prefix}CalSelectedDayTitle`,
            fullDayView: `${prefix}CalFullDayView`,
            timeSlotView: `${prefix}CalTimeSlotView`,
            slotsGrid: `${prefix}CalSlotsGrid`,
            multiHelpers: `${prefix}CalMultiHelpers`,
            slotStepSelect: `${prefix}SlotStepSelect`,
            customTimes: `${prefix}CalCustomTimes`,
        };

        const cfg = {
            fetchMonth: options.fetchMonth || (async () => ({})),
            getRoomId: options.getRoomId || (() => null),
            getMode: options.getMode || (() => 'full_day'),
            isMultiSelect: options.isMultiSelect || (() => false),
            isDateSelectable: options.isDateSelectable || null,
            slotConflicts: options.slotConflicts || (() => false),
            onChange: options.onChange || (async () => {}),
            onBulkCapHint: options.onBulkCapHint || null,
            dateInputId: options.dateInputId || null,
            startTimeInputId: options.startTimeInputId || null,
            endTimeInputId: options.endTimeInputId || null,
            registerGlobals: options.registerGlobals !== false,
        };

        let applyingCustomTime = false;

        const today = todayYmd();
        const api = {
            year: new Date().getFullYear(),
            month: new Date().getMonth(),
            selectedDate: today,
            selectedDates: [today],
            selectedStartSlot: null,
            selectedEndSlot: null,
            slotStepMinutes: 30,
            monthCache: {},
            ids,
            prefix,
        };

        function syncDateInput() {
            if (!cfg.dateInputId) return;
            const el = document.getElementById(cfg.dateInputId);
            if (el) el.value = api.selectedDate || '';
        }

        function setTimeInputValue(el, value) {
            if (!el) return;
            if (global.UiTimePicker) {
                try {
                    global.UiTimePicker.setValue(el, value || '', { silent: true });
                    return;
                } catch (e) { /* fall through */ }
            }
            el.value = value || '';
        }

        function syncTimeInputs() {
            if (typeof document === 'undefined') return;
            if (cfg.startTimeInputId) {
                const el = document.getElementById(cfg.startTimeInputId);
                if (el && api.selectedStartSlot) setTimeInputValue(el, api.selectedStartSlot);
            }
            if (cfg.endTimeInputId) {
                const el = document.getElementById(cfg.endTimeInputId);
                if (el && api.selectedEndSlot) setTimeInputValue(el, api.selectedEndSlot);
            }
        }

        function applyFullDayTimes() {
            if (typeof document === 'undefined') return;
            if (cfg.startTimeInputId) {
                const el = document.getElementById(cfg.startTimeInputId);
                if (el) setTimeInputValue(el, '10:00');
            }
            if (cfg.endTimeInputId) {
                const el = document.getElementById(cfg.endTimeInputId);
                if (el) setTimeInputValue(el, '20:00');
            }
        }

        function setCustomTimesVisible(show) {
            if (typeof document === 'undefined') return;
            const row = document.getElementById(ids.customTimes);
            if (row) row.style.display = show ? '' : 'none';
        }

        function onCustomTimeInputChange() {
            if (applyingCustomTime) return;
            if (cfg.getMode() === 'full_day') return;
            if (typeof document === 'undefined') return;
            const startEl = cfg.startTimeInputId ? document.getElementById(cfg.startTimeInputId) : null;
            const endEl = cfg.endTimeInputId ? document.getElementById(cfg.endTimeInputId) : null;
            const startHm = startEl?.value || '';
            const endHm = endEl?.value || '';
            if (!/^\d{2}:\d{2}$/.test(startHm) || !/^\d{2}:\d{2}$/.test(endHm)) {
                return;
            }
            applyingCustomTime = true;
            api.selectedStartSlot = startHm;
            api.selectedEndSlot = endHm;
            api.renderTimeSlots();
            Promise.resolve(cfg.onChange()).finally(() => {
                applyingCustomTime = false;
            });
        }

        function bindCustomTimeInputs() {
            if (typeof document === 'undefined') return;
            [cfg.startTimeInputId, cfg.endTimeInputId].forEach((id) => {
                if (!id) return;
                const el = document.getElementById(id);
                if (!el || el.getAttribute('data-cal-time-bound') === '1') return;
                el.setAttribute('data-cal-time-bound', '1');
                el.addEventListener('change', onCustomTimeInputChange);
            });
            if (global.UiTimePicker) {
                const wrap = document.getElementById(ids.customTimes);
                if (wrap) global.UiTimePicker.mountAll(wrap);
            }
        }

        api.clearMonthCache = function () {
            api.monthCache = {};
        };

        api.setMonthCacheEntry = function (key, value) {
            api.monthCache[key] = value;
        };

        api.getMonthCache = function () {
            return api.monthCache;
        };

        api.busyForDateFromCache = function (dateStr) {
            const roomId = cfg.getRoomId();
            if (!roomId || !dateStr) return [];
            const monthStr = dateStr.slice(0, 7);
            const cacheKey = `${roomId}:${monthStr}`;
            return api.monthCache[cacheKey]?.[dateStr] || [];
        };

        api.fetchMonthAvailability = async function (roomId, monthStr) {
            const cacheKey = `${roomId}:${monthStr}`;
            if (api.monthCache[cacheKey]) return api.monthCache[cacheKey];
            const dates = await cfg.fetchMonth(roomId, monthStr);
            api.monthCache[cacheKey] = dates || {};
            return api.monthCache[cacheKey];
        };

        api.setSlotStep = function (step) {
            api.slotStepMinutes = Number(step);
            const select = document.getElementById(ids.slotStepSelect);
            if (select) select.value = String(api.slotStepMinutes);
            api.selectedStartSlot = null;
            api.selectedEndSlot = null;
            api.renderTimeSlots();
            return cfg.onChange();
        };

        api.nav = function (delta) {
            api.month += delta;
            if (api.month < 0) {
                api.month = 11;
                api.year--;
            } else if (api.month > 11) {
                api.month = 0;
                api.year++;
            }
            return api.render();
        };

        api.isDateSelectableLocal = function (dateStr) {
            if (typeof cfg.isDateSelectable === 'function') {
                return cfg.isDateSelectable(dateStr);
            }
            const todayStr = todayYmd();
            if (!dateStr || dateStr < todayStr) return false;
            const cellDate = parseYmd(dateStr);
            if (!cellDate || cellDate.getDay() === 0) return false;
            if (isDayFullyCovered(api.busyForDateFromCache(dateStr))) return false;
            return true;
        };

        api.selectDate = async function (dateStr, clickEvent) {
            if (cfg.isMultiSelect()) {
                const useRange = !!(clickEvent && (clickEvent.shiftKey || clickEvent.ctrlKey || clickEvent.metaKey));
                if (useRange && api.selectedDate) {
                    const roomId = cfg.getRoomId();
                    const rangeCandidates = ymdRangeInclusive(api.selectedDate, dateStr);
                    if (roomId && rangeCandidates.length) {
                        const months = [...new Set(rangeCandidates.map(d => d.slice(0, 7)))];
                        await Promise.all(months.map(m => api.fetchMonthAvailability(roomId, m)));
                    }
                    let selectable = rangeCandidates.filter(d => api.isDateSelectableLocal(d));
                    const capped = capBulkDates(selectable);
                    api.selectedDates = capped.dates;
                    api.selectedDate = dateStr;
                    if (typeof cfg.onBulkCapHint === 'function') {
                        cfg.onBulkCapHint(capped);
                    }
                } else {
                    const idx = api.selectedDates.indexOf(dateStr);
                    if (idx >= 0) {
                        api.selectedDates.splice(idx, 1);
                        if (api.selectedDate === dateStr) {
                            api.selectedDate = api.selectedDates[api.selectedDates.length - 1] || dateStr;
                        }
                    } else {
                        api.selectedDates.push(dateStr);
                        api.selectedDates.sort();
                        api.selectedDate = dateStr;
                        if (typeof cfg.onBulkCapHint === 'function') {
                            cfg.onBulkCapHint({
                                dates: api.selectedDates,
                                truncated: false,
                                max: null,
                                originalCount: api.selectedDates.length,
                            });
                        }
                    }
                }
            } else {
                api.selectedDate = dateStr;
                api.selectedDates = [dateStr];
            }
            syncDateInput();
            api.selectedStartSlot = null;
            api.selectedEndSlot = null;
            await cfg.onChange();
            await api.render();
        };

        api.renderTimeSlots = function () {
            const dayTitleEl = document.getElementById(ids.dayTitle);
            const fullDayView = document.getElementById(ids.fullDayView);
            const timeSlotView = document.getElementById(ids.timeSlotView);
            const slotsGrid = document.getElementById(ids.slotsGrid);

            if (!api.selectedDate) {
                if (dayTitleEl) dayTitleEl.textContent = 'Select a date';
                return;
            }

            const parts = api.selectedDate.split('-');
            const dateObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            const formattedDayStr = dateObj.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' });
            const multiCount = cfg.isMultiSelect() ? api.selectedDates.length : 1;
            if (dayTitleEl) {
                dayTitleEl.textContent = multiCount > 1
                    ? `${formattedDayStr} · ${multiCount} dates selected`
                    : formattedDayStr;
            }

            const mode = cfg.getMode();
            const stepSelector = document.querySelector(`#${ids.rightPanel} .cal-slot-step-selector`);
            if (mode === 'full_day') {
                if (fullDayView) fullDayView.style.display = 'flex';
                if (timeSlotView) timeSlotView.style.display = 'none';
                if (stepSelector) stepSelector.style.display = 'none';
                setCustomTimesVisible(false);
                applyFullDayTimes();
                return;
            }

            setCustomTimesVisible(true);
            bindCustomTimeInputs();

            if (fullDayView) fullDayView.style.display = 'none';
            if (timeSlotView) timeSlotView.style.display = 'block';
            if (stepSelector) stepSelector.style.display = 'inline-flex';

            const step = api.slotStepMinutes || 30;
            const slots = [];
            for (let min = 10 * 60; min + step <= 20 * 60; min += step) {
                const h = Math.floor(min / 60);
                const m = min % 60;
                slots.push(`${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`);
            }
            slots.push('20:00');

            let html = '';
            slots.forEach(slot => {
                const chipClasses = ['cal-slot-chip'];
                const timeDisplay = format12HourSlot(slot);

                if (slot === '20:00') {
                    const prevSlot = addMinutes('20:00', -step);
                    const isBooked = cfg.slotConflicts(api.selectedDate, prevSlot, '20:00');
                    if (isBooked) return;
                    const isEnd = api.selectedEndSlot === '20:00' && api.selectedStartSlot;
                    if (isEnd) chipClasses.push('selected');
                    html += `<button type="button" class="${chipClasses.join(' ')}" title="8:00 PM (Closing Time)" data-cal-slot="20:00">8:00 PM</button>`;
                    return;
                }

                const slotEnd = addMinutes(slot, step);
                const isBooked = cfg.slotConflicts(api.selectedDate, slot, slotEnd);
                if (isBooked) return;

                if (api.selectedStartSlot && api.selectedEndSlot) {
                    const overlaps = slot < api.selectedEndSlot && slotEnd > api.selectedStartSlot;
                    const isEndChip = slot === api.selectedEndSlot;
                    if (slot === api.selectedStartSlot || isEndChip) chipClasses.push('selected');
                    else if (overlaps) chipClasses.push('in-range');
                }

                const endDisplay = format12HourSlot(slotEnd);
                const slotTitle = `${timeDisplay} - ${endDisplay}`;
                html += `<button type="button" class="${chipClasses.join(' ')}" title="${slotTitle}" data-cal-slot="${slot}">${timeDisplay}</button>`;
            });

            if (!html) {
                html = `<div style="grid-column: 1 / -1; text-align: center; padding: 24px; color: var(--muted-foreground, #737680); font-size: 13px;">No available slots for this date.</div>`;
            }

            if (slotsGrid) {
                slotsGrid.innerHTML = html;
                slotsGrid.querySelectorAll('[data-cal-slot]').forEach(btn => {
                    btn.addEventListener('click', () => api.selectSlot(btn.getAttribute('data-cal-slot')));
                });
            }
        };

        api.selectSlot = function (slotTime) {
            const step = api.slotStepMinutes || 30;
            if (slotTime === '20:00') {
                if (api.selectedStartSlot && api.selectedStartSlot < '20:00') {
                    let current = api.selectedStartSlot;
                    let conflict = false;
                    while (current < '20:00') {
                        const next = addMinutes(current, step);
                        if (cfg.slotConflicts(api.selectedDate, current, next)) {
                            conflict = true;
                            break;
                        }
                        current = next;
                    }
                    if (!conflict) {
                        api.selectedEndSlot = '20:00';
                    } else {
                        const prev = addMinutes('20:00', -step);
                        api.selectedStartSlot = prev;
                        api.selectedEndSlot = '20:00';
                    }
                } else {
                    const prev = addMinutes('20:00', -step);
                    api.selectedStartSlot = prev;
                    api.selectedEndSlot = '20:00';
                }
                syncTimeInputs();
                api.renderTimeSlots();
                return cfg.onChange();
            }

            const slotEndTime = addMinutes(slotTime, step);
            if (!api.selectedStartSlot || (api.selectedStartSlot && api.selectedEndSlot && api.selectedEndSlot !== addMinutes(api.selectedStartSlot, step))) {
                api.selectedStartSlot = slotTime;
                api.selectedEndSlot = slotEndTime;
            } else if (slotTime > api.selectedStartSlot) {
                let current = api.selectedStartSlot;
                let conflict = false;
                while (current <= slotTime) {
                    const next = addMinutes(current, step);
                    if (cfg.slotConflicts(api.selectedDate, current, next)) {
                        conflict = true;
                        break;
                    }
                    current = next;
                }
                if (!conflict) {
                    api.selectedEndSlot = slotEndTime;
                } else {
                    api.selectedStartSlot = slotTime;
                    api.selectedEndSlot = slotEndTime;
                }
            } else {
                api.selectedStartSlot = slotTime;
                api.selectedEndSlot = slotEndTime;
            }

            syncTimeInputs();
            api.renderTimeSlots();
            return cfg.onChange();
        };

        api.render = async function () {
            const roomId = cfg.getRoomId();
            const monthStr = `${api.year}-${String(api.month + 1).padStart(2, '0')}`;
            const monthTitle = new Date(api.year, api.month, 1).toLocaleString('en-US', { month: 'long', year: 'numeric' });

            const titleEl = document.getElementById(ids.monthTitle);
            if (titleEl) titleEl.textContent = monthTitle;

            const grid = document.getElementById(ids.daysGrid);
            if (!grid) return;

            let monthDates = {};
            if (roomId) {
                monthDates = await api.fetchMonthAvailability(roomId, monthStr);
            }

            const todayStr = todayYmd();
            const firstDayIndex = (new Date(api.year, api.month, 1).getDay() + 6) % 7;
            const daysInMonth = new Date(api.year, api.month + 1, 0).getDate();
            const prevMonthDays = new Date(api.year, api.month, 0).getDate();

            let cellsHtml = '';

            for (let i = firstDayIndex - 1; i >= 0; i--) {
                const dayNum = prevMonthDays - i;
                cellsHtml += `<button type="button" class="cal-day-cell other-month" disabled>${dayNum}</button>`;
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const dateStr = `${api.year}-${String(api.month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                const cellDate = new Date(api.year, api.month, d);
                const isSunday = cellDate.getDay() === 0;
                const isPast = dateStr < todayStr;
                const isToday = dateStr === todayStr;
                const isSelected = cfg.isMultiSelect()
                    ? api.selectedDates.includes(dateStr)
                    : dateStr === api.selectedDate;
                const isFocus = dateStr === api.selectedDate;
                const busyList = monthDates[dateStr] || [];
                const isFullDayBooked = isDayFullyCovered(busyList);

                const dayClasses = ['cal-day-cell'];
                if (isSelected) dayClasses.push('active');
                else if (isFocus) dayClasses.push('focus');
                if (isToday) dayClasses.push('today');
                if (isPast) dayClasses.push('disabled');
                if (isSunday) dayClasses.push('disabled', 'sunday-disabled');
                if (isFullDayBooked) dayClasses.push('fully-booked');

                const isDisabled = isPast || isSunday || isFullDayBooked;
                let titleAttr = '';
                if (isSunday) titleAttr = 'title="Sunday - Office Closed"';
                else if (isFullDayBooked) titleAttr = 'title="Fully booked"';
                else if (isPast) titleAttr = 'title="Past date"';

                cellsHtml += `<button type="button" class="${dayClasses.join(' ')}" ${isDisabled ? 'disabled' : ''} ${titleAttr} data-cal-date="${dateStr}">${d}</button>`;
            }

            const totalCells = firstDayIndex + daysInMonth;
            const nextPadding = (totalCells > 35 ? 42 : 35) - totalCells;
            for (let n = 1; n <= nextPadding; n++) {
                cellsHtml += `<button type="button" class="cal-day-cell other-month" disabled>${n}</button>`;
            }

            grid.innerHTML = cellsHtml;
            grid.querySelectorAll('[data-cal-date]').forEach(btn => {
                btn.addEventListener('click', (ev) => {
                    api.selectDate(btn.getAttribute('data-cal-date'), ev);
                });
            });
            api.renderTimeSlots();
        };

        api.toggleModeViews = function () {
            const mode = cfg.getMode();
            const fullDayView = document.getElementById(ids.fullDayView);
            const timeSlotView = document.getElementById(ids.timeSlotView);
            const stepSelector = document.querySelector(`#${ids.rightPanel} .cal-slot-step-selector`);
            if (mode === 'full_day') {
                if (fullDayView) fullDayView.style.display = 'flex';
                if (timeSlotView) timeSlotView.style.display = 'none';
                if (stepSelector) stepSelector.style.display = 'none';
                setCustomTimesVisible(false);
                applyFullDayTimes();
            } else {
                if (fullDayView) fullDayView.style.display = 'none';
                if (timeSlotView) timeSlotView.style.display = 'block';
                if (stepSelector) stepSelector.style.display = 'inline-flex';
                setCustomTimesVisible(true);
                bindCustomTimeInputs();
                syncTimeInputs();
            }
        };

        api.updateMultiHelpersVisibility = function () {
            const helpers = document.getElementById(ids.multiHelpers);
            if (!helpers) return;
            helpers.style.display = cfg.isMultiSelect() ? 'flex' : 'none';
        };

        api.resetToDate = function (dateStr) {
            const d = dateStr || todayYmd();
            api.selectedDate = d;
            api.selectedDates = [d];
            const parts = d.split('-');
            api.year = Number(parts[0]);
            api.month = Number(parts[1]) - 1;
            api.selectedStartSlot = null;
            api.selectedEndSlot = null;
            syncDateInput();
        };

        api.setSelectionFromBooking = function (dateStr, startHm, endHm, mode) {
            api.selectedDate = dateStr;
            api.selectedDates = [dateStr];
            const parts = dateStr.split('-');
            api.year = Number(parts[0]);
            api.month = Number(parts[1]) - 1;
            if (mode === 'time_slot' || mode === 'recurring') {
                api.selectedStartSlot = startHm;
                api.selectedEndSlot = endHm;
            } else {
                api.selectedStartSlot = null;
                api.selectedEndSlot = null;
            }
            syncDateInput();
        };

        if (cfg.registerGlobals) {
            global[`nav${Cap}Calendar`] = (delta) => api.nav(delta);
            global[`select${Cap}CalDate`] = (dateStr, ev) => api.selectDate(dateStr, ev);
            global[`set${Cap}SlotStep`] = (step) => api.setSlotStep(step);
            global[`select${Cap}Slot`] = (slot) => api.selectSlot(slot);
        }

        bindCustomTimeInputs();
        setCustomTimesVisible(cfg.getMode() !== 'full_day');

        return api;
    }

    global.BookingCalendar = {
        create,
        todayYmd,
        format12HourSlot,
        addMinutes,
        isDayFullyCovered,
        parseYmd,
        formatYmd,
        ymdRangeInclusive,
        buildWeeklyDates,
        buildMonthlyDates,
        buildYearlyDates,
        endOfBusinessWeekYmd,
        endOfMonthYmd,
        endOfYearYmd,
        buildRestOfPeriodDates,
        capBulkDates,
    };
})(typeof window !== 'undefined' ? window : globalThis);
