/*
 * Amount picker (campaign page and quick-donate form), wired once with event delegation.
 * - typing a custom amount un-checks the preset buttons; picking a preset clears the custom field
 * - any element with [data-amount-label] shows its template with {amount} replaced by the chosen amount
 *   (e.g. the donate button reads "Donate $25" and follows the choice)
 */
(function () {
    function chosenAmount(form) {
        var custom = form.querySelector('[name=custom_amount]');
        var checked = form.querySelector('[name=fixed_amount]:checked');
        if (custom && custom.value !== '') return custom.value;
        return checked ? checked.value : '';
    }

    function updateLabels(form) {
        var amount = chosenAmount(form);
        form.querySelectorAll('[data-amount-label]').forEach(function (el) {
            el.textContent = amount ? el.dataset.amountLabel.replace('{amount}', '⁦$' + amount + '⁩') : el.dataset.amountEmpty;
        });
    }

    document.addEventListener('input', function (e) {
        if (e.target.name !== 'custom_amount') return;
        var form = e.target.form;
        form.querySelectorAll('[name=fixed_amount]').forEach(function (el) {
            el.checked = e.target.value !== '' && el.value === e.target.value;
        });
        updateLabels(form);
    });

    document.addEventListener('change', function (e) {
        if (e.target.name !== 'fixed_amount') return;
        var form = e.target.form;
        var custom = form.querySelector('[name=custom_amount]');
        if (custom) custom.value = '';
        updateLabels(form);
    });

    document.addEventListener('turbo:load', function () {
        document.querySelectorAll('form').forEach(function (form) {
            if (form.querySelector('[name=custom_amount]')) updateLabels(form);
        });
    });
})();
