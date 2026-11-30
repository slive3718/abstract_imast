
<div class="modal fade" id="addAuthorModal" tabindex="-1" aria-labelledby="addAuthorModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content border-0 rounded-3 shadow">
            <div class="modal-header align-items-start text-white px-4 py-3" style="background-color: #2AA69C;">
                <div>
                    <h5 class="modal-title fw-semibold" id="addAuthorModalLabel">Add an Author</h5>
                    <p class="text-white-50 small mb-0 mt-1">Enter the author's information and affiliation.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formSaveAuthor" action="" method="post" enctype="multipart/form-data" role="form">
                <div class="modal-body px-4 py-4">
                    <input type="hidden" name="author_id" id="author_id" value="">
                    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">Personal Information</button>
                        </li>
                        <?php if (1 == 2): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="other-details-tab" data-bs-toggle="tab" data-bs-target="#other-details" type="button" role="tab" aria-controls="other-details" aria-selected="false">Address Information</button>
                        </li>
                        <?php endif ?>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorFName">First name <span class="text-danger">*</span></label>
                                    <input type="text" name="authorFName" id="authorFName" class="form-control required" placeholder="Enter first name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorMName">Middle name</label>
                                    <input type="text" name="authorMName" id="authorMName" class="form-control" placeholder="Enter middle name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorLName">Last name <span class="text-danger">*</span></label>
                                    <input type="text" name="authorLName" id="authorLName" class="form-control required" placeholder="Enter last name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorEmail">Primary email <span class="text-danger">*</span></label>
                                    <input type="email" name="authorEmail" id="authorEmail" class="form-control required" placeholder="Enter email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorConfirmEmail">Confirm email <span class="text-danger">*</span></label>
                                    <input type="email" name="authorConfirmEmail" id="authorConfirmEmail" class="form-control required" placeholder="Retype email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="authorPhone">Work phone</label>
                                    <input type="tel" name="authorPhone" id="authorPhone" class="form-control" placeholder="Enter work phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="cellphone">Cell phone</label>
                                    <input type="tel" name="cellphone" id="cellphone" class="form-control" placeholder="Enter cell phone">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label fw-semibold">Designations <span class="text-danger">*</span></label>
                                    <div class="designationDiv d-flex flex-wrap gap-3"></div>
                                    <div id="otherDesignationContainer" class="mt-2" style="display: none;">
                                        <input type="text" name="other_designation" id="other_designation" class="form-control" placeholder="Enter other designation" required>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" name="is_study_group" type="checkbox" role="switch" id="studyGroupSwitch">
                                        <label class="form-check-label fw-semibold" for="studyGroupSwitch">Save as study group</label>
                                    </div>
                                    <div class="form-text">Choose this only when the author is a group.</div>
                                </div>

                                <div class="col-12 mb-2">
                                    <label class="form-label fw-semibold" for="authorInstitution">Institution <span class="text-danger">*</span></label>
                                    <input name="authorInstitution" title="Institution" id="authorInstitution" class="form-control required" aria-describedby="authorInstitutionHelp">
                                    <input name="authorInstitutionId" title="Institution" type="hidden" id="searchId" class="required">
                                    <div class="form-text" id="authorInstitutionHelp">Type at least four letters to search. If the institution is not listed, choose “Add New”.</div>
                                </div>
                            </div>
                        </div>
                        <?php if (1 == 2): ?>
                        <div class="tab-pane fade" id="other-details" role="tabpanel" aria-labelledby="other-details-tab">
                            <div class="row my-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="authorAddress">Address</label>
                                        <input type="text" name="authorAddress" title="Address" class="form-control" id="authorAddress">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="authorCountry">Country <span class="text-danger">*</span></label>
                                        <input type="text" name="authorCountry" title="Country" class="form-control" id="authorCountry" required>
                                        <input type="text" name="authorCountryId" title="Country" class="form-control d-none" id="authorCountryId">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="authorProvince">Province/State <span class="text-danger">*</span></label>
                                        <input type="text" name="authorProvince" title="Province" class="form-control" id="authorProvince" required>
                                        <input type="text" name="authorProvinceId" title="Province" class="form-control d-none" id="authorProvinceId">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="authorCity">City <span class="text-danger">*</span></label>
                                        <input type="text" name="authorCity" title="City" class="form-control" id="authorCity" required>
                                        <input type="text" name="authorCityId" title="City" class="form-control d-none" id="authorCityId">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="authorZipcode">Postal Code/Zip Code</label>
                                        <input type="text" name="authorZipcode" title="Postal Code" class="form-control" id="authorZipcode">
                                        <input type="text" name="authorZipcodeId" title="Postal Code" class="form-control d-none" id="authorZipcodeId">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border closeBtn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white px-4" style="background-color: #2AA69C; border-color: #2AA69C;">Save author</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    $(document).ready(function() {
        function toggleOtherDesignation() {
            let isChecked = $('input[name="designations[]"][value="13"]').is(':checked');
            let isNoneChecked = $('input[name="designations[]"][value="12"]').is(':checked');

            if (isChecked && !isNoneChecked) {
                $('#otherDesignationContainer').show();
                $('#other_designation').prop('required', true).prop('disabled', false);
            } else {
                $('#otherDesignationContainer').hide();
                $('#other_designation').prop('required', false).prop('disabled', true).val('');
            }

            if (isNoneChecked) {
                $('input[name="designations[]"]').not('[value="12"]')
                    .prop('checked', false)
                    .prop('disabled', true);
                $('#otherDesignationContainer').hide();
                $('#other_designation').prop('required', false).prop('disabled', true).val('');
            } else {
                $('input[name="designations[]"]').prop('disabled', false);
            }
        }

        // Run on modal load
        $('#addAuthorModal').on('shown.bs.modal', function() {
            toggleOtherDesignation();
        });

        // Run when a checkbox is clicked
        $(document).on('change', 'input[name="designations[]"]', function() {
            toggleOtherDesignation();
        });

        $('#designations').prepend('<option value=""> -- Select Designation -- </option>');

        fetchDesignations().then(designations => {
            let designationHTML = `<div class="d-flex flex-wrap gap-3">`;

            $.each(designations, function(i, designation) {
                designationHTML += `
                <div class="form-check">
                    <input class="form-check-input required" type="checkbox" name="designations[]"
                        id="designation_${designation.designation_id}" value="${designation.designation_id}">
                    <label class="form-check-label fw-bold" for="designation_${designation.designation_id}">
                        ${designation.name}
                    </label>
                </div>
            `;
            });

            designationHTML += `</div>`;
            $('.designationDiv').html(designationHTML);
        });

        $('#studyGroupSwitch').on('change', function(){
            if($('#studyGroupAffiliatedSwitch').is(':checked')){
                $(this).prop('checked', false);
            }
        });
    });

    async function fetchDesignations() {
        try {
            return await $.ajax({
                url: base_url + '/user/get_designations',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                method: "POST",
                dataType: "json"
            });
        } catch (error) {
            console.error("Error fetching designations:", error);
            return [];
        }
    }
</script>