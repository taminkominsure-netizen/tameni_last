# 🚀 دليل البدء السريع (Quick Start)

## خطوة واحدة فقط للتثبيت!

### 1. تثبيت التبعيات

```bash
cd "d:\تامين مركبات\last vergin\taminnn\laravel"
composer update
```

سيتم تلقائياً:
- ✅ اكتشاف الحزمة من المسار المحلي
- ✅ تثبيت `alidev/laravel-admin-client-control@dev`
- ✅ تسجيل ServiceProvider تلقائياً (Auto-Discovery)

### 2. تشغيل أمر التثبيت

```bash
php artisan admin-client-control:install
```

اضغط **Enter** للموافقة على كل شيء. سيتم:
- ✅ نشر ملف الإعدادات `config/admin-client-control.php`
- ✅ نشر Migration للحقول الجديدة
- ✅ تشغيل Migration تلقائياً
- ✅ نشر View (اختياري)

### 3. تم! 🎉

افتح المتصفح:
```
http://localhost/clients/1/admin-control
```

أو اضغط زر **"تحكم كامل" 🟢** من قائمة العملاء.

---

## ⚡ الأوامر السريعة

### تثبيت كامل

```bash
cd "d:\تامين مركبات\last vergin\taminnn\laravel"
composer update
php artisan admin-client-control:install
```

### إعادة نشر الملفات

```bash
# نشر كل شيء
php artisan vendor:publish --tag=admin-client-control --force

# أو نشر أجزاء محددة
php artisan vendor:publish --tag=admin-client-control-config --force
php artisan vendor:publish --tag=admin-client-control-migrations --force
php artisan vendor:publish --tag=admin-client-control-views --force
```

### مسح الـ Cache

```bash
php artisan config:clear
php artisan view:clear
php artisan route:clear
composer dump-autoload
```

### التحقق من التثبيت

```bash
# عرض المسارات
php artisan route:list | grep admin-control

# عرض الإعدادات
php artisan config:show admin-client-control

# عرض الأوامر المتاحة
php artisan list | grep admin-client
```

---

## 🎯 الاستخدام المباشر

### في Blade

```blade
{{-- في قائمة العملاء --}}
<a href="{{ route('clients.adminControl', $client->id) }}" 
   class="btn btn-success">
    <i class="fa fa-user-shield"></i> تحكم كامل
</a>
```

### في Controller

```php
use Illuminate\Support\Facades\Redirect;

// تحويل مباشر للوحة التحكم
return redirect()->route('clients.adminControl', $clientId);

// مع رسالة
return redirect()
    ->route('clients.adminControl', $clientId)
    ->with('success', 'تمت العملية بنجاح');
```

### في Routes (إضافي)

```php
// في routes/web.php
Route::get('/admin/client-control/{client}', function ($clientId) {
    return redirect()->route('clients.adminControl', $clientId);
});
```

---

## 📊 الميزات المتاحة فوراً

### 1. الموافقة على البطاقة ✅
```
POST /clients/{id}/approve-card
```

### 2. رفض البطاقة ❌
```
POST /clients/{id}/reject-card
```

### 3. تغيير مسار العميل 🔄
```
POST /clients/{id}/change-path
```

### 4. تفعيل/تعطيل العميل 📊
```
POST /clients/{id}/toggle-status
```

### 5. السماح/منع المتابعة 🔐
```
POST /clients/{id}/toggle-proceed
```

### 6. تحديث الملاحظات 📝
```
POST /clients/{id}/update-notes
```

---

## 🔧 التخصيص السريع

### تغيير الخطوات

```bash
# افتح
nano config/admin-client-control.php

# عدل
'steps' => [
    0 => 'خطوتك المخصصة',
    1 => 'خطوة أخرى',
    // ...
],
```

### تخصيص الـ Middleware

```php
// في config/admin-client-control.php
'route' => [
    'middleware' => ['web', 'auth', 'admin'], // أضف ما تريد
],
```

### استخدام نموذج مخصص

```php
// في config/admin-client-control.php
'client_model' => App\Models\CustomClient::class,
```

---

## 🐛 حل سريع للمشاكل

### المسارات غير ظاهرة؟

```bash
php artisan route:clear
php artisan config:clear
```

### الـ Views لا تعمل؟

```bash
php artisan view:clear
php artisan vendor:publish --tag=admin-client-control-views --force
```

### تحديث الحزمة بعد تعديل الكود؟

```bash
composer dump-autoload
php artisan config:clear
php artisan view:clear
```

---

## 📚 الملفات المهمة

| الملف | المسار | الوصف |
|------|--------|-------|
| الإعدادات | `config/admin-client-control.php` | جميع الإعدادات |
| Migration | `database/migrations/*admin_control*` | حقول قاعدة البيانات |
| View الرئيسي | `vendor/admin-client-control/src/resources/views/` | الواجهة |
| Controller | `vendor/admin-client-control/src/Http/Controllers/` | المنطق |
| Routes | `vendor/admin-client-control/src/routes/web.php` | المسارات |

---

## 💡 نصائح سريعة

1. **استخدم Auto-Discovery**: لا تحتاج لتسجيل ServiceProvider يدوياً
2. **خصص بحذر**: انشر Views فقط إذا أردت تعديلها
3. **استخدم Tags**: انشر فقط ما تحتاجه
4. **مسح Cache**: دائماً بعد التعديلات

---

## ✅ قائمة مرجعية سريعة

- [ ] تم `composer update`
- [ ] تم `php artisan admin-client-control:install`
- [ ] الحقول موجودة في Client model  
- [ ] المسارات تعمل
- [ ] الواجهة تفتح بدون أخطاء
- [ ] جميع الميزات تعمل

---

**🎉 الحزمة جاهزة! ابدأ الاستخدام الآن!**

للمزيد من التفاصيل، راجع:
- [README.md](README.md) - التوثيق الكامل
- [README.ar.md](README.ar.md) - التوثيق العربي
- [STRUCTURE.md](STRUCTURE.md) - هيكل الحزمة
