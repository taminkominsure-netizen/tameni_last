@props([
    'name' => 'driving_years',
    'label' => null,
    'value' => old('driving_years', ''),
    'required' => false,
    'error' => null,
    'locale' => null
])

@php
    $uniqueId = uniqid('driving_years_');
    $currentLocale = $locale ?? app()->getLocale();
    $isArabic = $currentLocale === 'ar';

    // Default label
    $label = $label ?? ($isArabic ? 'عدد سنوات القيادة' : 'Years of Driving Experience');

    $yearOptions = [
        [
            'value' => '',
            'label_ar' => 'اختر عدد السنوات',
            'label_en' => 'Select Years',
            'icon' => '❓',
            'disabled' => true
        ],
        [
            'value' => '0',
            'label_ar' => 'أقل من سنة',
            'label_en' => 'Less than 1 year',
            'icon' => '🔰',
            'description_ar' => 'سائق جديد',
            'description_en' => 'New driver'
        ],
        [
            'value' => '1',
            'label_ar' => 'سنة واحدة',
            'label_en' => '1 year',
            'icon' => '1️⃣',
            'description_ar' => 'خبرة محدودة',
            'description_en' => 'Limited experience'
        ],
        [
            'value' => '2',
            'label_ar' => 'سنتان',
            'label_en' => '2 years',
            'icon' => '2️⃣',
            'description_ar' => 'خبرة متوسطة',
            'description_en' => 'Moderate experience'
        ],
        [
            'value' => '3-5',
            'label_ar' => 'من 3 إلى 5 سنوات',
            'label_en' => '3 to 5 years',
            'icon' => '📊',
            'description_ar' => 'خبرة جيدة',
            'description_en' => 'Good experience'
        ],
        [
            'value' => '6-9',
            'label_ar' => 'من 6 إلى 9 سنوات',
            'label_en' => '6 to 9 years',
            'icon' => '⭐',
            'description_ar' => 'خبرة ممتازة',
            'description_en' => 'Excellent experience'
        ],
        [
            'value' => '10+',
            'label_ar' => '10 سنوات فأكثر',
            'label_en' => '10+ years',
            'icon' => '🏆',
            'description_ar' => 'خبرة احترافية',
            'description_en' => 'Professional experience'
        ],
    ];

    // Get label and description based on locale
    $getLabel = function($option) use ($isArabic) {
        return $isArabic ? $option['label_ar'] : $option['label_en'];
    };

    $getDescription = function($option) use ($isArabic) {
        return $isArabic ? ($option['description_ar'] ?? '') : ($option['description_en'] ?? '');
    };
@endphp

<div class="bcare-driving-years-wrapper mb-4" data-years-id="{{ $uniqueId }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="custom-select-wrapper">
        <select
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-select d-none"
            {{ $required ? 'required' : '' }}
            data-select-type="driving-years"
        >
            @foreach($yearOptions as $option)
                <option
                    value="{{ $option['value'] }}"
                    {{ isset($option['disabled']) && $option['disabled'] ? 'disabled selected' : '' }}
                    {{ $value == $option['value'] ? 'selected' : '' }}
                >
                    {{ $getLabel($option) }}
                </option>
            @endforeach
        </select>

        <div class="custom-select-display" tabindex="0">
            <div class="selected-option">
                <span class="option-icon">❓</span>
                <div class="option-content">
                    <span class="option-label">{{ $isArabic ? 'اختر عدد السنوات' : 'Select Years' }}</span>
                    <span class="option-description"></span>
                </div>
                <svg class="dropdown-arrow" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                </svg>
            </div>
        </div>

        <div class="custom-options-list">
            @foreach($yearOptions as $option)
                @if(!isset($option['disabled']) || !$option['disabled'])
                    <div class="custom-option" data-value="{{ $option['value'] }}">
                        <span class="option-icon">{{ $option['icon'] }}</span>
                        <div class="option-content">
                            <span class="option-label">{{ $getLabel($option) }}</span>
                            <span class="option-description">{{ $getDescription($option) }}</span>
                        </div>
                        <div class="option-check">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                            </svg>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block mt-2">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <div class="years-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="{{ $isArabic ? 'me-1' : 'ms-1' }}" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                {{ $isArabic ? 'اختر عدد سنوات خبرتك في القيادة' : 'Select your years of driving experience' }}
            </small>
        </div>
    @endif
