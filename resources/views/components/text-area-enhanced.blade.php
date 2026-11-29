@props([
    'name' => 'textarea',
    'label' => '',
    'placeholder' => '',
    'value' => old(''),
    'rows' => 5,
    'required' => false,
    'minlength' => null,
    'maxlength' => null,
    'showCounter' => true,
    'autoResize' => true,
    'error' => null
])

@php
    $uniqueId = uniqid('textarea_');
    $currentLength = mb_strlen($value);
@endphp

<div class="bcare-textarea-wrapper mb-4" data-textarea-id="{{ $uniqueId }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="textarea-container">
        <textarea
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-control {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $minlength ? "minlength={$minlength}" : '' }}
            {{ $maxlength ? "maxlength={$maxlength}" : '' }}
            data-auto-resize="{{ $autoResize ? 'true' : 'false' }}"
        >{{ $value }}</textarea>

        @if($showCounter && $maxlength)
            <div class="character-counter">
                <span class="current-count">{{ $currentLength }}</span>
                <span class="separator">/</span>
                <span class="max-count">{{ $maxlength }}</span>
            </div>
        @endif
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @elseif($minlength)
        <small class="form-text text-muted">
            الحد الأدنى: {{ $minlength }} حرف
            @if($maxlength)
                • الحد الأقصى: {{ $maxlength }} حرف
            @endif
        </small>
    @endif
</div>

<style>
.bcare-textarea-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.textarea-container {
    position: relative;
}

.form-control {
    padding: 1rem;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    font-size: 1rem;
    line-height: 1.6;
    transition: all 0.3s ease;
    resize: vertical;
}

.form-control:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
    outline: none;
}

.form-control.is-invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: left calc(0.375em + 0.1875rem) top calc(0.375em + 0.1875rem);
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.character-counter {
    position: absolute;
    bottom: 0.75rem;
    left: 0.75rem;
    font-size: 0.875rem;
    color: #6c757d;
    background: rgba(255, 255, 255, 0.9);
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-weight: 500;
}

.form-control:focus ~ .character-counter {
    color: #146394;
}

.character-counter .current-count {
    font-weight: 700;
}

.character-counter.warning {
    color: #fd7e14;
}

.character-counter.danger {
    color: #dc3545;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .form-control {
        background-color: #1c2332;
        color: #f9f9f9;
        border-color: #495057;
    }

    .character-counter {
        background: rgba(28, 35, 50, 0.9);
        color: #adb5bd;
    }

    .form-control:focus ~ .character-counter {
        color: #4da3d1;
    }
}

@media (max-width: 576px) {
    .form-control {
        padding: 0.875rem;
        font-size: 0.9375rem;
    }

    .character-counter {
        font-size: 0.8125rem;
        bottom: 0.5rem;
        left: 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const textareaWrappers = document.querySelectorAll('.bcare-textarea-wrapper');

    textareaWrappers.forEach(wrapper => {
        const textarea = wrapper.querySelector('.form-control');
        const counter = wrapper.querySelector('.character-counter');

        if (!textarea) return;

        // Character counter
        if (counter) {
            const maxLength = parseInt(textarea.getAttribute('maxlength'));
            const currentCountEl = counter.querySelector('.current-count');

            textarea.addEventListener('input', function() {
                const currentLength = this.value.length;
                currentCountEl.textContent = currentLength;

                // Color warnings
                const percentage = (currentLength / maxLength) * 100;

                counter.classList.remove('warning', 'danger');

                if (percentage >= 90) {
                    counter.classList.add('danger');
                } else if (percentage >= 75) {
                    counter.classList.add('warning');
                }
            });
        }

        // Auto-resize
        if (textarea.dataset.autoResize === 'true') {
            function autoResize() {
                textarea.style.height = 'auto';
                textarea.style.height = textarea.scrollHeight + 'px';
            }

            textarea.addEventListener('input', autoResize);

            // Initial resize
            autoResize();
        }

        // Validation messages
        const minLength = parseInt(textarea.getAttribute('minlength'));
        const maxLength = parseInt(textarea.getAttribute('maxlength'));

        textarea.addEventListener('input', function() {
            const currentLength = this.value.length;

            if (minLength && currentLength > 0 && currentLength < minLength) {
                this.setCustomValidity(`الحد الأدنى ${minLength} حرف (حالياً ${currentLength})`);
            } else if (maxLength && currentLength > maxLength) {
                this.setCustomValidity(`الحد الأقصى ${maxLength} حرف`);
            } else {
                this.setCustomValidity('');
            }
        });
    });
});
</script>
