document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('.validate-form');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var isValid = true;
            var fields = form.querySelectorAll('input, select, textarea');

            fields.forEach(function (field) {
                if (field.type === 'hidden' || field.disabled) {
                    return;
                }

                clearFieldError(field);

                var value = field.value.trim();
                var label = field.getAttribute('data-label') || field.getAttribute('name') || 'This field';
                var required = field.hasAttribute('required');

                if (required && value === '') {
                    showFieldError(field, label + ' is required.');
                    isValid = false;
                    return;
                }

                if (value !== '' && field.type === 'number') {
                    var number = Number(value);
                    var min = field.getAttribute('min');
                    var max = field.getAttribute('max');

                    if (min !== null && number < Number(min)) {
                        showFieldError(field, label + ' cannot be less than ' + min + '.');
                        isValid = false;
                        return;
                    }

                    if (max !== null && number > Number(max)) {
                        showFieldError(field, label + ' cannot be greater than ' + max + '.');
                        isValid = false;
                    }
                }

                if (value !== '' && field.type === 'password' && field.dataset.minLength) {
                    if (value.length < Number(field.dataset.minLength)) {
                        showFieldError(field, label + ' must be at least ' + field.dataset.minLength + ' characters.');
                        isValid = false;
                    }
                }
            });

            if (!isValid) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            var message = element.getAttribute('data-confirm') || 'Are you sure?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('.auto-dismiss').forEach(function (alertBox) {
        window.setTimeout(function () {
            alertBox.classList.add('fade-out');

            window.setTimeout(function () {
                if (alertBox.parentNode) {
                    alertBox.parentNode.removeChild(alertBox);
                }
            }, 350);
        }, 3500);
    });
});

function showFieldError(field, message) {
    field.classList.add('input-error');

    var nextElement = field.nextElementSibling;

    if (nextElement && nextElement.classList.contains('field-error')) {
        nextElement.textContent = message;
        return;
    }

    var error = document.createElement('small');
    error.className = 'field-error';
    error.textContent = message;
    field.insertAdjacentElement('afterend', error);
}

function clearFieldError(field) {
    field.classList.remove('input-error');

    var nextElement = field.nextElementSibling;

    if (nextElement && nextElement.classList.contains('field-error')) {
        nextElement.remove();
    }
}
