@props([
    'name' => 'vin_number',
    'label' => 'رقم الهيكل (VIN)',
    'placeholder' => 'أدخل رقم الهيكل (17 خانة)',
    'value' => old('vin_number', ''),
    'required' => false,
    'error' => null
])

@php
    $uniqueId = uniqid('vin_');
@endphp

<div class="bcare-vin-number-wrapper mb-4">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="input-group">
        <span class="input-group-text bg-light">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5v-7zm1.294 7.456A1.999 1.999 0 0 1 4.732 11h5.536a2.01 2.01 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456zM12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12v4zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
            </svg>
        </span>
        <input
            type="text"
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-control {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
            placeholder="{{ $placeholder }}"
            value="{{ strtoupper($value) }}"
            minlength="17"
            maxlength="17"
            pattern="[A-Z0-9]{17}"
            {{ $required ? 'required' : '' }}
            data-input-type="vin-number"
            style="text-transform: uppercase; letter-spacing: 1px;"
        >
        <span class="input-group-text counter-text">
            <span class="current-length">{{ mb_strlen($value) }}</span>/17
        </span>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <small class="form-text text-muted d-flex align-items-center mt-2">
            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
            </svg>
            رقم الهيكل يتكوّن دائمًا من 17 خانة (A-Z + 0-9) - سيتم تحويل الحروف تلقائياً لأحرف كبيرة
        </small>
    @endif
</div>

<style>
.bcare-vin-number-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.bcare-vin-number-wrapper .input-group-text {
    border: 2px solid #dee2e6;
    transition: all 0.3s ease;
}

.bcare-vin-number-wrapper .form-control {
    border: 2px solid #dee2e6;
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: 1px !important;
    font-family: 'Courier New', monospace;
    text-align: left;
    direction: ltr;
}

.bcare-vin-number-wrapper .form-control:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
}

.bcare-vin-number-wrapper .form-control:focus ~ .input-group-text,
.bcare-vin-number-wrapper .input-group:focus-within .input-group-text {
    border-color: #146394;
    background-color: #f0f8ff;
    color: #146394;
}

.counter-text {
    font-size: 0.875rem;
    font-weight: 600;
    min-width: 60px;
}

.counter-text .current-length {
    font-weight: 700;
    color: #146394;
}

.counter-text .current-length.complete {
    color: #28a745;
}

.bcare-vin-number-wrapper .form-control.is-invalid {
    border-color: #dc3545;
}

.bcare-vin-number-wrapper .form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

/* VIN highlighting every 4 characters */
.bcare-vin-number-wrapper .form-control::placeholder {
    letter-spacing: normal;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const vinInputs = document.querySelectorAll('[data-input-type="vin-number"]');

    vinInputs.forEach(input => {
        const wrapper = input.closest('.bcare-vin-number-wrapper');
        const counterEl = wrapper.querySelector('.current-length');

        // Convert to uppercase and allow only A-Z and 0-9
        input.addEventListener('input', function(e) {
            // Convert to uppercase
            let value = this.value.toUpperCase();

            // Remove invalid characters (keep only A-Z and 0-9, exclude I, O, Q)
            // VIN numbers don't use I, O, Q to avoid confusion with 1, 0
            value = value.replace(/[^A-HJ-NPR-Z0-9]/g, '');

            this.value = value;

            // Update counter
            if (counterEl) {
                counterEl.textContent = value.length;

                if (value.length === 17) {
                    counterEl.classList.add('complete');
                } else {
                    counterEl.classList.remove('complete');
                }
            }

            // Real-time validation
            if (value.length === 17) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                this.setCustomValidity('');
            } else if (value.length > 0) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                this.setCustomValidity(`رقم الهيكل يجب أن يكون 17 خانة بالضبط (حالياً ${value.length})`);
            } else {
                this.classList.remove('is-valid', 'is-invalid');
                this.setCustomValidity('');
            }
        });

        // Prevent invalid characters
        input.addEventListener('keypress', function(e) {
            const char = e.key.toUpperCase();
            // Allow only A-Z (except I, O, Q) and 0-9
            if (!/[A-HJ-NPR-Z0-9]/.test(char) && e.key !== 'Backspace' && e.key !== 'Delete' && e.key !== 'Tab') {
                e.preventDefault();
            }
        });

        // Paste validation
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const validChars = pastedData.toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '').substring(0, 17);
            this.value = validChars;
            this.dispatchEvent(new Event('input'));
        });

        // Initial validation
        if (input.value.length > 0) {
            input.dispatchEvent(new Event('input'));
        }
    });
});
</script>
