/**
 * PARFUMANTO Client-Side Form Validation (js/validation.js)
 * Validates every form before submission and displays clean inline error messages.
 * Also manages interactive payment option selection and submit spinner on checkout.
 */

document.addEventListener('DOMContentLoaded', function () {
    /**
     * Helper to show or clear an inline error message below an input.
     */
    function setFieldError(input, message) {
        var group = input.closest('.form-group') || input.parentElement;
        if (!group) return;
        var existing = group.querySelector('.field-error');
        if (existing) existing.remove();

        if (message) {
            input.style.borderColor = '#8f1d2c';
            var err = document.createElement('div');
            err.className = 'field-error';
            err.textContent = message;
            group.appendChild(err);
        } else {
            input.style.borderColor = '';
        }
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    /**
     * Attach validation to any form with [data-validate="true"]
     */
    document.querySelectorAll('form[data-validate="true"]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var isValid = true;
            var firstBad = null;

            // Validate required inputs, textareas, and selects that are visible
            form.querySelectorAll('[data-required="true"]').forEach(function (field) {
                // Skip hidden conditional payment fields
                if (field.offsetParent === null) {
                    setFieldError(field, '');
                    return;
                }

                var val = field.value.trim();
                var label = field.getAttribute('data-label') || 'This field';

                if (val === '') {
                    setFieldError(field, label + ' is required.');
                    isValid = false;
                    if (!firstBad) firstBad = field;
                    return;
                }

                if (field.type === 'email' && !isValidEmail(val)) {
                    setFieldError(field, 'Please enter a valid email address.');
                    isValid = false;
                    if (!firstBad) firstBad = field;
                    return;
                }

                var minLen = parseInt(field.getAttribute('data-minlength') || '0', 10);
                if (minLen > 0 && val.length < minLen) {
                    setFieldError(field, label + ' must be at least ' + minLen + ' characters.');
                    isValid = false;
                    if (!firstBad) firstBad = field;
                    return;
                }

                setFieldError(field, '');
            });

            // Password confirmation check if present
            var passField = form.querySelector('input[name="password"]');
            var confirmField = form.querySelector('input[name="confirm_password"]');
            if (passField && confirmField && passField.value !== confirmField.value) {
                setFieldError(confirmField, 'Passwords do not match.');
                isValid = false;
                if (!firstBad) firstBad = confirmField;
            }

            if (!isValid) {
                e.preventDefault();
                if (firstBad) firstBad.focus();
                return;
            }

            // Show subtle loading spinner on checkout place-order button
            var submitBtn = form.querySelector('[data-loading-text]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> ' + submitBtn.getAttribute('data-loading-text');
            }
        });
    });

    // --------------------------------------------------------------
    // Checkout Payment Method Radio Cards
    // --------------------------------------------------------------
    var paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    if (paymentRadios.length > 0) {
        function syncPaymentCards() {
            document.querySelectorAll('.payment-option-card').forEach(function (card) {
                var radio = card.querySelector('input[type="radio"]');
                card.classList.toggle('is-selected', radio && radio.checked);
            });
        }
        paymentRadios.forEach(function (r) {
            r.addEventListener('change', syncPaymentCards);
        });
        syncPaymentCards();
    }
});
