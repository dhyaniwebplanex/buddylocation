{{-- Shared booking calendar markup. Pass $idPrefix: 'admin' | 'member'. Optional: $showMultiHelpers --}}
@php
    $idPrefix = $idPrefix ?? 'admin';
    $showMultiHelpers = $showMultiHelpers ?? false;
    $slotStepSelectId = $idPrefix === 'admin' ? 'adminSlotStepSelect' : ($idPrefix === 'member' ? 'memberSlotStepSelect' : $idPrefix . 'SlotStepSelect');
    $startTimeId = $idPrefix === 'admin' ? 'bookingStartTime' : ($idPrefix === 'member' ? 'bookStartTime' : $idPrefix . 'StartTime');
    $endTimeId = $idPrefix === 'admin' ? 'bookingEndTime' : ($idPrefix === 'member' ? 'bookEndTime' : $idPrefix . 'EndTime');
    $startDisplayId = $startTimeId . 'Display';
    $endDisplayId = $endTimeId . 'Display';
    $navFn = 'nav' . ucfirst($idPrefix) . 'Calendar';
    $setStepFn = 'set' . ucfirst($idPrefix) . 'SlotStep';
@endphp
@if ($showMultiHelpers)
<div id="{{ $idPrefix }}CalMultiHelpers" class="cal-multi-helpers" style="display:none;">
    <div class="cal-multi-helpers-toolbar">
        <div class="cal-multi-helpers-actions">
            <div class="cal-helper-control">
                <span class="cal-helper-control-icon" aria-hidden="true"><i class="fa-regular fa-calendar-days"></i></span>
                <select id="{{ $idPrefix }}DateSelectPreset" class="cal-helper-select js-ui-select is-empty" title="Select dates" aria-label="Select dates" data-reselect-fires-change="1" onchange="adminOnDateSelectPresetChange()">
                    {{-- Empty value = no period preset (Clear resets here). Label "All" is neutral UI, not value="all". --}}
                    <option value="" disabled selected hidden>All</option>
                    <option value="all">Select all</option>
                    <option value="week">Week</option>
                    <option value="month">Month</option>
                    <option value="year">Year</option>
                </select>
            </div>
            <button type="button" class="cal-helper-btn" onclick="adminClearSelectedDates()" title="Clear selected dates">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                <span>Clear</span>
            </button>
        </div>
        <span class="cal-helper-sep" aria-hidden="true"></span>
        <div class="cal-multi-helpers-pattern" id="{{ $idPrefix }}RecurrencePatternControls">
            <div class="cal-helper-control">
                <span class="cal-helper-control-icon" aria-hidden="true"><i class="fa-solid fa-repeat"></i></span>
                <select id="{{ $idPrefix }}RecurrenceFrequency" class="cal-helper-select js-ui-select" title="Frequency" aria-label="Frequency" onchange="adminOnRecurrenceFrequencyChange()">
                    <option value="weekly" selected>Weekly</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>
            <div class="cal-helper-control">
                <span class="cal-helper-control-icon" aria-hidden="true"><i class="fa-regular fa-calendar"></i></span>
                <select id="{{ $idPrefix }}RecurrenceWeekday" class="cal-helper-select js-ui-select" title="Weekday" aria-label="Weekday" onchange="adminOnRecurrenceWeekdayChange()">
                    <option value="1">Mon</option>
                    <option value="2">Tue</option>
                    <option value="3">Wed</option>
                    <option value="4">Thu</option>
                    <option value="5">Fri</option>
                    <option value="6">Sat</option>
                </select>
            </div>
            <input type="number" id="{{ $idPrefix }}RecurrenceCount" class="cal-helper-count" min="1" max="26" value="4" title="Number of weeks" aria-label="Number of weeks" oninput="adminOnRecurrenceCountInput()">
            <span id="{{ $idPrefix }}RecurrenceCountLabel" class="cal-helper-count-label">weeks</span>
        </div>
    </div>
    <div class="cal-helper-hint" id="{{ $idPrefix }}RecurrenceHint" style="display:none;" role="status"></div>
