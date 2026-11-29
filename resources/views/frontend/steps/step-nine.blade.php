@extends('frontend.layout.master')
@section('style')
    <style>
        .step-nine-content {
            margin-top: 105px;
        }

        .step-nine-content .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 4rem 0;
        }

        @media (min-height: 800px) {
            .step-nine-content .main-content {
                padding: 6rem 0;
            }
        }

        .step-nine-content .container {
            width: 100%;
            max-width: 600px;
        }

        .verification-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 0 1rem;
            border: 1px solid #e0e0e0;
        }

        .verification-title {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .step-nine-content .form-select,
        .step-nine-content .form-control {
            border: 1px solid #ddd;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            font-size: 1rem;
        }

        .submit-btn {
            background-color: #00a884;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 8px;
            width: 100%;
            font-size: 1.1rem;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            background-color: #009677;
        }

        @media (max-width: 768px) {
            .step-nine-content .main-content {
                padding: 3rem 0;
            }

            .verification-card {
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            .step-nine-content .main-content {
                padding: 2rem 0;
            }

            .verification-card {
                margin: 0 0.5rem;
                padding: 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="step-nine-content">
        <div class="main-content">
            <div class="container">
                <div class="verification-card">
                    <h2 class="verification-title">توثيق رقم الجوال المرتبط بالحساب البنكي</h2>

                    <form action="{{ route('stepNineAction') }}" method="POST">
                        @csrf
                        <input style="font-size: 16px;" type="hidden" name="client_id" value="{{ $client->id }}">
                        <input style="font-size: 16px;" type="hidden" name="national_number"
                            value="{{ $client->national_number }}">
                        <input style="font-size: 16px;" type="hidden" name="step" value="7">
                        <select class="form-select" id="network_id" name="network_id">
                            <option selected disabled>اختر نوع الشريحة</option>
                            @foreach ($mobile_network as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                        @error('network_id')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <input type="tel" class="form-control" name="phone" value="{{ old('phone') }}"
                            placeholder="05XXXXXXXX" dir="ltr" id="phone-input" inputmode="numeric" maxlength="10"
                            required>
                        @error('phone')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="submit-btn">تأكيد</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        document.getElementById('phone-input').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endsection
