@extends('frontend.layout.master')

@section('content')
    @php
        $basePrice = (float) $service->price;
        $vatRate = 0.15;

        // Calculate add-ons total (before VAT)
        $addonsTotal = 0;
        if (isset($selectedAddons) && $selectedAddons->count() > 0) {
            $addonsTotal = $selectedAddons->sum('price');
        }

        $subtotalBeforeVat = $basePrice + $addonsTotal;
        $vatAmount = round($subtotalBeforeVat * $vatRate, 2);
        $totalAmount = round($subtotalBeforeVat + $vatAmount, 2);
        $serviceName = $service->name ?? 'شركة التأمين';

        // Determine insurance type label
        $insuranceLabel = $client->insurance_type == 1 ? 'تأمين المركبات ضد الغير' : 'تأمين شامل للمركبات';
    @endphp

    <style>
        /* ── Page Background ──────────────────────────────────── */
        .summary-section {
            min-height: calc(100vh - var(--fixedTopH, 64px) - 200px);
            padding: 32px 16px 48px;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 50%, #eef6ff 100%);
        }

        /* ── Page Header ──────────────────────────────────────── */
        .summary-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .summary-header h2 {
            font-size: 1.45rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .summary-header p {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
            line-height: 1.6;
        }

        /* ── Details Card ─────────────────────────────────────── */
        .summary-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.05), 0 1px 4px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .summary-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.07), 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /* ── Card Title Bar ───────────────────────────────────── */
        .summary-card-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .summary-card-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        /* ── Price Rows ───────────────────────────────────────── */
        .summary-card-body {
            padding: 0;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 24px;
            border-bottom: 1px solid #f8fafc;
            transition: background 0.15s;
        }

        .price-row:hover {
            background: #fafbfd;
        }

        .price-row:last-child {
            border-bottom: none;
        }

        .price-row .label {
            font-size: 0.92rem;
            color: #475569;
            font-weight: 500;
        }

        .price-row .value {
            font-size: 0.92rem;
            color: #1e293b;
            font-weight: 600;
            direction: ltr;
            white-space: nowrap;
        }

        /* ── Section Divider inside card ──────────────────────── */
        .summary-divider {
            padding: 14px 24px 6px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .summary-divider h4 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #334155;
            margin: 0;
        }

        /* ── Subtotal & VAT ───────────────────────────────────── */
        .price-row.subtotal .label,
        .price-row.subtotal .value {
            font-weight: 600;
            color: #334155;
        }

        .price-row.vat .label {
            color: #64748b;
        }

        /* ── Total Row ────────────────────────────────────────── */
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 24px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f4fd 100%);
            border-top: 2px solid #0088EB;
        }

        .total-row .label {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }

        .total-row .value {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0088EB;
            direction: ltr;
            white-space: nowrap;
        }

        /* ── Fees Note ────────────────────────────────────────── */
        .fees-note {
            padding: 10px 24px 16px;
            background: #f8fafc;
        }

        .fees-note p {
            font-size: 0.78rem;
            color: #94a3b8;
            margin: 0;
        }

        /* ── Promo Banner ─────────────────────────────────────── */
        .promo-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            margin: 20px 24px 20px;
            background: linear-gradient(135deg, #e0f7f0 0%, #d4f5ec 50%, #e8faf4 100%);
            border-radius: 12px;
            border: 1px solid #a7f3d0;
        }

        .promo-banner .promo-icon {
            font-size: 1.8rem;
            flex-shrink: 0;
        }

        .promo-banner p {
            margin: 0;
            font-size: 0.88rem;
            font-weight: 600;
            color: #065f46;
            line-height: 1.5;
        }

        .promo-banner .promo-info-icon {
            color: #0088EB;
            font-size: 0.85rem;
            margin-inline-start: 4px;
        }

        /* ── Hero Badge (free addon) ──────────────────────────── */
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .hero-badge .badge-icon {
            width: 20px;
            height: 20px;
            background: #0088EB;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-badge .badge-icon i {
            color: #fff;
            font-size: 0.6rem;
        }

        .hero-badge span {
            font-size: 0.82rem;
            color: #064e3b;
            font-weight: 600;
        }

        .free-label {
            color: #059669;
            font-weight: 700;
            font-size: 0.92rem;
        }

        /* ── Navigation Buttons ───────────────────────────────── */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            gap: 16px;
        }

        .btn-next {
            background: linear-gradient(135deg, #0088EB 0%, #0070d4 100%);
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            padding: 13px 40px;
            border-radius: 12px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 136, 235, 0.3);
            position: relative;
            overflow: hidden;
            min-width: 140px;
        }

        .btn-next::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-next:hover::before {
            left: 100%;
        }

        .btn-next:hover {
            background: linear-gradient(135deg, #006bc7 0%, #005baa 100%);
            box-shadow: 0 6px 20px rgba(0, 136, 235, 0.4);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-next:active {
            transform: translateY(0);
        }

        .btn-prev {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
            font-size: 1rem;
            padding: 13px 32px;
            border-radius: 12px;
            transition: all 0.2s ease;
            min-width: 120px;
        }

        .btn-prev:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-width: 575.98px) {
            .summary-section {
                padding: 20px 10px 36px;
            }

            .summary-card {
                border-radius: 12px;
            }

            .summary-header h2 {
                font-size: 1.2rem;
            }

            .price-row {
                padding: 12px 16px;
            }

            .total-row {
                padding: 14px 16px;
            }

            .total-row .value {
                font-size: 1.1rem;
            }

            .promo-banner {
                margin: 16px 16px;
                padding: 12px 14px;
            }

            .nav-buttons {
                flex-direction: column-reverse;
                gap: 12px;
            }

            .btn-next,
            .btn-prev {
                width: 100%;
                text-align: center;
            }

            .fees-note {
                padding: 8px 16px 12px;
            }

            .summary-card-header {
                padding: 16px 16px 12px;
            }

            .summary-divider {
                padding: 12px 16px 6px;
            }
        }

        @media (min-width: 768px) {
            .summary-section {
                padding: 48px 16px 56px;
            }
        }
    </style>

    <section class="summary-section" style="overflow-x: hidden;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                    {{-- Page Header --}}
                    <div class="summary-header">
                        <h2>{{ $insuranceLabel }} — {{ $serviceName }}</h2>
                        <p>مراجعة تفاصيل التسعير قبل إتمام عملية الدفع</p>
                    </div>

                    {{-- Summary Card --}}
                    <div class="summary-card">

                        {{-- Card Header --}}
                        <div class="summary-card-header">
                            <h3><i class="fa-solid fa-receipt me-2" style="color:#0088EB;"></i> التفاصيل</h3>
                        </div>

                        {{-- Price Breakdown --}}
                        <div class="summary-card-body">
                            <div class="price-row">
                                <span class="label">سعر الوثيقة</span>
                                <span class="value">{{ number_format($basePrice, 2) }} <small>﷼</small></span>
                            </div>
                        </div>

                        {{-- Included Extras --}}
                        <div class="summary-divider">
                            <h4>شامل كل ما بعد</h4>
                        </div>
                        <div class="summary-card-body">
                            <div class="price-row">
                                <span class="label">
                                    <span class="hero-badge">
                                        <span class="badge-icon"><i class="fa-solid fa-check"></i></span>
                                        <span>تأميني هيرو</span>
                                    </span>
                                </span>
                                <span class="value free-label">مجانًا</span>
                            </div>
                        </div>

                        {{-- Selected Add-ons --}}
                        @if (isset($selectedAddons) && $selectedAddons->count() > 0)
                            <div class="summary-divider">
                                <h4><i class="fa-solid fa-puzzle-piece me-1" style="color:#0088EB; font-size:0.82rem;"></i>
                                    الإضافات المختارة ({{ $selectedAddons->count() }})</h4>
                            </div>
                            <div class="summary-card-body">
                                @foreach ($selectedAddons as $addon)
                                    <div class="price-row">
                                        <span class="label">
                                            <i class="fa-solid {{ $addon->icon ?? 'fa-plus-circle' }} me-1"
                                                style="color:#0088EB; font-size:0.75rem;"></i>
                                            {{ $addon->name }}
                                        </span>
                                        <span class="value">{{ number_format($addon->price, 2) }} <small>﷼</small></span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Totals --}}
                        <div class="summary-divider" style="border-bottom: none;"></div>
                        <div class="summary-card-body">
                            <div class="price-row subtotal">
                                <span class="label">المجموع الجزئي</span>
                                <span class="value">{{ number_format($subtotalBeforeVat, 2) }} <small>﷼</small></span>
                            </div>
                            <div class="price-row vat">
                                <span class="label">ضريبة القيمة المضافة (15%)</span>
                                <span class="value">{{ number_format($vatAmount, 2) }} <small>﷼</small></span>
                            </div>
                        </div>

                        {{-- Grand Total --}}
                        <div class="total-row">
                            <span class="label">المبلغ الإجمالي</span>
                            <span class="value">{{ number_format($totalAmount, 2) }} <small>﷼</small></span>
                        </div>

                        {{-- Fees Note --}}
                        <div class="fees-note">
                            <p>شامل جميع الرسوم والضرائب و 15.00% عمولة الوسيط</p>
                        </div>

                        {{-- Promo Banner --}}
                        <div class="promo-banner">
                            <span class="promo-icon">🎁</span>
                            <p>
                                نقدم لك باقة مجانية من العروض والخصومات
                                <i class="fa-solid fa-circle-info promo-info-icon"></i>
                            </p>
                        </div>
                    </div>

                    {{-- Navigation Buttons --}}
                    <div class="nav-buttons">
                        <form action="{{ route('stepFourAction') }}" method="post" class="d-inline">
                            @csrf
                            <input type="hidden" name="client_id" value="{{ $client->id }}">
                            <input type="hidden" name="national_number" value="{{ $client->national_number }}">
                            <input type="hidden" name="total_price" value="{{ $totalAmount }}">
                            <input type="hidden" name="step" value="4">
                            <button type="submit" class="btn-next">
                                التالي
                                <i class="fa-solid fa-arrow-left ms-2" style="font-size:0.85rem;"></i>
                            </button>
                        </form>
                        <button type="button" class="btn-prev" onclick="history.back()">
                            <i class="fa-solid fa-arrow-right me-2" style="font-size:0.85rem;"></i>
                            السابق
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom-script')
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>
@endsection
