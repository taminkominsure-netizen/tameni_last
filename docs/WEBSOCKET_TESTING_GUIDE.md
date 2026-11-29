# 🧪 دليل اختبار WebSocket (Laravel Reverb)

## 📋 الخطوات السريعة

### 1️⃣ تشغيل الخوادم المطلوبة

```bash
# Terminal 1: Laravel Reverb WebSocket Server
cd d:\insurance_project(2025)\insurance_project
php artisan reverb:start --debug

# Terminal 2: Laravel Development Server
cd d:\insurance_project(2025)\insurance_project
php artisan serve
```

**أو استخدم السكريبت الجاهز:**
```bash
./start-dev.sh
```

---

### 2️⃣ فتح صفحة الاختبار

افتح المتصفح على:
```
http://127.0.0.1:8000/test-realtime
```

---

### 3️⃣ التحقق من الاتصال

يجب أن ترى في الصفحة:
- ✅ **حالة الاتصال:** "متصل بنجاح ✅" (دائرة خضراء)
- ✅ **تفاصيل الاتصال:** Host, Port, وقت الاتصال
- ✅ **سجل الأحداث:** "تم الاتصال بـ WebSocket بنجاح"

**في حالة عدم الاتصال:**
- تأكد من تشغيل Reverb على port 8080
- افحص logs: `tail -f storage/logs/laravel.log`
- افحص Console في المتصفح (F12)

---

### 4️⃣ اختبار إرسال الأحداث

اضغط على الأزرار التالية بالترتيب:

#### أ) اختبار Dashboard Event
```
زر: "📊 إرسال حدث Dashboard"
المتوقع: ظهور رسالة في السجل:
  "✅ تم إرسال حدث Dashboard بنجاح"
  "📊 statistics_update: تحديث إحصائيات Dashboard"
```

#### ب) اختبار Payment Event
```
زر: "💳 إرسال حدث دفعة جديدة"
المتوقع: ظهور رسالة في السجل:
  "✅ تم إرسال حدث دفعة بنجاح"
  "📊 new_insurance_request: طلب تأمين جديد"
```

#### ج) اختبار Visitor Event
```
زر: "👤 إرسال حدث زائر جديد"
المتوقع: ظهور رسالة في السجل:
  "✅ تم إرسال حدث زائر بنجاح"
  "📊 visitor_online: زائر جديد دخل الموقع"
```

---

### 5️⃣ مراقبة Reverb Logs

في terminal الـ Reverb يجب أن ترى:
```
INFO  Starting server on 0.0.0.0:8080 (localhost).
INFO  Connection established (ID: xxx)
INFO  Broadcasting event on channel: admin-dashboard
```

---

## 🔍 استكشاف الأخطاء

### ❌ "غير متصل" أو "الخدمة غير متاحة"

**الأسباب المحتملة:**
1. Reverb غير مشغّل
   ```bash
   php artisan reverb:start --debug
   ```

2. Port 8080 محجوز
   ```bash
   # Windows
   netstat -ano | findstr :8080
   # Linux/Mac
   lsof -i :8080
   ```

3. خطأ في ملف `.env`
   ```env
   REVERB_APP_ID=your-app-id
   REVERB_APP_KEY=your-app-key
   REVERB_APP_SECRET=your-app-secret
   REVERB_HOST=localhost
   REVERB_PORT=8080
   REVERB_SCHEME=http
   ```

---

### ❌ الأحداث لا تظهر في السجل

**الحلول:**
1. افحص Console في المتصفح (F12) للأخطاء
2. تأكد من تشغيل Queue worker:
   ```bash
   php artisan queue:work
   ```
3. افحص Laravel logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```

---

### ❌ خطأ "CSRF token mismatch"

**الحل:**
```bash
# مسح cache
php artisan config:clear
php artisan cache:clear

# إعادة تحميل الصفحة (Ctrl+Shift+R)
```

---

## ✅ النتائج المتوقعة

### عند نجاح الاختبار:
- ✅ الاتصال بـ WebSocket يعمل
- ✅ Broadcasting الأحداث يعمل
- ✅ Real-time updates جاهزة للإنتاج
- ✅ Filament admin panel يمكنه استقبال الأحداث الفورية

### الخطوة التالية:
- اختبر من Filament admin panel: `http://127.0.0.1:8000/admin`
- سجّل دخول بـ: admin@bcare.local / Admin@123456
- افتح Dashboard وراقب التحديثات الفورية

---

## 📡 API Endpoints للاختبار

```bash
# Test Dashboard Event
curl -X POST http://127.0.0.1:8000/api/test/dashboard-event \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: your-token"

# Test Payment Event
curl -X POST http://127.0.0.1:8000/api/test/payment-event \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: your-token"

# Test Visitor Event
curl -X POST http://127.0.0.1:8000/api/test/visitor-event \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: your-token"
```

---

## 🎯 معلومات إضافية

### القنوات المستخدمة:
- `admin-dashboard` - لإشعارات لوحة التحكم
- يمكن إضافة قنوات أخرى حسب الحاجة

### الأحداث المدعومة (DashboardUpdated):
- `visitor_online` - زائر جديد متصل
- `visitor_offline` - زائر غادر الموقع
- `new_registration` - تسجيل جديد
- `new_insurance_request` - طلب تأمين جديد
- `form_submission` - إرسال نموذج
- `page_view` - زيارة صفحة
- `statistics_update` - تحديث الإحصائيات

---

## 📞 الدعم

في حالة وجود مشاكل:
1. افحص logs في `storage/logs/laravel.log`
2. افحص Reverb logs في terminal
3. افحص Browser Console (F12)
4. تأكد من تشغيل جميع الخدمات (MySQL, Laravel, Reverb)

---

**تم إنشاؤه:** 2025-11-11  
**الإصدار:** 1.0
