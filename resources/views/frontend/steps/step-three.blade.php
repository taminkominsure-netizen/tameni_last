@extends('frontend.layout.master')

@section('content')
    @php
        $vatRate = 0.15;
        // Determine insurance type label
        $insuranceLabel = $client->insurance_type == 1 ? 'تأمين المركبات ضد الغير' : 'تأمين شامل للمركبات';
    @endphp

    <style>
        /* ── Page ─────────────────────────────────────────────── */
        .pricing-section {
            min-height: calc(100vh - var(--fixedTopH, 64px) - 200px);
            padding: 32px 16px 56px;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 50%, #eef6ff 100%);
        }

        /* ── Page Header ──────────────────────────────────────── */
        .pricing-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .pricing-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0088EB;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .pricing-header p {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
            line-height: 1.7;
            max-width: 480px;
            margin-inline: auto;
        }

        /* ── Hidden form ──────────────────────────────────────── */
        #choose_service_form {
            display: none;
        }

        /* ── Provider Card ────────────────────────────────────── */
        .provider-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 16px;
            cursor: pointer;
            position: relative;
        }

        .provider-card:hover {
            border-color: #0088EB;
            box-shadow: 0 6px 24px rgba(0, 136, 235, 0.12);
            transform: translateY(-2px);
        }

        .provider-card.is-cheapest {
            border-color: #22c55e;
        }

        .provider-card.is-cheapest::after {
            content: 'أقل سعر';
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 0.3px;
            box-shadow: 0 2px 8px rgba(34, 197, 94, 0.35);
            z-index: 2;
        }

        /* ── Card Inner Layout ────────────────────────────────── */
        .provider-card-inner {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
        }

        /* ── Logo ─────────────────────────────────────────────── */
        .provider-logo {
            flex-shrink: 0;
            width: 72px;
            height: 72px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            transition: all 0.3s;
        }

        .provider-card:hover .provider-logo {
            border-color: #e0edff;
            background: #f0f7ff;
        }

        .provider-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Info ─────────────────────────────────────────────── */
        .provider-info {
            flex: 1;
            min-width: 0;
        }

        .provider-name {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 4px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .provider-features-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.75rem;
            color: #22c55e;
            font-weight: 600;
        }

        .provider-features-tag i {
            font-size: 0.65rem;
        }

        /* ── Price Column ─────────────────────────────────────── */
        .provider-price-col {
            flex-shrink: 0;
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .provider-price {
            font-size: 1.3rem;
            font-weight: 800;
            color: #0088EB;
            white-space: nowrap;
            direction: ltr;
            line-height: 1;
        }

        .provider-price small {
            font-size: 0.65rem;
            font-weight: 600;
            color: #94a3b8;
        }

        .provider-vat-note {
            font-size: 0.68rem;
            color: #94a3b8;
            white-space: nowrap;
        }

        /* ── Select Button ────────────────────────────────────── */
        .btn-select-provider {
            background: linear-gradient(135deg, #0088EB 0%, #0070d4 100%);
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0, 136, 235, 0.2);
            white-space: nowrap;
            cursor: pointer;
        }

        .btn-select-provider:hover {
            background: linear-gradient(135deg, #006bc7 0%, #005baa 100%);
            box-shadow: 0 4px 14px rgba(0, 136, 235, 0.35);
            transform: translateY(-1px);
        }

        .btn-select-provider:active {
            transform: translateY(0);
        }

        .btn-select-provider.loading {
            opacity: 0.7;
            pointer-events: none;
        }

        /* ── Expandable Features (base overridden by smooth version below) ── */
        .features-toggle {
            background: none;
            border: none;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            transition: color 0.2s;
        }

        .features-toggle:hover {
            color: #0088EB;
        }

        .features-toggle i {
            transition: transform 0.3s;
            font-size: 0.65rem;
        }

        .provider-card.expanded .features-toggle i {
            transform: rotate(180deg);
        }

        .feature-list {
            list-style: none;
            padding: 12px 0 0;
            margin: 0;
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .feature-list li {
            font-size: 0.78rem;
            color: #475569;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #f1f5f9;
            transition: all 0.2s ease;
        }

        .feature-list li:hover {
            background: #f0f7ff;
            border-color: #dbeafe;
        }

        .feature-icon {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: #ecfdf5;
            color: #22c55e;
            border-radius: 50%;
            font-size: 0.7rem;
            margin-top: 1px;
        }

        .feature-text {
            flex: 1;
            min-width: 0;
        }

        .feature-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.8rem;
            display: block;
            margin-bottom: 1px;
        }

        .feature-desc {
            font-size: 0.7rem;
            color: #94a3b8;
            line-height: 1.4;
            display: block;
        }

        /* ── Sort Controls ────────────────────────────────────── */
        .sort-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding: 0 4px;
        }

        .sort-bar .results-count {
            font-size: 0.82rem;
            color: #64748b;
        }

        .sort-bar .results-count strong {
            color: #1e293b;
        }

        .sort-btn {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sort-btn:hover {
            border-color: #0088EB;
            color: #0088EB;
            background: #f0f7ff;
        }

        .sort-btn.active {
            border-color: #0088EB;
            color: #0088EB;
            background: #f0f7ff;
        }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-width: 575.98px) {
            .pricing-section {
                padding: 20px 10px 40px;
            }

            .pricing-header h2 {
                font-size: 1.25rem;
            }

            .provider-card-inner {
                padding: 14px 14px;
                gap: 12px;
            }

            .provider-logo {
                width: 56px;
                height: 56px;
                border-radius: 10px;
            }

            .provider-price {
                font-size: 1.1rem;
            }

            .provider-name {
                font-size: 0.82rem;
            }

            .feature-list {
                grid-template-columns: 1fr;
            }

            .feature-list li {
                padding: 6px 10px;
            }

            .feature-icon {
                width: 24px;
                height: 24px;
                font-size: 0.6rem;
            }

            .feature-name {
                font-size: 0.75rem;
            }

            .feature-desc {
                font-size: 0.65rem;
            }

            .btn-select-provider {
                padding: 7px 14px;
                font-size: 0.75rem;
            }

            .addons-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 768px) {
            .pricing-section {
                padding: 48px 16px 64px;
            }

            .pricing-header h2 {
                font-size: 1.6rem;
            }
        }

        /* ── In-Card Add-ons Panel ────────────────────────── */
        .card-addons-panel {
            max-height: 0;
            overflow: hidden;
            padding: 0 20px;
            border-top: 1px solid transparent;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                padding 0.3s ease,
                border-color 0.3s ease;
        }

        .provider-card.addons-open .card-addons-panel {
            max-height: 800px;
            padding: 0 20px 18px;
            border-top-color: #f1f5f9;
        }

        /* ── Features Panel Smooth ─────────────────────────── */
        .provider-features-panel {
            max-height: 0;
            overflow: hidden;
            padding: 0 20px;
            border-top: 1px solid transparent;
            transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                padding 0.25s ease,
                border-color 0.25s ease;
        }

        .provider-card.expanded .provider-features-panel {
            max-height: 800px;
            padding: 0 20px 16px;
            border-top-color: #f1f5f9;
        }

        /* ── Overlay for click-outside ─────────────────────── */
        .panels-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.08);
            z-index: 5;
            backdrop-filter: blur(1px);
            animation: overlayIn 0.25s ease;
        }

        .panels-overlay.active {
            display: block;
        }

        @keyframes overlayIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* ── Card z-index when panel open ──────────────────── */
        .provider-card.addons-open,
        .provider-card.expanded {
            z-index: 10;
            position: relative;
        }

        /* ── Page-load card entrance ──────────────────────── */
        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .provider-card {
            animation: cardSlideIn 0.45s ease both;
        }

        .provider-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .provider-card:nth-child(2) {
            animation-delay: 0.12s;
        }

        .provider-card:nth-child(3) {
            animation-delay: 0.19s;
        }

        .provider-card:nth-child(4) {
            animation-delay: 0.26s;
        }

        .provider-card:nth-child(5) {
            animation-delay: 0.33s;
        }

        .provider-card:nth-child(6) {
            animation-delay: 0.40s;
        }

        .provider-card:nth-child(7) {
            animation-delay: 0.47s;
        }

        .provider-card:nth-child(8) {
            animation-delay: 0.54s;
        }

        .provider-card:nth-child(9) {
            animation-delay: 0.61s;
        }

        .provider-card:nth-child(10) {
            animation-delay: 0.68s;
        }

        /* ── Addon chip ripple ─────────────────────────────── */
        .addon-chip {
            overflow: hidden;
        }

        .addon-chip .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(0, 136, 235, 0.18);
            transform: scale(0);
            animation: rippleAnim 0.5s ease-out;
            pointer-events: none;
        }

        @keyframes rippleAnim {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ── Selection toast (bottom notification) ─────────── */
        .addon-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: #1e293b;
            color: #fff;
            padding: 10px 22px;
            border-radius: 12px;
            font-size: 0.82rem;
            font-weight: 600;
            z-index: 9999;
            pointer-events: none;
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            white-space: nowrap;
        }

        .addon-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        .addon-toast i {
            font-size: 0.9rem;
        }

        .addon-toast.added i {
            color: #22c55e;
        }

        .addon-toast.removed i {
            color: #f97316;
        }

        .card-addons-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0 10px;
        }

        .card-addons-header h5 {
            font-size: 0.82rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-addons-header h5 i {
            color: #0088EB;
            font-size: 0.78rem;
        }

        .card-addons-badge {
            background: #fef3c7;
            color: #92400e;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .addons-toggle {
            background: none;
            border: none;
            color: #0088EB;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            transition: color 0.2s;
        }

        .addons-toggle:hover {
            color: #006bc7;
        }

        .addons-toggle i {
            transition: transform 0.3s;
            font-size: 0.6rem;
        }

        .provider-card.addons-open .addons-toggle i {
            transform: rotate(180deg);
        }

        /* ── Addon Cards (inside card) ─────────────────────────── */
        .addons-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .addon-chip {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 6px;
            padding: 14px 10px 12px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            user-select: none;
            position: relative;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        }

        .addon-chip:hover {
            border-color: #93c5fd;
            background: #f8fbff;
            box-shadow: 0 4px 14px rgba(0, 136, 235, 0.08);
            transform: translateY(-2px);
        }

        .addon-chip.selected {
            border-color: #0088EB;
            background: linear-gradient(180deg, #eff8ff 0%, #e0f0ff 100%);
            box-shadow: 0 4px 16px rgba(0, 136, 235, 0.15);
            transform: translateY(-2px);
        }

        /* ── Check indicator (top-end corner) ──── */
        .addon-chip-check {
            position: absolute;
            top: 8px;
            left: 8px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s;
            font-size: 0;
            background: #fff;
        }

        .addon-chip.selected .addon-chip-check {
            background: linear-gradient(135deg, #0088EB 0%, #0070d4 100%);
            border-color: #0088EB;
            box-shadow: 0 2px 6px rgba(0, 136, 235, 0.35);
        }

        .addon-chip.selected .addon-chip-check::after {
            content: '✓';
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
        }

        /* ── Icon circle ──────────────────────── */
        .addon-chip-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .addon-chip:hover .addon-chip-icon {
            transform: scale(1.08);
        }

        .addon-chip.selected .addon-chip-icon {
            transform: scale(1.08);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .addon-chip-icon.blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .addon-chip-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .addon-chip-icon.amber {
            background: #fef3c7;
            color: #d97706;
        }

        .addon-chip-icon.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .addon-chip-icon.red {
            background: #fee2e2;
            color: #dc2626;
        }

        .addon-chip-icon.cyan {
            background: #cffafe;
            color: #0891b2;
        }

        .addon-chip-icon.pink {
            background: #fce7f3;
            color: #db2777;
        }

        .addon-chip-icon.slate {
            background: #f1f5f9;
            color: #475569;
        }

        /* ── Body ─────────────────────────────── */
        .addon-chip-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            min-width: 0;
        }

        .addon-chip-name {
            font-size: 0.78rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            line-height: 1.35;
        }

        .addon-chip-desc {
            font-size: 0.65rem;
            color: #94a3b8;
            line-height: 1.3;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .addon-chip-price {
            display: inline-flex;
            align-items: baseline;
            gap: 2px;
            font-size: 0.82rem;
            font-weight: 800;
            color: #0088EB;
            direction: ltr;
            margin-top: 3px;
            background: #f0f7ff;
            padding: 2px 10px;
            border-radius: 20px;
        }

        .addon-chip.selected .addon-chip-price {
            background: rgba(0, 136, 235, 0.12);
        }

        .addon-chip-price small {
            font-size: 0.6rem;
            font-weight: 600;
            color: #64748b;
        }

        /* ── Per-Card Grand Total ─────────────────────────────── */
        .card-grand-total {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f4fd 100%);
            border-top: 1.5px dashed #93c5fd;
        }

        .card-grand-total.visible {
            display: flex;
        }

        .card-grand-total .cgt-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
        }

        .card-grand-total .cgt-label .cgt-count {
            background: #0088EB;
            color: #fff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 8px;
            margin-inline-start: 4px;
        }

        .card-grand-total .cgt-price {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0088EB;
            direction: ltr;
        }

        .card-grand-total .cgt-price small {
            font-size: 0.6rem;
            font-weight: 600;
            color: #64748b;
        }

        @media (max-width: 575.98px) {
            .addons-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="pricing-section" style="overflow-x: hidden;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">

                    {{-- Page Header --}}
                    <div class="pricing-header">
                        <h2>قم بتوسيع خياراتك لتأمين سيارتك</h2>
                        <p>اكتشف مجموعة من المنتجات الإضافية من مزودين مختلفين تمنحك حماية أكبر وراحة بال أثناء القيادة</p>
                    </div>

                    {{-- Hidden submission form --}}
                    <form action="{{ route('stepThreeAction') }}" method="post" id="choose_service_form">
                        @csrf
                        <input type="hidden" name="client_id" value="{{ $client->id }}">
                        <input type="hidden" name="national_number" value="{{ $client->national_number }}">
                        <input type="hidden" name="service_id" value="" id="service_id">
                        <input type="hidden" name="step" value="3">
                        {{-- Add-on IDs will be appended dynamically by JS --}}
                    </form>

                    {{-- Sort bar --}}
                    <div class="sort-bar">
                        <span class="results-count">
                            <strong>{{ $services->count() }}</strong> عرض متاح
                        </span>
                        <button class="sort-btn active" id="sort-price-btn" onclick="sortCards()">
                            <i class="fa-solid fa-arrow-down-short-wide"></i>
                            الأقل سعرًا
                        </button>
                    </div>

                    {{-- Provider Cards --}}
                    <div id="providers-list">
                        @forelse ($services->sortBy('price') as $index => $service)
                            @php
                                $price = (float) $service->price;
                                $vatAmt = round($price * $vatRate, 2);
                                $total = round($price + $vatAmt, 2);
                                $isCheapest = $index === $services->sortBy('price')->keys()->first();
                            @endphp
                            <div class="provider-card {{ $isCheapest ? 'is-cheapest' : '' }}"
                                data-price="{{ $price }}" data-service-id="{{ $service->id }}">
                                <div class="provider-card-inner">
                                    {{-- Logo --}}
                                    <div class="provider-logo">
                                        <img src="{{ asset($service::PATH . $service->image) }}" alt="{{ $service->name }}">
                                    </div>

                                    {{-- Name & features toggle --}}
                                    <div class="provider-info">
                                        <h4 class="provider-name">{{ $service->name }}</h4>
                                        @if ($service->features->count() > 0)
                                            <span class="provider-features-tag">
                                                <i class="fa-solid fa-circle-check"></i>
                                                يشمل {{ $service->features->count() }} ميزة
                                            </span>
                                            <button class="features-toggle" type="button" onclick="toggleFeatures(this)">
                                                عرض المزايا والتفاصيل <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Price & CTA --}}
                                    <div class="provider-price-col">
                                        <div class="provider-price">
                                            {{ number_format($total, 2) }}
                                            <small>﷼</small>
                                        </div>
                                        <span class="provider-vat-note">شامل الضريبة</span>
                                        <button type="button" class="btn-select-provider"
                                            onclick="chooseService({{ $service->id }}, this)">
                                            اختر العرض
                                        </button>
                                    </div>
                                </div>

                                {{-- Expandable features --}}
                                @if ($service->features->count() > 0)
                                    <div class="provider-features-panel">
                                        <ul class="feature-list">
                                            @foreach ($service->features as $feature)
                                                <li>
                                                    <span class="feature-icon">
                                                        <i class="fa-solid {{ $feature->icon ?? 'fa-circle-check' }}"></i>
                                                    </span>
                                                    <span class="feature-text">
                                                        <span class="feature-name">{{ $feature->name }}</span>
                                                        @if ($feature->description)
                                                            <span class="feature-desc">{{ $feature->description }}</span>
                                                        @endif
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- ── In-Card Add-ons ───────────────────── --}}
                                @if (isset($addons) && $addons->count() > 0)
                                    @php
                                        $iconColors = [
                                            'blue',
                                            'green',
                                            'amber',
                                            'purple',
                                            'red',
                                            'cyan',
                                            'pink',
                                            'slate',
                                        ];
                                    @endphp
                                    <div class="provider-card-inner" style="padding-top:0; padding-bottom:6px;">
                                        <div style="width:100%;">
                                            <button class="addons-toggle" type="button" onclick="toggleAddonsPanel(this)">
                                                <i class="fa-solid fa-puzzle-piece" style="font-size:0.72rem;"></i>
                                                إضافات اختيارية <span
                                                    class="card-addons-badge">{{ $addons->count() }}</span>
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="card-addons-panel">
                                        <div class="card-addons-header">
                                            <h5><i class="fa-solid fa-puzzle-piece"></i> اختر الإضافات</h5>
                                            <span class="card-addons-badge">اختياري</span>
                                        </div>
                                        <div class="addons-grid">
                                            @foreach ($addons as $idx => $addon)
                                                @php
                                                    $addonVat = round($addon->price * $vatRate, 2);
                                                    $addonTotal = round($addon->price + $addonVat, 2);
                                                    $colorClass = $iconColors[$idx % count($iconColors)];
                                                @endphp
                                                <div class="addon-chip" data-addon-id="{{ $addon->id }}"
                                                    data-addon-price="{{ $addonTotal }}" onclick="toggleAddon(this)">
                                                    <span class="addon-chip-check"></span>
                                                    <span class="addon-chip-icon {{ $colorClass }}">
                                                        <i class="fa-solid {{ $addon->icon ?? 'fa-plus-circle' }}"></i>
                                                    </span>
                                                    <span class="addon-chip-body">
                                                        <p class="addon-chip-name">{{ $addon->name }}</p>
                                                        @if ($addon->description)
                                                            <p class="addon-chip-desc">{{ $addon->description }}</p>
                                                        @endif
                                                    </span>
                                                    <span class="addon-chip-price">
                                                        {{ number_format($addonTotal, 2) }} <small>﷼</small>
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- Per-card grand total --}}
                                        <div class="card-grand-total">
                                            <span class="cgt-label">
                                                الإجمالي مع الإضافات
                                                <span class="cgt-count">0</span>
                                            </span>
                                            <span class="cgt-price">
                                                <span class="cgt-amount">{{ number_format($total, 2) }}</span>
                                                <small>﷼</small>
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div style="text-align: center; padding: 48px 24px;">
                                <i class="fa-solid fa-box-open"
                                    style="font-size: 3rem; color: #cbd5e1; margin-bottom: 16px;"></i>
                                <h4 style="color: #475569; font-weight: 700; margin-bottom: 8px;">لا توجد عروض متاحة حاليًا
                                </h4>
                                <p style="color: #94a3b8; font-size: 0.9rem; line-height: 1.7;">
                                    لم نتمكن من العثور على عروض تأمين مناسبة في الوقت الحالي.
                                    <br>يرجى المحاولة مرة أخرى لاحقًا أو التواصل مع الدعم الفني.
                                </p>
                                <a href="{{ url('/') }}" class="btn mt-3"
                                    style="background: #0088EB; color: #fff; padding: 10px 28px; border-radius: 12px; font-weight: 600;">
                                    العودة للرئيسية
                                </a>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
        {{-- Click-outside overlay --}}
        <div class="panels-overlay" id="panelsOverlay"></div>

        {{-- Toast notification element --}}
        <div class="addon-toast" id="addonToast">
            <i class="fa-solid fa-circle-check"></i>
            <span id="addonToastText"></span>
        </div>
    </section>
