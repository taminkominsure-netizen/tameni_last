@props([
    'name' => 'vehicle_type',
    'label' => null,
    'placeholder' => null,
    'value' => old('vehicle_type', ''),
    'required' => false,
    'error' => null,
    'locale' => null
])

@php
    $uniqueId = uniqid('vehicle_type_');
    $currentLocale = $locale ?? app()->getLocale();
    $isArabic = $currentLocale === 'ar';

    // Default label and placeholder
    $label = $label ?? ($isArabic ? 'ماركة المركبة' : 'Vehicle Brand');
    $placeholder = $placeholder ?? ($isArabic ? 'ابحث عن ماركة المركبة...' : 'Search for vehicle brand...');

    // All vehicle types
    $vehicleTypes = [
        'Toyota', 'Nissan', 'Mitsubishi', 'Honda', 'Lexus', 'Chevrolet', 'Kia', 'Hyundai',
        'BMW', 'GMC', 'Landrover', 'Mercedes', 'Ford', 'Suzuki', 'Geely', 'Abarth',
        'Alfa Romeo', 'Aston Martin', 'Audi', 'AVATR', 'BAIC', 'BAW', 'Bentley', 'BESTUNE',
        'Borgward', 'Bugatti', 'Buick', 'BYD', 'Byd F3 Saloon', 'Byd F3r H/B', 'Byd F6 Super Saloon',
        'Cadillac', 'Changan', 'Chery', 'Chrysler', 'Citroen', 'Cmc', 'Daihatsu', 'Dodge',
        'DongFeng', 'EXEED', 'Ferrari', 'Fiat', 'Fisker', 'Foton', 'GAC', 'Genesis',
        'Great Wall', 'HAVAL', 'HONGQI', 'Hummer', 'Infinity', 'Isuzu', 'JAC', 'Jaguar',
        'Jeep', 'JETOUR', 'Jmc', 'KAIYI', 'King Long', 'LADA', 'Lamborghini', 'LEAPMOTOR',
        'Lincoln', 'Lotus', 'LYNK&CO', 'M HERO', 'Mahindra', 'Maserati', 'MAXUS', 'Maybach',
        'Mazda', 'McLaren', 'Mercury', 'MG', 'Mini', 'Opel', 'Pagani', 'Peugeot',
        'Porsche', 'Proton', 'Range Rover', 'Renault', 'RIVIAN', 'Rolls Royce', 'ROX',
        'Saab', 'Seat', 'Skoda', 'Ssangyong', 'Subaru', 'Tata', 'Tesla', 'Volkswagen',
        'Volvo', 'XIAOMI', 'Yutong', 'ZEEKR', 'ZXAUTO'
    ];
@endphp

<div class="bcare-vehicle-type-wrapper mb-4" data-vehicle-id="{{ $uniqueId }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    @if($label)
        <label for="{{ $uniqueId }}" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="vehicle-search-container">
        <div class="input-group">
            <span class="input-group-text bg-light">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                </svg>
            </span>
            <input
                type="text"
                name="{{ $name }}"
                id="{{ $uniqueId }}"
                class="form-control vehicle-search-input {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
                placeholder="{{ $placeholder }}"
                value="{{ $value }}"
                autocomplete="off"
                {{ $required ? 'required' : '' }}
                data-input-type="vehicle-search"
            >
            <span class="input-group-text vehicle-clear-btn" style="display: none; cursor: pointer;">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </span>
        </div>

        <div class="vehicle-suggestions-dropdown" style="display: none;">
            <div class="suggestions-list">
                @foreach($vehicleTypes as $type)
                    <div class="suggestion-item" data-value="{{ $type }}">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="suggestion-icon">
                            <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679c.033.161.049.325.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.807.807 0 0 0 .381-.404l.792-1.848ZM3 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm10 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2H6Z"/>
                        </svg>
                        <span class="suggestion-text">{{ $type }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @else
        <div class="vehicle-info mt-2">
            <small class="form-text text-muted d-flex align-items-center">
                <svg width="14" height="14" fill="currentColor" class="{{ $isArabic ? 'me-1' : 'ms-1' }}" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                {{ $isArabic ? 'ابحث واختر ماركة المركبة من القائمة' : 'Search and select vehicle brand from the list' }}
            </small>
        </div>
    @endif
</div>

<style>
.bcare-vehicle-type-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
    position: relative;
}

.vehicle-search-container {
    position: relative;
}

.vehicle-search-input {
    border: 2px solid #dee2e6;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.vehicle-search-input:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
}

.vehicle-clear-btn {
    background: transparent;
    border: 2px solid #dee2e6;
    border-left: none;
    transition: all 0.3s ease;
}

.vehicle-clear-btn:hover {
    background-color: #f8f9fa;
    color: #dc3545;
}

/* Suggestions Dropdown */
.vehicle-suggestions-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    margin-top: 0.5rem;
    background: white;
    border: 2px solid #146394;
    border-radius: 12px;
    box-shadow: 0 12px 48px rgba(20, 99, 148, 0.25);
    max-height: 400px;
    overflow-y: auto;
    z-index: 1000;
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.vehicle-suggestions-dropdown.show {
    display: block !important;
    opacity: 1;
    transform: translateY(0) scale(1);
}

.suggestions-list {
    padding: 0.5rem;
}

.suggestion-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-bottom: 0.25rem;
}

.suggestion-item:hover {
    background: linear-gradient(135deg, #f0f7ff 0%, #e3f2fd 100%);
    transform: translateX(-8px);
    padding-left: 1.5rem;
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.15);
}

.suggestion-item.active {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    color: white;
    transform: translateX(-8px) scale(1.02);
    box-shadow: 0 6px 16px rgba(20, 99, 148, 0.3);
}

.suggestion-icon {
    flex-shrink: 0;
    color: #146394;
    transition: all 0.3s ease;
}

.suggestion-item:hover .suggestion-icon,
.suggestion-item.active .suggestion-icon {
    color: white;
    transform: scale(1.2);
}

.suggestion-text {
    flex: 1;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.suggestion-item:hover .suggestion-text {
    font-weight: 700;
}

/* No results message */
.no-results {
    padding: 2rem;
    text-align: center;
    color: #6c757d;
    font-style: italic;
}

/* Loading state */
.vehicle-search-input.loading {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24'%3E%3Cpath fill='%23146394' d='M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z' opacity='.25'/%3E%3Cpath fill='%23146394' d='M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z'%3E%3CanimateTransform attributeName='transform' type='rotate' dur='0.75s' values='0 12 12;360 12 12' repeatCount='indefinite'/%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: left 1rem center;
    background-size: 20px 20px;
}

/* Scrollbar Styling */
.vehicle-suggestions-dropdown::-webkit-scrollbar {
    width: 8px;
}

.vehicle-suggestions-dropdown::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.vehicle-suggestions-dropdown::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.vehicle-suggestions-dropdown::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #0f4570 0%, #0a2d47 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .vehicle-suggestions-dropdown {
        max-height: 300px;
    }

    .suggestion-item {
        padding: 0.75rem;
    }
}

/* Animation keyframes */
@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        transform: scale(1);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const vehicleWrappers = document.querySelectorAll('.bcare-vehicle-type-wrapper');

    vehicleWrappers.forEach(wrapper => {
        const input = wrapper.querySelector('.vehicle-search-input');
        const dropdown = wrapper.querySelector('.vehicle-suggestions-dropdown');
        const clearBtn = wrapper.querySelector('.vehicle-clear-btn');
        const allSuggestions = wrapper.querySelectorAll('.suggestion-item');

        let activeIndex = -1;

        // Show dropdown on focus
        input.addEventListener('focus', function() {
            filterSuggestions(this.value);
            showDropdown();
        });

        // Filter suggestions on input
        input.addEventListener('input', function() {
            const value = this.value;
            filterSuggestions(value);

            // Show/hide clear button
            if (value.length > 0) {
                clearBtn.style.display = 'flex';
            } else {
                clearBtn.style.display = 'none';
            }
        });

        // Clear button
        clearBtn.addEventListener('click', function() {
            input.value = '';
            input.focus();
            filterSuggestions('');
            this.style.display = 'none';
        });

        // Filter function
        function filterSuggestions(searchTerm) {
            const term = searchTerm.toLowerCase().trim();
            let visibleCount = 0;

            allSuggestions.forEach(item => {
                const text = item.dataset.value.toLowerCase();

                if (term === '' || text.includes(term)) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Show no results message
            let noResultsMsg = wrapper.querySelector('.no-results');
            if (visibleCount === 0 && term !== '') {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.className = 'no-results';
                    noResultsMsg.innerHTML = `
                        <svg width="48" height="48" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3;">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                        <p class="mb-0 mt-2">لا توجد نتائج</p>
                    `;
                    dropdown.querySelector('.suggestions-list').appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = 'block';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }

            activeIndex = -1;
        }

        // Show dropdown with animation
        function showDropdown() {
            dropdown.classList.add('show');
        }

        // Hide dropdown
        function hideDropdown() {
            setTimeout(() => {
                dropdown.classList.remove('show');
            }, 200);
        }

        // Click on suggestion
        allSuggestions.forEach((item, index) => {
            item.addEventListener('click', function() {
                selectSuggestion(this.dataset.value);
            });

            item.addEventListener('mouseenter', function() {
                removeActiveClass();
                this.classList.add('active');
                activeIndex = index;
            });
        });

        // Select suggestion
        function selectSuggestion(value) {
            input.value = value;
            clearBtn.style.display = 'flex';
            hideDropdown();
            input.blur();

            // Dispatch change event
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        // Keyboard navigation
        input.addEventListener('keydown', function(e) {
            const visibleSuggestions = Array.from(allSuggestions).filter(
                item => item.style.display !== 'none'
            );

            if (visibleSuggestions.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % visibleSuggestions.length;
                updateActiveItem(visibleSuggestions);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + visibleSuggestions.length) % visibleSuggestions.length;
                updateActiveItem(visibleSuggestions);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeIndex >= 0 && visibleSuggestions[activeIndex]) {
                    selectSuggestion(visibleSuggestions[activeIndex].dataset.value);
                }
            } else if (e.key === 'Escape') {
                hideDropdown();
            }
        });

        // Update active item
        function updateActiveItem(visibleSuggestions) {
            removeActiveClass();
            if (activeIndex >= 0 && visibleSuggestions[activeIndex]) {
                visibleSuggestions[activeIndex].classList.add('active');
                visibleSuggestions[activeIndex].scrollIntoView({
                    block: 'nearest',
                    behavior: 'smooth'
                });
            }
        }

        // Remove active class
        function removeActiveClass() {
            allSuggestions.forEach(item => item.classList.remove('active'));
        }

        // Click outside to close
        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                hideDropdown();
            }
        });

        // Hide dropdown on blur
        input.addEventListener('blur', function() {
            hideDropdown();
        });
    });
});
</script>
