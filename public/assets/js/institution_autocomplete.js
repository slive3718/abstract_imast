let g_countryId = null;
let g_stateId = null;

$(function () {
    // Initialize on load
    autocomplete('#authorInstitution', base_url + '/user/get_institution');
    autoCompleteCountries('#institutionCountry', base_url + '/locations/get_countries');
    autocompleteCity(); // Initialize city search directly
    layerInstitutionModal();

    $('#authorInstitution').on('click', function () {
        if ($(this).data('ui-autocomplete')) {
            $(this).autocomplete('search', '');
        }
    });
});

function layerInstitutionModal() {
    const modal = document.getElementById('addInstitutionModal');
    if (!modal) {
        return;
    }

    modal.addEventListener('show.bs.modal', function () {
        const openModals = Array.from(document.querySelectorAll('.modal.show'))
            .filter(openModal => openModal !== modal);
        const highestZIndex = openModals.reduce((highest, openModal) => {
            return Math.max(highest, parseInt(window.getComputedStyle(openModal).zIndex, 10) || 1055);
        }, 1055);

        modal.style.zIndex = highestZIndex + 10;
    });

    modal.addEventListener('shown.bs.modal', function () {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        const backdrop = backdrops[backdrops.length - 1];
        if (backdrop) {
            backdrop.style.zIndex = (parseInt(modal.style.zIndex, 10) || 1065) - 5;
        }
    });

    modal.addEventListener('hidden.bs.modal', function () {
        modal.style.removeProperty('z-index');
    });
}

function autoCompleteCountries(element, url) {
    if ($(element).data('ui-autocomplete')) {
        $(element).autocomplete('destroy');
    }

    $(element).autocomplete({
        source: function (request, response) {
            const noCountries = [{
                label: 'No available country or region',
                value: request.term,
                unavailable: true,
                disabled: true
            }];

            $.ajax({
                url: url,
                dataType: "json",
                type: "POST",
                data: { searchValue: request.term },
                success: function (data) {
                    const countries = $.map(data.data || [], function (item) {
                        return {
                            label: item.name,
                            value: item.name,
                            id: item.id
                        };
                    });
                    response(countries.length ? countries : noCountries);
                },
                error: function () {
                    response(noCountries);
                }
            });
        },
        minLength: 2,
        select: function (event, ui) {
            if (ui.item.unavailable) {
                event.preventDefault();
                return;
            }

            $('#institutionCountryId').val(ui.item.id);
            $('#institutionState, #institutionStateId, #institutionCity, #institutionCityId').val('');
            g_countryId = ui.item.id;
            g_stateId = null;
            autocompleteState(ui.item.id);
            autocompleteCity(g_countryId, null); // Reinitialize city with country ID
        },
        change: function (event, ui) {
            if (ui.item && ui.item.unavailable) {
                return;
            }

            if (!ui.item) {
                const enteredValue = $(this).val();
                $(this).val('');
                clearInstitutionCountry();
                if (enteredValue) {
                    alert('Please select a valid country');
                }
            }
        }
    });

    $(element).on('input', function () {
        if ($('#institutionCountryId').val()) {
            clearInstitutionCountry();
        }
    });
}

function clearInstitutionCountry() {
    $('#institutionCountryId').val('');
    $('#institutionState, #institutionStateId, #institutionCity, #institutionCityId').val('');
    $('#institutionCity').prop('disabled', false);
    g_countryId = null;
    g_stateId = null;
}

