{{-- Shared booking form fields. variant=admin|member controls IDs and admin-only fields.
     Admin and member both use Design Kit float labels (.ds-field-float). --}}
@php
    $variant = $variant ?? 'admin';
    $isAdmin = $variant === 'admin';
    $calPrefix = $isAdmin ? 'admin' : 'member';
    $showMultiHelpers = $isAdmin;
    $roomId = $isAdmin ? 'bookingRoomId' : 'bookRoom';
    $modeId = $isAdmin ? 'bookingMode' : 'bookMode';
    $bookedForId = $isAdmin ? 'bookingBookedFor' : 'bookBookedFor';
    $bookedForFieldId = $isAdmin ? 'bookingBookedForField' : 'bookBookedForGroup';
    $notesId = $isAdmin ? 'bookingNotes' : 'bookNotes';
    $availHintId = $isAdmin ? 'bookingAvailabilityHint' : 'bookAvailabilityHint';
    $compHintId = $isAdmin ? 'bookingComplimentaryHint' : 'bookComplimentaryHint';
    $modeFieldId = $isAdmin ? 'bookingModeField' : 'bookModeField';
    $calendarSectionId = $isAdmin ? 'bookingCalendarSection' : 'bookCalendarSection';
    $pagesFieldId = $isAdmin ? 'bookingPagesField' : 'bookPagesField';
    $pagesInputId = $isAdmin ? 'bookingPages' : 'bookPages';
    $printingDateFieldId = $isAdmin ? 'bookingPrintingDateField' : 'bookPrintingDateField';
    $printingDateId = $isAdmin ? 'bookingPrintingDate' : 'bookPrintingDate';
    $memberHiddenClass = $isAdmin ? '' : ' is-hidden';
    $fieldClass = 'modal-field ds-field ds-field-float';
    $labelClass = 'ds-label-float';
    $inputClass = 'ds-input';
    $textareaClass = 'ds-textarea';
