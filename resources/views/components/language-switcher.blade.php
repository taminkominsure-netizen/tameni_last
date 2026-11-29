{{--
╔════════════════════════════════════════════════════════════════╗
║  BCare Language Switcher Component                            ║
║  Professional multilingual switcher (AR/EN)                   ║
║  Usage: @include('components.language-switcher')              ║
╚════════════════════════════════════════════════════════════════╝
--}}

@php
    $currentLocale = app()->getLocale();
    $availableLocales = config('app.available_locales', ['ar', 'en']);
    $localeNames = [
        'ar' => ['name' => 'العربية', 'flag' => '🇸🇦', 'dir' => 'rtl'],
        'en' => ['name' => 'English', 'flag' => '🇬🇧', 'dir' => 'ltr'],
    ];
@endphp

<div class="bcare-language-switcher">
    {{-- Desktop Version --}}
    <div class="lang-switcher-desktop">
        <button type="button" class="lang-toggle-btn bcare-btn bcare-btn-ghost" 
                id="langToggleBtn"
                aria-label="Change Language"
                aria-haspopup="true"
                aria-expanded="false">
            <span class="lang-flag">{{ $localeNames[$currentLocale]['flag'] }}</span>
            <span class="lang-name">{{ $localeNames[$currentLocale]['name'] }}</span>
            <svg class="lang-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
        
        <div class="lang-dropdown" id="langDropdown" role="menu">
            @foreach($availableLocales as $locale)
                @if($locale !== $currentLocale)
                    <a href="{{ route('locale.switch', $locale) }}" 
                       class="lang-option"
                       role="menuitem"
                       data-locale="{{ $locale }}"
                       hreflang="{{ $locale }}">
                        <span class="lang-flag">{{ $localeNames[$locale]['flag'] }}</span>
                        <span class="lang-name">{{ $localeNames[$locale]['name'] }}</span>
                        @if($locale === 'ar')
                            <span class="lang-dir-badge">RTL</span>
                        @else
                            <span class="lang-dir-badge">LTR</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </div>
    </div>
    
    {{-- Mobile Version --}}
    <div class="lang-switcher-mobile">
        <button type="button" class="lang-toggle-mobile" id="langToggleMobile">
            <span class="lang-flag-mobile">{{ $localeNames[$currentLocale]['flag'] }}</span>
            <span class="lang-code">{{ strtoupper($currentLocale) }}</span>
        </button>
    </div>
</div>

{{-- Inline Styles (can be moved to bcare-design-system.css) --}}
<style>
/* ═══════════════════════════════════════════════════════════════
   LANGUAGE SWITCHER STYLES
   ═══════════════════════════════════════════════════════════════ */

.bcare-language-switcher {
    position: relative;
    display: inline-block;
    z-index: var(--bcare-z-dropdown, 1030);
}

/* Desktop Version */
.lang-switcher-desktop {
    display: none;
}

@media (min-width: 768px) {
    .lang-switcher-desktop {
        display: block;
    }
    .lang-switcher-mobile {
        display: none;
    }
}

.lang-toggle-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--bcare-white);
    border: 1px solid var(--bcare-gray-300);
    border-radius: var(--bcare-radius-md);
    cursor: pointer;
    transition: all var(--bcare-transition-base);
    font-family: var(--bcare-font-primary);
    font-size: var(--bcare-font-size-sm);
}

.lang-toggle-btn:hover {
    background: var(--bcare-gray-50);
    border-color: var(--bcare-primary);
    box-shadow: var(--bcare-shadow-sm);
}

.lang-flag {
    font-size: 1.25rem;
    line-height: 1;
}

.lang-name {
    font-weight: var(--bcare-font-weight-medium);
    color: var(--bcare-text-primary);
}

.lang-arrow {
    transition: transform var(--bcare-transition-base);
}

.lang-toggle-btn[aria-expanded="true"] .lang-arrow {
    transform: rotate(180deg);
}