function autocompleteState(countryId) {
    if ($('#institutionState').data('ui-autocomplete')) {
        $('#institutionState').autocomplete('destroy');
    }

    $('#institutionState').autocomplete({
        source: function (request, response) {
            $.ajax({
                url: base_url + '/locations/get_country_states',
                dataType: 'json',
                type: 'POST',
                data: {
                    searchValue: request.term,
                    country_id: countryId
                },
                success: function (data) {
                    response($.map(data.data, function (item) {
                        return {
                            label: item.name,
                            value: item.name,
                            id: item.id
                        };
                    }));
                }
            });
        },
        minLength: 2,
        select: function (event, ui) {
            $('#institutionStateId').val(ui.item.id);
            g_countryId = countryId;
            g_stateId = ui.item.id;
            $('#institutionCity, #institutionCityId').val('');
            autocompleteCity(g_countryId, g_stateId);
        },
        change: function (event, ui) {
            if (!ui.item) {
                $(this).val('');
                $('#institutionStateId').val('');
                alert('Please select a valid state');
            }
        }
    });
}

function autocompleteCity(countryId = null, stateId = null) {
    const url = base_url + '/locations/get_all_cities';

    if ($('#institutionCity').data('ui-autocomplete')) {
        $('#institutionCity').autocomplete('destroy');
    }

    $('#institutionCity').autocomplete({
        source: function (request, response) {
            $.ajax({
                url: url,
                dataType: 'json',
                type: 'POST',
                data: {
                    searchValue: request.term,
                    country_id: countryId || g_countryId,
                    state_id: stateId || g_stateId
                },
                success: function (data) {
                    const cities = $.map(data.data || [], function (item) {
                        return {
                            id: item.id,
                            label: item.completeAddress,
                            value: item.name,
                            city: item.name,
                            state: item.state_name,
                            state_id: item.state_id,
                            country: item.country_name,
                            country_id: item.country_id
                        };
                    });

                    response(cities.length ? cities : [{
                        label: 'No available city or town',
                        value: request.term,
                        unavailable: true
                    }]);
                }
            });
        },
        minLength: stateId ? 3 : 4,
        delay: 300,
        select: function (event, ui) {
            if (ui.item.unavailable) {
                event.preventDefault();
                return;
            }

            $('#institutionCityId').val(ui.item.id);
            $('#institutionCity').val(ui.item.value);
            $('#institutionCountry').val(ui.item.country);
            $('#institutionCountryId').val(ui.item.country_id);

            // ✅ Always update state and state ID
            $('#institutionState').val(ui.item.state || ''); // Handle cases where state might be null
            $('#institutionStateId').val(ui.item.state_id || '');

            // ✅ Properly update global state and country IDs
            g_countryId = ui.item.country_id;
            g_stateId = ui.item.state_id || null; // Set to null if not available
        },
        change: function (event, ui) {
            if (!ui.item) {
                $(this).val('');
                $('#institutionCityId').val('');
                $('#institutionState, #institutionStateId').val('');
                g_stateId = null;
            }
        }
    });

    $('#institutionCity').off('input.clearCityState').on('input.clearCityState', function () {
        if (!$(this).val()) {
            $('#institutionCityId, #institutionState, #institutionStateId').val('');
            g_stateId = null;
        }
    });
}

function autocomplete(inputId, url) {
    if ($(inputId).data('ui-autocomplete')) {
        $(inputId).autocomplete('destroy');
    }

    $(inputId).autocomplete({

        source: function (request, response) {
            $.ajax({
                url: url,
                dataType: 'json',
                type: 'POST',
                data: { name: request.term },
                success: function (data) {
                    if (data) {
                        data.push({ name: 'Add New', btn: 'btnAddNewAuth' });
                        response($.map(data, function (item) {
                            return {
                                id: item.id,
                                value: item.name,
                                label: item.name,
                                btn: item.btn
                            };
                        }));
                    }
                },
                error: function () {
                    toastr.error('No result found');
                    response([{ id: null, value: 'Add New', btn: 'btnAddNewAuth' }]);
                }
            });
        },
        minLength: 4,
        select: function (event, ui) {
            $(this).val(ui.item.value);
            $('#searchId').val(ui.item.id);
            if (ui.item.btn === 'btnAddNewAuth') {
                $('#addInstitutionModal').modal('show');
            }
        }
    });
}
