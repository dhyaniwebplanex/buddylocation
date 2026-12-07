<section class="kit-section" id="feedback">
    <h2 class="kit-section-title">Feedback</h2>
    <p class="kit-section-sub">Dialogs, toasts, alerts, and empty states. Loading uses skeletons (see Data Display).</p>

    <div class="ds-feedback-grid">
        <div class="kit-card">
            <h3 class="kit-card-title">Dialogs</h3>
            <p class="kit-card-sub">Confirm, typed danger confirm and a form modal.</p>
            <div class="ds-btn-row">
                <button type="button" class="ds-btn ds-btn-outline ds-btn-md" id="kitOpenConfirmBtn">Open Confirm</button>
                <button type="button" class="ds-btn ds-btn-danger ds-btn-md" id="kitOpenDangerBtn">Delete Customer</button>
                <button type="button" class="ds-btn ds-btn-primary ds-btn-md" id="kitOpenFormModalBtn">Open Modal</button>
            </div>
        </div>
        <div class="kit-card">
            <h3 class="kit-card-title">Toasts</h3>
            <p class="kit-card-sub">Transient feedback after an action, via notify.*.</p>
            <div class="ds-btn-row ds-btn-row-wrap">
                <button type="button" class="ds-btn ds-btn-success ds-btn-md" data-kit-toast="success">Success Toast</button>
                <button type="button" class="ds-btn ds-btn-danger ds-btn-md" data-kit-toast="error">Error Toast</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-md" data-kit-toast="info">Info Toast</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-md" data-kit-toast="warning">Warning Toast</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-md" data-kit-toast="promise">Promise Toast</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-md" data-kit-toast="action">Action Toast</button>
            </div>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Alerts</h3>
        <p class="kit-card-sub">Persistent inline banners.</p>
        <div class="ds-alert ds-alert-info" role="status">
            {{-- Lucide Info 20px — matches Rainstream Alert --}}
            <svg class="ds-alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
            <div>
                <strong>Heads Up</strong>
                <p>Your WhatsApp number is pending verification.</p>
            </div>
        </div>
        <div class="ds-alert ds-alert-success" role="status">
            <svg class="ds-alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
            <div>
                <strong>All Set</strong>
                <p>Business hours were saved.</p>
            </div>
        </div>
        <div class="ds-alert ds-alert-warning" role="status">
            <svg class="ds-alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <div>
                <strong>Action Needed</strong>
                <p>Two knowledge documents failed to process.</p>
            </div>
        </div>
        <div class="ds-alert ds-alert-danger" role="alert">
            <svg class="ds-alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
            <div>
                <strong>Channel Disconnected</strong>
                <p>Calls are not being answered.</p>
            </div>
        </div>
    </div>

    <div class="kit-card">
        <h3 class="kit-card-title">Empty State</h3>
        <p class="kit-card-sub">Loading is never a spinner here: show Skeletons shaped like the content (see Data Display).</p>
        <div class="ds-empty">
            <div class="ds-empty-icon" aria-hidden="true">
                {{-- Lucide Inbox — matches Rainstream EmptyState --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
            </div>
            <h3>No Customers Yet</h3>
            <p>Add your first customer or import a spreadsheet.</p>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Add Customer
            </button>
        </div>
    </div>
</section>

<div class="ds-toast-host" id="kitToastHost" aria-live="polite" aria-relevant="additions"></div>

{{-- Shared Lucide X for modal close (18px) --}}
@php
    $modalCloseSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
@endphp

<div class="ds-modal-backdrop" id="kitModalBackdrop" hidden>
    <div class="ds-modal ds-modal-sm" role="dialog" aria-modal="true" aria-labelledby="kitModalTitle" tabindex="-1">
        <div class="ds-modal-header">
            <h3 id="kitModalTitle">Delete Enquiry?</h3>
            <button type="button" class="ds-modal-close" data-modal-close aria-label="Close Dialog">{!! $modalCloseSvg !!}</button>
        </div>
        <div class="ds-modal-body">
            <p id="kitModalDesc">This sample action cannot be undone. Live data is not affected.</p>
        </div>
        <div class="ds-modal-footer">
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" id="kitModalCancel" data-modal-close>Cancel</button>
            <button type="button" class="ds-btn ds-btn-danger ds-btn-lg" id="kitModalConfirm">Delete</button>
        </div>
    </div>
</div>

<div class="ds-modal-backdrop" id="kitConfirmBackdrop" hidden>
    <div class="ds-modal ds-modal-sm" role="dialog" aria-modal="true" aria-labelledby="kitConfirmTitle" tabindex="-1">
        <div class="ds-modal-header">
            <h3 id="kitConfirmTitle">Send Reminder?</h3>
            <button type="button" class="ds-modal-close" data-modal-close aria-label="Close Dialog">{!! $modalCloseSvg !!}</button>
        </div>
        <div class="ds-modal-body">
            <p>A WhatsApp reminder will be sent to 12 customers.</p>
        </div>
        <div class="ds-modal-footer">
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" id="kitConfirmCancel" data-modal-close>Cancel</button>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" id="kitConfirmSend">Send</button>
        </div>
    </div>
</div>

<div class="ds-modal-backdrop" id="kitDangerBackdrop" hidden>
    <div class="ds-modal ds-modal-sm" role="dialog" aria-modal="true" aria-labelledby="kitDangerTitle" tabindex="-1">
        <div class="ds-modal-header">
            <h3 id="kitDangerTitle">Delete Customer</h3>
            <button type="button" class="ds-modal-close" data-modal-close aria-label="Close Dialog">{!! $modalCloseSvg !!}</button>
        </div>
        <div class="ds-modal-body">
            <p>This permanently removes the customer and their call history.</p>
            <div class="ds-field ds-modal-typed">
                <label class="ds-label" for="kitDangerTyped">Type <span class="ds-modal-typed-phrase">DELETE</span> to confirm</label>
                <input class="ds-input" id="kitDangerTyped" type="text" autocomplete="off" placeholder="DELETE">
            </div>
        </div>
        <div class="ds-modal-footer">
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" id="kitDangerCancel" data-modal-close>Cancel</button>
            <button type="button" class="ds-btn ds-btn-danger ds-btn-lg" id="kitDangerConfirm" disabled>Delete</button>
        </div>
    </div>
</div>

<div class="ds-modal-backdrop" id="kitFormModalBackdrop" hidden>
    <div class="ds-modal ds-modal-md" role="dialog" aria-modal="true" aria-labelledby="kitFormModalTitle" tabindex="-1">
        <div class="ds-modal-header">
            <h3 id="kitFormModalTitle">Quick Add Customer</h3>
            <button type="button" class="ds-modal-close" data-modal-close aria-label="Close Dialog">{!! $modalCloseSvg !!}</button>
        </div>
        <div class="ds-modal-body">
            <div class="ds-modal-form-fields">
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="kitModalCustomerName">Name</label>
                    <input class="ds-input" id="kitModalCustomerName" type="text" autocomplete="name" data-kit-control>
                </div>
                <div class="ds-field ds-field-float" data-field>
                    <label class="ds-label-float" for="kitModalCustomerCategory">Category</label>
                    <div class="ds-listbox ds-listbox-single" data-kit-listbox data-searchable="false">
                        <input type="hidden" class="ds-listbox-hidden" id="kitModalCustomerCategory" name="kit_modal_category" value="" data-kit-control>
                        <button type="button" class="ds-input ds-listbox-trigger" id="kitModalCategoryTrigger" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitModalCategoryPanel" data-kit-control>
                            <span class="ds-listbox-display"></span>
                        </button>
                        <button type="button" class="ds-listbox-clear" tabindex="-1" hidden aria-label="Clear selection">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="kitModalCategoryPanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option" role="option" data-value="VIP">VIP</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="New">New</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Follow-up">Follow-up</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Inactive">Inactive</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="Diabetic">Diabetic</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ds-modal-footer">
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg" id="kitFormModalCancel" data-modal-close>Cancel</button>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg" id="kitFormModalSave" disabled>Save</button>
        </div>
    </div>
</div>
