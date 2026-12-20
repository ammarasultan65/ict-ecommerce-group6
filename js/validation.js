/**
 * PARFUMANTO Client-Side Form Validation (js/validation.js)
 * Handles password show/hide toggle, input formatting, and basic form checks.
 */

document.addEventListener('DOMContentLoaded', function () {

    // Helper: show or clear an error message below a form field
    function setFieldError(input, message) {
        var group = input.closest('.form-group') || input.parentElement;
        if (!group) return;

        var oldError = group.querySelector('.field-error');
        if (oldError) oldError.remove();

        if (message) {
            input.style.borderColor = '#8f1d2c';
            var error = document.createElement('div');
            error.className = 'field-error';
            error.textContent = message;
            group.appendChild(error);
        } else {
            input.style.borderColor = '';
        }
    }

    // 1. Show / Hide Password toggle button
    document.querySelectorAll('.password-toggle-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var wrapper = button.closest('.password-field-wrap');
            if (!wrapper) return;
            var input = wrapper.querySelector('input');
            if (!input) return;

            var showPassword = (input.type === 'password');
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');

            var eye    = button.querySelector('.icon-eye');
            var eyeOff = button.querySelector('.icon-eye-off');
            if (eye && eyeOff) {
                eye.style.display    = showPassword ? 'none' : 'block';
                eyeOff.style.display = showPassword ? 'block' : 'none';
            } else {
                button.textContent = showPassword ? 'Hide' : 'Show';
            }
        });
    });

    // 2. Keep phone, card number, expiry, and CVV inputs clean while typing
    document.addEventListener('input', function (event) {
        var target = event.target;

        if (target.matches('[data-phone="true"]')) {
            var hasPlus = target.value.charAt(0) === '+';
            var digits  = target.value.replace(/\D/g, '');
            if (target.hasAttribute('data-pk-mobile')) {
                target.value = hasPlus ? '+' + digits.slice(0, 12) : digits.slice(0, 11);
            } else {
                target.value = hasPlus ? '+' + digits.slice(0, 15) : digits.slice(0, 15);
            }
            return;
        }

        if (target.matches('[data-card-number="true"]')) {
            var cardDigits = target.value.replace(/\D/g, '').slice(0, 16);
            target.value = cardDigits.replace(/(.{4})/g, '$1 ').trim();
            return;
        }

        if (target.matches('[data-card-expiry="true"]')) {
            var expDigits = target.value.replace(/\D/g, '').slice(0, 4);
            if (expDigits.length > 2) {
                target.value = expDigits.slice(0, 2) + '/' + expDigits.slice(2);
            } else {
                target.value = expDigits;
            }
            return;
        }

        if (target.matches('[data-card-cvv="true"]')) {
            target.value = target.value.replace(/\D/g, '').slice(0, 4);
        }
    });

    // 3. Validate forms before submitting
    document.querySelectorAll('form[data-validate="true"]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var valid = true;
            var firstInvalid = null;

            function markInvalid(field, msg) {
                setFieldError(field, msg);
                valid = false;
                if (!firstInvalid) firstInvalid = field;
            }

            // Required fields
            form.querySelectorAll('[data-required="true"]').forEach(function (field) {
                if (field.offsetParent === null) {
                    setFieldError(field, '');
                    return;
                }
                var value = field.value.trim();
                var label = field.getAttribute('data-label') || 'This field';
                var minLen = parseInt(field.getAttribute('data-minlength') || '0', 10);

                if (value === '') {
                    markInvalid(field, label + ' is required.');
                } else if (field.type === 'email' && (value.indexOf('@') === -1 || value.indexOf('.') === -1)) {
                    markInvalid(field, 'Please enter a valid email address.');
                } else if (minLen > 0 && value.length < minLen) {
                    markInvalid(field, label + ' must be at least ' + minLen + ' characters.');
                } else {
                    setFieldError(field, '');
                }
            });

            // Phone number check
            form.querySelectorAll('[data-phone="true"]').forEach(function (phone) {
                if (phone.offsetParent === null) return;
                var value = phone.value.trim();

                if (phone.hasAttribute('data-pk-mobile')) {
                    var pkPattern = /^(?:\+923[0-9]{9}|03[0-9]{9})$/;
                    if (value === '') {
                        markInvalid(phone, 'Phone number is required. Enter 03123456789 or +923123456789.');
                    } else if (!pkPattern.test(value)) {
                        markInvalid(phone, 'Enter exactly 03123456789 or +923123456789.');
                    } else {
                        setFieldError(phone, '');
                    }
                } else if (value !== '' && !/^\+?[0-9]{7,15}$/.test(value)) {
                    markInvalid(phone, 'Enter a valid phone number.');
                } else {
                    setFieldError(phone, '');
                }
            });

            // Card fields check (only when visible)
            form.querySelectorAll('[data-card-number="true"]').forEach(function (field) {
                if (field.offsetParent === null) return;
                var digits = field.value.replace(/\D/g, '');
                if (digits.length < 13 || digits.length > 16) {
                    markInvalid(field, 'Enter a valid 13–16 digit card number.');
                } else {
                    setFieldError(field, '');
                }
            });

            form.querySelectorAll('[data-card-expiry="true"]').forEach(function (field) {
                if (field.offsetParent === null) return;
                if (!/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(field.value.trim())) {
                    markInvalid(field, 'Enter expiry date as MM/YY (for example, 09/28).');
                } else {
                    setFieldError(field, '');
                }
            });

            form.querySelectorAll('[data-card-cvv="true"]').forEach(function (field) {
                if (field.offsetParent === null) return;
                if (!/^[0-9]{3,4}$/.test(field.value.trim())) {
                    markInvalid(field, 'CVC / CVV must be 3 or 4 digits.');
                } else {
                    setFieldError(field, '');
                }
            });

            // Confirm password match
            var password = form.querySelector('input[name="password"]');
            var confirm  = form.querySelector('input[name="confirm_password"]');
            if (password && confirm && password.value !== confirm.value) {
                markInvalid(confirm, 'Passwords do not match.');
            }

            if (!valid) {
                event.preventDefault();
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            var submitBtn = form.querySelector('[data-loading-text]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = submitBtn.getAttribute('data-loading-text');
            }
        });
    });

    // 4. Highlight selected payment method card on checkout page
    var paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    if (paymentRadios.length > 0) {
        function syncPaymentCards() {
            document.querySelectorAll('.payment-option-card').forEach(function (card) {
                var radio = card.querySelector('input[type="radio"]');
                card.classList.toggle('is-selected', !!(radio && radio.checked));
            });
        }
        paymentRadios.forEach(function (radio) {
            radio.addEventListener('change', syncPaymentCards);
        });
        syncPaymentCards();
    }
});
