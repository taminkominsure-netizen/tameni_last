@extends('dashboard.layout.master')

@section('custom-style')
<style>
    .control-card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .status-badge {
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: bold;
    }
    .status-active {
        background-color: #28a745;
        color: white;
    }
    .status-inactive {
        background-color: #dc3545;
        color: white;
    }
    .status-pending {
        background-color: #ffc107;
        color: black;
    }
    .status-approved {
        background-color: #28a745;
        color: white;
    }
    .status-rejected {
        background-color: #dc3545;
        color: white;
    }
    .control-btn {
        margin: 5px;
        padding: 10px 20px;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    .control-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .step-indicator {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        font-size: 24px;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card control-card">
                <div class="card-body">
                    <h2 class="text-center mb-3">
                        <i class="fa fa-user-shield"></i> 
                        لوحة التحكم الكاملة - {{ $client->first_name }} {{ $client->last_name }}
                    </h2>
                    <div class="text-center">
                        <span class="badge badge-info" style="font-size: 16px;">
                            <i class="fa fa-id-card"></i> رقم الهوية: {{ $client->national_number }}
                        </span>
                        <span class="badge badge-secondary" style="font-size: 16px; margin-right: 10px;">
                            <i class="fa fa-phone"></i> {{ $client->phone }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        <!-- Right Side: Client Status -->
        <div class="col-md-4">
            
            <!-- Current Status Card -->
            <div class="card control-card">
                <div class="card-header bg-info text-white">
                    <h4><i class="fa fa-info-circle"></i> الحالة الحالية</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Active/Inactive Status -->
                    <div class="mb-3">
                        <strong>حالة التفعيل:</strong>
                        <div class="mt-2">
                            <span class="status-badge {{ $client->active ? 'status-active' : 'status-inactive' }}">
                                {{ $client->active ? 'نشط ✓' : 'غير نشط ✗' }}
                            </span>
                        </div>
                        <form action="{{ route('clients.toggleStatus', $client->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $client->active ? 'btn-danger' : 'btn-success' }} control-btn">
                                <i class="fa fa-{{ $client->active ? 'times' : 'check' }}"></i>
                                {{ $client->active ? 'تعطيل العميل' : 'تفعيل العميل' }}
                            </button>
                        </form>
                    </div>

                    <hr>

                    <!-- Can Proceed Status -->
                    <div class="mb-3">
                        <strong>إمكانية المتابعة:</strong>
                        <div class="mt-2">
                            <span class="status-badge {{ $client->can_proceed ? 'status-active' : 'status-inactive' }}">
                                {{ $client->can_proceed ? 'يمكنه المتابعة ✓' : 'ممنوع من المتابعة ✗' }}
                            </span>
                        </div>
                        <form action="{{ route('clients.toggleCanProceed', $client->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $client->can_proceed ? 'btn-warning' : 'btn-info' }} control-btn">
                                <i class="fa fa-{{ $client->can_proceed ? 'ban' : 'check' }}"></i>
                                {{ $client->can_proceed ? 'منع المتابعة' : 'السماح بالمتابعة' }}
                            </button>
                        </form>
                    </div>

                    <hr>

                    <!-- Card Approval Status -->
                    <div class="mb-3">
                        <strong>حالة البطاقة:</strong>
                        <div class="mt-2">
                            @php
                                $statusText = [
                                    'pending' => 'قيد المراجعة ⏳',
                                    'approved' => 'موافق عليها ✓',
                                    'rejected' => 'مرفوضة ✗'
                                ];
                                $statusClass = [
                                    'pending' => 'status-pending',
                                    'approved' => 'status-approved',
                                    'rejected' => 'status-rejected'
                                ];
                            @endphp
                            <span class="status-badge {{ $statusClass[$client->card_approval_status] }}">
                                {{ $statusText[$client->card_approval_status] }}
                            </span>
                        </div>
                    </div>

                    @if($client->reviewed_at)
                    <div class="alert alert-info mt-3">
                        <small>
                            <i class="fa fa-clock"></i> تمت المراجعة: {{ $client->reviewed_at->diffForHumans() }}
                        </small>
                    </div>
                    @endif

                    @if($client->card_rejection_reason)
                    <div class="alert alert-danger mt-3">
                        <strong>سبب الرفض:</strong><br>
                        {{ $client->card_rejection_reason }}
                    </div>
                    @endif

                    <hr>

                    <!-- Last Activity -->
                    <div>
                        <strong>آخر نشاط:</strong><br>
                        @if($client->last_activity)
                            <small class="text-muted">
                                <i class="fa fa-clock"></i> 
                                {{ \Carbon\Carbon::parse($client->last_activity)->diffForHumans() }}
                            </small>
                        @else
                            <small class="text-muted">لا يوجد نشاط مسجل</small>
                        @endif
                    </div>

                    <hr>

                    <!-- Blocked Status -->
                    @if($client->blocked)
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> العميل محظور
                    </div>
                    @endif

                </div>
            </div>

            <!-- Current Step Card -->
            <div class="card control-card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fa fa-map-marker-alt"></i> الموقع الحالي</h4>
                </div>
                <div class="card-body">
                    <div class="step-indicator">
                        الخطوة {{ $client->end_point ?? 0 }}
                    </div>
                    <div class="text-center mt-3">
                        <p style="font-size: 18px; font-weight: bold;">
                            {{ $steps[$client->end_point ?? 0] }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Left Side: Control Actions -->
        <div class="col-md-8">
            
            <!-- Card Approval/Rejection -->
            <div class="card control-card">
                <div class="card-header bg-success text-white">
                    <h4><i class="fa fa-check-circle"></i> الموافقة/الرفض على البطاقة</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                        <!-- Approve Form -->
                        <div class="col-md-6">
                            <form action="{{ route('clients.approveCard', $client->id) }}" method="POST">
                                @csrf
                                <h5 class="text-success"><i class="fa fa-check"></i> الموافقة</h5>
                                <div class="form-group">
                                    <label>ملاحظات (اختياري):</label>
                                    <textarea name="admin_notes" class="form-control" rows="3" placeholder="ملاحظات عن الموافقة..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block control-btn" {{ $client->card_approval_status == 'approved' ? 'disabled' : '' }}>
                                    <i class="fa fa-thumbs-up"></i> الموافقة على البطاقة
                                </button>
                            </form>
                        </div>

                        <!-- Reject Form -->
                        <div class="col-md-6">
                            <form action="{{ route('clients.rejectCard', $client->id) }}" method="POST">
                                @csrf
                                <h5 class="text-danger"><i class="fa fa-times"></i> الرفض</h5>
                                <div class="form-group">
                                    <label>سبب الرفض <span class="text-danger">*</span>:</label>
                                    <textarea name="rejection_reason" class="form-control" rows="2" placeholder="اكتب سبب الرفض..." required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>ملاحظات إضافية (اختياري):</label>
                                    <textarea name="admin_notes" class="form-control" rows="1" placeholder="ملاحظات..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger btn-block control-btn" {{ $client->card_approval_status == 'rejected' ? 'disabled' : '' }}>
                                    <i class="fa fa-thumbs-down"></i> رفض البطاقة
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Change Client Path -->
            <div class="card control-card">
                <div class="card-header bg-warning text-dark">
                    <h4><i class="fa fa-route"></i> تغيير مسار العميل</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('clients.changeClientPath', $client->id) }}" method="POST">
                        @csrf
                        
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            يمكنك نقل العميل إلى أي خطوة في العملية. العميل حاليًا في <strong>الخطوة {{ $client->end_point ?? 0 }}</strong>
                        </div>

                        <div class="form-group">
                            <label>اختر الخطوة المطلوبة:</label>
                            <select name="end_point" class="form-control" required>
                                @foreach($steps as $stepNum => $stepName)
                                    <option value="{{ $stepNum }}" {{ $client->end_point == $stepNum ? 'selected' : '' }}>
                                        {{ $stepNum }} - {{ $stepName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>سبب التغيير / ملاحظات:</label>
                            <textarea name="admin_notes" class="form-control" rows="3" placeholder="اكتب سبب نقل العميل لهذه الخطوة..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning btn-block control-btn">
                            <i class="fa fa-exchange-alt"></i> تغيير المسار
                        </button>
                    </form>
                </div>
            </div>

            <!-- Admin Notes -->
            <div class="card control-card">
                <div class="card-header bg-secondary text-white">
                    <h4><i class="fa fa-sticky-note"></i> ملاحظات المسؤول</h4>
                </div>
                <div class="card-body">
                    
                    @if($client->admin_notes)
                    <div class="alert alert-light border">
                        <strong>الملاحظات الحالية:</strong>
                        <p class="mb-0 mt-2">{{ $client->admin_notes }}</p>
                    </div>
                    @endif

                    <form action="{{ route('clients.updateAdminNotes', $client->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>تحديث الملاحظات:</label>
                            <textarea name="admin_notes" class="form-control" rows="5" placeholder="اكتب ملاحظاتك عن هذا العميل...">{{ $client->admin_notes }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-secondary btn-block control-btn">
                            <i class="fa fa-save"></i> حفظ الملاحظات
                        </button>
                    </form>
                </div>
            </div>

            <!-- Client Data Summary -->
            <div class="card control-card">
                <div class="card-header bg-dark text-white">
                    <h4><i class="fa fa-database"></i> بيانات العميل الكاملة</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>الاسم الأول:</strong> {{ $client->first_name ?? 'غير متوفر' }}</p>
                            <p><strong>الاسم الأخير:</strong> {{ $client->last_name ?? 'غير متوفر' }}</p>
                            <p><strong>رقم الهوية:</strong> {{ $client->national_number }}</p>
                            <p><strong>رقم الجوال:</strong> {{ $client->phone ?? 'غير متوفر' }}</p>
                            <p><strong>تاريخ الميلاد:</strong> {{ $client->birth_date ?? 'غير متوفر' }}</p>
                            <p><strong>نوع التأمين:</strong> {{ $client->tameenAsString() ?? 'غير محدد' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>رقم الفيزا:</strong> {{ $client->visa_number ?? 'غير متوفر' }}</p>
                            <p><strong>الفيزا موثقة:</strong> {{ $client->verified_visa ? 'نعم ✓' : 'لا ✗' }}</p>
                            <p><strong>نوع السيارة:</strong> {{ $client->car_type ?? 'غير متوفر' }}</p>
                            <p><strong>سنة الصنع:</strong> {{ $client->car_made_at ?? 'غير متوفر' }}</p>
                            <p><strong>IP Address:</strong> <code>{{ $client->ip ?? 'N/A' }}</code></p>
                            <p><strong>تاريخ التسجيل:</strong> {{ $client->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Back Button -->
    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="{{ route('clients.activeClients') }}" class="btn btn-lg btn-primary">
                <i class="fa fa-arrow-right"></i> العودة لقائمة العملاء
            </a>
        </div>
    </div>

</div>
@endsection

@section('custom-script')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert:not(.alert-info):not(.alert-light)').fadeOut('slow');
    }, 5000);
</script>
@endsection
