@props([
    'name' => 'identity_number',
    'label' => 'رقم الهوية الوطنية / الإقامة',
    'placeholder' => 'أدخل رقم الهوية أو الإقامة (10 أرقام)',
    'value' => old('identity_number', ''),
    'required' => false,
    'error' => null
])

@php
    $uniqueId = uniqid('identity_');
@endphp

<div class="bcare-identity-number-wrapper mb-4" data-identity-id="{{ $uniqueId }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="input-group">
        <input
            type="text"
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-control {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            minlength="10"
            maxlength="10"
            pattern="[12][0-9]{9}"
            inputmode="numeric"
            {{ $required ? 'required' : '' }}
            data-input-type="identity-number"
        >
        <span class="input-group-text bg-light identity-icon">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm9 1.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4a.5.5 0 0 0-.5.5zM9 8a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4A.5.5 0 0 0 9 8zm1 2.5a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 0-1h-3a.5.5 0 0 0-.5.5zm-1 2C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 0 2 13h6.96c.026-.163.04-.33.04-.5zM7 6a2 2 0 1 0-4 0 2 2 0 0 0 4 0z"/>
            </svg>
        </span>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <div class="identity-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                رقم الهوية الوطنية أو الإقامة - 10 خانات، يبدأ بـ 1 أو 2
            </small>
        </div>
    @endif
</div>

<style>
.bcare-identity-number-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.bcare-identity-number-wrapper .input-group-text {
    border: 2px solid #dee2e6;
    transition: all 0.3s ease;
}

.bcare-identity-number-wrapper .form-control {
    border: 2px solid #dee2e6;
    font-size: 1.1rem;
    font-weight: 600;
    letter-spacing: 2px;
    font-family: 'Courier New', monospace;
    text-align: center;
}

.bcare-identity-number-wrapper .form-control:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
}

.bcare-identity-number-wrapper .form-control:focus ~ .input-group-text,
.bcare-identity-number-wrapper .input-group:focus-within .input-group-text {
    border-color: #146394;
}

/* Icon Styles */
.identity-icon {
    background-color: #f8f9fa;
}

.identity-icon.valid {
    background-color: #d4edda !important;
    border-color: #28a745 !important;
    color: #155724;
}

/* Validation Styles */
.bcare-identity-number-wrapper .form-control.is-invalid {
    border-color: #dc3545;
}

.bcare-identity-number-wrapper .form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    padding-right: calc(1.5em + 0.75rem);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const identityInputs = document.querySelectorAll('[data-input-type="identity-number"]');

    identityInputs.forEach(input => {
        const wrapper = input.closest('.bcare-identity-number-wrapper');
        const iconSpan = wrapper.querySelector('.identity-icon');

        // Only allow numbers
        input.addEventListener('input', function(e) {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');

            const value = this.value;
            const length = value.length;

            // Real-time validation
            if (length === 10) {
                const firstDigit = value[0];
                if (firstDigit === '1' || firstDigit === '2') {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    iconSpan.classList.add('valid');
                    this.setCustomValidity('');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                    iconSpan.classList.remove('valid');
                    this.setCustomValidity('رقم الهوية يجب أن يبدأ بـ 1 أو 2');
                }
            } else if (length > 0) {
                this.classList.remove('is-valid');
                iconSpan.classList.remove('valid');
                if (length < 10) {
                    this.classList.add('is-invalid');
                    this.setCustomValidity(`رقم الهوية يجب أن يكون 10 أرقام (حالياً ${length})`);
                }
            } else {
                this.classList.remove('is-valid', 'is-invalid');
                iconSpan.classList.remove('valid');
                this.setCustomValidity('');
            }
        });

        // Prevent non-numeric input
        input.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete' && e.key !== 'Tab') {
                e.preventDefault();
            }
        });

        // Paste validation
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const numericOnly = pastedData.replace(/[^0-9]/g, '').substring(0, 10);
            this.value = numericOnly;
            this.dispatchEvent(new Event('input'));
        });

        // Initial validation
        if (input.value.length > 0) {
            input.dispatchEvent(new Event('input'));
        }
    });
});
</script>
