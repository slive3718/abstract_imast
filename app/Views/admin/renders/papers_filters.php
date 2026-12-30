<div id="abstractFilters" class="card border mb-4">
    <button type="button" class="card-header bg-body-tertiary btn text-start w-100 d-flex align-items-center gap-2"
            data-bs-toggle="collapse" data-bs-target="#abstractFiltersCollapse"
            aria-expanded="false" aria-controls="abstractFiltersCollapse">
        <i class="fas fa-filter" aria-hidden="true"></i>
        <span class="fw-semibold">Filters</span>
        <span class="small text-body-secondary ms-auto">Show / hide</span>
    </button>
    <div id="abstractFiltersCollapse" class="collapse">
        <div class="card-body p-3">
            <div class="row g-2">
                <div class="col-12 col-md-6 col-lg-2">
                    <label for="quickFindType" class="form-label fw-semibold mb-1">Quick Find</label>
                    <select id="quickFindType" class="form-select form-select-sm">
                        <option value="">-- Select --</option>
                        <option value="author">Author Last Name</option>
                        <option value="abstract">Abstract ID#</option>
                        <option value="assigned">Assigned ID</option>
                    </select>
                    <label for="quickFindInput" class="form-label mt-2 mb-1">Search term</label>
                    <input id="quickFindInput" type="search" class="form-control form-control-sm" aria-label="Search term" placeholder="Select a search field first" disabled>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Session Type</legend>
                        <div id="presentationPreferenceFilters" class="filter-options"></div>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Paper Category</legend>
                        <select id="paperCategoryFilters" name="paperCategoryFilter" class="form-select form-select-sm">
                            <option value="">All categories</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Submission Status</legend>
                        <div class="filter-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="submissionStatusFilter" id="submissionStatusComplete" value="complete">
                                <label class="form-check-label" for="submissionStatusComplete">Complete</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="submissionStatusFilter" id="submissionStatusIncomplete" value="incomplete">
                                <label class="form-check-label" for="submissionStatusIncomplete">Incomplete</label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Status</legend>
                        <div class="filter-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusAccepted" value="1">
                                <label class="form-check-label" for="acceptanceStatusAccepted">Accepted</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusRejected" value="2">
                                <label class="form-check-label" for="acceptanceStatusRejected">Rejected</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusSuggestedRevision" value="3">
                                <label class="form-check-label" for="acceptanceStatusSuggestedRevision">Suggested Revision</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusRequiredRevision" value="4">
                                <label class="form-check-label" for="acceptanceStatusRequiredRevision">Required Revision</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusDeclined" value="5">
                                <label class="form-check-label" for="acceptanceStatusDeclined">Declined/Withdrawn</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="acceptanceStatusFilter" id="acceptanceStatusNone" value="none">
                                <label class="form-check-label" for="acceptanceStatusNone">No Status</label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Meeting Participation</legend>
                        <div class="filter-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="meetingParticipationFilter" id="meetingParticipationYes" value="1">
                                <label class="form-check-label" for="meetingParticipationYes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="meetingParticipationFilter" id="meetingParticipationNo" value="2">
                                <label class="form-check-label" for="meetingParticipationNo">No</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="meetingParticipationFilter" id="meetingParticipationNoReply" value="none">
                                <label class="form-check-label" for="meetingParticipationNoReply">No Reply</label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-12 d-flex flex-wrap align-items-center gap-2">
                    <button type="button" id="clearAbstractFilters" class="btn btn-outline-secondary btn-sm">Clear Filters</button>
                    <strong id="abstractResultsCount" class="ms-2" aria-live="polite">Results: 0</strong>
                    <small class="text-muted">Selections across different sections are combined; selections within a section match any selected option.</small>
                </div>
            </div>
        </div>
    </div>
</div>
