# هيكل الحزمة الكامل

```
laravel-admin-client-control/
│
├── src/
│   ├── AdminClientControlServiceProvider.php      # Service Provider الرئيسي
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       └── AdminClientController.php          # Controller للإدارة
│   │
│   ├── Console/
│   │   └── Commands/
│   │       └── InstallCommand.php                 # أمر التثبيت
│   │
│   ├── config/
│   │   └── admin-client-control.php               # ملف الإعدادات
│   │
│   ├── database/
│   │   └── migrations/
│   │       └── 2026_02_08_000000_add_admin_control_fields_to_clients_table.php
│   │
│   ├── resources/
│   │   └── views/
│   │       └── admin-control.blade.php            # واجهة لوحة التحكم
│   │
│   └── routes/
│       └── web.php                                 # مسارات الحزمة
│
├── composer.json                                   # تعريف الحزمة
├── README.md                                       # التوثيق الإنجليزي
├── README.ar.md                                    # التوثيق العربي
├── INSTALLATION.md                                 # دليل التثبيت
├── CHANGELOG.md                                    # سجل التغييرات
├── LICENSE.md                                      # الترخيص
└── .gitignore                                      # ملفات Git المستبعدة
```

## الملفات الرئيسية

### 1. AdminClientControlServiceProvider.php
المسؤول عن:
- تحميل الـ Migrations
- تحميل الـ Views
- تحميل الـ Routes
- نشر الإعدادات والملفات
- تسجيل الأوامر

### 2. AdminClientController.php
يحتوي على:
- `adminControl()` - عرض لوحة التحكم
- `approveCard()` - الموافقة على البطاقة
- `rejectCard()` - رفض البطاقة
- `changeClientPath()` - تغيير المسار
- `toggleClientStatus()` - تبديل الحالة
- `toggleCanProceed()` - تبديل إمكانية المتابعة
- `updateAdminNotes()` - تحديث الملاحظات

### 3. InstallCommand.php
أمر Artisan للتثبيت:
```bash
php artisan admin-client-control:install
php artisan admin-client-control:install --force
php artisan admin-client-control:install --migrations
php artisan admin-client-control:install --config
php artisan admin-client-control:install --views
```

### 4. admin-client-control.php (Config)
الإعدادات القابلة للتخصيص:
- `client_model` - نموذج العميل
- `route` - إعدادات المسارات
- `steps` - خطوات الرحلة
- `approval_statuses` - حالات الموافقة
- `inactive_period_minutes` - فترة عدم النشاط
- `pagination` - عدد العناصر في الصفحة

### 5. Migration
يضيف الحقول التالية لجدول `clients`:
- `card_approval_status` ENUM
- `card_rejection_reason` TEXT
- `reviewed_by` BIGINT
- `reviewed_at` TIMESTAMP
- `admin_notes` TEXT
- `can_proceed` BOOLEAN

### 6. admin-control.blade.php
واجهة شاملة تحتوي على:
- معلومات حالة العميل
- نماذج الموافقة/الرفض
- تغيير المسار
- إدارة الملاحظات
- عرض بيانات العميل

### 7. web.php (Routes)
المسارات المتاحة:
```
GET  /clients/{id}/admin-control
POST /clients/{id}/approve-card
POST /clients/{id}/reject-card
POST /clients/{id}/change-path
POST /clients/{id}/toggle-status
POST /clients/{id}/toggle-proceed
POST /clients/{id}/update-notes
```

## المميزات التقنية

✅ **Auto-Discovery**: اكتشاف تلقائي في Laravel  
✅ **Publishable Assets**: إمكانية نشر الملفات للتخصيص  
✅ **Configurable**: قابل للتخصيص بالكامل  
✅ **Tagged Publishing**: نشر مجموعات محددة من الملفات  
✅ **Artisan Commands**: أوامر مخصصة للتثبيت  
✅ **Migration Support**: دعم كامل للـ Migrations  
✅ **View Customization**: إمكانية تخصيص الواجهات  
✅ **Route Configuration**: تخصيص المسارات والـ Middleware  
✅ **Model Flexibility**: استخدام أي نموذج Client  

## متطلبات التطوير

- PHP >= 8.1
- Laravel >= 10.0
- Composer
- SweetAlert (مثبت مسبقاً)

## الاستخدام في التطبيق الحالي

بعد التثبيت، استخدم:

```blade
{{-- في قائمة العملاء --}}
<a href="{{ route('clients.adminControl', $client->id) }}" 
   class="btn btn-success">
    <i class="fa fa-user-shield"></i> تحكم كامل
</a>
```

```php
// في Controller
use Illuminate\Support\Facades\Gate;

public function __construct()
{
    $this->middleware('auth');
    $this->middleware(function ($request, $next) {
        abort_unless(Gate::allows('manage-clients'), 403);
        return $next($request);
    });
}
```

## خريطة الطريق (Roadmap)

- [ ] دعم تعدد اللغات (i18n)
- [ ] Activity Log كامل
- [ ] إشعارات Email/SMS للعملاء
- [ ] تقارير Excel/PDF
- [ ] Dashboard إحصائيات
- [ ] API endpoints
- [ ] Real-time updates (WebSockets)
- [ ] Audit trail للتغييرات
