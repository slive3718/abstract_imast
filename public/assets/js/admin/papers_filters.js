(function(window, $) {
    const storageKey = 'adminAbstractFiltersV2';
    let savedFilterState = {};
    let isInitialized = false;

    function selectedFilterValues(name) {
        const $filters = $(`#abstractFilters [name="${name}"]`);
        if ($filters.is('select')) {
            const value = $filters.val();
            return value ? [String(value)] : [];
        }

        return $filters.filter(':checked').map(function() {
            return String(this.value);
        }).get();
    }

    function matchesPaperFilters(paper) {
        const quickFindType = $('#quickFindType').val();
        const quickFindValue = String($('#quickFindInput').val() || '').trim().toLowerCase();
        if (quickFindValue && quickFindType) {
            let candidates = [];
            if (quickFindType === 'author') {
                candidates = (paper.authors || []).map(author => author.user_surname || author.surname || '');
            } else if (quickFindType === 'abstract') {
                candidates = [paper.custom_id, paper.id];
            } else if (quickFindType === 'assigned') {
                candidates = [paper.assigned_id];
            }
            if (!candidates.some(value => String(value || '').toLowerCase().includes(quickFindValue))) {
                return false;
            }
        }


        const categoryValues = selectedFilterValues('paperCategoryFilter');
        if (categoryValues.length && !categoryValues.includes(String(paper.abstract_category ?? ''))) {
            return false;
        }

        const submissionStatusValues = selectedFilterValues('submissionStatusFilter');
        if (submissionStatusValues.length) {
            const submissionStatus = String(paper.is_finalized) === '1' ? 'complete' : 'incomplete';
            if (!submissionStatusValues.includes(submissionStatus)) {
                return false;
            }
        }

        const acceptanceStatusValues = selectedFilterValues('acceptanceStatusFilter');
        if (acceptanceStatusValues.length) {
            const acceptanceStatus = paper.adminOption?.acceptance_confirmation;
            const statusValue = acceptanceStatus === undefined || acceptanceStatus === null || acceptanceStatus === ''
                ? 'none'
                : String(acceptanceStatus);
            if (!acceptanceStatusValues.includes(statusValue)) {
                return false;
            }
        }

        const preferenceValues = selectedFilterValues('presentationPreferenceFilter');
        const presentationPreference = paper.adminOption?.presentation_preference
            ?? paper.type?.type
            ?? paper.presentation_preference;
        if (preferenceValues.length && !preferenceValues.includes(String(presentationPreference ?? ''))) {
            return false;
        }

        const participationValues = selectedFilterValues('meetingParticipationFilter');
        if (participationValues.length) {
            const authorStatuses = (paper.authors || [])
                .map(author => String(author.acceptance?.acceptance_confirmation ?? ''))
                .filter(status => status === '1' || status === '2');
            const hasMatchingResponse = authorStatuses.some(status => participationValues.includes(status));
            const hasNoReply = participationValues.includes('none') && authorStatuses.length === 0;
            if (!hasMatchingResponse && !hasNoReply) {
                return false;
            }
        }

        return true;
    }

    function saveFilterState() {
        const checkedFilters = {};
        $('#abstractFilters input[type="checkbox"]:checked').each(function() {
            checkedFilters[this.name] = checkedFilters[this.name] || [];
            checkedFilters[this.name].push(String(this.value));
        });
        $('#abstractFilters select[name]').each(function() {
            if (this.value) {
                checkedFilters[this.name] = [String(this.value)];
            }
        });

        savedFilterState = {
            quickFindType: $('#quickFindType').val(),
            quickFindInput: $('#quickFindInput').val(),
            checkedFilters: checkedFilters,
            expanded: $('#abstractFiltersCollapse').hasClass('show')
        };

        try {
            localStorage.setItem(storageKey, JSON.stringify(savedFilterState));
        } catch (error) {
            console.warn('Could not save abstract filters to local storage:', error);
        }
    }

    function restoreFilterState() {
        try {
            const storedState = localStorage.getItem(storageKey);
            if (storedState) {
                const parsedState = JSON.parse(storedState);
                if (parsedState && typeof parsedState === 'object') {
                    savedFilterState = parsedState;
                }
            }
        } catch (error) {
            console.warn('Could not restore abstract filters from local storage:', error);
        }

        const quickFindType = savedFilterState.quickFindType || '';
        $('#quickFindType').val(quickFindType);
        $('#quickFindInput')
            .val(savedFilterState.quickFindInput || '')
            .prop('disabled', !quickFindType)
            .attr('placeholder', quickFindType === 'author'
                ? 'Enter author last name'
                : (quickFindType === 'abstract'
                    ? 'Enter abstract ID'
                    : (quickFindType === 'assigned' ? 'Enter assigned ID' : 'Select a search field first')));

        $('#abstractFilters input[type="checkbox"]').each(function() {
            const values = savedFilterState.checkedFilters?.[this.name];
            this.checked = Array.isArray(values) && values.includes(String(this.value));
        });
        $('#abstractFilters select[name]').each(function() {
            const values = savedFilterState.checkedFilters?.[this.name];
            $(this).val(Array.isArray(values) ? values[0] || '' : '');
        });

        const expanded = savedFilterState.expanded !== false;
        $('#abstractFiltersCollapse').toggleClass('show', expanded);
        $('#abstractFilters .card-header[data-bs-target="#abstractFiltersCollapse"]')
            .attr('aria-expanded', String(expanded));
    }

    function drawTable() {
        if ($.fn.DataTable.isDataTable('#abstractTable')) {
            $('#abstractTable').DataTable().draw();
        } else {
            updateResultsCount();
        }
    }

    function updateResultsCount() {
        let count = $('#abstractTable tbody tr').length;
        if ($.fn.DataTable.isDataTable('#abstractTable')) {
            count = $('#abstractTable').DataTable().rows({ search: 'applied' }).count();
        }
        $('#abstractResultsCount').text(`Results: ${count}`);
    }

    function initialize() {
        if (isInitialized) {
            return;
        }
        isInitialized = true;
        restoreFilterState();

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'abstractTable') {
                return true;
            }
            const paper = $(settings.aoData[dataIndex].nTr).data('filterPaper');
            return !paper || matchesPaperFilters(paper);
        });

        $('#abstractTable').off('draw.dt.abstractResults').on('draw.dt.abstractResults', updateResultsCount);
        updateResultsCount();

        $('#abstractFilters').on('change input', 'input, select', function() {
            saveFilterState();
            drawTable();
        });
        $('#abstractFiltersCollapse').on('shown.bs.collapse hidden.bs.collapse', saveFilterState);
        $('#quickFindType').on('change', function() {
            const type = $(this).val();
            $('#quickFindInput')
                .prop('disabled', !type)
                .attr('placeholder', type === 'author'
                    ? 'Enter author last name'
                    : (type === 'abstract'
                        ? 'Enter abstract ID'
                        : (type === 'assigned' ? 'Enter assigned ID' : 'Select a search field first')));
            saveFilterState();
            drawTable();
        });
        $('#clearAbstractFilters').on('click', function() {
            $('#abstractFilters input[type="checkbox"]').prop('checked', false);
            $('#abstractFilters select[name]').val('');
            $('#quickFindType').val('');
            $('#quickFindInput').val('').prop('disabled', true).attr('placeholder', 'Select a search field first');
            saveFilterState();
            drawTable();
        });
    }

    function populatePresentationPreferenceFilters(papers) {
        const preferenceMap = new Map();
        const excludedPreferences = ['abstract workshop', 'poster tour'];
        (papers || []).forEach(paper => {
            (paper.types || []).forEach(type => {
                if (type?.type !== undefined && type?.type !== null && type.name
                    && !excludedPreferences.includes(String(type.name).trim().toLowerCase())) {
                    preferenceMap.set(String(type.type), type.name);
                }
            });
        });

        const filters = $('#presentationPreferenceFilters').empty();
        preferenceMap.forEach((name, value) => {
            const id = `presentationPreference_${String(value).replace(/[^a-zA-Z0-9_-]/g, '_')}`;
            const $check = $('<input>', {
                class: 'form-check-input',
                type: 'checkbox',
                name: 'presentationPreferenceFilter',
                id: id,
                value: value
            });
            const $label = $('<label>', {
                class: 'form-check-label',
                for: id,
                text: name
            });
            filters.append($('<div>', { class: 'form-check' }).append($check, $label));
        });

        const selectedPreferences = savedFilterState.checkedFilters?.presentationPreferenceFilter;
        filters.find('input[name="presentationPreferenceFilter"]').each(function() {
            this.checked = Array.isArray(selectedPreferences) && selectedPreferences.includes(String(this.value));
        });
    }

    function populatePaperCategoryFilters(papers) {
        const categories = new Map();
        (papers || []).forEach(paper => {
            const categoryId = paper.abstract_category;
            const categoryName = paper.category?.name;
            if (categoryId !== undefined && categoryId !== null && categoryName) {
                categories.set(String(categoryId), categoryName);
            }
        });

        const filters = $('#paperCategoryFilters').empty();
        filters.append($('<option>', { value: '', text: 'All categories' }));
        categories.forEach((name, value) => {
            filters.append($('<option>', {
                value: value,
                text: name
            }));
        });

        const selectedCategories = savedFilterState.checkedFilters?.paperCategoryFilter;
        filters.val(Array.isArray(selectedCategories) ? selectedCategories[0] || '' : '');
    }

    window.adminAbstractPaperFilters = {
        initialize: initialize,
        updateResultsCount: updateResultsCount,
        populatePresentationPreferenceFilters: populatePresentationPreferenceFilters,
        populatePaperCategoryFilters: populatePaperCategoryFilters
    };
})(window, jQuery);
