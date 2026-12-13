/**
 * PARFUMANTO Client-Side Form Validation (js/validation.js)
 * Validates every form before submission and displays clean inline error messages.
 * Also handles:
 *  - Show/hide password eye toggle buttons
 *  - Phone number input restriction (digits 0-9 and optional leading + only)
 *  - Checkout payment option card selection and submit spinner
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

    // --------------------------------------------------------------
    // Show / Hide Password Eye Toggle Buttons (event delegation)
    // --------------------------------------------------------------
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.password-toggle-btn');
        if (!btn) return;
        var wrap = btn.closest('.password-field-wrap');
        if (!wrap) return;
        var input = wrap.querySelector('input');
        if (!input) return;

        var isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

        var eyeOpen = btn.querySelector('.icon-eye');
        var eyeOff  = btn.querySelector('.icon-eye-off');
        if (eyeOpen && eyeOff) {
            eyeOpen.style.display = isHidden ? 'none' : 'block';
            eyeOff.style.display  = isHidden ? 'block' : 'none';
        } else {
            btn.textContent = isHidden ? 'Hide' : 'Show';
        }
    });

    // --------------------------------------------------------------
    // Phone Input Restriction (digits 0-9 and optional leading + only)
    // --------------------------------------------------------------
    function sanitizePhoneValue(val) {
        var trimmed = (val || '').replace(/[^0-9+]/g, '');
        // Allow '+' only as the very first character
        var hasLeadingPlus = trimmed.charAt(0) === '+';
        var digitsOnly = trimmed.replace(/\+/g, '');
        return (hasLeadingPlus ? '+' : '') + digitsOnly;
    }

    document.addEventListener('input', function (e) {
        var phoneInput = e.target.closest('[data-phone="true"]');
        if (phoneInput) {
            var cleaned = sanitizePhoneValue(phoneInput.value);
            if (phoneInput.value !== cleaned) {
                phoneInput.value = cleaned;
            }
            return;
        }

        // Demo Card Number: digits only, grouped in 4s (max 16 digits)
        var cardNum = e.target.closest('[data-card-number="true"]');
        if (cardNum) {
            var digits = cardNum.value.replace(/\D/g, '').slice(0, 16);
            cardNum.value = digits.replace(/(.{4})/g, '$1 ').trim();
            return;
        }

        // Card Expiry: digits only, auto-formatted as MM/YY
        var cardExp = e.target.closest('[data-card-expiry="true"]');
        if (cardExp) {
            var expDigits = cardExp.value.replace(/\D/g, '').slice(0, 4);
            cardExp.value = expDigits.length > 2 ? expDigits.slice(0, 2) + '/' + expDigits.slice(2) : expDigits;
            return;
        }

        // Card CVC / CVV: digits only (max 4 digits)
        var cardCvv = e.target.closest('[data-card-cvv="true"]');
        if (cardCvv) {
            cardCvv.value = cardCvv.value.replace(/\D/g, '').slice(0, 4);
        }
    });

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

            // Validate phone number format (if required or non-empty)
            form.querySelectorAll('[data-phone="true"]').forEach(function (phoneField) {
                if (phoneField.offsetParent === null) return;
                var val = sanitizePhoneValue(phoneField.value.trim());
                phoneField.value = val;

                if (val !== '' && !/^\+?[0-9]{7,15}$/.test(val)) {
                    setFieldError(phoneField, 'Enter 7–15 digits (optional + at start, e.g. +923001234567).');
                    isValid = false;
                    if (!firstBad) firstBad = phoneField;
                } else if (val !== '' || !phoneField.hasAttribute('data-required')) {
                    if (!phoneField.hasAttribute('data-required')) {
                        setFieldError(phoneField, '');
                    }
                }
            });

            // Validate Demo Card fields when visible (numbers / MM/YY / 3-4 digit CVC)
            form.querySelectorAll('[data-card-number="true"]').forEach(function (cardField) {
                if (cardField.offsetParent === null) return;
                var digits = cardField.value.replace(/\D/g, '');
                if (digits.length < 13 || digits.length > 16) {
                    setFieldError(cardField, 'Enter a valid 13–16 digit card number.');
                    isValid = false;
                    if (!firstBad) firstBad = cardField;
                }
            });

            form.querySelectorAll('[data-card-expiry="true"]').forEach(function (expField) {
                if (expField.offsetParent === null) return;
                if (!/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(expField.value.trim())) {
                    setFieldError(expField, 'Enter expiry date as MM/YY (e.g. 09/28).');
                    isValid = false;
                    if (!firstBad) firstBad = expField;
                }
            });

            form.querySelectorAll('[data-card-cvv="true"]').forEach(function (cvvField) {
                if (cvvField.offsetParent === null) return;
                if (!/^[0-9]{3,4}$/.test(cvvField.value.trim())) {
                    setFieldError(cvvField, 'CVC / CVV must be 3 or 4 digits.');
                    isValid = false;
                    if (!firstBad) firstBad = cvvField;
                }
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
