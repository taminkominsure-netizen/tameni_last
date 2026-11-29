@props([
    'name' => 'plate_number',
    'label' => null,
    'placeholder' => null,
    'value' => old('plate_number', ''),
    'required' => false,
    'error' => null,
    'locale' => null  // Auto-detect if not provided
])

@php
    $currentLocale = $locale ?? app()->getLocale();
    $isArabic = $currentLocale === 'ar';

    // Default labels and placeholders based on locale
    $defaultLabel = $isArabic ? 'رقم لوحة السيارة' : 'Vehicle Plate Number';
    $defaultPlaceholder = $isArabic ? 'مثال: أ ب ج ١٢٣٤' : 'Example: ABC 1234';

    $label = $label ?? $defaultLabel;
    $placeholder = $placeholder ?? $defaultPlaceholder;

    $uniqueId = uniqid('plate_');
@endphp

<div class="bcare-plate-number-wrapper mb-4" data-plate-id="{{ $uniqueId }}" data-locale="{{ $currentLocale }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="plate-number-container">
        <div class="plate-number-display">
            <div class="plate-visual {{ $isArabic ? 'plate-arabic' : 'plate-english' }}">
                <div class="plate-flag">
                    <svg width="30" height="40" viewBox="0 0 30 40" fill="none">
                        <!-- Saudi Flag -->
                        <rect width="30" height="40" fill="#165E3C"/>
                        <path d="M5 20 L15 15 L15 25 Z" fill="white"/>
                        <rect x="8" y="18" width="14" height="4" fill="white"/>
                        <circle cx="10" cy="13" r="2" fill="white"/>
                    </svg>
                </div>

                <div class="plate-content">
                    <div class="plate-top">
                        <span class="plate-ksa-text">{{ $isArabic ? 'المملكة العربية السعودية' : 'Kingdom of Saudi Arabia' }}</span>
                    </div>

                    <div class="plate-main">
                        @if($isArabic)
                            <input
                                type="text"
                                class="plate-input plate-letters-ar"
                                id="{{ $uniqueId }}_letters"
                                maxlength="3"
                                placeholder="أ ب ج"
                                data-input-type="letters"
                                dir="rtl"
                            >
                            <input
                                type="text"
                                class="plate-input plate-numbers-ar"
                                id="{{ $uniqueId }}_numbers"
                                maxlength="4"
                                placeholder="١٢٣٤"
                                data-input-type="numbers"
                                dir="rtl"
                            >
                        @else
                            <input
                                type="text"
                                class="plate-input plate-letters-en"
                                id="{{ $uniqueId }}_letters"
                                maxlength="3"
                                placeholder="ABC"
                                data-input-type="letters"
                                dir="ltr"
                            >
                            <input
                                type="text"
                                class="plate-input plate-numbers-en"
                                id="{{ $uniqueId }}_numbers"
                                maxlength="4"
                                placeholder="1234"
                                data-input-type="numbers"
                                dir="ltr"
                            >
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Hidden input for form submission -->
        <input
            type="hidden"
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            value="{{ $value }}"
            {{ $required ? 'required' : '' }}
            data-input-type="plate-number"
        >
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block mt-2">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <div class="plate-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                @if($isArabic)
                    رقم اللوحة: 3 حروف عربية و 4 أرقام هندية
                @else
                    Plate Number: 3 English letters and 4 digits
                @endif
            </small>
        </div>
    @endif
</div>

<style>
.bcare-plate-number-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.plate-number-container {
    position: relative;
}

.plate-number-display {
    display: flex;
    justify-content: center;
    padding: 1.5rem;
}

/* Plate Visual Container */
.plate-visual {
    display: flex;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 3px solid #146394;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    min-width: 400px;
    max-width: 500px;
    transition: all 0.3s ease;
}

.plate-visual:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(20, 99, 148, 0.25);
}

/* Saudi Flag Section */
.plate-flag {
    background: #165E3C;
    width: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 3px solid #146394;
}

.plate-arabic .plate-flag {
    order: 2;
    border-right: none;
    border-left: 3px solid #146394;
}

