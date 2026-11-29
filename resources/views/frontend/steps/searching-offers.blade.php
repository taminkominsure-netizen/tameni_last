@extends('frontend.layout.master')

@section('style')
    <style>
        .search-section {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 50%, #eef6ff 100%);
            padding: 40px 16px;
        }

        .search-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(0, 136, 235, 0.1);
            padding: 48px 32px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            animation: cardFadeIn 0.5s ease;
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Loader SVG ───────────────────────────────── */
        .search-icon-wrapper {
            width: 150px;
            height: 150px;
            margin: 0 auto 28px;
            position: relative;
        }

        .search-icon-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Text ─────────────────────────────────────── */
        .search-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            line-height: 1.7;
        }

        .search-subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        /* ── Progress bar ─────────────────────────────── */
        .search-progress {
            background: #e2e8f0;
            border-radius: 12px;
            height: 8px;
            width: 100%;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .search-progress-bar {
            background: linear-gradient(90deg, #0088EB 0%, #38bdf8 100%);
            height: 100%;
            border-radius: 12px;
            width: 0%;
            transition: width 0.3s ease;
        }

        /* ── Provider logos carousel ──────────────────── */
        .search-providers {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .search-provider-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            opacity: 0.4;
            transition: all 0.4s ease;
        }

        .search-provider-logo.active {
            opacity: 1;
            border-color: #93c5fd;
            background: #f0f7ff;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 136, 235, 0.15);
        }

        .search-provider-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .search-timer {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* ── Insurance type badge ─────────────────────── */
        .insurance-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff8ff;
            color: #0088EB;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            border: 1px solid #bfdbfe;
        }

        .insurance-type-badge i {
            font-size: 0.75rem;
        }

        @media (max-width: 575.98px) {
            .search-card {
                padding: 32px 20px;
            }

            .search-title {
                font-size: 1.15rem;
            }

            .search-icon-wrapper {
                width: 120px;
                height: 120px;
            }
        }
    </style>
@endsection

@section('content')
    <section class="search-section">
        <div class="search-card">

            {{-- Loader --}}
            <div class="search-icon-wrapper">
                <img src="{{ asset('images/images/loader.svg') }}" alt="جاري البحث">
            </div>

            {{-- Insurance type badge --}}
            <div class="insurance-type-badge">
                <i class="fa-solid fa-shield-halved"></i>
                {{ $client->insurance_type == 2 ? 'تأمين شامل' : 'تأمين ضد الغير' }}
            </div>

            <h2 class="search-title">جاري البحث عن أفضل العروض</h2>
            <p class="search-subtitle">نقوم الآن بمقارنة الأسعار من شركات التأمين المعتمدة للحصول على أفضل عرض مناسب لك</p>

            {{-- Progress bar --}}
            <div class="search-progress">
                <div class="search-progress-bar" id="searchProgressBar"></div>
            </div>
            <div class="search-timer" id="searchTimer">جاري البحث...</div>

            {{-- Provider logos (animated one by one) --}}
            @if (isset($services) && $services->count() > 0)
                <div class="search-providers" id="providerLogos">
                    @foreach ($services->take(8) as $service)
                        <div class="search-provider-logo" data-name="{{ $service->name }}">
                            <img src="{{ asset($service::PATH . $service->image) }}" alt="{{ $service->name }}">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@section('custom-script')
    <script>
        (function() {
            var duration = 5000; // 5 seconds
            var startTime = Date.now();
            var progressBar = document.getElementById('searchProgressBar');
            var timerEl = document.getElementById('searchTimer');
            var logos = document.querySelectorAll('.search-provider-logo');
            var redirectUrl = @json($redirectUrl);
            var currentLogo = 0;

            // Animate logos one by one
            function activateNextLogo() {
                if (logos.length === 0) return;
                logos.forEach(function(l) {
                    l.classList.remove('active');
                });
                logos[currentLogo].classList.add('active');
                currentLogo = (currentLogo + 1) % logos.length;
            }

            // Activate first logo immediately
            if (logos.length > 0) {
                activateNextLogo();
            }

            // Cycle logos every 600ms
            var logoInterval = setInterval(activateNextLogo, 600);

            // Update progress bar
            var progressInterval = setInterval(function() {
                var elapsed = Date.now() - startTime;
                var pct = Math.min((elapsed / duration) * 100, 100);
                progressBar.style.width = pct + '%';

                var remaining = Math.max(0, Math.ceil((duration - elapsed) / 1000));
                if (remaining > 0) {
                    timerEl.textContent = 'جاري البحث... ' + remaining + ' ثواني';
                } else {
                    timerEl.textContent = 'تم العثور على العروض!';
                }

                if (elapsed >= duration) {
                    clearInterval(progressInterval);
                    clearInterval(logoInterval);

                    // All logos active
                    logos.forEach(function(l) {
                        l.classList.add('active');
                    });

                    // Redirect after brief moment
                    setTimeout(function() {
                        window.location.href = redirectUrl;
                    }, 400);
                }
            }, 50);
        })();
    </script>
@endsection