/* Dropdown */
.lang-dropdown {
    position: absolute;
    top: calc(100% + 0.5rem);
    right: 0;
    background: var(--bcare-white);
    border: 1px solid var(--bcare-gray-200);
    border-radius: var(--bcare-radius-md);
    box-shadow: var(--bcare-shadow-lg);
    min-width: 180px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all var(--bcare-transition-base);
    overflow: hidden;
}

[dir="rtl"] .lang-dropdown {
    right: auto;
    left: 0;
}

.lang-dropdown.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.lang-option {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: var(--bcare-text-primary);
    transition: all var(--bcare-transition-fast);
    border-bottom: 1px solid var(--bcare-gray-100);
}

.lang-option:last-child {
    border-bottom: none;
}

.lang-option:hover {
    background: var(--bcare-primary-light);
    background: linear-gradient(90deg, rgba(14, 165, 233, 0.1) 0%, rgba(20, 99, 148, 0.05) 100%);
}

.lang-dir-badge {
    margin-left: auto;
    font-size: var(--bcare-font-size-xs);
    padding: 0.125rem 0.5rem;
    background: var(--bcare-gray-100);
    color: var(--bcare-gray-600);
    border-radius: var(--bcare-radius-sm);
    font-weight: var(--bcare-font-weight-semibold);
}

[dir="rtl"] .lang-dir-badge {
    margin-left: 0;
    margin-right: auto;
}

/* Mobile Version */
.lang-toggle-mobile {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.5rem 0.75rem;
    background: var(--bcare-white);
    border: 1px solid var(--bcare-gray-300);
    border-radius: var(--bcare-radius-md);
    cursor: pointer;
    font-family: var(--bcare-font-primary);
}

.lang-flag-mobile {
    font-size: 1.25rem;
}

.lang-code {
    font-size: var(--bcare-font-size-xs);
    font-weight: var(--bcare-font-weight-bold);
    color: var(--bcare-primary);
}

/* Animation */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.lang-dropdown.active {
    animation: fadeInDown 0.2s ease-out;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .lang-toggle-btn,
    .lang-dropdown,
    .lang-toggle-mobile {
        background: var(--bcare-gray-800);
        border-color: var(--bcare-gray-700);
    }
    
    .lang-name,
    .lang-option {
        color: var(--bcare-gray-100);
    }
    
    .lang-option:hover {
        background: var(--bcare-gray-700);
    }
}
</style>

{{-- JavaScript Functionality --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('langToggleBtn');
    const dropdown = document.getElementById('langDropdown');
    const mobilBtn = document.getElementById('langToggleMobile');
    
    if (toggleBtn && dropdown) {
        // Toggle dropdown
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            dropdown.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!toggleBtn.contains(e.target) && !dropdown.contains(e.target)) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                dropdown.classList.remove('active');
            }
        });
        
        // Close on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && dropdown.classList.contains('active')) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                dropdown.classList.remove('active');
                toggleBtn.focus();
            }
        });
    }
    
    // Mobile toggle - show simple modal or redirect directly
    if (mobilBtn) {
        mobilBtn.addEventListener('click', function() {
            const otherLocale = '{{ $currentLocale }}' === 'ar' ? 'en' : 'ar';
            window.location.href = `/locale/${otherLocale}`;
        });
    }
    
    // Store language preference
    const langOptions = document.querySelectorAll('.lang-option');
    langOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            const locale = this.getAttribute('data-locale');
            localStorage.setItem('preferred_locale', locale);
            
            // Show loading state
            const loadingText = locale === 'ar' ? 'جاري التحميل...' : 'Loading...';
            this.innerHTML = `<span class="bcare-animate-pulse">${loadingText}</span>`;
        });
    });
});
</script>

{{-- SEO: Alternate Language Links --}}
@foreach($availableLocales as $locale)
    <link rel="alternate" hreflang="{{ $locale }}" href="{{ url()->current() }}?lang={{ $locale }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
