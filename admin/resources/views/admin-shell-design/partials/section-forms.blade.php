<section class="kit-section" id="form-controls">
    <h2 class="kit-section-title">Form controls</h2>
    <p class="kit-section-sub">Outlined floating labels — 56px controls, brand focus halo, Normal / Error / Disabled.</p>

    <div class="kit-card">
        <div class="ds-form-card-head">
            <div>
                <h3 class="kit-card-title">Every control</h3>
                <p class="kit-card-sub">One sample per field type</p>
            </div>
            <div class="ds-form-mode-bar" role="group" aria-label="Form demo mode">
                <button type="button" class="ds-btn ds-btn-outline ds-btn-sm is-mode-active" data-form-mode="normal">Normal</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-sm" data-form-mode="error">Error</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-sm" data-form-mode="disabled">Disabled</button>
            </div>
        </div>

        <div class="ds-form-grid" id="kitFormDemo">
            <div class="ds-field ds-field-float is-filled" data-field>
                <label class="ds-label-float" for="kitName">Full name</label>
                <input class="ds-input" id="kitName" type="text" value="Priya Sharma" data-kit-control autocomplete="name">
                <span class="ds-error-text" hidden>This field is required</span>
            </div>
            <div class="ds-field ds-field-float is-filled" data-field>
                <label class="ds-label-float" for="kitEmail">Email</label>
                <input class="ds-input" id="kitEmail" type="email" value="priya@example.com" data-kit-control autocomplete="email">
                <span class="ds-error-text" hidden>Enter a valid email</span>
            </div>
            <div class="ds-field ds-field-float is-filled" data-field>
                <label class="ds-label-float" for="kitPhone">Phone</label>
                <input class="ds-input" id="kitPhone" type="tel" value="+91 98765 43210" data-kit-control autocomplete="tel">
                <span class="ds-error-text" hidden>Phone is required</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitNumber">Number</label>
                <input class="ds-input" id="kitNumber" type="number" placeholder="0" data-kit-control>
                <span class="ds-error-text" hidden>Enter a number</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitPassword">Password</label>
                <div class="ds-input-adorn-wrap">
                    <input class="ds-input ds-input-adorned" id="kitPassword" type="password" value="" data-kit-control autocomplete="new-password">
                    <button type="button" class="ds-input-adorn-btn" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
                <span class="ds-error-text" hidden>Password is required</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitStatus">Status</label>
                <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                    <input type="hidden" class="ds-listbox-hidden" value="" data-kit-control>
                    <button type="button" class="ds-input ds-listbox-trigger" id="kitStatus" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitStatusPanel" data-kit-control>
                        <span class="ds-listbox-display"></span>
                    </button>
                    <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="ds-listbox-panel" id="kitStatusPanel" role="listbox" hidden>
                        <button type="button" class="ds-listbox-option" role="option" data-value="new">New</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="active">Active</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="closed">Closed</button>
                    </div>
                </div>
                <span class="ds-error-text" hidden>Pick a status</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitDoctorInput">Assignee</label>
                <div class="ds-listbox ds-listbox-combobox" data-kit-listbox data-searchable="true">
                    <input type="hidden" class="ds-listbox-hidden" value="" data-kit-control>
                    <i class="fa-solid fa-magnifying-glass ds-listbox-leading" aria-hidden="true"></i>
                    <input type="text" class="ds-input ds-listbox-trigger ds-listbox-search" id="kitDoctorInput" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitDoctorPanel" autocomplete="off" placeholder="Search…">
                    <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="ds-listbox-panel" id="kitDoctorPanel" role="listbox" hidden>
                        <button type="button" class="ds-listbox-option" role="option" data-value="priya">Priya Sharma</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="arjun">Arjun Mehta</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="neha">Neha Patel</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="rahul">Rahul Verma</button>
                    </div>
                </div>
                <span class="ds-error-text" hidden>Pick an assignee</span>
            </div>
            <div class="ds-field ds-field-float ds-field-span-2" data-field>
                <label class="ds-label-float" for="kitTagsInput">Tags</label>
                <div class="ds-listbox ds-listbox-multi" data-kit-listbox data-searchable="true">
                    <input type="hidden" class="ds-listbox-hidden" value="" data-kit-control>
                    <div class="ds-input ds-listbox-multi-shell" data-filled="">
                        <div class="ds-listbox-chips" aria-live="polite"></div>
                        <input type="text" class="ds-listbox-multi-input" id="kitTagsInput" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitTagsPanel" autocomplete="off" placeholder="Select…">
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="ds-listbox-panel" id="kitTagsPanel" role="listbox" aria-multiselectable="true" hidden>
                        <button type="button" class="ds-listbox-option" role="option" data-value="hot-desk">Hot desk</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="meeting">Meeting room</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="parking">Parking</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="events">Events</button>
                    </div>
                </div>
                <span class="ds-error-text" hidden>Pick at least one tag</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitDate">Visit date</label>
                <div class="ds-date-picker" data-date-picker>
                    <input type="hidden" class="ds-date-picker-value" value="" data-kit-control>
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-date-display" id="kitDate" type="text" autocomplete="off" placeholder="DD/MM/YYYY" aria-haspopup="dialog" aria-expanded="false" value="">
                        <button type="button" class="ds-input-adorn-btn ds-date-picker-btn" tabindex="-1" aria-label="Open calendar" title="Open calendar">
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        </button>
                        <div class="ds-date-picker-panel" role="dialog" aria-label="Choose date" hidden></div>
                    </div>
                </div>
                <span class="ds-error-text" hidden>Date is required</span>
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitTime">Visit time</label>
                <div class="ds-time-picker" data-time-picker data-minute-step="5">
                    <input type="hidden" class="ds-time-picker-value" value="" data-kit-control>
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-time-display" id="kitTime" type="text" autocomplete="off" placeholder="hh:mm AM" aria-haspopup="dialog" aria-expanded="false" value="">
                        <button type="button" class="ds-input-adorn-btn ds-time-picker-btn" tabindex="-1" aria-label="Open time picker" title="Open time picker">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        </button>
                        <div class="ds-time-picker-panel" role="dialog" aria-label="Choose time" hidden>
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
                <span class="ds-error-text" hidden>Time is required</span>
            </div>
            <div class="ds-field ds-field-float ds-field-float-always" data-field>
                <label class="ds-label-float" for="kitFile">File</label>
                <label class="ds-file-drop" for="kitFile">
                    <input class="ds-file-native" id="kitFile" type="file" data-kit-control accept=".pdf,.jpg,.png">
                    <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                    <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                </label>
                <span class="ds-error-text" hidden>File is required</span>
            </div>
            <div class="ds-field ds-field-float is-filled ds-field-span-2" data-field>
                <label class="ds-label-float" for="kitNotes">Notes</label>
                <textarea class="ds-textarea" id="kitNotes" rows="3" data-kit-control>Interested in hot desk plan.</textarea>
                <span class="ds-error-text" hidden>Notes are required</span>
            </div>
            <div class="ds-check-row ds-control-row">
                <label class="ds-control-label group/control" for="kitCb">
                    <input class="peer sr-only" type="checkbox" id="kitCb" checked data-kit-control>
                    <span class="ds-control-halo ds-check-halo">
                        <svg class="ds-check-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" fill="currentColor">
                            <path class="ds-check-glyph ds-check-glyph-off" d="M17 3a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4h10zm0 2H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2z"></path>
                            <path class="ds-check-glyph ds-check-glyph-on" d="M17 3a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4h10zm-1.372 4.972a1.006 1.006 0 00-.928.388l-3.78 5-1.63-2.08a1.001 1.001 0 00-1.58 1.23l2.44 3.11a1 1 0 001.58-.01l4.57-6v-.03a1.006 1.006 0 00-.672-1.608z"></path>
                        </svg>
                    </span>
                    <span class="ds-control-text">Send welcome email</span>
                </label>
            </div>
            <div class="ds-check-row ds-control-row">
                <label class="ds-control-label group/control" for="kitRadio1">
                    <input class="peer sr-only" type="radio" name="kitPlan" id="kitRadio1" value="hot" checked data-kit-control>
                    <span class="ds-control-halo">
                        <svg class="ds-radio-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"></circle><circle class="ds-radio-dot" cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                    </span>
                    <span class="ds-control-text">Hot desk</span>
                </label>
            </div>
            <div class="ds-check-row ds-control-row">
                <label class="ds-control-label group/control" for="kitRadio2">
                    <input class="peer sr-only" type="radio" name="kitPlan" id="kitRadio2" value="dedicated" data-kit-control>
                    <span class="ds-control-halo">
                        <svg class="ds-radio-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"></circle><circle class="ds-radio-dot" cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                    </span>
                    <span class="ds-control-text">Dedicated desk</span>
                </label>
            </div>
            <div class="ds-check-row ds-control-row">
                <button type="button" class="ds-switch-btn group/control" id="kitSwitch" role="switch" aria-checked="true" data-kit-control aria-labelledby="kitSwitchLabel">
                    <span class="ds-switch-track" aria-hidden="true"></span>
                    <span class="ds-control-halo ds-switch-halo" aria-hidden="true"><span class="ds-switch-thumb"></span></span>
                </button>
                <label id="kitSwitchLabel" for="kitSwitch">Notify team</label>
            </div>
        </div>
    </div>

    @include('admin-shell-design.partials.section-helper-text')
</section>
