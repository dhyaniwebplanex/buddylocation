#!/usr/bin/env node
/**
 * Sanity checks for BookingCalendar rolling week/month/year presets.
 * Run: node scripts/booking-calendar-period-sanity.js
 */
'use strict';

require('../public/assets/js/booking-calendar.js');
const BC = globalThis.BookingCalendar;

function assert(cond, msg) {
    if (!cond) {
        console.error('FAIL:', msg);
        process.exitCode = 1;
        throw new Error(msg);
    }
    console.log('OK:', msg);
}

function assertEq(actual, expected, msg) {
    const a = JSON.stringify(actual);
    const e = JSON.stringify(expected);
    assert(a === e, `${msg}\n  expected: ${e}\n  actual:   ${a}`);
}

function noSundays(dates) {
    return dates.every((ymd) => {
        const d = BC.parseYmd(ymd);
        return d && d.getDay() !== 0;
    });
}

function filterMonSat(dates) {
    return dates.filter((ymd) => {
        const d = BC.parseYmd(ymd);
        return d && d.getDay() !== 0;
    });
}

// Month: 23 Sep → through 23 Oct inclusive
{
    const range = BC.buildRestOfPeriodDates('2026-09-23', 'month');
    assertEq(range[0], '2026-09-23', 'month starts at anchor');
    assertEq(range[range.length - 1], '2026-10-23', 'month ends same day next month');
    assertEq(BC.endOfMonthYmd('2026-09-23'), '2026-10-23', 'endOfMonthYmd rolling');
    assert(range.length === 31, `month Sep23–Oct23 length 31, got ${range.length}`);
    const selectable = filterMonSat(range);
    assert(noSundays(selectable), 'month selectable skips Sundays');
    assert(!selectable.includes('2026-09-27'), 'Sep 27 2026 Sunday excluded after filter');
    assert(selectable.includes('2026-09-26') && selectable.includes('2026-09-28'), 'Sat/Mon around Sunday kept');
}

// Week from Thursday: Thu → next Thu inclusive (8 calendar days)
{
    // 2026-09-24 is Thursday
    const range = BC.buildRestOfPeriodDates('2026-09-24', 'week');
    assertEq(range[0], '2026-09-24', 'week starts at Thu anchor');
    assertEq(range[range.length - 1], '2026-10-01', 'week ends same weekday +7');
    assertEq(range.length, 8, 'week inclusive span is 8 days');
    assertEq(BC.endOfBusinessWeekYmd('2026-09-24'), '2026-10-01', 'endOfBusinessWeekYmd rolling +7');
    const selectable = filterMonSat(range);
    assert(noSundays(selectable), 'week selectable skips Sundays');
    assert(!selectable.includes('2026-09-27'), 'Sunday in week range filtered');
    assert(selectable.length === 7, `week Mon–Sat filter yields 7, got ${selectable.length}`);
}

// Year: same month+day next year
{
    const range = BC.buildRestOfPeriodDates('2026-09-23', 'year');
    assertEq(range[0], '2026-09-23', 'year starts at anchor');
    assertEq(range[range.length - 1], '2027-09-23', 'year ends same day next year');
    assertEq(BC.endOfYearYmd('2026-09-23'), '2027-09-23', 'endOfYearYmd rolling');
}

// Month-end clamp: Jan 31 → Feb 28 (non-leap 2027) / Feb 29 (leap 2028)
{
    assertEq(BC.endOfMonthYmd('2027-01-31'), '2027-02-28', 'Jan 31 → Feb 28 non-leap');
    assertEq(BC.endOfMonthYmd('2028-01-31'), '2028-02-29', 'Jan 31 → Feb 29 leap');
    const r = BC.buildRestOfPeriodDates('2027-01-31', 'month');
    assertEq(r[r.length - 1], '2027-02-28', 'month range clamps end');
}

// Leap year → non-leap for year preset
{
    assertEq(BC.endOfYearYmd('2024-02-29'), '2025-02-28', 'Feb 29 → Feb 28 next non-leap year');
    const r = BC.buildRestOfPeriodDates('2024-02-29', 'year');
    assertEq(r[r.length - 1], '2025-02-28', 'year range clamps Feb 29');
}

// capBulkDates: no truncation for >62
{
    const start = BC.parseYmd('2026-09-01');
    const dates = [];
    for (let i = 0; i < 80; i++) {
        const d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
        dates.push(BC.formatYmd(d));
    }
    const capped = BC.capBulkDates(dates);
    assert(capped.truncated === false, 'capBulkDates never truncates');
    assert(capped.max === null, 'capBulkDates max is null (no hard limit)');
    assertEq(capped.dates.length, 80, 'capBulkDates keeps all 80 dates');
}

if (process.exitCode) {
    console.error('\nSome booking-calendar period sanity checks failed.');
    process.exit(1);
}
console.log('\nAll booking-calendar period sanity checks passed.');
