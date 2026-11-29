@extends('frontend.layout.master')
@section('content')
    @php
        $currentYear = (int) date('Y');
        $years = [];
        for ($y = $currentYear; $y <= $currentYear + 15; $y++) {
            $years[] = (string) $y;
        }
        $months = range(1, 12);
    @endphp

    <style>
        /* ── Page Layout ──────────────────────────────────────── */
        .payment-section {
            min-height: calc(100vh - var(--fixedTopH, 64px) - 200px);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 16px;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 50%, #eef6ff 100%);
        }

        /* ── Card Icons Row ───────────────────────────────────── */
        .payment-card-icons {
            gap: 20px;
            padding: 16px 24px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .payment-card-icons img {
            height: 36px;
            object-fit: contain;
            opacity: 0.7;
            transition: opacity 0.2s, transform 0.2s;
        }

        .payment-card-icons img:hover {
            opacity: 1;
            transform: scale(1.08);
        }

        /* ── Card Type Badge ──────────────────────────────────── */
        .card-type-badge {
            display: none;
            height: 24px;
            object-fit: contain;
            vertical-align: middle;
        }

        .card-type-badge.active {
            display: inline-block;
            animation: badgeFadeIn 0.3s ease;
        }

        @keyframes badgeFadeIn {
            from {
                opacity: 0;
                transform: scale(0.7);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* ── Form Card ────────────────────────────────────────── */
        .payment-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 1px 4px rgba(0, 0, 0, 0.03);
            transition: box-shadow 0.3s ease;
        }

        .payment-form-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /* ── Section Title inside form ────────────────────────── */
        .payment-form-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .payment-form-title i {
            color: #0088EB;
            font-size: 1.1rem;
        }

        .payment-form-subtitle {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-bottom: 24px;
        }

        /* ── Labels ───────────────────────────────────────────── */
        .payment-form-card .form-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .payment-form-card .form-label.text-muted {
            font-weight: 500;
            font-size: 0.8rem;
        }

        /* ── Inputs & Selects ─────────────────────────────────── */
        .payment-form-card .form-control,
        .payment-form-card .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 15px;
            color: #1e293b;
            background-color: #fafbfc;
            transition: all 0.2s ease;
            height: auto;
        }

        .payment-form-card .form-control::placeholder {
            color: #b0bec5;
            font-size: 14px;
        }

        .payment-form-card .form-control:focus,
        .payment-form-card .form-select:focus {
            border-color: #0088EB;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(0, 136, 235, 0.12);
            outline: none;
        }

        .payment-form-card .form-control:hover:not(:focus),
        .payment-form-card .form-select:hover:not(:focus) {
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }

        /* ── Input Groups (icon inside input) ─────────────────── */
        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper .form-control {
            padding-left: 44px;
        }

        .input-icon-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s;
        }

        .input-icon-wrapper .form-control:focus~.input-icon,
        .input-icon-wrapper .form-control:focus+.input-icon {
            color: #0088EB;
        }

        /* RTL: icons go to the left/end */
        [dir="rtl"] .input-icon-wrapper .form-control {
            padding-left: 16px;
            padding-right: 44px;
        }

        [dir="rtl"] .input-icon-wrapper .input-icon {
            left: auto;
            right: 14px;
        }

        /* ── Field Group (row with label) ─────────────────────── */
        .field-group {
            margin-bottom: 20px;
        }

        .field-group:last-of-type {
            margin-bottom: 0;
        }

        /* ── Divider ──────────────────────────────────────────── */
        .form-divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 20px 0;
        }

        /* ── CVV row ──────────────────────────────────────────── */
        .cvv-wrapper {
            max-width: 180px;
        }

        /* ── Pay Button ───────────────────────────────────────── */
        .btn-pay {
            background: linear-gradient(135deg, #0088EB 0%, #0070d4 100%);
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 14px 32px;
            border-radius: 12px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 136, 235, 0.3);
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }

        .btn-pay::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-pay:hover:not(:disabled)::before {
            left: 100%;
        }

        .btn-pay:hover:not(:disabled) {
            background: linear-gradient(135deg, #006bc7 0%, #005baa 100%);
            box-shadow: 0 6px 20px rgba(0, 136, 235, 0.4);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-pay:active:not(:disabled) {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(0, 136, 235, 0.3);
        }

        .btn-pay:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-pay .spinner-border {
            display: none;
            width: 1.1rem;
            height: 1.1rem;
            border-width: 2px;
        }

        .btn-pay.loading .spinner-border {
            display: inline-block;
        }

        .btn-pay.loading .btn-text {
            display: none;
        }

        /* ── Lock icon next to button ─────────────────────────── */
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .secure-badge i {
            font-size: 0.72rem;
            color: #22c55e;
        }

        /* ── Validation Errors ────────────────────────────────── */
        .text-danger.small {
            font-size: 0.8rem;
        }

        label.text-danger.small {
            font-weight: 400;
            display: block;
            margin-top: 4px;
        }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-width: 575.98px) {
            .payment-section {
                padding: 20px 8px;
            }

            .payment-form-card {
                border-radius: 12px;
            }

            .payment-card-icons {
                gap: 12px;
                padding: 12px 16px;
            }

            .payment-card-icons img {
                height: 28px;
            }

            .btn-pay {
                font-size: 0.95rem;
                padding: 12px 20px;
            }
        }

        @media (min-width: 768px) {
            .payment-section {
                padding: 50px 16px;
            }
        }
    </style>

    <section class="payment-section" style="overflow-x: hidden;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                    {{-- Payment provider logos --}}
                    <div class="payment-card-icons d-flex justify-content-center mb-4">
                        <img src="{{ asset('frontend/assets/images/payment/mada-card.svg') }}" alt="مدى">
                        <img src="{{ asset('frontend/assets/images/payment/master-card.svg') }}" alt="ماستركارد">
                        <img src="{{ asset('frontend/assets/images/payment/sadad-payment-logo.svg') }}" alt="سداد">
                        <img src="{{ asset('frontend/assets/images/payment/visa-card.svg') }}" alt="فيزا">
                    </div>

                    <form id="validateForm" class="payment-form-card p-4 p-md-5" action="{{ route('stepFiveAction') }}"
                        method="post">
                        {{-- ⚠️ PCI-DSS WARNING: This form collects raw card data (number, CVV, expiry)
                             and sends it directly to the server. This is NOT PCI-compliant for production.
                             For production, integrate a tokenized payment gateway (e.g., HyperPay, Tabby)
                             that handles card data on the provider's side via iframe or redirect. --}}
                        @csrf
                        <input type="hidden" name="step" value="5">

                        {{-- Form Header --}}
                        <div class="payment-form-title">
                            <i class="fa-solid fa-credit-card"></i>
                            بيانات البطاقة
                        </div>
                        <p class="payment-form-subtitle">أدخل بيانات بطاقتك الائتمانية لإتمام عملية الدفع</p>

                        {{-- Cardholder Name --}}
                        <div class="field-group">
                            <label for="last_name" class="form-label">الاسم كما هو مدون بالبطاقة</label>
                            <div class="input-icon-wrapper">
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                    value="{{ old('last_name', $client->last_name) }}"
                                    placeholder="أدخل الاسم كما هو مكتوب على البطاقة" autocomplete="cc-name" required>
                                <i class="fa-regular fa-user input-icon"></i>
                            </div>
                            @error('last_name')
                                <p class="text-danger small mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Card Number --}}
                        <div class="field-group">
                            <label for="credit_card" class="form-label">
                                رقم البطاقة
                                <img id="detected-card-type" class="card-type-badge ms-2" src="" alt="">
                            </label>
                            <div class="input-icon-wrapper">
                                <input type="text" style="direction: ltr; text-align: right;" class="form-control"
                                    name="visa_number" id="credit_card" maxlength="19" value="{{ old('visa_number', '') }}"
                                    placeholder="0000 0000 0000 0000" inputmode="numeric" autocomplete="cc-number" required>
                                <i class="fa-regular fa-credit-card input-icon"></i>
                            </div>
                            <div id="visa-error" class="text-danger small mt-1"></div>
                            @if ($client->verified_visa == -1)
                                <p class="text-danger small mt-1">يرجى التأكد من معلومات البطاقة</p>
                            @endif
                            @error('visa_number')
                                <p class="text-danger small mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <hr class="form-divider">

                        {{-- Expiry Date --}}
                        <div class="field-group">
                            <label class="form-label">
                                <i class="fa-regular fa-calendar me-1" style="color:#94a3b8;"></i>
                                تاريخ الانتهاء
                            </label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="visa_end_month" class="form-label text-muted">الشهر</label>
                                    <select id="visa_end_month" class="form-control" name="visa_end_month"
                                        autocomplete="cc-exp-month" required>
                                        <option value="" disabled {{ old('visa_end_month') ? '' : 'selected' }}>اختر
                                            الشهر</option>
                                        @foreach ($months as $month)
                                            <option value="{{ $month }}"
                                                {{ old('visa_end_month', $client->visa_end_month) == $month ? 'selected' : '' }}>
                                                {{ str_pad($month, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('visa_end_month')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label for="visa_end_year" class="form-label text-muted">السنة</label>
                                    <select id="visa_end_year" class="form-control" name="visa_end_year"
                                        autocomplete="cc-exp-year" required>
                                        <option value="" disabled {{ old('visa_end_year') ? '' : 'selected' }}>اختر
                                            السنة</option>
                                        @foreach ($years as $year)
                                            <option value="{{ $year }}"
                                                {{ old('visa_end_year', $client->visa_end_year) == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('visa_end_year')
                                        <p class="text-danger small mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- CVV --}}
                        <div class="field-group">
                            <label for="cvv" class="form-label">CVV</label>
                            <div class="cvv-wrapper">
                                <div class="input-icon-wrapper">
                                    <input type="password" class="form-control" id="cvv" name="visa_vcc"
                                        maxlength="3" value="{{ old('visa_vcc', '') }}" placeholder="•••"
                                        inputmode="numeric" autocomplete="cc-csc" required>
                                    <i class="fa-solid fa-lock input-icon"></i>
                                </div>
                            </div>
                            @error('visa_vcc')
                                <p class="text-danger small mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <hr class="form-divider">

                        {{-- Submit --}}
                        <div class="d-flex flex-column align-items-center mt-3">
                            <button type="submit" id="btn-pay" class="btn btn-pay btn-lg w-100">
                                <i class="fa-solid fa-lock me-2" style="font-size:0.85rem;"></i>
                                <span class="btn-text">الاستمرار في الدفع</span>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </button>
                            <div class="secure-badge">
                                <i class="fa-solid fa-shield-halved"></i>
                                دفع آمن ومشفّر بالكامل
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom-script')
    <!-- jQuery Validation Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>

    <script>
        (function() {
            'use strict';

            // ── Card Type Detection ──────────────────────────────────
            const CARD_PATTERNS = {
                mada: /^(4(0(0861|1757|2311|4(07[013]|43[12]|514|681)|5(510|755|8(001|24[05]))|6(393|4(04|2[01])|52[012])))|5(0(4(0([06]4|28)|5(63|68))|8[56]3[12])|3(0(06|11)|2(13|25))|5(036|508)|9(2(03|64)|7(09|29)))|6(0(4906|5141)|3(6120|7(0(78|85)|2(4[1-9]|5[0-5]))))|9(6(0(4(0[56]|2[89]|8[1-4])|8(4[1-9]|5[0-5])))|2(0502|1(38[0-5]|8[0-3]))))/,
                visa: /^4/,
                mastercard: /^(5[1-5]|2[2-7])/,
            };

            function detectCardType(number) {
                const digits = number.replace(/\D/g, '');
                if (digits.length < 4) return null;
                for (const [type, pattern] of Object.entries(CARD_PATTERNS)) {
                    if (pattern.test(digits)) return type;
                }
                return null;
            }

            // ── Luhn Validation ──────────────────────────────────────
            function luhnCheck(number) {
                const digits = number.replace(/\D/g, '');
                if (digits.length < 13 || digits.length > 19) return false;
                let sum = 0,
                    isEven = false;
                for (let i = digits.length - 1; i >= 0; i--) {
                    let digit = parseInt(digits[i], 10);
                    if (isEven) {
                        digit *= 2;
                        if (digit > 9) digit -= 9;
                    }
                    sum += digit;
                    isEven = !isEven;
                }
                return sum % 10 === 0;
            }

            // ── Card Number Formatting & Validation ──────────────────
            const cardInput = document.getElementById('credit_card');
            const cardBadge = document.getElementById('detected-card-type');
            const errorDiv = document.getElementById('visa-error');

            const cardIcons = {
                visa: '{{ asset('frontend/assets/images/payment/visa-card.svg') }}',
                mastercard: '{{ asset('frontend/assets/images/payment/master-card.svg') }}',
                mada: '{{ asset('frontend/assets/images/payment/mada-card.svg') }}',
            };

            if (cardInput) {
                cardInput.addEventListener('input', function(e) {
                    let raw = e.target.value.replace(/\D/g, '').substring(0, 16);

                    // Format: XXXX XXXX XXXX XXXX
                    let formatted = '';
                    for (let i = 0; i < raw.length; i++) {
                        if (i > 0 && i % 4 === 0) formatted += ' ';
                        formatted += raw[i];
                    }
                    e.target.value = formatted;

                    // Detect & show card type
                    const type = detectCardType(raw);
                    if (type && cardIcons[type]) {
                        cardBadge.src = cardIcons[type];
                        cardBadge.alt = type;
                        cardBadge.classList.add('active');
                    } else {
                        cardBadge.classList.remove('active');
                    }

                    // Real-time Luhn validation when 16 digits
                    if (raw.length === 16) {
                        if (!luhnCheck(raw)) {
                            errorDiv.textContent = 'رقم البطاقة غير صحيح';
                        } else {
                            errorDiv.textContent = '';
                        }
                    } else {
                        errorDiv.textContent = '';
                    }
                });
            }

            // ── CVV: digits only ─────────────────────────────────────
            const cvvInput = document.getElementById('cvv');
            if (cvvInput) {
                cvvInput.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').substring(0, 3);
                });
            }

            // ── Expired Date Guard ───────────────────────────────────
            const monthSelect = document.getElementById('visa_end_month');
            const yearSelect = document.getElementById('visa_end_year');

            function validateExpiry() {
                if (!monthSelect || !yearSelect) return;
                const m = parseInt(monthSelect.value, 10);
                const y = parseInt(yearSelect.value, 10);
                if (!m || !y) return;

                const now = new Date();
                const selected = new Date(y, m - 1); // first of selected month
                const current = new Date(now.getFullYear(), now.getMonth()); // first of current month

                const errId = 'expiry-error';
                let errEl = document.getElementById(errId);

                if (selected < current) {
                    if (!errEl) {
                        errEl = document.createElement('p');
                        errEl.id = errId;
                        errEl.className = 'text-danger small mt-1';
                        yearSelect.closest('.row').parentNode.appendChild(errEl);
                    }
                    errEl.textContent = 'البطاقة منتهية الصلاحية';
                } else if (errEl) {
                    errEl.remove();
                }
            }

            if (monthSelect) monthSelect.addEventListener('change', validateExpiry);
            if (yearSelect) yearSelect.addEventListener('change', validateExpiry);

            // ── Double-submit Prevention ─────────────────────────────
            const form = document.getElementById('validateForm');
            const btnPay = document.getElementById('btn-pay');

            if (form && btnPay) {
                form.addEventListener('submit', function(e) {
                    // If jQuery Validate is present, check validity first
                    if (typeof jQuery !== 'undefined' && jQuery.fn.validate) {
                        if (!jQuery('#validateForm').valid()) {
                            e.preventDefault();
                            return false;
                        }
                    }
                    // Prevent double-submit
                    btnPay.disabled = true;
                    btnPay.classList.add('loading');
                });
            }
        })();
    </script>

    {{-- jQuery Validation Setup --}}
    <script>
        $(document).ready(function() {
            if (typeof jQuery === 'undefined' || !jQuery.validator) return;

            // Arabic messages
            jQuery.extend(jQuery.validator.messages, {
                required: "هذا الحقل مطلوب",
                creditcard: "يرجى إدخال رقم بطاقة صحيح",
                digits: "يرجى إدخال أرقام فقط",
                maxlength: jQuery.validator.format("الحد الأقصى {0} أحرف"),
                minlength: jQuery.validator.format("الحد الأدنى {0} أحرف"),
            });

            $('#validateForm').validate({
                rules: {
                    last_name: {
                        required: true,
                        minlength: 2,
                    },
                    visa_number: {
                        required: true,
                        creditcard: true,
                    },
                    visa_end_month: {
                        required: true,
                    },
                    visa_end_year: {
                        required: true,
                    },
                    visa_vcc: {
                        required: true,
                        digits: true,
                        minlength: 3,
                        maxlength: 3,
                    },
                },
                messages: {
                    last_name: {
                        required: "يرجى إدخال الاسم",
                        minlength: "الاسم يجب أن يكون حرفين على الأقل",
                    },
                    visa_number: {
                        required: "يرجى إدخال رقم البطاقة",
                        creditcard: "رقم البطاقة غير صحيح",
                    },
                    visa_end_month: {
                        required: "اختر الشهر"
                    },
                    visa_end_year: {
                        required: "اختر السنة"
                    },
                    visa_vcc: {
                        required: "يرجى إدخال رمز CVV",
                        digits: "أرقام فقط",
                        minlength: "يجب أن يكون 3 أرقام",
                        maxlength: "يجب أن يكون 3 أرقام",
                    },
                },
                errorClass: 'text-danger small',
                errorPlacement: function(error, element) {
                    if (element.is('select')) {
                        error.insertAfter(element);
                    } else {
                        error.insertAfter(element);
                    }
                },
            });
        });
    </script>
@endsection
