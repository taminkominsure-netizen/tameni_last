@props([
    'name' => 'select',
    'label' => '',
    'placeholder' => 'اختر...',
    'options' => [],
    'value' => old(''),
    'required' => false,
    'floatingLabel' => true,
    'displayKey' => 'name',
    'valueKey' => 'id',
    'error' => null,
    'disabled' => false
])

@php
    $uniqueId = uniqid('select_');
    $hasValue = !empty($value);
@endphp

<div class="bcare-select-wrapper mb-4 {{ $floatingLabel ? 'floating-label' : '' }}" data-select-id="{{ $uniqueId }}">
    <div class="select-container {{ $hasValue ? 'has-value' : '' }}">
        <select
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-select {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            data-floating="{{ $floatingLabel ? 'true' : 'false' }}"
        >
            @if(!$required || $placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif

            @foreach($options as $option)
                @php
                    $optionValue = is_array($option) ? ($option[$valueKey] ?? $option['id'] ?? '') : $option;
                    $optionLabel = is_array($option) ? ($option[$displayKey] ?? $option['name'] ?? $optionValue) : $option;
                    $isSelected = (string)$value === (string)$optionValue;
                @endphp
                <option value="{{ $optionValue }}" {{ $isSelected ? 'selected' : '' }}>
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>

        @if($label && $floatingLabel)
            <label for="{{ $uniqueId }}" class="floating-label-text">
                {{ $label }}
                @if($required)
                    <span class="text-danger">*</span>
                @endif
            </label>
        @endif
    </div>

    @if($label && !$floatingLabel)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @endif
</div>

<style>
.bcare-select-wrapper {
    position: relative;
    font-family: 'Noto Sans Arabic', sans-serif;
}

.select-container {
    position: relative;
}

.form-select {
    padding: 1rem 2.5rem 1rem 1rem;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: white;
    cursor: pointer;
}

.form-select:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
    outline: none;
}

.form-select:disabled {
    background-color: #e9ecef;
    cursor: not-allowed;
}

/* Floating Label Styles */
.floating-label .select-container {
    position: relative;
}

.floating-label-text {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: white;
    padding: 0 0.5rem;
    color: #6c757d;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    pointer-events: none;
    z-index: 1;
}

.floating-label .form-select:focus ~ .floating-label-text,
.floating-label .select-container.has-value .floating-label-text {
    top: 0;
    font-size: 0.75rem;
    color: #146394;
    font-weight: 600;
}

.floating-label .form-select:disabled ~ .floating-label-text {
    background-color: #e9ecef;
}

/* Custom Arrow */
.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left 0.75rem center;
    background-size: 16px 12px;
}

.form-select:focus {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23146394' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .form-select {
        background-color: #1c2332;
        color: #f9f9f9;
        border-color: #495057;
    }

    .floating-label-text {
        background: #1c2332;
        color: #adb5bd;
    }

    .floating-label .form-select:focus ~ .floating-label-text,
    .floating-label .select-container.has-value .floating-label-text {
        color: #4da3d1;
    }
}

@media (max-width: 576px) {
    .form-select {
        padding: 0.875rem 2.25rem 0.875rem 0.875rem;
        font-size: 0.9375rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectWrappers = document.querySelectorAll('.bcare-select-wrapper');

    selectWrappers.forEach(wrapper => {
        const select = wrapper.querySelector('.form-select');
        const container = wrapper.querySelector('.select-container');

        if (!select || !container) return;

        // Toggle has-value class
        function updateValueState() {
            if (select.value && select.value !== '') {
                container.classList.add('has-value');
            } else {
                container.classList.remove('has-value');
            }
        }

        // Initial state
        updateValueState();

        // Listen for changes
        select.addEventListener('change', updateValueState);
        select.addEventListener('input', updateValueState);
    });
});
</script>
