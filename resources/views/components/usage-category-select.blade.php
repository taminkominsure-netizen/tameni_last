@props([
    'name' => 'usage_category',
    'label' => null,
    'value' => old('usage_category', ''),
    'required' => false,
    'error' => null,
    'locale' => null
])

@php
    $uniqueId = uniqid('usage_category_');
    $currentLocale = $locale ?? app()->getLocale();
    $isArabic = $currentLocale === 'ar';

    // Default label
    $label = $label ?? ($isArabic ? 'فئة استعمال المركبة' : 'Vehicle Usage Category');

    $categoryOptions = [
        [
            'value' => '',
            'label_ar' => 'اختر فئة الاستعمال',
            'label_en' => 'Select Usage Category',
            'icon' => '❓',
            'color' => '#6c757d',
            'disabled' => true
        ],
        [
            'value' => 'private',
            'label_ar' => 'خصوصي',
            'label_en' => 'Private',
            'icon' => '🚗',
            'color' => '#146394',
            'description_ar' => 'استخدام شخصي',
            'description_en' => 'Personal use'
        ],
        [
            'value' => 'commercial',
            'label_ar' => 'تجاري',
            'label_en' => 'Commercial',
            'icon' => '💼',
            'color' => '#0d6efd',
            'description_ar' => 'أعمال تجارية',
            'description_en' => 'Business purposes'
        ],
        [
            'value' => 'taxi',
            'label_ar' => 'تاكسي / أجرة',
            'label_en' => 'Taxi / Hire',
            'icon' => '🚕',
            'color' => '#ffc107',
            'description_ar' => 'نقل ركاب بأجرة',
            'description_en' => 'Passenger transport for hire'
        ],
        [
            'value' => 'rental',
            'label_ar' => 'تأجير سيارات',
            'label_en' => 'Car Rental',
            'icon' => '🔑',
            'color' => '#17a2b8',
            'description_ar' => 'تأجير للغير',
            'description_en' => 'Rental to others'
        ],
        [
            'value' => 'public-transport',
            'label_ar' => 'نقل عام',
            'label_en' => 'Public Transport',
            'icon' => '🚌',
            'color' => '#28a745',
            'description_ar' => 'حافلات ونقل جماعي',
            'description_en' => 'Buses and mass transit'
        ],
        [
            'value' => 'cargo',
            'label_ar' => 'نقل بضائع',
            'label_en' => 'Cargo Transport',
            'icon' => '🚚',
            'color' => '#fd7e14',
            'description_ar' => 'شحن ونقل البضائع',
            'description_en' => 'Freight and cargo transport'
        ],
        [
            'value' => 'driving-school',
            'label_ar' => 'تعليم قيادة',
            'label_en' => 'Driving School',
            'icon' => '📚',
            'color' => '#6610f2',
            'description_ar' => 'مدارس تعليم القيادة',
            'description_en' => 'Driving instruction'
        ],
        [
            'value' => 'service',
            'label_ar' => 'خدمة / إسعاف',
            'label_en' => 'Service / Ambulance',
            'icon' => '🚑',
            'color' => '#dc3545',
            'description_ar' => 'إسعاف وطوارئ',
            'description_en' => 'Ambulance and emergency'
        ],
        [
            'value' => 'agricultural',
            'label_ar' => 'زراعي / إنشائي',
            'label_en' => 'Agricultural / Construction',
            'icon' => '🚜',
            'color' => '#795548',
            'description_ar' => 'معدات زراعية وإنشائية',
            'description_en' => 'Agricultural and construction equipment'
        ],
        [
            'value' => 'government',
            'label_ar' => 'حكومي / أمني',
            'label_en' => 'Government / Security',
            'icon' => '🏛️',
            'color' => '#20c997',
            'description_ar' => 'جهات حكومية',
            'description_en' => 'Government entities'
        ],
        [
            'value' => 'diplomatic',
            'label_ar' => 'دبلوماسي',
            'label_en' => 'Diplomatic',
            'icon' => '🎗️',
            'color' => '#e83e8c',
            'description_ar' => 'سلك دبلوماسي',
            'description_en' => 'Diplomatic corps'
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

<div class="bcare-usage-category-wrapper mb-4" data-category-id="{{ $uniqueId }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="custom-category-wrapper">
        <select
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-select d-none"
            {{ $required ? 'required' : '' }}
            data-select-type="usage-category"
        >
            @foreach($categoryOptions as $option)
                <option
                    value="{{ $option['value'] }}"
                    {{ isset($option['disabled']) && $option['disabled'] ? 'disabled selected' : '' }}
                    {{ $value == $option['value'] ? 'selected' : '' }}
                >
                    {{ $getLabel($option) }}
                </option>
            @endforeach
        </select>

        <div class="custom-category-display" tabindex="0">
            <div class="selected-category">
                <div class="category-icon-wrapper" style="background: rgba(108, 117, 125, 0.1);">
                    <span class="category-icon">❓</span>
                </div>
                <div class="category-content">
                    <span class="category-label">{{ $isArabic ? 'اختر فئة الاستعمال' : 'Select Usage Category' }}</span>
                    <span class="category-description"></span>
                </div>
                <svg class="category-arrow" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                </svg>
            </div>
        </div>

        <div class="custom-category-list">
            <div class="category-grid">
                @foreach($categoryOptions as $option)
                    @if(!isset($option['disabled']) || !$option['disabled'])
                        <div class="category-card"
                             data-value="{{ $option['value'] }}"
                             data-color="{{ $option['color'] }}"
                             data-icon="{{ $option['icon'] }}"
                             data-label="{{ $getLabel($option) }}"
                             data-description="{{ $getDescription($option) }}">
                            <div class="category-card-icon" style="background: {{ $option['color'] }}15;">
                                <span style="font-size: 2rem;">{{ $option['icon'] }}</span>
                            </div>
                            <div class="category-card-content">
                                <h6 class="category-card-label">{{ $getLabel($option) }}</h6>
                                <p class="category-card-description">{{ $getDescription($option) }}</p>
                            </div>
                            <div class="category-card-check">
                                <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </svg>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block mt-2">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <div class="category-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="{{ $isArabic ? 'me-1' : 'ms-1' }}" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                {{ $isArabic ? 'اختر الفئة التي تصف استخدام المركبة' : 'Select the category that describes the vehicle usage' }}
            </small>
        </div>
    @endif
</div>

<style>
.bcare-usage-category-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.custom-category-wrapper {
    position: relative;
}

/* Custom Display */
.custom-category-display {
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 2px solid #dee2e6;
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    min-height: 80px;
}

.custom-category-display:hover {
    border-color: #146394;
    box-shadow: 0 8px 24px rgba(20, 99, 148, 0.18);
    transform: translateY(-3px);
}

.custom-category-display:focus {
    outline: none;
    border-color: #146394;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.2);
}

.custom-category-display.open {
    border-color: #146394;
    box-shadow: 0 8px 24px rgba(20, 99, 148, 0.25);
}

.selected-category {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    width: 100%;
}

.category-icon-wrapper {
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    flex-shrink: 0;
}

.category-icon {
    font-size: 2rem;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-category-display:hover .category-icon {
    transform: scale(1.2) rotate(10deg);
}

.category-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.category-label {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
    transition: all 0.4s ease;
}

.category-description {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 500;
    transition: all 0.4s ease;
}

.category-arrow {
    flex-shrink: 0;
    color: #146394;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-category-display.open .category-arrow {
    transform: rotate(180deg);
}

/* Category List (Grid) */
.custom-category-list {
    position: absolute;
    top: calc(100% + 0.75rem);
    left: 0;
    right: 0;
    background: white;
    border: 2px solid #146394;
    border-radius: 16px;
    box-shadow: 0 16px 48px rgba(20, 99, 148, 0.25);
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    z-index: 1000;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.custom-category-list.show {
    max-height: 600px;
    opacity: 1;
    overflow-y: auto;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
    padding: 1.25rem;
}

/* Category Cards */
.category-card {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 1.5rem;
    border: 2px solid #e0e0e0;
    border-radius: 16px;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, transparent, var(--card-color, #146394), transparent);
    transform: translateX(-100%);
    transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.category-card:hover::before {
    transform: translateX(100%);
}

.category-card:hover {
    border-color: var(--card-color, #146394);
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 12px 36px rgba(20, 99, 148, 0.2);
}

.category-card.selected {
    border-color: var(--card-color, #146394);
    border-width: 3px;
    background: linear-gradient(135deg, #f0f7ff 0%, #e3f2fd 100%);
    transform: scale(1.05);
    box-shadow: 0 12px 36px rgba(20, 99, 148, 0.3);
}

.category-card-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    align-self: center;
}

.category-card:hover .category-card-icon {
    transform: scale(1.15) rotate(8deg);
}

.category-card.selected .category-card-icon {
    transform: scale(1.2) rotate(10deg);
}

.category-card-content {
    text-align: center;
}

.category-card-label {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    transition: all 0.4s ease;
}

.category-card-description {
    font-size: 0.875rem;
    color: #6c757d;
    margin: 0;
    transition: all 0.4s ease;
}

.category-card:hover .category-card-label {
    color: var(--card-color, #146394);
    transform: scale(1.05);
}

.category-card-check {
    position: absolute;
    top: 1rem;
    left: 1rem;
    width: 32px;
    height: 32px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    opacity: 0;
    transform: scale(0) rotate(-180deg);
    transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.category-card.selected .category-card-check {
    opacity: 1;
    transform: scale(1) rotate(0deg);
    color: var(--card-color, #146394);
}

/* Scrollbar */
.custom-category-list::-webkit-scrollbar {
    width: 10px;
}

.custom-category-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.custom-category-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    border-radius: 10px;
}

.custom-category-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #0f4570 0%, #0a2d47 100%);
}

/* Responsive */
@media (max-width: 992px) {
    .category-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    }
}

@media (max-width: 768px) {
    .custom-category-display {
        padding: 1rem;
        min-height: 72px;
    }

    .category-icon-wrapper {
        width: 56px;
        height: 56px;
    }

    .category-icon {
        font-size: 1.75rem;
    }

    .category-grid {
        grid-template-columns: 1fr;
        gap: 0.875rem;
    }

    .category-card {
        padding: 1.25rem;
    }

    .category-card-icon {
        width: 64px;
        height: 64px;
    }
}

/* Animations */
@keyframes cardSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.custom-category-list.show .category-card {
    animation: cardSlideIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
}

.custom-category-list.show .category-card:nth-child(1) { animation-delay: 0.05s; }
.custom-category-list.show .category-card:nth-child(2) { animation-delay: 0.1s; }
.custom-category-list.show .category-card:nth-child(3) { animation-delay: 0.15s; }
.custom-category-list.show .category-card:nth-child(4) { animation-delay: 0.2s; }
.custom-category-list.show .category-card:nth-child(5) { animation-delay: 0.25s; }
.custom-category-list.show .category-card:nth-child(6) { animation-delay: 0.3s; }
.custom-category-list.show .category-card:nth-child(7) { animation-delay: 0.35s; }
.custom-category-list.show .category-card:nth-child(8) { animation-delay: 0.4s; }
.custom-category-list.show .category-card:nth-child(9) { animation-delay: 0.45s; }
.custom-category-list.show .category-card:nth-child(10) { animation-delay: 0.5s; }
.custom-category-list.show .category-card:nth-child(11) { animation-delay: 0.55s; }

@keyframes iconBounce {
    0%, 100% {
        transform: scale(1) rotate(0deg);
    }
    25% {
        transform: scale(1.3) rotate(-10deg);
    }
    50% {
        transform: scale(1.1) rotate(5deg);
    }
    75% {
        transform: scale(1.25) rotate(-5deg);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryWrappers = document.querySelectorAll('.bcare-usage-category-wrapper');

    categoryWrappers.forEach(wrapper => {
        const selectElement = wrapper.querySelector('[data-select-type="usage-category"]');
        const customDisplay = wrapper.querySelector('.custom-category-display');
        const categoryList = wrapper.querySelector('.custom-category-list');
        const categoryCards = wrapper.querySelectorAll('.category-card');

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
            categoryList.classList.add('show');
        }

        function closeDropdown() {
            customDisplay.classList.remove('open');
            categoryList.classList.remove('show');
        }

        // Select category
        categoryCards.forEach(card => {
            const color = card.dataset.color;
            card.style.setProperty('--card-color', color);

            card.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.dataset.value;
                selectCategory(value);
                closeDropdown();
            });
        });

        function selectCategory(value) {
            // Find the card
            const selectedCard = wrapper.querySelector(`.category-card[data-value="${value}"]`);
            if (!selectedCard) return;

            // Update native select
            selectElement.value = value;

            // Update display
            const iconWrapper = customDisplay.querySelector('.category-icon-wrapper');
            const iconEl = customDisplay.querySelector('.category-icon');
            const labelEl = customDisplay.querySelector('.category-label');
            const descEl = customDisplay.querySelector('.category-description');

            const icon = selectedCard.dataset.icon;
            const label = selectedCard.dataset.label;
            const description = selectedCard.dataset.description;
            const color = selectedCard.dataset.color;

            iconEl.textContent = icon;
            labelEl.textContent = label;
            descEl.textContent = description;
            iconWrapper.style.background = `${color}15`;

            // Trigger icon bounce animation
            iconEl.style.animation = 'none';
            setTimeout(() => {
                iconEl.style.animation = 'iconBounce 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)';
            }, 10);

            // Update selected state
            categoryCards.forEach(card => {
                if (card.dataset.value === value) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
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
        if (selectElement.value) {
            selectCategory(selectElement.value);
        }
    });
});
</script>
