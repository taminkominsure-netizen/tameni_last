# حزمة Laravel لإدارة العملاء - دليل التثبيت السريع

## 📦 التثبيت

### الخطوة 1: تثبيت الحزمة عبر Composer

```bash
composer require alidev/laravel-admin-client-control
```

### الخطوة 2: تشغيل أمر التثبيت

```bash
php artisan admin-client-control:install
```

سيقوم الأمر بـ:
- نشر ملف الإعدادات إلى `config/admin-client-control.php`
- نشر ملفات Migration
- تشغيل الـ Migrations (مع التأكيد)
- نشر ملفات الـ Views (اختياري)

### الخطوة 3: تحديث نموذج Client

أضف الحقول الجديدة إلى `$fillable` في نموذج `Client`:

```php
protected $fillable = [
    // ... الحقول الموجودة
    'card_approval_status',
    'card_rejection_reason',
    'reviewed_by',
    'reviewed_at',
    'admin_notes',
    'can_proceed',
];

protected $casts = [
    // ... الـ casts الموجودة
    'can_proceed' => 'boolean',
    'reviewed_at' => 'datetime',
];
```

## 🚀 الاستخدام

### الوصول للوحة التحكم

```
/clients/{client_id}/admin-control
```

أو باستخدام اسم المسار:

```php
route('clients.adminControl', $client->id)
```

### إضافة زر في قائمة العملاء

```blade
<a href="{{ route('clients.adminControl', $client->id) }}" 
   class="btn btn-success">
    <i class="fa fa-user-shield"></i> تحكم كامل
</a>
```

## ⚙️ الإعدادات

### تخصيص نموذج العميل

في ملف `config/admin-client-control.php`:

```php
'client_model' => App\Models\YourClientModel::class,
```

### تخصيص المسارات

```php
'route' => [
    'prefix' => 'clients',
    'middleware' => ['web', 'auth', 'admin'], // أضف middleware الخاص بك
    'name_prefix' => 'clients.',
],
```

### تخصيص الخطوات

```php
'steps' => [
    0 => 'لم يبدأ',
    1 => 'الخطوة الأولى',
    2 => 'الخطوة الثانية',
    // ... المزيد من الخطوات
],
```

## 🎨 التخصيص

### نشر الـ Views للتعديل

```bash
php artisan vendor:publish --tag=admin-client-control-views
```

سيتم نشرها في:
```
resources/views/vendor/admin-client-control/
```

### نشر الإعدادات فقط

```bash
php artisan vendor:publish --tag=admin-client-control-config
```

### التثبيت بالقوة (استبدال الملفات الموجودة)

```bash
php artisan admin-client-control:install --force
```

## 🔐 الأمان

### إضافة Middleware للحماية

في ملف `config/admin-client-control.php`:

```php
'route' => [
    'middleware' => ['web', 'auth', 'can:manage-clients'],
],
```

### تعريف Gate للصلاحيات

في `AuthServiceProvider`:

```php
Gate::define('manage-clients', function ($user) {
    return $user->hasRole('admin');
});
```

## 📊 المميزات

✅ **الموافقة على البطاقات**: وافق على بطاقات العملاء مع ملاحظات  
❌ **رفض البطاقات**: ارفض البطاقات مع تحديد السبب  
🔄 **تغيير المسار**: انقل العملاء بين الخطوات (0-12)  
📊 **تتبع الحالة**: راقب العملاء النشطين/غير النشطين  
📍 **تتبع الموقع**: اعرف بالضبط أين كل عميل  
🔐 **التحكم بالمتابعة**: امنع أو اسمح للعملاء بالمتابعة  
📝 **الملاحظات**: أضف ملاحظات إدارية لكل عميل  

## 🛠️ المسارات المتاحة

| المسار | الطريقة | الوصف |
|--------|---------|-------|
| `/clients/{id}/admin-control` | GET | عرض لوحة التحكم |
| `/clients/{id}/approve-card` | POST | الموافقة على البطاقة |
| `/clients/{id}/reject-card` | POST | رفض البطاقة |
| `/clients/{id}/change-path` | POST | تغيير مسار العميل |
| `/clients/{id}/toggle-status` | POST | تبديل نشط/غير نشط |
| `/clients/{id}/toggle-proceed` | POST | تبديل إمكانية المتابعة |
| `/clients/{id}/update-notes` | POST | تحديث الملاحظات |

## 📚 الحقول المضافة لجدول clients

| الحقل | النوع | الوصف |
|-------|------|-------|
| `card_approval_status` | ENUM | pending, approved, rejected |
| `card_rejection_reason` | TEXT | سبب الرفض |
| `reviewed_by` | BIGINT | معرف المسؤول |
| `reviewed_at` | TIMESTAMP | تاريخ المراجعة |
| `admin_notes` | TEXT | ملاحظات المسؤول |
| `can_proceed` | BOOLEAN | هل يمكن المتابعة |

## 🆘 الدعم

- 📧 البريد الإلكتروني: ali@taminibon.online
- 🌐 الموقع: https://taminibon.online

## 📄 الترخيص

MIT License - استخدم الحزمة بحرية!

---

**صُنعت بـ ❤️ من أجل مجتمع Laravel العربي**