@endphp
<div class="modal-form-grid">
    @if($isAdmin)
        <div class="{{ $fieldClass }}" data-booking-field="bookingUserId" data-float-field>
            <label for="bookingMemberSearch" class="{{ $labelClass }}">Member</label>
            <div class="member-combobox is-empty" id="bookingMemberCombobox" data-member-combobox>
                <input type="text" id="bookingMemberSearch" class="ds-input" role="combobox"
                       aria-expanded="false" aria-controls="bookingMemberListbox"
                       aria-autocomplete="list" aria-label="Member"
                       autocomplete="off" placeholder="Search member…">
                <select id="bookingUserId" class="sr-only" tabindex="-1" aria-hidden="true"></select>
                <ul id="bookingMemberListbox" class="member-combobox-list" role="listbox" hidden></ul>
            </div>
            <div class="field-error" id="bookingUserIdError"></div>
        </div>
    @endif

    <div class="{{ $fieldClass }}" @if($isAdmin) data-booking-field="bookingRoomId" @endif data-float-field>
        <label for="{{ $roomId }}" class="{{ $labelClass }}">Room</label>
        @if($isAdmin)
            <select id="bookingRoomId" class="is-empty js-ui-select {{ $inputClass }}" aria-label="Room" onchange="clearBookingFieldError('bookingRoomId'); syncBookingSelectEmptyState(this); onAdminRoomOrModeChange();"></select>
            <div class="field-error" id="bookingRoomIdError"></div>
        @else
            <select id="bookRoom" class="is-empty js-ui-select {{ $inputClass }}" aria-label="Room" required onchange="syncBookingSelectEmptyState(this); onMemberRoomOrModeChange();"></select>
        @endif
    </div>

    <div class="{{ $fieldClass }}" id="{{ $modeFieldId }}" @if($isAdmin) data-booking-field="bookingMode" @endif data-float-field>
        <label for="{{ $modeId }}" class="{{ $labelClass }}">Mode</label>
        @if($isAdmin)
            <select id="bookingMode" class="is-empty js-ui-select {{ $inputClass }}" aria-label="Mode" onchange="clearBookingFieldError('bookingMode'); syncBookingSelectEmptyState(this); toggleBookingModeFields(); onAdminRoomOrModeChange();">
                <option value="" disabled selected hidden>Mode</option>
                <option value="full_day">Full Day</option>
                <option value="time_slot">Time Slot</option>
                <option value="recurring">Recurring</option>
            </select>
            <div class="field-error" id="bookingModeError"></div>
        @else
            <select id="bookMode" class="js-ui-select {{ $inputClass }}" aria-label="Mode" required onchange="syncBookingSelectEmptyState(this); toggleMemberBookMode(); onMemberRoomOrModeChange();">
                <option value="full_day">Full Day</option>
                <option value="time_slot">Time Slot</option>
            </select>
        @endif
    </div>

    <div class="{{ $fieldClass }}{{ $memberHiddenClass }}" id="{{ $pagesFieldId }}" @if($isAdmin) style="display:none;" data-booking-field="bookingPages" @endif data-float-field>
        <label for="{{ $pagesInputId }}" class="{{ $labelClass }}">Pages</label>
        @if($isAdmin)
            <input type="number" id="bookingPages" class="is-empty {{ $inputClass }}" min="1" max="10000" step="1" placeholder="Pages" aria-label="Pages" oninput="clearBookingFieldError('bookingPages'); refreshAdminComplimentaryHint();">
            <div class="field-error" id="bookingPagesError"></div>
        @else
            <input type="number" id="bookPages" class="is-empty {{ $inputClass }}" min="1" max="10000" step="1" placeholder="Pages" aria-label="Pages" oninput="refreshMemberComplimentaryHint();">
        @endif
    </div>

    <div class="{{ $fieldClass }}{{ $memberHiddenClass }}" id="{{ $printingDateFieldId }}" @if($isAdmin) style="display:none;" data-booking-field="bookingPrintingDate" @endif data-float-field>
        <label for="{{ $printingDateId }}" class="{{ $labelClass }}">Date</label>
        @if($isAdmin)
            <input type="date" id="bookingPrintingDate" class="{{ $inputClass }}" aria-label="Date" onchange="onAdminPrintingDateChange();">
            <div class="field-error" id="bookingPrintingDateError"></div>
        @else
            <input type="date" id="bookPrintingDate" class="{{ $inputClass }}" aria-label="Date" required onchange="onMemberPrintingDateChange();">
        @endif
    </div>

    <div class="{{ $fieldClass }}{{ $memberHiddenClass }}" id="{{ $bookedForFieldId }}" @if($isAdmin) data-booking-field="bookingBookedFor" @endif data-float-field style="grid-column: 1 / -1;@if($isAdmin) display:none;@endif">
        <label for="{{ $bookedForId }}" class="{{ $labelClass }}">Booked for</label>
        @if($isAdmin)
            <select id="bookingBookedFor" class="is-empty js-ui-select {{ $inputClass }}" aria-label="Booked for" onchange="clearBookingFieldError('bookingBookedFor'); syncBookingSelectEmptyState(this)"></select>
            <div class="field-error" id="bookingBookedForError"></div>
        @else
            <select id="bookBookedFor" class="is-empty js-ui-select {{ $inputClass }}" aria-label="Booked for" onchange="syncBookingSelectEmptyState(this)"></select>
        @endif
    </div>

    <div class="modal-field" id="{{ $calendarSectionId }}" style="grid-column: 1 / -1;">
        <label class="booking-cal-section-title">Select date and time</label>
        @include('partials.booking-calendar', ['idPrefix' => $calPrefix, 'showMultiHelpers' => $showMultiHelpers])
        <div id="{{ $availHintId }}" class="booking-availability-hint"@if($isAdmin) style="display:none;"@endif></div>
        <div id="{{ $compHintId }}" class="booking-complimentary-hint"@if($isAdmin) style="display:none;"@endif></div>
    </div>

    <div id="{{ $isAdmin ? 'bookingPrintingCompHintWrap' : 'bookPrintingCompHintWrap' }}" class="@unless($isAdmin) is-hidden @endunless" style="grid-column: 1 / -1;@if($isAdmin) display:none;@endif">
        <div id="{{ $isAdmin ? 'bookingPrintingComplimentaryHint' : 'bookPrintingComplimentaryHint' }}" class="booking-complimentary-hint"@if($isAdmin) style="display:none;"@endif></div>
    </div>

    @if($isAdmin)
        <div class="modal-field modal-field--checkbox" id="bookingComplimentaryField" style="display:none; grid-column: 1 / -1;">
            <label class="modal-checkbox-label" for="bookingIsComplimentary">
                <input type="checkbox" id="bookingIsComplimentary" onchange="onBookingComplimentaryToggle()">
                Complimentary
            </label>
            <div class="modal-field-hint" id="bookingComplimentaryHintText">Unchecked saves as Extra and does not consume complimentary minutes.</div>
        </div>
    @endif

    <div class="{{ $fieldClass }}" style="grid-column: 1 / -1;" @if($isAdmin) data-booking-field="bookingNotes" @endif data-float-field>
        <label for="{{ $notesId }}" class="{{ $labelClass }}">Notes</label>
        @if($isAdmin)
            <textarea id="bookingNotes" class="{{ $textareaClass }}" rows="2" placeholder="Notes" aria-label="Notes"></textarea>
        @else
            <textarea id="bookNotes" class="{{ $textareaClass }}" rows="2" placeholder="Notes (optional)" aria-label="Notes"></textarea>
        @endif
    </div>
</div>