</div>
@endif
<div class="cal-picker-container" id="{{ $idPrefix }}CalContainer">
    <div class="cal-left-panel">
        <div class="cal-header">
            <div class="cal-month-title" id="{{ $idPrefix }}CalMonthTitle">Month 2026</div>
            <div class="cal-nav-btns">
                <button type="button" class="cal-nav-btn" onclick="{{ $navFn }}(-1)" title="Previous Month"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="cal-nav-btn" onclick="{{ $navFn }}(1)" title="Next Month"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="cal-weekdays">
            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span class="sun-header">Sun</span>
        </div>
        <div class="cal-days-grid" id="{{ $idPrefix }}CalDaysGrid">
            <!-- Dynamic day cells -->
        </div>
    </div>
    <div class="cal-right-panel" id="{{ $idPrefix }}CalRightPanel">
        <div class="cal-slot-header">
            <span class="cal-slot-day" id="{{ $idPrefix }}CalSelectedDayTitle">Select a date</span>
            <div class="cal-slot-step-selector">
                <span class="cal-step-label"><i class="fa-regular fa-clock"></i> Slot</span>
                <select id="{{ $slotStepSelectId }}" class="cal-step-select js-ui-select" onchange="{{ $setStepFn }}(this.value)">
                    <option value="15">15 Mins</option>
                    <option value="30" selected>30 Mins</option>
                    <option value="45">45 Mins</option>
                    <option value="60">1 Hour (60m)</option>
                    <option value="90">1.5 Hours (90m)</option>
                    <option value="120">2 Hours (120m)</option>
                </select>
            </div>
        </div>

        <div id="{{ $idPrefix }}CalFullDayView" style="display:none;" class="cal-fullday-box">
            <i class="fa-solid fa-sun" style="font-size: 28px; color: var(--gold); margin-bottom: 8px;"></i>
            <div class="cal-fullday-title">Full Day Booking</div>
            <div class="cal-fullday-sub">Reserved for the full day · 9:00 AM–6:30 PM</div>
        </div>

        <div id="{{ $idPrefix }}CalCustomTimes" class="cal-custom-times" style="display:none;">
            <div class="ds-field ds-field-float" data-float-field data-booking-custom-time="start">
                <label class="ds-label-float" for="{{ $startDisplayId }}">Start time</label>
                <div class="ds-time-picker" data-time-picker data-minute-step="5" data-cal-time="start">
                    <input type="hidden" class="ds-time-picker-value" id="{{ $startTimeId }}" value="">
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-time-display" id="{{ $startDisplayId }}" type="text" autocomplete="off" placeholder="hh:mm AM" aria-haspopup="dialog" aria-expanded="false" value="" aria-label="Start time">
                        <button type="button" class="ds-input-adorn-btn ds-time-picker-btn" tabindex="-1" aria-label="Open start time picker" title="Open start time picker">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        </button>
                        <div class="ds-time-picker-panel" role="dialog" aria-label="Choose start time" hidden>
                            <div class="ds-time-picker-columns">
                                <div class="ds-time-picker-col" data-time-col="hour">
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-up" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-up" aria-hidden="true"></i></button>
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Hours"></div>
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-down" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                                </div>
                                <div class="ds-time-picker-col" data-time-col="minute">
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-up" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-up" aria-hidden="true"></i></button>
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Minutes"></div>
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-down" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                                </div>
                                <div class="ds-time-picker-col" data-time-col="period">
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Period"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ds-field ds-field-float" data-float-field data-booking-custom-time="end">
                <label class="ds-label-float" for="{{ $endDisplayId }}">End time</label>
                <div class="ds-time-picker" data-time-picker data-minute-step="5" data-cal-time="end">
                    <input type="hidden" class="ds-time-picker-value" id="{{ $endTimeId }}" value="">
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-time-display" id="{{ $endDisplayId }}" type="text" autocomplete="off" placeholder="hh:mm AM" aria-haspopup="dialog" aria-expanded="false" value="" aria-label="End time">
                        <button type="button" class="ds-input-adorn-btn ds-time-picker-btn" tabindex="-1" aria-label="Open end time picker" title="Open end time picker">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        </button>
                        <div class="ds-time-picker-panel" role="dialog" aria-label="Choose end time" hidden>
                            <div class="ds-time-picker-columns">
                                <div class="ds-time-picker-col" data-time-col="hour">
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-up" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-up" aria-hidden="true"></i></button>
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Hours"></div>
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-down" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                                </div>
                                <div class="ds-time-picker-col" data-time-col="minute">
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-up" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-up" aria-hidden="true"></i></button>
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Minutes"></div>
                                    <button type="button" class="ds-time-picker-scroll ds-time-picker-scroll-down" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                                </div>
                                <div class="ds-time-picker-col" data-time-col="period">
                                    <div class="ds-time-picker-list" role="listbox" aria-label="Period"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="{{ $idPrefix }}CalTimeSlotView" class="cal-slots-scroll">
            <div class="cal-slots-grid" id="{{ $idPrefix }}CalSlotsGrid">
                <!-- Dynamic time slot chips -->
            </div>
        </div>
    </div>
</div>