</div>

<style>
.bcare-driving-years-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.custom-select-wrapper {
    position: relative;
}

/* Custom Select Display */
.custom-select-display {
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 2px solid #dee2e6;
    border-radius: 12px;
    padding: 1rem 1.25rem;
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    min-height: 72px;
}

.custom-select-display:hover {
    border-color: #146394;
    box-shadow: 0 6px 20px rgba(20, 99, 148, 0.15);
    transform: translateY(-2px);
}

.custom-select-display:focus {
    outline: none;
    border-color: #146394;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.2);
}

.custom-select-display.open {
    border-color: #146394;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    box-shadow: 0 6px 20px rgba(20, 99, 148, 0.2);
}

.selected-option {
    display: flex;
    align-items: center;
    gap: 1rem;
    width: 100%;
}

.option-icon {
    font-size: 2rem;
    flex-shrink: 0;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-select-display:hover .option-icon {
    transform: scale(1.2) rotate(10deg);
}

.option-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.option-label {
    font-size: 1rem;
    font-weight: 700;
    color: #2c3e50;
    transition: all 0.4s ease;
}

.option-description {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 500;
    opacity: 0.8;
    transition: all 0.4s ease;
}

.dropdown-arrow {
    flex-shrink: 0;
    color: #146394;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-select-display.open .dropdown-arrow {
    transform: rotate(180deg);
}

/* Options List */
.custom-options-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 2px solid #146394;
    border-top: none;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
    box-shadow: 0 12px 32px rgba(20, 99, 148, 0.25);
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    z-index: 1000;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-options-list.show {
    max-height: 500px;
    opacity: 1;
    overflow-y: auto;
}

.custom-option {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    border-bottom: 1px solid rgba(222, 226, 230, 0.5);
}

.custom-option:last-child {
    border-bottom: none;
}

.custom-option:hover {
    background: linear-gradient(135deg, #f0f7ff 0%, #e3f2fd 100%);
    padding-right: 1.75rem;
    transform: translateX(-8px);
}

.custom-option.selected {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    color: white;
    transform: scale(1.02);
}

.custom-option.selected .option-label,
.custom-option.selected .option-description {
    color: white;
}

.custom-option.selected .option-icon {
    transform: scale(1.3) rotate(15deg);
}

.custom-option .option-check {
    flex-shrink: 0;
    opacity: 0;
    transform: scale(0);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    color: white;
}

.custom-option.selected .option-check {
    opacity: 1;
    transform: scale(1);
}

.custom-option:hover .option-icon {
    transform: scale(1.2) rotate(10deg);
}

/* Scrollbar */
.custom-options-list::-webkit-scrollbar {
    width: 8px;
}

.custom-options-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.custom-options-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    border-radius: 10px;
}

.custom-options-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #0f4570 0%, #0a2d47 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .custom-select-display {
        padding: 0.875rem 1rem;
        min-height: 64px;
    }

    .option-icon {
        font-size: 1.75rem;
    }

    .option-label {
        font-size: 0.95rem;
    }

    .option-description {
        font-size: 0.8rem;
    }
}

/* Animations */
@keyframes optionSlideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.custom-options-list.show .custom-option {
    animation: optionSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
}

