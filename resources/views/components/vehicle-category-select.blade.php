@props([
    'name' => 'vehicle_category',
    'label' => null,
    'value' => old('vehicle_category', ''),
    'required' => false,
    'error' => null,
    'locale' => null
])

@php
    $uniqueId = uniqid('vehicle_category_');
    $currentLocale = $locale ?? app()->getLocale();
    $isArabic = $currentLocale === 'ar';

    // Default label
    $label = $label ?? ($isArabic ? 'نوع المركبة' : 'Vehicle Type');

    // Bilingual vehicle categories
    $vehicleCategories = [
        [
            'value' => '',
            'label_ar' => 'اختر نوع المركبة',
            'label_en' => 'Select Vehicle Type',
            'icon' => '🚗',
            'color' => '#6c757d',
            'disabled' => true
        ],
        [
            'value' => 'private',
            'label_ar' => 'خصوصي',
            'label_en' => 'Private',
            'icon' => '🚙',
            'color' => '#146394'
        ],
        [
            'value' => 'transport',
            'label_ar' => 'نقل',
            'label_en' => 'Transport',
            'icon' => '🚚',
            'color' => '#fd7e14'
        ],
        [
            'value' => 'light-transport',
            'label_ar' => 'نقل خفيف',
            'label_en' => 'Light Transport',
            'icon' => '🚐',
            'color' => '#ffc107'
        ],
        [
            'value' => 'medium-transport',
            'label_ar' => 'نقل متوسط',
            'label_en' => 'Medium Transport',
            'icon' => '🚛',
            'color' => '#ff9800'
        ],
        [
            'value' => 'heavy-transport',
            'label_ar' => 'نقل ثقيل',
            'label_en' => 'Heavy Transport',
            'icon' => '🚜',
            'color' => '#ff5722'
        ],
        [
            'value' => 'truck',
            'label_ar' => 'شاحنة',
            'label_en' => 'Truck',
            'icon' => '🚛',
            'color' => '#e91e63'
        ],
        [
            'value' => 'bus',
            'label_ar' => 'باص',
            'label_en' => 'Bus',
            'icon' => '🚌',
            'color' => '#28a745'
        ],
        [
            'value' => 'minibus',
            'label_ar' => 'باص صغير',
            'label_en' => 'Minibus',
            'icon' => '🚐',
            'color' => '#20c997'
        ],
        [
            'value' => 'motorcycle',
            'label_ar' => 'دراجة نارية',
            'label_en' => 'Motorcycle',
            'icon' => '🏍️',
            'color' => '#dc3545'
        ],
        [
            'value' => 'private-taxi',
            'label_ar' => 'خصوصي أجرة',
            'label_en' => 'Private Taxi',
            'icon' => '🚕',
            'color' => '#ffc107'
        ],
        [
            'value' => 'taxi',
            'label_ar' => 'تاكسي',
            'label_en' => 'Taxi',
            'icon' => '🚕',
            'color' => '#ffeb3b'
        ],
        [
            'value' => 'van',
            'label_ar' => 'فان',
            'label_en' => 'Van',
            'icon' => '🚐',
            'color' => '#17a2b8'
        ],
        [
            'value' => 'trailer',
            'label_ar' => 'مقطورة',
            'label_en' => 'Trailer',
            'icon' => '🚚',
            'color' => '#795548'
        ],
        [
            'value' => 'heavy-equipment',
            'label_ar' => 'معدات ثقيلة',
            'label_en' => 'Heavy Equipment',
            'icon' => '🚜',
            'color' => '#607d8b'
        ],
        [
            'value' => 'agricultural',
            'label_ar' => 'زراعية',
            'label_en' => 'Agricultural',
            'icon' => '🚜',
            'color' => '#8bc34a'
        ],
        [
            'value' => 'government',
            'label_ar' => 'حكومية',
            'label_en' => 'Government',
            'icon' => '🏛️',
            'color' => '#0d6efd'
        ],
        [
            'value' => 'security',
            'label_ar' => 'أمنية',
            'label_en' => 'Security',
            'icon' => '🚓',
            'color' => '#0dcaf0'
        ],
        [
            'value' => 'ambulance',
            'label_ar' => 'إسعاف',
            'label_en' => 'Ambulance',
            'icon' => '🚑',
            'color' => '#dc3545'
        ],
        [
            'value' => 'diplomatic',
            'label_ar' => 'دبلوماسية',
            'label_en' => 'Diplomatic',
            'icon' => '🎗️',
            'color' => '#6610f2'
        ],
    ];

    // Get label based on locale
    $getLabel = function($option) use ($isArabic) {
        return $isArabic ? $option['label_ar'] : $option['label_en'];
    };
