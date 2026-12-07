<section class="kit-section" id="templates">
    <h2 class="kit-section-title">Page templates</h2>
    <p class="kit-section-sub">Assembled stubs using the same building blocks. Jump to dashboard / list / form demos below.</p>

    <div class="ds-template-grid" style="margin-bottom:20px">
        <a class="ds-template-card" href="#tpl-dashboard"><strong>Dashboard</strong><span>KPIs + charts (shell topbar title only)</span></a>
        <a class="ds-template-card" href="#tpl-list"><strong>List</strong><span>Header actions + filters + table</span></a>
        <a class="ds-template-card" href="#tpl-form"><strong>Form</strong><span>Create enquiry stub</span></a>
    </div>

    <div class="kit-card" id="tpl-dashboard" style="scroll-margin-top:96px">
        <h3 class="kit-card-title">Dashboard template</h3>
        @include('admin-shell-design.partials.block-dashboard', ['donutSuffix' => 'kit'])
    </div>

    <div class="kit-card" id="tpl-list" style="scroll-margin-top:96px">
        <div class="ds-list-header">
            <div>
                <h2>List template</h2>
                <p>Reuses the data-table composition</p>
            </div>
            <div class="ds-btn-row">
                <button type="button" class="ds-btn ds-btn-primary ds-btn-lg"><i class="fa-solid fa-plus"></i> Add Enquiry</button>
                <button type="button" class="ds-btn ds-btn-outline ds-btn-lg">Export</button>
            </div>
        </div>
        <p class="kit-section-sub" style="margin:0">See <a href="#data-table">Data Table</a> section for the interactive list demo.</p>
    </div>

    <div class="kit-card" id="tpl-form" style="scroll-margin-top:96px">
        <div class="ds-list-header">
            <div>
                <h2>Form template</h2>
                <p>Create enquiry (sample)</p>
            </div>
        </div>
        <div class="ds-form-grid ds-form-grid--template">
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="tplFormName">Full name</label>
                <input class="ds-input" id="tplFormName" type="text" data-kit-control autocomplete="name">
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="tplFormPhone">Phone</label>
                <input class="ds-input" id="tplFormPhone" type="tel" data-kit-control autocomplete="tel" placeholder="+91 98765 43210">
            </div>
            <div class="ds-field ds-field-float" data-field>
                <label class="ds-label-float" for="tplFormEmail">Email</label>
                <input class="ds-input" id="tplFormEmail" type="email" data-kit-control autocomplete="email">
            </div>
            <div class="ds-field ds-field-float is-filled" data-field>
                <label class="ds-label-float" for="tplFormPlan">Plan interest</label>
                <select class="ds-select" id="tplFormPlan" data-kit-control>
                    <option value="hot" selected>Hot desk</option>
                    <option value="dedicated">Dedicated desk</option>
                    <option value="cabin">Private cabin</option>
                </select>
            </div>
            <div class="ds-field ds-field-float ds-field-span-2" data-field>
                <label class="ds-label-float" for="tplFormNotes">Notes</label>
                <textarea class="ds-textarea" id="tplFormNotes" rows="3" data-kit-control></textarea>
            </div>
        </div>
        <div class="ds-form-page-actions">
            <button type="button" class="ds-btn ds-btn-outline ds-btn-lg">Cancel</button>
            <button type="button" class="ds-btn ds-btn-primary ds-btn-lg">Save enquiry</button>
        </div>
    </div>
</section>