/* Plate Content */
.plate-content {
    flex: 1;
    padding: 1rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

/* Top KSA Text */
.plate-top {
    text-align: center;
    border-bottom: 2px solid #dee2e6;
    padding-bottom: 0.5rem;
}

.plate-ksa-text {
    font-size: 0.75rem;
    font-weight: 700;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.plate-arabic .plate-ksa-text {
    letter-spacing: 0;
}

/* Main Input Area */
.plate-main {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
}

.plate-arabic .plate-main {
    flex-direction: row-reverse;
}

/* Plate Inputs */
.plate-input {
    border: 2px solid #146394;
    border-radius: 8px;
    background: white;
    font-size: 2rem;
    font-weight: 900;
    text-align: center;
    padding: 0.5rem;
    transition: all 0.3s ease;
    outline: none;
}

.plate-input:focus {
    border-color: #0f4570;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.2);
    transform: scale(1.05);
}

/* Letters Input */
.plate-letters-ar,
.plate-letters-en {
    width: 120px;
    font-family: 'Noto Sans Arabic', sans-serif;
    color: #146394;
    letter-spacing: 0.25rem;
}

.plate-letters-ar {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.plate-letters-en {
    font-family: 'Courier New', monospace;
    text-transform: uppercase;
}

/* Numbers Input */
.plate-numbers-ar,
.plate-numbers-en {
    width: 140px;
    color: #2c3e50;
    letter-spacing: 0.5rem;
}

.plate-numbers-ar {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.plate-numbers-en {
    font-family: 'Courier New', monospace;
}

/* Validation States */
.plate-input.is-valid {
    border-color: #28a745;
    background-color: #f0fff4;
}

.plate-input.is-invalid {
    border-color: #dc3545;
    background-color: #fff5f5;
}

/* Responsive Design */
@media (max-width: 768px) {
    .plate-visual {
        min-width: 320px;
        max-width: 100%;
    }

    .plate-flag {
        width: 50px;
    }

    .plate-input {
        font-size: 1.5rem;
    }

    .plate-letters-ar,
    .plate-letters-en {
        width: 90px;
    }

    .plate-numbers-ar,
    .plate-numbers-en {
        width: 110px;
    }

    .plate-content {
        padding: 0.75rem 1rem;
    }
}

@media (max-width: 576px) {
    .plate-visual {
        min-width: 280px;
        flex-direction: column;
    }

    .plate-flag {
        width: 100%;
        height: 50px;
        border-right: none;
        border-bottom: 3px solid #146394;
    }

    .plate-arabic .plate-flag {
        border-left: none;
        border-bottom: 3px solid #146394;
        order: 0;
    }

    .plate-input {
        font-size: 1.25rem;
    }

    .plate-letters-ar,
    .plate-letters-en {
        width: 80px;
        letter-spacing: 0.15rem;
    }

    .plate-numbers-ar,
    .plate-numbers-en {
        width: 100px;
        letter-spacing: 0.3rem;
    }
}

/* Animation */
@keyframes plateGlow {
    0%, 100% {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }
    50% {
        box-shadow: 0 8px 32px rgba(20, 99, 148, 0.35);
    }
}

.plate-visual.filled {
    animation: plateGlow 2s ease-in-out infinite;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const plateWrappers = document.querySelectorAll('.bcare-plate-number-wrapper');

    plateWrappers.forEach(wrapper => {
        const locale = wrapper.dataset.locale;
        const isArabic = locale === 'ar';
        const lettersInput = wrapper.querySelector('[data-input-type="letters"]');
        const numbersInput = wrapper.querySelector('[data-input-type="numbers"]');
        const hiddenInput = wrapper.querySelector('[data-input-type="plate-number"]');
        const plateVisual = wrapper.querySelector('.plate-visual');

        // Arabic letter mapping
        const arabicLetters = {
            'أ': 'A', 'ب': 'B', 'ح': 'C', 'د': 'D', 'ر': 'E', 'س': 'F', 'ص': 'G',
            'ط': 'H', 'ع': 'I', 'ق': 'J', 'ك': 'K', 'ل': 'L', 'م': 'M', 'ن': 'N',
            'ه': 'H', 'و': 'O', 'ى': 'P', 'ي': 'Q', 'ت': 'T', 'ث': 'V', 'ج': 'J',
            'خ': 'X', 'ذ': 'Z', 'ز': 'Z', 'ش': 'S', 'ض': 'U', 'ظ': 'Y', 'غ': 'G',
            'ف': 'F'
        };

        const arabicNumbers = {
            '٠': '0', '١': '1', '٢': '2', '٣': '3', '٤': '4',
            '٥': '5', '٦': '6', '٧': '7', '٨': '8', '٩': '9'
        };

        const englishToArabicNumbers = {
            '0': '٠', '1': '١', '2': '٢', '3': '٣', '4': '٤',
            '5': '٥', '6': '٦', '7': '٧', '8': '٨', '9': '٩'
        };

        // Update combined value
        function updatePlateNumber() {
            const letters = lettersInput.value.trim();
            const numbers = numbersInput.value.trim();

            let combinedValue = '';

            if (isArabic) {
                // Arabic format: convert to English for storage
                const lettersEn = letters.split('').map(c => arabicLetters[c] || c).join('');
                const numbersEn = numbers.split('').map(c => arabicNumbers[c] || c).join('');
                combinedValue = lettersEn && numbersEn ? `${lettersEn} ${numbersEn}` : '';
            } else {
                // English format
                combinedValue = letters && numbers ? `${letters} ${numbers}` : '';
            }

            hiddenInput.value = combinedValue;

            // Update visual state
            if (letters.length > 0 && numbers.length > 0) {
                plateVisual.classList.add('filled');
            } else {
                plateVisual.classList.remove('filled');
            }

            // Validation
            validatePlate();
        }

        // Validate plate number
        function validatePlate() {
            const letters = lettersInput.value.trim();
            const numbers = numbersInput.value.trim();

            let lettersValid = false;
            let numbersValid = false;

            if (isArabic) {
                // Arabic validation
                lettersValid = letters.length === 3 && /^[\u0600-\u06FF]{3}$/.test(letters);
                numbersValid = numbers.length === 4 && /^[\u0660-\u0669]{4}$/.test(numbers);
            } else {
                // English validation
                lettersValid = letters.length === 3 && /^[A-Z]{3}$/i.test(letters);
                numbersValid = numbers.length === 4 && /^[0-9]{4}$/.test(numbers);
            }

            // Update input states
            if (letters.length > 0) {
                lettersInput.classList.toggle('is-valid', lettersValid);
                lettersInput.classList.toggle('is-invalid', !lettersValid);
            } else {
                lettersInput.classList.remove('is-valid', 'is-invalid');
            }

            if (numbers.length > 0) {
                numbersInput.classList.toggle('is-valid', numbersValid);
                numbersInput.classList.toggle('is-invalid', !numbersValid);
            } else {
                numbersInput.classList.remove('is-valid', 'is-invalid');
            }

            // Update hidden input validation
            if (lettersValid && numbersValid) {
                hiddenInput.setCustomValidity('');
            } else if (letters.length > 0 || numbers.length > 0) {
                hiddenInput.setCustomValidity(
                    isArabic
                        ? 'رقم اللوحة غير صحيح. يجب إدخال 3 حروف عربية و 4 أرقام'
                        : 'Invalid plate number. Must be 3 letters and 4 digits'
                );
            } else {
                hiddenInput.setCustomValidity('');
            }
        }

        // Letters input handling
        lettersInput.addEventListener('input', function(e) {
            if (isArabic) {
                // Allow only Arabic letters
                this.value = this.value.replace(/[^\u0600-\u06FF]/g, '');
            } else {
                // Allow only English letters and auto-uppercase
                this.value = this.value.replace(/[^a-zA-Z]/g, '').toUpperCase();
            }
            updatePlateNumber();
        });

        // Numbers input handling
        numbersInput.addEventListener('input', function(e) {
            if (isArabic) {
                // Allow only Arabic-Indic numerals or convert English digits
                this.value = this.value.split('').map(c => {
                    return englishToArabicNumbers[c] || (c >= '٠' && c <= '٩' ? c : '');
                }).join('');
            } else {
                // Allow only English numerals
                this.value = this.value.replace(/[^0-9]/g, '');
            }
            updatePlateNumber();
        });

        // Prevent paste of invalid characters
        lettersInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');

            if (isArabic) {
                const cleaned = pastedData.replace(/[^\u0600-\u06FF]/g, '').substring(0, 3);
                this.value = cleaned;
            } else {
                const cleaned = pastedData.replace(/[^a-zA-Z]/g, '').toUpperCase().substring(0, 3);
                this.value = cleaned;
            }
            updatePlateNumber();
        });

        numbersInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');

            if (isArabic) {
                const cleaned = pastedData.split('').map(c =>
                    englishToArabicNumbers[c] || (c >= '٠' && c <= '٩' ? c : '')
                ).join('').substring(0, 4);
                this.value = cleaned;
            } else {
                const cleaned = pastedData.replace(/[^0-9]/g, '').substring(0, 4);
                this.value = cleaned;
            }
            updatePlateNumber();
        });

        // Auto-focus handling
        lettersInput.addEventListener('keyup', function(e) {
            if (this.value.length === 3) {
                numbersInput.focus();
            }
        });

        // Backspace handling
        numbersInput.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value.length === 0) {
                lettersInput.focus();
            }
        });

        // Initialize from hidden input value if exists
        if (hiddenInput.value) {
            const parts = hiddenInput.value.split(' ');
            if (parts.length === 2) {
                if (isArabic) {
                    // Convert English to Arabic
                    const reverseArabicLetters = Object.fromEntries(
                        Object.entries(arabicLetters).map(([k, v]) => [v, k])
                    );
                    lettersInput.value = parts[0].split('').map(c => reverseArabicLetters[c] || c).join('');
                    numbersInput.value = parts[1].split('').map(c => englishToArabicNumbers[c] || c).join('');
                } else {
                    lettersInput.value = parts[0];
                    numbersInput.value = parts[1];
                }
                updatePlateNumber();
            }
        }
    });
});
</script>
