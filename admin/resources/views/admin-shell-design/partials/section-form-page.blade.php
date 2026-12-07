<section class="kit-section" id="form-page">
    <h2 class="kit-section-title">Form page</h2>
    <p class="kit-section-sub">Full create-page layout with back link and floating fields (config-driven in React).</p>

    <div class="kit-card ds-form-page-frame">
        <header class="ds-form-page-header">
            <div class="ds-form-page-header-text">
                <h2 class="ds-page-header-title">Add Customer</h2>
                <p class="ds-page-header-sub">Config-driven form with validation from the field list</p>
            </div>
            <a class="ds-btn ds-btn-outline ds-btn-lg" href="#templates">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back To Customers
            </a>
        </header>

        <div class="ds-form-page-card">
            <form class="ds-form-grid" id="kitFormPage" novalidate>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpName">Name</label>
                    <input class="ds-input" id="fpName" name="name" type="text" placeholder="Full Name" data-kit-control autocomplete="name">
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpPhone">Phone</label>
                    <input class="ds-input" id="fpPhone" name="phone" type="tel" placeholder="+91 98765 43210" data-kit-control autocomplete="tel">
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpEmail">Email</label>
                    <input class="ds-input" id="fpEmail" name="email" type="email" placeholder="name@example.com" data-kit-control autocomplete="email">
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpGender">Gender</label>
                    <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                        <input type="hidden" class="ds-listbox-hidden" name="gender" value="" data-kit-control>
                        <button type="button" class="ds-input ds-listbox-trigger" id="fpGender" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="fpGenderPanel" data-kit-control>
                            <span class="ds-listbox-display"></span>
                        </button>
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="fpGenderPanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="male">Male</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="female">Female</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="other">Other</button>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpAge">Age</label>
                    <input class="ds-input" id="fpAge" name="age" type="number" data-kit-control>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpExternalId">External ID</label>
                    <input class="ds-input" id="fpExternalId" name="external_id" type="text" data-kit-control>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpDepartment">Department</label>
                    <input class="ds-input" id="fpDepartment" name="department" type="text" data-kit-control>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpCategory">Category</label>
                    <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                        <input type="hidden" class="ds-listbox-hidden" name="category" value="" data-kit-control>
                        <button type="button" class="ds-input ds-listbox-trigger" id="fpCategory" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="fpCategoryPanel" data-kit-control>
                            <span class="ds-listbox-display"></span>
                        </button>
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="fpCategoryPanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="VIP">VIP</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="New">New</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Follow-up">Follow-up</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Inactive">Inactive</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Diabetic">Diabetic</button>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpLanguage">Language</label>
                    <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                        <input type="hidden" class="ds-listbox-hidden" name="language" value="" data-kit-control>
                        <button type="button" class="ds-input ds-listbox-trigger" id="fpLanguage" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="fpLanguagePanel" data-kit-control>
                            <span class="ds-listbox-display"></span>
                        </button>
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="fpLanguagePanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="gu">Gujarati</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="en">English</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="hi">Hindi</button>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpDob">Date Of Birth</label>
                    <div class="ds-date-picker" data-date-picker>
                        <input type="hidden" class="ds-date-picker-value" name="dob" value="" data-kit-control>
                        <div class="ds-input-adorn-wrap">
                            <input class="ds-input ds-input-date-display" id="fpDob" type="text" autocomplete="off" placeholder="DD/MM/YYYY" aria-haspopup="dialog" aria-expanded="false" value="">
                            <button type="button" class="ds-input-adorn-btn ds-date-picker-btn" tabindex="-1" aria-label="Open calendar" title="Open calendar">
                                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                            </button>
                            <div class="ds-date-picker-panel" role="dialog" aria-label="Choose date" hidden></div>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpTime">Preferred Time</label>
                    <div class="ds-time-picker" data-time-picker data-minute-step="5">
                        <input type="hidden" class="ds-time-picker-value" name="preferred_time" value="" data-kit-control>
                        <div class="ds-input-adorn-wrap">
                            <input class="ds-input ds-input-time-display" id="fpTime" type="text" autocomplete="off" placeholder="hh:mm AM" aria-haspopup="dialog" aria-expanded="false">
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
                </div>
                <div class="ds-field ds-field-float ds-field-span-2" data-field>
                    <label class="ds-label-float" for="fpTagsInput">Tags</label>
                    <div class="ds-listbox ds-listbox-multi" data-kit-listbox data-searchable="true">
                        <input type="hidden" class="ds-listbox-hidden" name="tags" value="" data-kit-control>
                        <div class="ds-input ds-listbox-multi-shell" data-filled="">
                            <div class="ds-listbox-chips" aria-live="polite"></div>
                            <input type="text" class="ds-listbox-multi-input" id="fpTagsInput" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="fpTagsPanel" autocomplete="off" placeholder="Select…">
                            <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="ds-listbox-panel" id="fpTagsPanel" role="listbox" aria-multiselectable="true" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="priority">Priority</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="insured">Insured</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="referral">Referral</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="senior">Senior Citizen</button>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="fpDoctorInput">Doctor</label>
                    <div class="ds-listbox ds-listbox-combobox" data-kit-listbox data-searchable="true">
                        <input type="hidden" class="ds-listbox-hidden" name="doctor" value="" data-kit-control>
                        <i class="fa-solid fa-magnifying-glass ds-listbox-leading" aria-hidden="true"></i>
                        <input type="text" class="ds-input ds-listbox-trigger ds-listbox-search" id="fpDoctorInput" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="fpDoctorPanel" autocomplete="off" placeholder="Search…">
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="fpDoctorPanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="dr-shah">Dr. Mehul Shah</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="dr-patel">Dr. Kavita Patel</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="dr-joshi">Dr. Raj Joshi</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="dr-desai">Dr. Nisha Desai</button>
                        </div>
                    </div>
                </div>
                <div class="ds-field ds-field-span-2 ds-form-radio-group" data-field>
                    <span class="ds-form-group-label" id="fpContactLabel">Contact Preference</span>
                    <div class="ds-form-radio-inline" role="radiogroup" aria-labelledby="fpContactLabel">
                        <label class="ds-control-label group/control" for="fpContactCall">
                            <input class="peer sr-only" type="radio" name="contact_preference" id="fpContactCall" value="call" checked data-kit-control>
                            <span class="ds-control-halo">
                                <svg class="ds-radio-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"></circle><circle class="ds-radio-dot" cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                            </span>
                            <span class="ds-control-text">Call</span>
                        </label>
                        <label class="ds-control-label group/control" for="fpContactWa">
                            <input class="peer sr-only" type="radio" name="contact_preference" id="fpContactWa" value="whatsapp" data-kit-control>
                            <span class="ds-control-halo">
                                <svg class="ds-radio-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"></circle><circle class="ds-radio-dot" cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                            </span>
                            <span class="ds-control-text">WhatsApp</span>
                        </label>
                        <label class="ds-control-label group/control" for="fpContactEmail">
                            <input class="peer sr-only" type="radio" name="contact_preference" id="fpContactEmail" value="email" data-kit-control>
                            <span class="ds-control-halo">
                                <svg class="ds-radio-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"></circle><circle class="ds-radio-dot" cx="12" cy="12" r="5" fill="currentColor"></circle></svg>
                            </span>
                            <span class="ds-control-text">Email</span>
                        </label>
                    </div>
                </div>
                <div class="ds-check-row ds-control-row">
                    <button type="button" class="ds-switch-btn group/control" id="fpWhatsappOptIn" role="switch" aria-checked="false" data-kit-control aria-labelledby="fpWhatsappOptInLabel">
                        <span class="ds-switch-track" aria-hidden="true"></span>
                        <span class="ds-control-halo ds-switch-halo" aria-hidden="true"><span class="ds-switch-thumb"></span></span>
                    </button>
                    <label id="fpWhatsappOptInLabel" for="fpWhatsappOptIn">WhatsApp Opt-In</label>
                </div>
                <div class="ds-check-row ds-control-row">
                    <label class="ds-control-label group/control" for="fpAcceptTerms">
                        <input class="peer sr-only" type="checkbox" id="fpAcceptTerms" name="accept_terms" data-kit-control>
                        <span class="ds-control-halo ds-check-halo">
                            <svg class="ds-check-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" fill="currentColor">
                                <path class="ds-check-glyph ds-check-glyph-off" d="M17 3a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4h10zm0 2H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2z"></path>
                                <path class="ds-check-glyph ds-check-glyph-on" d="M17 3a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4h10zm-1.372 4.972a1.006 1.006 0 00-.928.388l-3.78 5-1.63-2.08a1.001 1.001 0 00-1.58 1.23l2.44 3.11a1 1 0 001.58-.01l4.57-6v-.03a1.006 1.006 0 00-.672-1.608z"></path>
                            </svg>
                        </span>
                        <span class="ds-control-text">Accept Terms</span>
                    </label>
                </div>
                <div class="ds-field ds-field-float ds-field-float-always" data-field>
                    <label class="ds-label-float" for="fpReport">Report</label>
                    <span class="ds-hint-tip-anchor">
                        <span class="ds-hint-tip-wrap">
                            <button type="button" class="ds-hint-tip-btn" aria-label="More Info" aria-describedby="fpReportTip">
                                <svg class="ds-hint-tip-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                            </button>
                            <span role="tooltip" id="fpReportTip" class="ds-hint-tip-bubble">PDF Or JPG</span>
                        </span>
                    </span>
                    <label class="ds-file-drop" for="fpReport">
                        <input class="ds-file-native" id="fpReport" name="report" type="file" data-kit-control accept=".pdf,.jpg">
                        <i class="fa-solid fa-cloud-arrow-up ds-file-drop-icon" aria-hidden="true"></i>
                        <span class="ds-file-drop-text" data-file-label>Choose A File</span>
                    </label>
                </div>
                <div class="ds-field ds-field-float ds-field-span-2" data-field>
                    <label class="ds-label-float" for="fpNotes">Notes</label>
                    <textarea class="ds-textarea" id="fpNotes" name="notes" rows="3" data-kit-control></textarea>
                </div>
            </form>
            <div class="ds-form-page-actions">
                <button type="button" class="ds-btn ds-btn-outline ds-btn-lg">Cancel</button>
                <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" id="kitFormPageSave" form="kitFormPage">Save Customer</button>
            </div>
        </div>
    </div>
</section>
