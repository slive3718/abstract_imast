<div id="abstractFilters" class="card border-info mb-4">
    <div class="card-header bg-light btn"
         data-bs-toggle="collapse" data-bs-target="#abstractFiltersCollapse"
         aria-expanded="false" aria-controls="abstractFiltersCollapse">
        <button class="btn btn-link p-0">
            <span class="fw-bolder">Filters</span>
            <span class="text-small text-secondary">(Click here to show/hide)</span>
        </button>
    </div>
    <div id="abstractFiltersCollapse" class="collapse">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="quickFindType" class="form-label fw-semibold">Quick Find</label>
                    <select id="quickFindType" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="author">Author Last Name</option>
                        <option value="abstract">Abstract ID#</option>
                        <option value="assigned">Assigned ID</option>
                    </select>
                    <label for="quickFindInput" class="form-label mt-2">Search term</label>
                    <input id="quickFindInput" type="search" class="form-control mt-2" aria-label="Search term" placeholder="Select a search field first" disabled>
                </div>
                <div class="col-12 col-md-6 col-xl-2">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Presentation preference type</legend>
                        <div id="presentationPreferenceFilters" class="filter-options"></div>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <fieldset>
                        <legend class="fs-6 fw-semibold">Paper Category</legend>
                        <select id="paperCategoryFilters" name="paperCategoryFilter" class="form-select">
                            <option value="">All categories</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-12 col-md-6 col-xl-2">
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
                    <fieldset class="mt-3">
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
                <div class="col-12 col-md-6 col-xl-2">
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
