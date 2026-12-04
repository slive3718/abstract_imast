<div>
    <div>
        <p>
            <?= esc(acceptance_event()['travel_expense']) ?>
        </p>
    </div>

    <span class="text-danger">*</span> <input type="checkbox" name="travel_and_expense_terms" id="travel_and_expense_terms" value="yes" <?= !empty($acceptanceDetails) && $acceptanceDetails['travel_expenses'] == 'yes' ? 'checked' : ''?> >
    <label for="travel_and_expense_terms">I understand the travel and expenses terms.</label>
    <br>
</div>