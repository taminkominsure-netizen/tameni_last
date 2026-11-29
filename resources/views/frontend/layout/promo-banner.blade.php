<!-- Promotional Banner -->
<div id="promo-banner" class="d-flex justify-content-between gap-1 flex-wrap align-items-center py-2 px-3 px-md-4"
    style="background: linear-gradient(116.75deg, #ffc874 9.35%, #ffeb37 104.57%);">
    <div class="d-flex gap-2 align-items-center flex-grow-1">
        <div class="bg-white p-2 d-flex justify-content-center align-items-center rounded"
            style="width: 48px; height: 48px;">
            <svg viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                style="color: #0088EB;">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M5.67889 9.56532H4.63534C4.46705 9.56595 4.30545 9.49853 4.18623 9.37795C4.06701 9.25737 4 9.09357 4 8.92273V3.73527C4 2.76424 4.77543 1.97707 5.73197 1.97707H10.7046C11.2572 1.97738 11.7985 1.81858 12.2657 1.5191L14.3692 0.172116C14.7281 -0.057372 15.1849 -0.057372 15.5439 0.172116L17.7715 1.59833C18.157 1.84521 18.6035 1.97624 19.0593 1.97628H24.32C25.1985 1.97628 25.9107 2.69924 25.9107 3.59107V4.95865C25.9107 5.07829 25.9154 9.57958 25.9154 9.57958C25.9555 9.98874 25.7669 10.3863 25.4268 10.6096L15.5228 17.9538C15.3897 18.0488 15.2156 18.0606 15.0713 17.9845C14.927 17.9083 14.8365 17.7568 14.8367 17.5917V15.9048C14.8368 15.5009 15.0275 15.1215 15.3495 14.8843L23.0915 9.10021C23.3945 8.88284 23.5703 8.52594 23.5598 8.1494L23.5465 5.3667C23.537 5.00717 23.3781 4.66852 23.109 4.4345C22.84 4.20049 22.486 4.09298 22.1345 4.13857L18.8759 4.16314C18.2154 4.18963 17.5615 4.02208 16.9925 3.6806L15.3183 2.61253C15.0978 2.46288 14.8096 2.4654 14.5916 2.61886L13.0782 3.55303C12.4254 3.95097 11.6792 4.16334 10.9177 4.16789L7.63175 4.1877C6.8821 4.1925 6.27738 4.8117 6.27911 5.57271L6.28848 8.94491C6.28889 9.10931 6.22485 9.26711 6.11049 9.38351C5.99612 9.4999 5.84084 9.56532 5.67889 9.56532ZM24.9793 13.0546L15.8715 19.8925C15.3289 20.3037 14.5845 20.3037 14.0419 19.8925L4.94031 13.0546C4.76141 12.9199 4.5228 12.8996 4.32429 13.0022C4.12579 13.1048 4.0016 13.3126 4.00369 13.5387V21.0335C4.00263 21.9452 4.43588 22.8012 5.16666 23.3313L13.8827 29.6518C14.5262 30.1161 15.3887 30.1161 16.0322 29.6518L24.7483 23.3313C25.4769 22.7993 25.9095 21.9445 25.9113 21.0335V13.5324C25.9114 13.3083 25.7872 13.1033 25.5902 13.0022C25.3932 12.9012 25.1569 12.9215 24.9793 13.0546ZM23.5214 20.2529C23.5471 20.8549 23.278 21.4309 22.8025 21.7916L16.1314 26.972C15.4368 27.5022 14.4805 27.5022 13.786 26.972L6.93847 21.7053C6.86574 21.6598 6.79977 21.6041 6.74256 21.5397C6.49751 21.2822 6.33951 20.9523 6.29142 20.5976C6.27128 20.5084 6.26029 20.4173 6.25864 20.3258L6.27815 18.1699C6.2753 17.9895 6.37326 17.823 6.53106 17.7401C6.68886 17.6571 6.87931 17.672 7.02277 17.7784L14.0724 22.912C14.5994 23.2966 15.3094 23.2966 15.8364 22.912L22.8407 17.8046C22.9712 17.7094 23.1431 17.6961 23.2863 17.7702C23.4294 17.8443 23.5198 17.9933 23.5206 18.1564L23.5214 20.2529Z"
                    fill="currentColor"></path>
            </svg>
        </div>
        <div class="d-flex flex-column justify-content-center flex-grow-1 text-center">
            <span class="fw-bold" style="font-size: 18px; color: #1a1a1a; line-height: 1.4;">اشترِ وثيقتك واستمتع
                بالخصومات</span>
        </div>
    </div>
    {{-- زر الإغلاق: onclick مباشر + addEventListener كنسخة احتياطية --}}
    <button type="button" aria-label="إغلاق" id="close-promo-banner"
        onclick="if(window.closePromoBanner) window.closePromoBanner();"
        style="
            background-color: rgba(0,0,0,0.1);
            border: none;
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: background-color 0.2s ease;
            flex-shrink: 0;
        ">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="#1a1a1a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
            style="pointer-events: none;">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
</div>

<script>
    (function() {
        var banner = document.getElementById('promo-banner');
        var KEY = 'promoBannerClosed';
        var root = document.documentElement;

        // --- syncLayout: set CSS variable so body padding + sidebar offset update automatically ---
        function syncLayout() {
            var wrapper = document.getElementById('fixed-top-wrapper');
            if (!wrapper) return;
            var wrapperH = wrapper.offsetHeight;
            document.documentElement.style.setProperty('--fixedTopH', wrapperH + 'px');
        }

        function openBanner() {
            if (!banner) return;
            banner.classList.add('is-open');
            banner.style.display = 'flex';
            syncLayout();
        }

        function closeBanner() {
            if (!banner) return;
            banner.classList.remove('is-open');
            banner.style.setProperty('display', 'none', 'important');
            sessionStorage.setItem(KEY, 'true');
            // Allow browser to recalculate wrapper height before syncing
            requestAnimationFrame(function() {
                syncLayout();
            });
        }

        // Expose globally for onclick fallback
        window.closePromoBanner = closeBanner;

        // --- Init ---
        function init() {
            if (!banner) {
                syncLayout();
                return;
            }

            if (sessionStorage.getItem(KEY) === 'true') {
                banner.classList.remove('is-open');
                banner.style.setProperty('display', 'none', 'important');
            } else {
                banner.classList.add('is-open');
                banner.style.display = 'flex';
            }
            syncLayout();

            // Bind close button by ID (reliable, no unicode matching)
            var closeBtn = document.getElementById('close-promo-banner');
            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeBanner();
                });
            }

            window.addEventListener('resize', syncLayout);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        // Also re-sync on full load (images/fonts may shift heights)
        window.addEventListener('load', syncLayout);
    })();
</script>

<style>
    :root {
        --promo-h: 0px;
        --header-h: 64px;
        --fixedTopH: 64px;
    }

    body {
        padding-top: var(--fixedTopH, 64px);
    }

    .sidebar {
        margin-top: var(--fixedTopH, 64px);
    }

    #promo-banner {
        display: none;
    }

    #promo-banner.is-open {
        display: flex;
    }

    #promo-banner button[aria-label="إغلاق"]:hover {
        background-color: rgba(0, 0, 0, 0.2) !important;
    }

    #promo-banner button[aria-label="إغلاق"]:active {
        background-color: rgba(0, 0, 0, 0.3) !important;
        transform: scale(0.95);
    }
</style>
<!-- End Promotional Banner -->
