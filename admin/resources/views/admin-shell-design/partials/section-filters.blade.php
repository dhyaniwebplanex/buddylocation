<section class="kit-section" id="filters">
    <h2 class="kit-section-title">Filters</h2>
    <p class="kit-section-sub">FilterBar driven by a filter config.</p>

    <form class="kit-card ds-filter-bar-rich" id="kitFilterDemo" role="search" autocomplete="off">
        <div class="ds-filter-fields">
            <div class="ds-field ds-field-float ds-field-float-always" data-field>
                <label class="ds-label-float" for="kitDemoSearch">Search</label>
                <div class="ds-search-input">
                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                    <input class="ds-input ds-search-input-control" id="kitDemoSearch" name="q" type="search" placeholder="Name Or Phone" data-kit-control>
                </div>
            </div>

            <div class="ds-field ds-field-float ds-field-float-always" data-field>
                <label class="ds-label-float" for="kitDemoStatus">Status</label>
                <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                    <input type="hidden" class="ds-listbox-hidden" id="kitDemoStatusValue" name="status" value="" data-kit-control>
                    <button type="button" class="ds-input ds-listbox-trigger" id="kitDemoStatus" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitDemoStatusPanel" data-kit-control>
                        <span class="ds-listbox-display">All</span>
                    </button>
                    <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="ds-listbox-panel" id="kitDemoStatusPanel" role="listbox" hidden>
                        <button type="button" class="ds-listbox-option is-selected" role="option" data-value="" aria-selected="true">All</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="booked">Booked</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="visited">Visited</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="cancelled">Cancelled</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="no-appointment">No Appointment</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="pending">Pending</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="missed">Missed</button>
                    </div>
                </div>
            </div>

            <div class="ds-field ds-field-float ds-field-float-always" data-field>
                <label class="ds-label-float" for="kitDemoCategory">Category</label>
                <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                    <input type="hidden" class="ds-listbox-hidden" id="kitDemoCategoryValue" name="category" value="" data-kit-control>
                    <button type="button" class="ds-input ds-listbox-trigger" id="kitDemoCategory" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitDemoCategoryPanel" data-kit-control>
                        <span class="ds-listbox-display">All</span>
                    </button>
                    <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="ds-listbox-panel" id="kitDemoCategoryPanel" role="listbox" hidden>
                        <button type="button" class="ds-listbox-option is-selected" role="option" data-value="" aria-selected="true">All</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="VIP">VIP</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="New">New</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="Follow-up">Follow-up</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="Inactive">Inactive</button>
                        <button type="button" class="ds-listbox-option" role="option" data-value="Diabetic">Diabetic</button>
                    </div>
                </div>
            </div>

            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitDemoCreatedFrom">Created From</label>
                <div class="ds-date-picker" data-date-picker>
                    <input type="hidden" class="ds-date-picker-value" id="kitDemoCreatedFromValue" name="created_from" value="" data-kit-control>
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-date-display" id="kitDemoCreatedFrom" type="text" autocomplete="off" placeholder="DD/MM/YYYY" aria-haspopup="dialog" aria-expanded="false" value="">
                        <button type="button" class="ds-input-adorn-btn ds-date-picker-btn" tabindex="-1" aria-label="Open calendar" title="Open calendar">
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        </button>
                        <div class="ds-date-picker-panel" role="dialog" aria-label="Choose date" hidden></div>
                    </div>
                </div>
            </div>

            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="kitDemoCreatedTo">Created To</label>
                <div class="ds-date-picker" data-date-picker>
                    <input type="hidden" class="ds-date-picker-value" id="kitDemoCreatedToValue" name="created_to" value="" data-kit-control>
                    <div class="ds-input-adorn-wrap">
                        <input class="ds-input ds-input-date-display" id="kitDemoCreatedTo" type="text" autocomplete="off" placeholder="DD/MM/YYYY" aria-haspopup="dialog" aria-expanded="false" value="">
                        <button type="button" class="ds-input-adorn-btn ds-date-picker-btn" tabindex="-1" aria-label="Open calendar" title="Open calendar">
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        </button>
                        <div class="ds-date-picker-panel" role="dialog" aria-label="Choose date" hidden></div>
                    </div>
                </div>
                <span class="ds-error-text" id="kitDemoRangeError" hidden>End date must be on or after the start date.</span>
            </div>
        </div>

        <div class="ds-filter-actions">
            <button type="button" class="ds-btn ds-btn-secondary ds-btn-lg" id="kitDemoFilterReset">Reset</button>
            <button type="submit" class="ds-btn ds-btn-primary ds-btn-lg" id="kitDemoFilterSubmit">Submit</button>
        </div>
    </form>

    <div class="kit-card ds-applied-filters" id="kitAppliedFilters">
        <h3 class="kit-card-title">Applied Filters</h3>
        <p class="kit-card-sub" id="kitAppliedCount">0 Active Filters</p>
        <div class="ds-applied-pills" id="kitAppliedPills" hidden></div>
        <p class="ds-applied-empty" id="kitAppliedEmpty">No Filters Applied</p>
    </div>
</section>
