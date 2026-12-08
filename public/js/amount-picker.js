/*
 * Amount picker (used by the campaign page and the quick-donate form).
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
            el.textContent = amount ? el.dataset.amountLabel.replace('{amount}', '\u2066$' + amount + '\u2069') : el.dataset.amountEmpty;
        });
    }

    document.querySelectorAll('form').forEach(function (form) {
        var custom = form.querySelector('[name=custom_amount]');
        var fixed = form.querySelectorAll('[name=fixed_amount]');
        if (!custom || !fixed.length) return;

        custom.addEventListener('input', function () {
            fixed.forEach(function (el) { el.checked = custom.value !== '' && el.value === custom.value; });
            updateLabels(form);
        });
        fixed.forEach(function (el) {
            el.addEventListener('change', function () { custom.value = ''; updateLabels(form); });
        });
        updateLabels(form);
    });
})();
