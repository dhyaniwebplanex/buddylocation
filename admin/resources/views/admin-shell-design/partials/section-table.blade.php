<section class="kit-section" id="data-table">
    <h2 class="kit-section-title">Data table</h2>
    <p class="kit-section-sub">Search, sort, paging, selection, expandable rows and row actions. See <a href="#filters">Filters</a> for the filter-bar demo. Not wired to live API.</p>

    <div class="ds-table-demo" id="kitTableCard">
        <div class="ds-table-mode-row">
            <div class="ds-segmented ds-segmented-sm" id="kitTableMode" role="radiogroup" aria-label="Table demo state">
                <button type="button" class="ds-segmented-btn is-active" role="radio" data-table-mode="data" aria-checked="true">Data</button>
                <button type="button" class="ds-segmented-btn" role="radio" data-table-mode="loading" aria-checked="false">Loading</button>
                <button type="button" class="ds-segmented-btn" role="radio" data-table-mode="empty" aria-checked="false">Empty</button>
                <button type="button" class="ds-segmented-btn" role="radio" data-table-mode="error" aria-checked="false">Error</button>
            </div>
            <span class="ds-table-mode-hint">Search, sort and paging run client-side to mimic a server.</span>
        </div>

        <div class="ds-tabs ds-table-tabs" id="kitTableTabs" data-kit-table-tabs role="tablist" aria-label="Customer Status">
            <button type="button" class="ds-tab is-active" role="tab" data-table-tab="all" aria-selected="true">All <span class="ds-tab-count" data-table-tab-count="all">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="booked" aria-selected="false">Booked <span class="ds-tab-count" data-table-tab-count="booked">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="visited" aria-selected="false">Visited <span class="ds-tab-count" data-table-tab-count="visited">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="cancelled" aria-selected="false">Cancelled <span class="ds-tab-count" data-table-tab-count="cancelled">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="no-appointment" aria-selected="false">No Appointment <span class="ds-tab-count" data-table-tab-count="no-appointment">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="pending" aria-selected="false">Pending <span class="ds-tab-count" data-table-tab-count="pending">0</span></button>
            <button type="button" class="ds-tab" role="tab" data-table-tab="missed" aria-selected="false">Missed <span class="ds-tab-count" data-table-tab-count="missed">0</span></button>
        </div>

        <div class="ds-bulk-bar" id="kitTableBulk" hidden role="status">
            <span class="ds-bulk-count" id="kitTableBulkCount">0 Selected</span>
            <button type="button" class="ds-btn ds-btn-secondary ds-btn-sm" id="kitTableBulkArchive"><i class="fa-solid fa-box-archive" aria-hidden="true"></i> Archive</button>
            <button type="button" class="ds-btn ds-btn-danger ds-btn-sm" id="kitTableBulkDelete"><i class="fa-solid fa-trash" aria-hidden="true"></i> Delete</button>
            <button type="button" class="ds-btn ds-btn-ghost ds-btn-sm" id="kitTableBulkClear"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear</button>
        </div>

        <div class="kit-card ds-table-card">
            <div class="ds-table-toolbar" id="kitTableToolbar">
                <label class="ds-page-size" for="kitPageSizeTrigger">
                    <span class="ds-page-size-label">Show</span>
                    <div class="ds-listbox ds-listbox-single ds-page-size-select is-filled" data-kit-listbox data-searchable="false" id="kitPageSizeListbox">
                        <input type="hidden" class="ds-listbox-hidden" id="kitPageSizeHidden" value="10">
                        <button type="button" class="ds-input ds-listbox-trigger" id="kitPageSizeTrigger" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="kitPageSizePanel" aria-label="Rows per page">
                            <span class="ds-listbox-display">10</span>
                        </button>
                        <button type="button" class="ds-listbox-chevron" tabindex="-1" aria-hidden="true">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="ds-listbox-panel" id="kitPageSizePanel" role="listbox" hidden>
                            <button type="button" class="ds-listbox-option is-selected" role="option" data-value="10">10</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="25">25</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="50">50</button>
                            <button type="button" class="ds-listbox-option" role="option" data-value="100">100</button>
                        </div>
                    </div>
                </label>
                <div class="ds-search-input ds-table-search">
                    <i class="fa-solid fa-magnifying-glass ds-search-input-icon" aria-hidden="true"></i>
                    <input class="ds-input ds-search-input-control" id="kitTableSearch" type="search" placeholder="Search Customers" aria-label="Search Customers">
                </div>
            </div>

            <div class="ds-table-wrap">
                <table class="ds-table" id="kitEnquiryTable">
                    <thead>
                        <tr>
                            <th class="ds-table-th-check" scope="col">
                                <input type="checkbox" class="ds-table-check" id="kitTableSelectAll" aria-label="Select all rows">
                            </th>
                            <th class="ds-table-th-expand" scope="col"><span class="sr-only">Expand Row</span></th>
                            <th class="ds-table-th-sr" scope="col">Sr.</th>
                            <th scope="col">
                                <button type="button" class="ds-table-sort" data-sort-key="name" aria-sort="none">
                                    Name <i class="fa-solid fa-arrow-up ds-sort-icon" aria-hidden="true"></i>
                                </button>
                            </th>
                            <th scope="col">Phone</th>
                            <th scope="col">
                                <button type="button" class="ds-table-sort" data-sort-key="category" aria-sort="none">
                                    Category <i class="fa-solid fa-arrow-up ds-sort-icon" aria-hidden="true"></i>
                                </button>
                            </th>
                            <th scope="col">
                                <button type="button" class="ds-table-sort" data-sort-key="last_visit" aria-sort="none">
                                    Last Visit <i class="fa-solid fa-arrow-up ds-sort-icon" aria-hidden="true"></i>
                                </button>
                            </th>
                            <th scope="col">
                                <button type="button" class="ds-table-sort" data-sort-key="status" aria-sort="none">
                                    Status <i class="fa-solid fa-arrow-up ds-sort-icon" aria-hidden="true"></i>
                                </button>
                            </th>
                            <th class="ds-table-th-actions" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="kitEnquiryTbody"></tbody>
                </table>
            </div>

            <div class="ds-table-footer" id="kitPaginationBar">
                <div class="ds-pagination-meta" id="kitPaginationMeta">Showing 0 to 0 of 0 entries</div>
                <div class="ds-page-btns" id="kitPageBtns" role="navigation" aria-label="Pagination"></div>
            </div>
        </div>
    </div>
</section>
