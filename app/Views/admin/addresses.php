<?php echo view('admin/common/menu'); ?>
<main class="container mb-5" style="min-height: 900px; padding-top: 100px;">
    <div class="card">
        <div class="card-header bg-white">
            <h1 class="h3 mb-2">Addresses</h1>
            <p class="mb-0">Add a city and its country and state/province. Suggestions help you find existing records; matching records are reused instead of duplicated.</p>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('admin/addresses/save') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                        <input id="country" name="country" class="form-control address-suggestion" data-type="country" value="<?= esc(old('country') ?? '') ?>" required autocomplete="off">
                        <div class="form-text">Choose an existing country or enter a new one.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="state" class="form-label">State / Province</label>
                        <input id="state" name="state" class="form-control address-suggestion" data-type="state" value="<?= esc(old('state') ?? '') ?>" autocomplete="off">
                        <div class="form-text">Optional for places without a state or province.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                        <input id="city" name="city" class="form-control address-suggestion" data-type="city" value="<?= esc(old('city') ?? '') ?>" required autocomplete="off">
                        <div class="form-text">Choose a suggestion or enter a new city.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Save Address</button>
            </form>
        </div>
    </div>
</main>

<script>
    $(function () {
        $('.address-suggestion').each(function () {
            const input = $(this);
            input.autocomplete({
                minLength: 2,
                delay: 200,
                source: function (request, response) {
                    $.getJSON('<?= base_url('admin/addresses/suggestions') ?>', {
                        type: input.data('type'),
                        term: request.term,
                        country: $('#country').val(),
                        state: $('#state').val(),
                        city: $('#city').val()
                    }).done(response);
                }
            });
        });

        $('#country').on('input', function () {
            $('#state, #city').val('');
        });
        $('#country').on('autocompleteselect', function () {
            $('#state, #city').val('');
        });
        $('#state').on('input', function () {
            $('#city').val('');
        });
        $('#state').on('autocompleteselect', function () {
            $('#city').val('');
        });
    });
</script>