.custom-options-list.show .custom-option:nth-child(1) { animation-delay: 0.05s; }
.custom-options-list.show .custom-option:nth-child(2) { animation-delay: 0.1s; }
.custom-options-list.show .custom-option:nth-child(3) { animation-delay: 0.15s; }
.custom-options-list.show .custom-option:nth-child(4) { animation-delay: 0.2s; }
.custom-options-list.show .custom-option:nth-child(5) { animation-delay: 0.25s; }
.custom-options-list.show .custom-option:nth-child(6) { animation-delay: 0.3s; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const yearsWrappers = document.querySelectorAll('.bcare-driving-years-wrapper');

    yearsWrappers.forEach(wrapper => {
        const selectElement = wrapper.querySelector('[data-select-type="driving-years"]');
        const customDisplay = wrapper.querySelector('.custom-select-display');
        const optionsList = wrapper.querySelector('.custom-options-list');
        const customOptions = wrapper.querySelectorAll('.custom-option');

        // Detect locale
        const isArabic = wrapper.getAttribute('dir') === 'rtl';

        // Data mapping
        const optionsData = isArabic ? {
            '0': { icon: '🔰', label: 'أقل من سنة', description: 'سائق جديد' },
            '1': { icon: '1️⃣', label: 'سنة واحدة', description: 'خبرة محدودة' },
            '2': { icon: '2️⃣', label: 'سنتان', description: 'خبرة متوسطة' },
            '3-5': { icon: '📊', label: 'من 3 إلى 5 سنوات', description: 'خبرة جيدة' },
            '6-9': { icon: '⭐', label: 'من 6 إلى 9 سنوات', description: 'خبرة ممتازة' },
            '10+': { icon: '🏆', label: '10 سنوات فأكثر', description: 'خبرة احترافية' }
        } : {
            '0': { icon: '🔰', label: 'Less than 1 year', description: 'New driver' },
            '1': { icon: '1️⃣', label: '1 year', description: 'Limited experience' },
            '2': { icon: '2️⃣', label: '2 years', description: 'Moderate experience' },
            '3-5': { icon: '📊', label: '3 to 5 years', description: 'Good experience' },
            '6-9': { icon: '⭐', label: '6 to 9 years', description: 'Excellent experience' },
            '10+': { icon: '🏆', label: '10+ years', description: 'Professional experience' }
        };

        // Toggle dropdown
        customDisplay.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown();
        });

        customDisplay.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown();
            }
        });

        function toggleDropdown() {
            const isOpen = customDisplay.classList.contains('open');

            if (isOpen) {
                closeDropdown();
            } else {
                openDropdown();
            }
        }

        function openDropdown() {
            customDisplay.classList.add('open');
            optionsList.classList.add('show');
        }

        function closeDropdown() {
            customDisplay.classList.remove('open');
            optionsList.classList.remove('show');
        }

        // Select option
        customOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.dataset.value;
                selectOption(value);
                closeDropdown();
            });
        });

        function selectOption(value) {
            // Update native select
            selectElement.value = value;

            // Update display
            const data = optionsData[value];
            if (data) {
                const iconEl = customDisplay.querySelector('.option-icon');
                const labelEl = customDisplay.querySelector('.option-label');
                const descEl = customDisplay.querySelector('.option-description');

                iconEl.textContent = data.icon;
                labelEl.textContent = data.label;
                descEl.textContent = data.description;

                // Trigger animation
                iconEl.style.animation = 'none';
                setTimeout(() => {
                    iconEl.style.animation = 'iconPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                }, 10);
            }

            // Update selected state
            customOptions.forEach(opt => {
                if (opt.dataset.value === value) {
                    opt.classList.add('selected');
                } else {
                    opt.classList.remove('selected');
                }
            });

            // Trigger change event
            selectElement.dispatchEvent(new Event('change', { bubbles: true }));
        }

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        // Initialize from current value
        if (selectElement.value && optionsData[selectElement.value]) {
            selectOption(selectElement.value);
        }
    });
});

@keyframes iconPop {
    0% {
        transform: scale(1) rotate(0deg);
    }
    50% {
        transform: scale(1.4) rotate(15deg);
    }
    100% {
        transform: scale(1) rotate(0deg);
    }
}
</script>
