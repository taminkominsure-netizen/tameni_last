@extends('frontend.layout.master')

@section('content')
    <div class="container py-5" dir="rtl">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Page Header --}}
                <div class="text-center mb-4">
                    <h2 class="fw-bold">ملخص الطلب</h2>
                    <p class="text-muted">يرجى مراجعة تفاصيل الطلب قبل المتابعة للدفع</p>
                </div>

                {{-- Client & Insurance Details --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i> تفاصيل التأمين</h5>
                    </div>
                    <div class="card-body">
                        @if (isset($client))
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" style="width:40%">الاسم</td>
                                    <td class="fw-bold">{{ $client->first_name ?? '—' }} {{ $client->last_name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">رقم الهوية</td>
                                    <td class="fw-bold">{{ $client->national_number ?? '—' }}</td>
                                </tr>
                                @if ($client->tameenAsString())
                                    <tr>
                                        <td class="text-muted">نوع التأمين</td>
                                        <td class="fw-bold">{{ $client->tameenAsString() }}</td>
                                    </tr>
                                @endif
                            </table>
                        @else
                            <p class="text-muted mb-0">لا توجد بيانات عميل.</p>
                        @endif
                    </div>
                </div>

                {{-- Total Amount --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="fs-5">المبلغ الإجمالي</span>
                        <span class="fs-4 fw-bold text-success">{{ number_format($amount ?? 0, 2) }} ر.س</span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-arrow-right me-1"></i> رجوع
                    </a>
                    <a href="{{ route('frontend.newGoToPay', ['amount' => $amount ?? 0, 'client_id' => $client->id ?? '']) }}"
                        class="btn btn-primary px-5">
                        متابعة الدفع <i class="fas fa-arrow-left ms-1"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection
