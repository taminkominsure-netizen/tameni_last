@props([
    'name' => 'autocomplete',
    'label' => '',
    'placeholder' => 'ابحث...',
    'options' => [],
    'required' => false,
    'value' => old(''),
    'displayKey' => 'name',
    'valueKey' => 'id',
    'minChars' => 1,
    'error' => null
])

@php
    $uniqueId = uniqid('autocomplete_');
@endphp

<div class="bcare-autocomplete-wrapper mb-4" data-autocomplete-id="{{ $uniqueId }}">
    @if($label)
        <label for="{{ $uniqueId }}_input" class="form-label fw-bold text-bolder-gray">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="autocomplete-container">
        <div class="input-wrapper">
            <input
                type="text"
                id="{{ $uniqueId }}_input"
                class="form-control autocomplete-input {{ $error || $errors->has($name) ? 'is-invalid' : '' }}"
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                {{ $required ? 'required' : '' }}
                value="{{ $value }}"
                data-min-chars="{{ $minChars }}"
            >

            <!-- Hidden input for actual value -->
            <input
                type="hidden"
                name="{{ $name }}"
                id="{{ $uniqueId }}_value"
                value="{{ $value }}"
            >

            <!-- Search Icon -->
            <svg class="search-icon" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
            </svg>

            <!-- Clear Button -->
            <button type="button" class="clear-btn" style="display: none;">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                </svg>
            </button>
        </div>

        <!-- Dropdown Results -->
        <ul class="autocomplete-results" style="display: none;">
            <!-- Will be populated dynamically -->
        </ul>

        <!-- Loading Indicator -->
        <div class="autocomplete-loading" style="display: none;">
            <div class="spinner-border spinner-border-sm text-primary" role="status">
                <span class="visually-hidden">جاري البحث...</span>
            </div>
            <span class="ms-2">جاري البحث...</span>
        </div>
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block">
            {{ $error ?? $errors->first($name) }}
        </div>
    @endif
</div>

<style>
.bcare-autocomplete-wrapper {
    position: relative;
}

.autocomplete-container {
    position: relative;
}

.input-wrapper {
    position: relative;
}

.autocomplete-input {
    padding-right: 45px !important;
    padding-left: 45px !important;
    font-family: 'Noto Sans Arabic', sans-serif;
    transition: all 0.3s ease;
}

.autocomplete-input:focus {
    border-color: #146394;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.15);
}

.search-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
}

.clear-btn {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.clear-btn:hover {
    background-color: #e9ecef;
    color: #dc3545;
}

.autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 300px;
    overflow-y: auto;
    background: white;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 1000;
    margin: 0;
    padding: 0;
    list-style: none;
}

.autocomplete-results li {
    padding: 12px 15px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    font-family: 'Noto Sans Arabic', sans-serif;
    border-bottom: 1px solid #f8f9fa;
}

.autocomplete-results li:last-child {
    border-bottom: none;
}

.autocomplete-results li:hover,
.autocomplete-results li.active {
    background-color: #f0f8ff;
    color: #146394;
}

.autocomplete-results li mark {
    background-color: #ffd700;
    font-weight: 700;
    padding: 0 2px;
}

.autocomplete-results .no-results {
    color: #6c757d;
    font-style: italic;
    text-align: center;
    cursor: default;
}

.autocomplete-results .no-results:hover {
    background-color: white;
}

.autocomplete-loading {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    padding: 12px 15px;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 576px) {
    .autocomplete-results {
        max-height: 200px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.querySelector('[data-autocomplete-id="{{ $uniqueId }}"]');
    if (!wrapper) return;

    const input = wrapper.querySelector('.autocomplete-input');
    const hiddenInput = wrapper.querySelector('#{{ $uniqueId }}_value');
    const resultsContainer = wrapper.querySelector('.autocomplete-results');
    const clearBtn = wrapper.querySelector('.clear-btn');
    const minChars = parseInt(input.dataset.minChars) || 1;

    // All options data
    const allOptions = @json($options);
    const displayKey = '{{ $displayKey }}';
    const valueKey = '{{ $valueKey }}';

    let currentFocus = -1;

    // Show/hide clear button
    function toggleClearButton() {
        clearBtn.style.display = input.value.length > 0 ? 'block' : 'none';
    }

    // Clear input
    clearBtn.addEventListener('click', function() {
        input.value = '';
        hiddenInput.value = '';
        resultsContainer.style.display = 'none';
        toggleClearButton();
        input.focus();
    });

    // Filter and display results
    function showResults(searchTerm) {
        if (searchTerm.length < minChars) {
            resultsContainer.style.display = 'none';
            return;
        }

        const filtered = allOptions.filter(option => {
            const text = typeof option === 'object' ? option[displayKey] : option;
            return text.toLowerCase().includes(searchTerm.toLowerCase());
        });

        if (filtered.length === 0) {
            resultsContainer.innerHTML = '<li class="no-results">لا توجد نتائج مطابقة</li>';
            resultsContainer.style.display = 'block';
            return;
        }

        resultsContainer.innerHTML = filtered.map((option, index) => {
            const text = typeof option === 'object' ? option[displayKey] : option;
            const value = typeof option === 'object' ? option[valueKey] : option;
            const highlightedText = text.replace(
                new RegExp(searchTerm, 'gi'),
                match => `<mark>${match}</mark>`
            );

            return `<li data-value="${value}" data-index="${index}">${highlightedText}</li>`;
        }).join('');

        resultsContainer.style.display = 'block';
        currentFocus = -1;
    }

    // Input event
    input.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        toggleClearButton();
        showResults(searchTerm);
    });

    // Select result
    resultsContainer.addEventListener('click', function(e) {
        if (e.target.tagName === 'LI' && !e.target.classList.contains('no-results')) {
            const value = e.target.dataset.value;
            const text = e.target.textContent.trim();

            input.value = text;
            hiddenInput.value = value;
            resultsContainer.style.display = 'none';
            toggleClearButton();
        }
    });

    // Keyboard navigation
    input.addEventListener('keydown', function(e) {
        const items = resultsContainer.querySelectorAll('li:not(.no-results)');
        if (items.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            currentFocus++;
            if (currentFocus >= items.length) currentFocus = 0;
            setActive(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            currentFocus--;
            if (currentFocus < 0) currentFocus = items.length - 1;
            setActive(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (currentFocus > -1 && items[currentFocus]) {
                items[currentFocus].click();
            }
        } else if (e.key === 'Escape') {
            resultsContainer.style.display = 'none';
            currentFocus = -1;
        }
    });

    function setActive(items) {
        items.forEach((item, index) => {
            item.classList.toggle('active', index === currentFocus);
        });

        if (currentFocus > -1 && items[currentFocus]) {
            items[currentFocus].scrollIntoView({block: 'nearest'});
        }
    }

    // Close on click outside
    document.addEventListener('click', function(e) {
        if (!wrapper.contains(e.target)) {
            resultsContainer.style.display = 'none';
            currentFocus = -1;
        }
    });

    // Focus event
    input.addEventListener('focus', function() {
        if (this.value.length >= minChars) {
            showResults(this.value);
        }
    });

    // Initialize
    toggleClearButton();
});
</script>