@endphp

<div class="bcare-vehicle-category-wrapper mb-4" data-category-id="{{ $uniqueId }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="vehicle-category-container">
        <select
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-select d-none"
            {{ $required ? 'required' : '' }}
            data-select-type="vehicle-category"
        >
            @foreach($vehicleCategories as $option)
                <option
                    value="{{ $option['value'] }}"
                    {{ isset($option['disabled']) && $option['disabled'] ? 'disabled selected' : '' }}
                    {{ $value == $option['value'] ? 'selected' : '' }}
                >
                    {{ $getLabel($option) }}
                </option>
            @endforeach
        </select>

        <div class="vehicle-category-display" tabindex="0" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
            <div class="selected-vehicle">
                <div class="vehicle-icon-badge" style="background: rgba(108, 117, 125, 0.15); border-color: #6c757d;">
                    <span class="vehicle-icon">🚗</span>
                </div>
                <span class="vehicle-label">{{ $isArabic ? 'اختر نوع المركبة' : 'Select Vehicle Type' }}</span>
                <svg class="vehicle-arrow" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                </svg>
            </div>
        </div>

        <div class="vehicle-options-grid" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
            @foreach($vehicleCategories as $option)
                @if(!isset($option['disabled']) || !$option['disabled'])
                    <div class="vehicle-option-card"
                         data-value="{{ $option['value'] }}"
                         data-color="{{ $option['color'] }}"
                         data-icon="{{ $option['icon'] }}"
                         data-label="{{ $getLabel($option) }}">
                        <div class="vehicle-option-icon" style="background: {{ $option['color'] }}20; border: 2px solid {{ $option['color'] }}40;">
                            <span>{{ $option['icon'] }}</span>
                        </div>
                        <span class="vehicle-option-label">{{ $getLabel($option) }}</span>
                        <div class="vehicle-option-check">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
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
        <div class="vehicle-category-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="{{ $isArabic ? 'me-1' : 'ms-1' }}" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                {{ $isArabic ? 'اختر نوع المركبة المناسب' : 'Select the appropriate vehicle type' }}
            </small>
        </div>
    @endif
</div>

<style>
.bcare-vehicle-category-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
}

.vehicle-category-container {
    position: relative;
}

