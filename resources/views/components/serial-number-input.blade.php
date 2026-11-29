@props([
    'name' => 'serial_number',
    'label' => 'الرقم التسلسلي',
    'placeholder' => 'أدخل الرقم التسلسلي (8-10 أرقام)',
    'value' => old('serial_number', ''),
    'required' => false,
    'error' => null
])

@php
    $uniqueId = uniqid('serial_');
@endphp

<div class="bcare-serial-number-wrapper mb-4">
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
                <path d="M4 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-2zm0 4a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-5zM3.5 1A1.5 1.5 0 0 0 2 2.5v11A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5v-11A1.5 1.5 0 0 0 12.5 1h-9z"/>
            </svg>
        </span>
        <input
            type="text"
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-control {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            minlength="8"
            maxlength="10"
            pattern="[0-9]{8,10}"
            inputmode="numeric"
            {{ $required ? 'required' : '' }}
            data-input-type="serial-number"
        >
        <span class="input-group-text counter-text">
            <span class="current-length">{{ mb_strlen($value) }}</span>/10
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
            رقم مكوّن من 8 إلى 10 خانات رقمية فقط
        </small>
    @endif
</div>

<style>
.bcare-serial-number-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.bcare-serial-number-wrapper .input-group-text {
    border: 2px solid #dee2e6;
    transition: all 0.3s ease;
}

.bcare-serial-number-wrapper .form-control {
    border: 2px solid #dee2e6;
    font-size: 1.1rem;
    font-weight: 600;
    letter-spacing: 2px;
    font-family: 'Courier New', monospace;
    text-align: center;
}

.bcare-serial-number-wrapper .form-control:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
}

.bcare-serial-number-wrapper .form-control:focus ~ .input-group-text,
.bcare-serial-number-wrapper .input-group:focus-within .input-group-text {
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

.bcare-serial-number-wrapper .form-control.is-invalid {
    border-color: #dc3545;
}

.bcare-serial-number-wrapper .form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serialInputs = document.querySelectorAll('[data-input-type="serial-number"]');

    serialInputs.forEach(input => {
        const wrapper = input.closest('.bcare-serial-number-wrapper');
        const counterEl = wrapper.querySelector('.current-length');

        // Only allow numbers
        input.addEventListener('input', function(e) {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');

            // Update counter
            if (counterEl) {
                counterEl.textContent = this.value.length;
            }

            // Real-time validation
            const length = this.value.length;
            if (length >= 8 && length <= 10) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                this.setCustomValidity('');
            } else if (length > 0) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                this.setCustomValidity('الرقم التسلسلي يجب أن يكون من 8 إلى 10 أرقام');
            } else {
                this.classList.remove('is-valid', 'is-invalid');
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