@endsection

@section('custom-script')
    <script>
        function chooseService(serviceId, btn) {
            // Disable button + show loading
            btn.classList.add('loading');
            btn.textContent = 'جاري التحميل...';
            btn.disabled = true;

            // Disable all other buttons
            document.querySelectorAll('.btn-select-provider').forEach(function(b) {
                b.disabled = true;
                b.style.opacity = '0.5';
            });

            // Set the service ID
            document.getElementById('service_id').value = serviceId;

            // Append selected add-on IDs from THIS card only
            var form = document.getElementById('choose_service_form');
            form.querySelectorAll('.addon-hidden-input').forEach(function(el) {
                el.remove();
            });

            var parentCard = btn.closest('.provider-card');
            if (parentCard) {
                parentCard.querySelectorAll('.addon-chip.selected').forEach(function(chip) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'addon_ids[]';
                    input.value = chip.dataset.addonId;
                    input.className = 'addon-hidden-input';
                    form.appendChild(input);
                });
            }

            form.submit();
        }

        function toggleFeatures(btn) {
            var card = btn.closest('.provider-card');
            var isOpening = !card.classList.contains('expanded');

            // Close other feature panels (accordion)
            document.querySelectorAll('.provider-card.expanded').forEach(function(c) {
                if (c !== card) c.classList.remove('expanded');
            });

            card.classList.toggle('expanded');
            manageOverlay();

            // Scroll card into view when opening
            if (isOpening) {
                setTimeout(function() {
                    card.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }, 100);
            }
        }

        function toggleAddonsPanel(btn) {
            var card = btn.closest('.provider-card');
            var isOpening = !card.classList.contains('addons-open');

            // Close other addon panels (accordion — one open at a time)
            document.querySelectorAll('.provider-card.addons-open').forEach(function(c) {
                if (c !== card) c.classList.remove('addons-open');
            });

            card.classList.toggle('addons-open');
            manageOverlay();

            // Scroll to show addons when opening
            if (isOpening) {
                setTimeout(function() {
                    var panel = card.querySelector('.card-addons-panel');
                    if (panel) panel.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }, 200);
            }
        }

        function toggleAddon(chip) {
            var wasSelected = chip.classList.contains('selected');
            chip.classList.toggle('selected');

            // Ripple effect
            createRipple(chip, event);

            // Show toast notification
            var addonName = chip.querySelector('.addon-chip-name').textContent;
            if (!wasSelected) {
                showAddonToast(addonName, true);
            } else {
                showAddonToast(addonName, false);
            }

            updateCardTotal(chip.closest('.provider-card'));
        }

        /* ── Overlay management (click-outside to close) ── */
        function manageOverlay() {
            var overlay = document.getElementById('panelsOverlay');
            var hasOpen = document.querySelector('.provider-card.addons-open, .provider-card.expanded');
            if (hasOpen) {
                overlay.classList.add('active');
            } else {
                overlay.classList.remove('active');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Click overlay → close all panels
            document.getElementById('panelsOverlay').addEventListener('click', function() {
                document.querySelectorAll('.provider-card.addons-open').forEach(function(c) {
                    c.classList.remove('addons-open');
                });
                document.querySelectorAll('.provider-card.expanded').forEach(function(c) {
                    c.classList.remove('expanded');
                });
                this.classList.remove('active');
            });

            // Escape key → close all panels
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.provider-card.addons-open').forEach(function(c) {
                        c.classList.remove('addons-open');
                    });
                    document.querySelectorAll('.provider-card.expanded').forEach(function(c) {
                        c.classList.remove('expanded');
                    });
                    manageOverlay();
                }
            });
        });

        /* ── Ripple effect on addon chip ── */
        function createRipple(element, e) {
            var ripple = document.createElement('span');
            ripple.className = 'ripple';
            var rect = element.getBoundingClientRect();
            var size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            element.appendChild(ripple);
            setTimeout(function() {
                ripple.remove();
            }, 500);
        }

        /* ── Toast notification ── */
        var toastTimer = null;

        function showAddonToast(name, added) {
            var toast = document.getElementById('addonToast');
            var text = document.getElementById('addonToastText');
            var icon = toast.querySelector('i');

            clearTimeout(toastTimer);
            toast.classList.remove('show', 'added', 'removed');

            if (added) {
                toast.classList.add('added');
                icon.className = 'fa-solid fa-circle-check';
                text.textContent = 'تمت إضافة: ' + name;
            } else {
                toast.classList.add('removed');
                icon.className = 'fa-solid fa-circle-minus';
                text.textContent = 'تمت إزالة: ' + name;
            }

            // Force reflow then show
            void toast.offsetWidth;
            toast.classList.add('show');

            toastTimer = setTimeout(function() {
                toast.classList.remove('show');
            }, 2000);
        }

        function updateCardTotal(card) {
            if (!card) return;
            var basePrice = parseFloat(card.dataset.price) || 0;
            var vatRate = 0.15;
            var baseTotal = basePrice + (basePrice * vatRate);

            var selectedChips = card.querySelectorAll('.addon-chip.selected');
            var addonsSum = 0;
            selectedChips.forEach(function(c) {
                addonsSum += parseFloat(c.dataset.addonPrice) || 0;
            });

            var grandTotal = baseTotal + addonsSum;

            var totalBar = card.querySelector('.card-grand-total');
            if (!totalBar) return;

            if (selectedChips.length > 0) {
                totalBar.classList.add('visible');
                totalBar.querySelector('.cgt-count').textContent = selectedChips.length;
                totalBar.querySelector('.cgt-amount').textContent = grandTotal.toFixed(2);
            } else {
                totalBar.classList.remove('visible');
            }
        }

        function sortCards() {
            var list = document.getElementById('providers-list');
            if (!list) return;
            var cards = Array.from(list.querySelectorAll('.provider-card'));
            if (cards.length === 0) return;

            var btn = document.getElementById('sort-price-btn');
            var ascending = btn.dataset.dir !== 'asc';

            cards.sort(function(a, b) {
                var priceA = parseFloat(a.dataset.price);
                var priceB = parseFloat(b.dataset.price);
                return ascending ? priceA - priceB : priceB - priceA;
            });

            cards.forEach(function(card) {
                list.appendChild(card);
            });

            btn.dataset.dir = ascending ? 'asc' : 'desc';
            btn.innerHTML = ascending ?
                '<i class="fa-solid fa-arrow-down-short-wide"></i> الأقل سعرًا' :
                '<i class="fa-solid fa-arrow-up-short-wide"></i> الأعلى سعرًا';

            // Update cheapest badge
            cards.forEach(function(c) {
                c.classList.remove('is-cheapest');
            });
            if (ascending) cards[0].classList.add('is-cheapest');
            else cards[cards.length - 1].classList.add('is-cheapest');
        }
    </script>
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>
@endsection
