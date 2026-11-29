@extends('layouts.app')

@section('content')
    {{-- =========================================================== --}}
    {{-- ================== Sweet Alert Section ==================== --}}
    {{-- =========================================================== --}}
    <div>
        @if (session()->has('success'))
            <script>
                Swal.fire('{{ __("messages.doneSuccessfully") }}', '{!! Session::get('success') !!}', 'success');
            </script>
        @endif
        @if (session()->has('danger'))
            <script>
                Swal.fire('{{ __("messages.serverError") }}', '{!! Session::get('danger') !!}', 'error');
            </script>
        @endif
    </div>

    <style>
        /* Modern Professional Insurance Loading Page - Consistent with Payment Page */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .bcare-insurance-loader {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
            padding: 40px 20px;
            position: relative;
        }

        /* Main Container */
        .insurance-loader-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Professional Header - Matching Payment Page */
        .insurance-loader-header {
            background: linear-gradient(135deg, #146394 0%, #0f4570 50%, #0a3654 100%);
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 
                0 10px 40px rgba(20, 99, 148, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Pattern */
        .insurance-loader-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .insurance-header-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        /* Colorful Animated Logo */
        .insurance-brand-logo {
            width: 90px;
            height: 90px;
            margin: 0 auto 20px;
            background: white;
            border-radius: 20px;
            padding: 14px;
            box-shadow: 
                0 8px 24px rgba(0, 0, 0, 0.2),
                0 0 0 4px rgba(255, 255, 255, 0.1) inset;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .insurance-brand-logo svg {
            width: 100%;
            height: 100%;
        }

        /* SVG Animations */
        .shield-bg {
            animation: pulse-shield 3s ease-in-out infinite;
        }

        @keyframes pulse-shield {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }

        .check-mark {
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: draw-check 2s ease-out forwards, pulse-check 2s ease-in-out 2s infinite;
        }

        @keyframes draw-check {
            to { stroke-dashoffset: 0; }
        }

        @keyframes pulse-check {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .search-icon {
            animation: rotate-search 3s linear infinite;
            transform-origin: center;
        }

        @keyframes rotate-search {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .insurance-loader-title {
            font-size: 30px;
            font-weight: 900;
            color: white;
            margin-bottom: 12px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .insurance-loader-subtitle {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .insurance-time-estimate {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(16, 185, 129, 0.2);
            padding: 8px 20px;
            border-radius: 20px;
            border: 1px solid rgba(16, 185, 129, 0.4);
            font-size: 14px;
            color: #10b981;
            font-weight: 700;
            margin-top: 16px;
        }

        /* Main Content Card */
        .insurance-content-card {
            background: white;
            padding: 45px;
            border-radius: 20px;
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(20, 99, 148, 0.05);
            position: relative;
            overflow: hidden;
        }

        .insurance-content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #146394 0%, #10b981 100%);
        }

        /* Progress Section */
        .insurance-progress-section {
            margin-bottom: 40px;
        }

        .insurance-progress-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .insurance-progress-text {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }

        .insurance-progress-percentage {
            font-size: 18px;
            font-weight: 800;
            color: #146394;
        }

        .insurance-progress-container {
            background: #f1f5f9;
            border-radius: 50px;
            height: 16px;
            overflow: hidden;
            border: 2px solid #e2e8f0;
            position: relative;
        }

        .insurance-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #146394 0%, #10b981 100%);
            border-radius: 50px;
            width: 0%;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(20, 99, 148, 0.3);
        }

        .insurance-progress-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg, 
                transparent 0%, 
                rgba(255, 255, 255, 0.4) 50%, 
                transparent 100%
            );
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Loading Steps */
        .insurance-loading-steps {
            margin-bottom: 40px;
        }

        .insurance-step {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 24px;
            margin-bottom: 16px;
            background: #f8fafc;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0.6;
        }

        .insurance-step.active {
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f3ff 100%);
            border-color: #146394;
            opacity: 1;
            box-shadow: 0 4px 16px rgba(20, 99, 148, 0.15);
            transform: scale(1.02);
        }

        .insurance-step.completed {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border-color: #10b981;
            opacity: 1;
        }

        .insurance-step-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(20, 99, 148, 0.3);
            transition: all 0.3s ease;
        }

        .insurance-step.active .insurance-step-icon {
            animation: pulse-icon 1.5s ease-in-out infinite;
        }

        @keyframes pulse-icon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .insurance-step.completed .insurance-step-icon {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .insurance-step-content {
            flex: 1;
            text-align: right;
        }

        .insurance-step-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f4570;
            margin-bottom: 6px;
        }

        .insurance-step-desc {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .insurance-step.active .insurance-step-desc {
            color: #146394;
            font-weight: 600;
        }

        /* Insurance Companies Section */
        .insurance-companies {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 24px;
            border-radius: 14px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .insurance-companies-title {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            text-align: center;
        }

        .insurance-companies-list {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .insurance-company-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: white;
            border-radius: 20px;
            border: 2px solid #e2e8f0;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s ease;
        }

        .insurance-company-item.checking {
            border-color: #146394;
            color: #146394;
        }

        .insurance-company-item.completed {
            border-color: #10b981;
            color: #10b981;
            background: #f0fdf4;
        }

        .company-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #cbd5e1;
            animation: pulse-dot 1.5s ease-in-out infinite;
        }

        .insurance-company-item.checking .company-status-dot {
            background: #146394;
        }

        .insurance-company-item.completed .company-status-dot {
            background: #10b981;
            animation: none;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* Security Notice */
        .insurance-security-notice {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            padding: 20px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 2px solid #d1fae5;
            margin-bottom: 24px;
        }

        .insurance-security-notice svg {
            width: 24px;
            height: 24px;
            color: #10b981;
            flex-shrink: 0;
        }

        .insurance-security-text {
            font-size: 13px;
            color: #065f46;
            font-weight: 500;
        }

        /* Timer Display */
        .insurance-timer-display {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f3ff 100%);
            border-radius: 14px;
            border: 2px solid #bfdbfe;
        }

        .insurance-timer-text {
            font-size: 15px;
            color: #0f4570;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .insurance-timer-number {
            font-size: 36px;
            font-weight: 900;
            color: #146394;
            line-height: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .insurance-loader-header {
                padding: 30px 20px;
            }

            .insurance-brand-logo {
                width: 70px;
                height: 70px;
            }

            .insurance-loader-title {
                font-size: 24px;
            }

            .insurance-loader-subtitle {
                font-size: 14px;
            }

            .insurance-content-card {
                padding: 30px 20px;
            }

            .insurance-step {
                padding: 18px;
                gap: 14px;
            }

            .insurance-step-icon {
                width: 48px;
                height: 48px;
                font-size: 24px;
            }

            .insurance-step-title {
                font-size: 16px;
            }

            .insurance-step-desc {
                font-size: 13px;
            }

            .insurance-companies-list {
                gap: 8px;
            }

            .insurance-company-item {
                font-size: 12px;
                padding: 6px 12px;
            }
        }

        @media (max-width: 480px) {
            .insurance-loader-header {
                padding: 20px 15px;
            }

            .insurance-brand-logo {
                width: 60px;
                height: 60px;
            }

            .insurance-loader-title {
                font-size: 20px;
            }

            .insurance-step {
                padding: 16px;
                gap: 12px;
            }

            .insurance-step-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }
        }
    </style>

    {{-- Insurance Waiting Page --}}
    <section class="bcare-insurance-loader">
        <div class="insurance-loader-container">
            {{-- Professional Header - Matching Payment Page --}}
            <div class="insurance-loader-header">
                <div class="insurance-header-content">
                    {{-- Colorful Animated Logo --}}
                    <div class="insurance-brand-logo">
                        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="logoGradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#0ABEC7;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#146394;stop-opacity:1" />
                                </linearGradient>
                                <linearGradient id="logoGradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                                </linearGradient>
                                <filter id="logoGlow">
                                    <feGaussianBlur stdDeviation="2" result="coloredBlur"/>
                                    <feMerge>
                                        <feMergeNode in="coloredBlur"/>
                                        <feMergeNode in="SourceGraphic"/>
                                    </feMerge>
                                </filter>
                            </defs>
                            
                            {{-- Shield Background --}}
                            <path d="M50 10 L80 25 L80 50 Q80 75 50 90 Q20 75 20 50 L20 25 Z" 
                                  fill="url(#logoGradient1)" 
                                  class="shield-bg" 
                                  filter="url(#logoGlow)"/>
                            
                            {{-- Search Icon (Magnifying Glass) --}}
                            <g class="search-icon">
                                <circle cx="45" cy="45" r="15" 
                                        fill="none" 
                                        stroke="white" 
                                        stroke-width="4"/>
                                <line x1="56" y1="56" x2="68" y2="68" 
                                      stroke="white" 
                                      stroke-width="4" 
                                      stroke-linecap="round"/>
                            </g>
                            
                            {{-- Checkmark --}}
                            <path d="M35 50 L45 60 L65 35" 
                                  fill="none" 
                                  stroke="url(#logoGradient2)" 
                                  stroke-width="5" 
                                  stroke-linecap="round" 
                                  stroke-linejoin="round"
                                  class="check-mark"/>
                        </svg>
                    </div>

                    {{-- Title and Subtitle --}}
                    <h1 class="insurance-loader-title">
                        {{ __('messages.preparingBestOffers') }}
                    </h1>
                    <p class="insurance-loader-subtitle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        {{ __('messages.matchingWithCompanies') }}
                    </p>
                    
                    {{-- Time Estimate Badge --}}
                    <div class="insurance-time-estimate">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        {{ __('messages.usuallyTakesLessThan') }}
                    </div>
                </div>
            </div>

            {{-- Main Content Card --}}
            <div class="insurance-content-card">
                {{-- Progress Section --}}
                <div class="insurance-progress-section">
                    <div class="insurance-progress-label">
                        <span class="insurance-progress-text">{{ __('messages.searchProgress') }}</span>
                        <span class="insurance-progress-percentage">0%</span>
                    </div>
                    <div class="insurance-progress-container">
                        <div class="insurance-progress-bar" id="insurance-progress"></div>
                    </div>
                </div>

                {{-- Loading Steps --}}
                <div class="insurance-loading-steps">
                    {{-- Step 1: Verify Data --}}
                    <div class="insurance-step active" data-step="1">
                        <div class="insurance-step-icon">📋</div>
                        <div class="insurance-step-content">
                            <div class="insurance-step-title">{{ __('messages.reviewingData') }}</div>
                            <div class="insurance-step-desc">{{ __('messages.verifyingInformation') }}</div>
                        </div>
                    </div>

                    {{-- Step 2: Search Companies --}}
                    <div class="insurance-step" data-step="2">
                        <div class="insurance-step-icon">🔍</div>
                        <div class="insurance-step-content">
                            <div class="insurance-step-title">{{ __('messages.connectingToCompanies') }}</div>
                            <div class="insurance-step-desc">{{ __('messages.searchingLicensedCompanies') }}</div>
                        </div>
                    </div>

                    {{-- Step 3: Compare Offers --}}
                    <div class="insurance-step" data-step="3">
                        <div class="insurance-step-icon">💰</div>
                        <div class="insurance-step-content">
                            <div class="insurance-step-title">{{ __('messages.comparingOffers') }}</div>
                            <div class="insurance-step-desc">{{ __('messages.findingBestPrices') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Insurance Companies Status --}}
                <div class="insurance-companies">
                    <div class="insurance-companies-title">{{ __('messages.participatingCompanies') }}</div>
                    <div class="insurance-companies-list">
                        <div class="insurance-company-item checking" data-company="tawuniya">
                            <span class="company-status-dot"></span>
                            <span>{{ __('messages.tawuniya') }}</span>
                            <small>{{ __('messages.checking') }}</small>
                        </div>
                        <div class="insurance-company-item" data-company="medgulf">
                            <span class="company-status-dot"></span>
                            <span>{{ __('messages.medgulf') }}</span>
                            <small>{{ __('messages.waiting') }}</small>
                        </div>
                        <div class="insurance-company-item" data-company="bupa">
                            <span class="company-status-dot"></span>
                            <span>{{ __('messages.bupa') }}</span>
                            <small>{{ __('messages.waiting') }}</small>
                        </div>
                        <div class="insurance-company-item" data-company="alrajhi">
                            <span class="company-status-dot"></span>
                            <span>{{ __('messages.alrajhi') }}</span>
                            <small>{{ __('messages.waiting') }}</small>
                        </div>
                    </div>
                </div>

                {{-- Security Notice --}}
                <div class="insurance-security-notice">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                    <div class="insurance-security-text">
                        {{ __('messages.secureConnection') }} — {{ __('messages.dataProtection') }}
                    </div>
                </div>

                {{-- Timer Display --}}
                <div class="insurance-timer-display">
                    <div class="insurance-timer-text">{{ __('messages.redirectingIn') }}</div>
                    <div class="insurance-timer-number">6</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Scripts --}}
    <script>
        (function() {
            'use strict';

            // Configuration
            const TOTAL_TIME = 20; // seconds - realistic time
            const REDIRECT_URL = '/callProcess';
            
            // DOM Elements
            const progressBar = document.getElementById('insurance-progress');
            const progressPercentage = document.querySelector('.insurance-progress-percentage');
            const timerNumber = document.querySelector('.insurance-timer-number');
            const steps = document.querySelectorAll('.insurance-step');
            const companies = document.querySelectorAll('.insurance-company-item');

            // State
            let currentTime = TOTAL_TIME;
            let currentStep = 0;

            // Update Progress Bar & Percentage
            function updateProgress() {
                const progress = ((TOTAL_TIME - currentTime) / TOTAL_TIME) * 100;
                progressBar.style.width = `${progress}%`;
                progressPercentage.textContent = Math.round(progress) + '%';
            }

            // Update Step Status
            function updateSteps() {
                const stepProgress = ((TOTAL_TIME - currentTime) / TOTAL_TIME) * 3;
                const newStep = Math.floor(stepProgress);

                if (newStep > currentStep && newStep < 3) {
                    // Mark previous step as completed
                    steps[currentStep].classList.remove('active');
                    steps[currentStep].classList.add('completed');
                    steps[currentStep].querySelector('.insurance-step-icon').textContent = '✅';

                    // Activate new step
                    currentStep = newStep;
                    steps[currentStep].classList.add('active');
                }

                // Complete last step
                if (currentTime <= 1) {
                    steps.forEach(step => {
                        step.classList.remove('active');
                        step.classList.add('completed');
                        step.querySelector('.insurance-step-icon').textContent = '✅';
                    });
                }
            }

            // Update Company Status
            function updateCompanies() {
                const elapsed = TOTAL_TIME - currentTime;
                
                // Company 1: Check at 3 seconds, complete at 6 seconds
                if (elapsed >= 3 && elapsed < 6) {
                    companies[0].classList.add('checking');
                } else if (elapsed >= 6) {
                    companies[0].classList.remove('checking');
                    companies[0].classList.add('completed');
                    companies[0].querySelector('small').textContent = '{{ __("messages.completed") }}';
                }

                // Company 2: Check at 6 seconds, complete at 10 seconds
                if (elapsed >= 6 && elapsed < 10) {
                    companies[1].classList.add('checking');
                    companies[1].querySelector('small').textContent = '{{ __("messages.checking") }}';
                } else if (elapsed >= 10) {
                    companies[1].classList.remove('checking');
                    companies[1].classList.add('completed');
                    companies[1].querySelector('small').textContent = '{{ __("messages.completed") }}';
                }

                // Company 3: Check at 10 seconds, complete at 14 seconds
                if (elapsed >= 10 && elapsed < 14) {
                    companies[2].classList.add('checking');
                    companies[2].querySelector('small').textContent = '{{ __("messages.checking") }}';
                } else if (elapsed >= 14) {
                    companies[2].classList.remove('checking');
                    companies[2].classList.add('completed');
                    companies[2].querySelector('small').textContent = '{{ __("messages.completed") }}';
                }

                // Company 4: Check at 14 seconds, complete at 18 seconds
                if (elapsed >= 14 && elapsed < 18) {
                    companies[3].classList.add('checking');
                    companies[3].querySelector('small').textContent = '{{ __("messages.checking") }}';
                } else if (elapsed >= 18) {
                    companies[3].classList.remove('checking');
                    companies[3].classList.add('completed');
                    companies[3].querySelector('small').textContent = '{{ __("messages.completed") }}';
                }
            }

            // Main Timer Countdown
            function countdown() {
                if (currentTime > 0) {
                    currentTime--;
                    timerNumber.textContent = currentTime;
                    updateProgress();
                    updateSteps();
                    updateCompanies();
                } else {
                    // Redirect to results page
                    window.location.href = REDIRECT_URL;
                }
            }

            // Start countdown
            const countdownInterval = setInterval(countdown, 1000);

            // Initial render
            updateProgress();

        })();
    </script>
@endsection
