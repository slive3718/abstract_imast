<div>
    <div>
        <p>
            For the <?= esc(acceptance_event()['ordinal']) ?> <?= esc(acceptance_event()['name']) ?> (<?= esc(acceptance_event()['short_name']) ?>), scheduled for <?= esc(acceptance_event()['dates']) ?> in <?= esc(acceptance_event()['city']) ?>, <?= esc(acceptance_event()['country']) ?>,
            faculty are responsible for their own travel, housing, and social event add-on costs.
        </p>
    </div>

    <span class="text-danger">*</span> <input type="checkbox" name="travel_and_expense_terms" id="travel_and_expense_terms" value="yes" <?= !empty($acceptanceDetails) && $acceptanceDetails['travel_expenses'] == 'yes' ? 'checked' : ''?> >
    <label for="travel_and_expense_terms">I understand the travel and expenses terms.</label>
    <br>
</div>