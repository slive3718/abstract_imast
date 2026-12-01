<div class="modal fade" id="addInstitutionModal" tabindex="-1" aria-labelledby="addInstitutionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-3 shadow">
            <div class="modal-header align-items-start text-white px-4 py-3" style="background-color: #2AA69C;">
                <div>
                    <h5 class="modal-title fw-semibold" id="addInstitutionModalLabel">Add institution</h5>
                    <p class="text-white-50 small mb-0 mt-1">Enter the institution name and its location.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="institutionName">
                        Institution name <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="text" name="institutionName" class="form-control" id="institutionName" autocomplete="organization">
                    <div class="form-text">Enter the institution name only. Use normal capitalization.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="institutionCountry">Country/Region <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="institutionCountry" class="form-control" id="institutionCountry" autocomplete="country-name" aria-describedby="institutionCountryHelp">
                    <input type="hidden" name="institutionCountryId" id="institutionCountryId">
                    <div class="form-text" id="institutionCountryHelp">Type at least two letters, then select a result from the list.</div>
                </div>

                <div class="mb-1">
                    <label class="form-label fw-semibold" for="institutionCity">City <span id="institutionCityRequired" class="text-danger" aria-hidden="true" hidden>*</span><span id="institutionCityOptional" class="text-secondary fw-normal">(optional)</span></label>
                    <input type="text" name="institutionCity" class="form-control" id="institutionCity" aria-describedby="institutionCityHelp">
                    <input type="hidden" name="institutionCityId" id="institutionCityId">
                    <div class="form-text" id="institutionCityHelp">Select a city if available. If this region has no city entry (such as Hong Kong SAR), leave this blank.</div>
                </div>

                <div class="d-none">
                    <label for="institutionState">State/Province</label>
                    <input type="text" name="institutionState" id="institutionState" readonly>
                    <input type="hidden" name="institutionStateId" id="institutionStateId">
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn text-white submitNewInstitutionBtn px-4" style="background-color: #2AA69C; border-color: #2AA69C;">Add institution</button>
            </div>
        </div>
    </div>
</div>
