$('.submitNewInstitutionBtn').on('click', function() {
    let institution_name = $('#institutionName').val().trim();
    let institution_country = $('#institutionCountryId').val();
    let institution_state = $('#institutionStateId').val();
    let institution_city = $('#institutionCityId').val();

    if (!institution_name) {
        showInstitutionAlert({
            icon: 'warning',
            title: 'Institution name required',
            text: 'Please enter the institution name to continue.'
        });
        $('#institutionName').trigger('focus');
        return;
    }

    if (!institution_country) {
        showInstitutionAlert({
            icon: 'warning',
            title: 'Country or region required',
            text: 'Please select a country or region from the suggestions.'
        });
        $('#institutionCountry').trigger('focus');
        return;
    }

    submitNewInstitution(institution_name, institution_country, institution_state, institution_city);
});

function showInstitutionAlert(options) {
    const originalDidOpen = options.didOpen;

    return Swal.fire({
        ...options,
        didOpen: function (popup) {
            const highestModalZIndex = Array.from(document.querySelectorAll('.modal.show'))
                .reduce(function (highest, modal) {
                    return Math.max(
                        highest,
                        parseInt(window.getComputedStyle(modal).zIndex, 10) || 1055
                    );
                }, 1055);
            const container = Swal.getContainer();

            if (container) {
                container.style.zIndex = String(highestModalZIndex + 20);
            }

            if (typeof originalDidOpen === 'function') {
                originalDidOpen(popup);
            }
        }
    });
}

function submitNewInstitution(institution_name, institution_countryId, institution_stateId, institution_cityId) {
    $.ajax({
        url: base_url + 'institution/add_new',
        dataType: 'json',
        type: 'POST',
        data: {
            'institution_name': institution_name,
            'institution_country_id': institution_countryId,
            'institution_state_id': institution_stateId,
            'institution_city_id': institution_cityId,
        },
        success: function (data, status, xhr) {
            console.log(data);

            switch (xhr.status) {
                case 200:
                    showInstitutionAlert({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Institution was successfully submitted.'
                    }).then(() => {
                        $('#addInstitutionModal').modal('hide');
                        $("#authorInstitution").val(data.institution_name);
                        $("#searchId").val(data.institution_id);
                    });
                    break;

                case 400:
                    showInstitutionAlert({
                        icon: 'error',
                        title: 'Error',
                        text: data.error || 'Missing field.'
                    });
                    break;

                case 409:
                    showInstitutionAlert({
                        icon: 'info',
                        title: 'Duplicate Entry',
                        text: data.error || 'Institution already exists or is awaiting approval.'
                    });
                    break;

                default:
                    showInstitutionAlert({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unknown error occurred.'
                    });
                    break;
            }
        },
        error: function (jqXhr, textStatus, errorMessage) {
            console.error('Error:', jqXhr);
            showInstitutionAlert({
                icon: 'error',
                title: 'Request Failed',
                text: jqXhr.responseJSON?.error || 'Failed to submit the institution.'
            });
        }
    });
}