/* Display Button */
.vehicle-category-display {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 2px solid #dee2e6;
    border-radius: 16px;
    padding: 1rem 1.5rem;
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

.vehicle-category-display:hover {
    border-color: #146394;
    box-shadow: 0 8px 24px rgba(20, 99, 148, 0.18);
    transform: translateY(-3px);
}

.vehicle-category-display:focus {
    outline: none;
    border-color: #146394;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.2);
}

.vehicle-category-display.open {
    border-color: #146394;
    box-shadow: 0 8px 24px rgba(20, 99, 148, 0.25);
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.selected-vehicle {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.vehicle-icon-badge {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    border: 2px solid;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    flex-shrink: 0;
}

.vehicle-icon {
    font-size: 2rem;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-category-display:hover .vehicle-icon {
    transform: scale(1.2) rotate(12deg);
}

.vehicle-label {
    flex: 1;
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
    transition: all 0.4s ease;
}

.vehicle-arrow {
    flex-shrink: 0;
    color: #146394;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-category-display.open .vehicle-arrow {
    transform: rotate(180deg);
}

/* Options Grid */
.vehicle-options-grid {
    position: absolute;
    top: calc(100% - 2px);
    left: 0;
    right: 0;
    background: white;
    border: 2px solid #146394;
    border-top: none;
    border-bottom-left-radius: 16px;
    border-bottom-right-radius: 16px;
    box-shadow: 0 16px 48px rgba(20, 99, 148, 0.25);
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 0.75rem;
    padding: 1.25rem;
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    z-index: 1000;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-options-grid.show {
    max-height: 500px;
    opacity: 1;
    overflow-y: auto;
}

/* Option Cards */
.vehicle-option-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem 0.875rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.vehicle-option-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--card-color, #146394);
    transform: scaleX(0);
    transform-origin: left;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-option-card:hover::before {
    transform: scaleX(1);
}

.vehicle-option-card:hover {
    border-color: var(--card-color, #146394);
    transform: translateY(-6px) scale(1.05);
    box-shadow: 0 12px 32px rgba(20, 99, 148, 0.2);
}

.vehicle-option-card.selected {
    border-color: var(--card-color, #146394);
    border-width: 3px;
    background: linear-gradient(135deg, #f0f7ff 0%, #e3f2fd 100%);
    transform: scale(1.08);
    box-shadow: 0 12px 36px rgba(20, 99, 148, 0.3);
}

.vehicle-option-card.selected::before {
    transform: scaleX(1);
    height: 4px;
}

.vehicle-option-icon {
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 2rem;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-option-card:hover .vehicle-option-icon {
    transform: scale(1.2) rotate(10deg);
}

.vehicle-option-card.selected .vehicle-option-icon {
    transform: scale(1.25) rotate(15deg);
}

.vehicle-option-label {
    font-size: 0.95rem;
    font-weight: 700;
    color: #2c3e50;
    text-align: center;
    transition: all 0.4s ease;
}

.vehicle-option-card:hover .vehicle-option-label {
    color: var(--card-color, #146394);
    transform: scale(1.05);
}

.vehicle-option-check {
    position: absolute;
    top: 0.5rem;
    left: 0.5rem;
    width: 28px;
    height: 28px;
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

.vehicle-option-card.selected .vehicle-option-check {
    opacity: 1;
    transform: scale(1) rotate(0deg);
    color: var(--card-color, #146394);
}

/* Scrollbar */
.vehicle-options-grid::-webkit-scrollbar {
    width: 8px;
}

.vehicle-options-grid::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.vehicle-options-grid::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    border-radius: 10px;
}

.vehicle-options-grid::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #0f4570 0%, #0a2d47 100%);
}

/* Responsive */
@media (max-width: 992px) {
    .vehicle-options-grid {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    }
}

@media (max-width: 768px) {
    .vehicle-category-display {
        padding: 1rem;
    }

    .vehicle-icon-badge {
        width: 48px;
        height: 48px;
    }

    .vehicle-icon {
        font-size: 1.75rem;
    }

    .vehicle-label {
        font-size: 1rem;
    }

    .vehicle-options-grid {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 0.625rem;
        padding: 1rem;
    }

    .vehicle-option-card {
        padding: 1rem 0.75rem;
    }

    .vehicle-option-icon {
        width: 52px;
        height: 52px;
        font-size: 1.75rem;
    }

    .vehicle-option-label {
        font-size: 0.875rem;
    }
}

@media (max-width: 576px) {
    .vehicle-options-grid {
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
    }
}

/* Animations */
@keyframes cardPop {
    from {
        opacity: 0;
        transform: scale(0.8) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.vehicle-options-grid.show .vehicle-option-card {
    animation: cardPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
}

.vehicle-options-grid.show .vehicle-option-card:nth-child(1) { animation-delay: 0.03s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(2) { animation-delay: 0.06s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(3) { animation-delay: 0.09s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(4) { animation-delay: 0.12s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(5) { animation-delay: 0.15s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(6) { animation-delay: 0.18s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(7) { animation-delay: 0.21s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(8) { animation-delay: 0.24s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(9) { animation-delay: 0.27s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(10) { animation-delay: 0.30s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(11) { animation-delay: 0.33s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(12) { animation-delay: 0.36s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(13) { animation-delay: 0.39s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(14) { animation-delay: 0.42s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(15) { animation-delay: 0.45s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(16) { animation-delay: 0.48s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(17) { animation-delay: 0.51s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(18) { animation-delay: 0.54s; }
.vehicle-options-grid.show .vehicle-option-card:nth-child(19) { animation-delay: 0.57s; }

@keyframes iconSpin {
    0%, 100% {
        transform: scale(1) rotate(0deg);
    }
    25% {
        transform: scale(1.3) rotate(-15deg);
    }
    50% {
        transform: scale(1.15) rotate(8deg);
    }
    75% {
        transform: scale(1.25) rotate(-8deg);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryWrappers = document.querySelectorAll('.bcare-vehicle-category-wrapper');

    categoryWrappers.forEach(wrapper => {
        const selectElement = wrapper.querySelector('[data-select-type="vehicle-category"]');
        const categoryDisplay = wrapper.querySelector('.vehicle-category-display');
        const optionsGrid = wrapper.querySelector('.vehicle-options-grid');
        const optionCards = wrapper.querySelectorAll('.vehicle-option-card');

        // Toggle dropdown
        categoryDisplay.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown();
        });

        categoryDisplay.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown();
            }
        });

        function toggleDropdown() {
            const isOpen = categoryDisplay.classList.contains('open');

            if (isOpen) {
                closeDropdown();
            } else {
                openDropdown();
            }
        }

        function openDropdown() {
            categoryDisplay.classList.add('open');
            optionsGrid.classList.add('show');
        }

        function closeDropdown() {
            categoryDisplay.classList.remove('open');
            optionsGrid.classList.remove('show');
        }

        // Select category
        optionCards.forEach(card => {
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
            const selectedCard = wrapper.querySelector(`.vehicle-option-card[data-value="${value}"]`);
            if (!selectedCard) return;

            // Update native select
            selectElement.value = value;

            // Update display
            const iconBadge = categoryDisplay.querySelector('.vehicle-icon-badge');
            const iconEl = categoryDisplay.querySelector('.vehicle-icon');
            const labelEl = categoryDisplay.querySelector('.vehicle-label');

            const icon = selectedCard.dataset.icon;
            const label = selectedCard.dataset.label;
            const color = selectedCard.dataset.color;

            iconEl.textContent = icon;
            labelEl.textContent = label;
            iconBadge.style.background = `${color}20`;
            iconBadge.style.borderColor = color;

            // Trigger icon spin animation
            iconEl.style.animation = 'none';
            setTimeout(() => {
                iconEl.style.animation = 'iconSpin 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)';
            }, 10);

            // Update selected state
            optionCards.forEach(card => {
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

        // Keyboard navigation
        let focusedIndex = -1;
        const cards = Array.from(optionCards);

        categoryDisplay.addEventListener('keydown', function(e) {
            if (!optionsGrid.classList.contains('show')) return;

            if (e.key === 'ArrowRight' || e.key === 'ArrowLeft' ||
                e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();

                if (e.key === 'ArrowRight') {
                    focusedIndex = (focusedIndex + 1) % cards.length;
                } else if (e.key === 'ArrowLeft') {
                    focusedIndex = (focusedIndex - 1 + cards.length) % cards.length;
                } else if (e.key === 'ArrowDown') {
                    focusedIndex = Math.min(focusedIndex + 4, cards.length - 1);
                } else if (e.key === 'ArrowUp') {
                    focusedIndex = Math.max(focusedIndex - 4, 0);
                }

                // Highlight focused card
                cards.forEach((card, index) => {
                    if (index === focusedIndex) {
                        card.style.outline = '3px solid ' + card.dataset.color;
                        card.style.outlineOffset = '2px';
                        card.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    } else {
                        card.style.outline = 'none';
                    }
                });
            } else if (e.key === 'Enter' && focusedIndex >= 0) {
                e.preventDefault();
                selectCategory(cards[focusedIndex].dataset.value);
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
