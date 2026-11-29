# دليل استخدام الخطوط - BCare Insurance Project

## 📦 الخطوط المتوفرة

### 1. **Noto Sans Arabic** (جديد - أضيف للتو)
- **الملف:** `noto-sans-arabic.css`
- **الأوزان المتاحة:** 100, 200, 300, 400, 500, 600, 700, 800, 900
- **المصدر:** Google Fonts
- **الاستخدام:** خط احترافي، مناسب لصفحات السياسات والمحتوى الرسمي

### 2. **Cairo** (الخط الأساسي الحالي)
- **الملف:** `fonts-optimized.css`
- **الأوزان المتاحة:** 400, 600, 700
- **الاستخدام:** الخط الرئيسي للموقع

### 3. **Tajawal** (الخط الثانوي)
- **الملف:** `fonts-optimized.css`
- **الأوزان المتاحة:** 400, 500, 700
- **الاستخدام:** خط ثانوي للعناوين

---

## 🚀 كيفية الاستخدام

### الطريقة 1: استيراد في ملف Blade
```blade
{{-- في resources/views/layouts/app.blade.php أو أي layout --}}
<head>
    <!-- الخطوط الحالية (Cairo, Tajawal) -->
    <link rel="stylesheet" href="{{ asset('css/fonts-optimized.css') }}">

    <!-- خط Noto Sans Arabic الجديد -->
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">
</head>
```

### الطريقة 2: استخدام في CSS مباشرة
```css
/* استخدام خط Noto Sans Arabic */
.privacy-policy-page {
    font-family: var(--font-noto-arabic);
    font-weight: 400;
}

/* للعناوين */
.privacy-policy-page h1 {
    font-family: var(--font-noto-arabic);
    font-weight: 700;
}

/* للنصوص الخفيفة */
.privacy-policy-page .light-text {
    font-family: var(--font-noto-arabic);
    font-weight: 300;
}
```

### الطريقة 3: استخدام مباشر بدون متغيرات CSS
```css
.my-element {
    font-family: 'Noto Sans Arabic', sans-serif;
    font-weight: 600; /* اختر من 100 إلى 900 */
}
```

---

## 📋 مثال تطبيقي: صفحة سياسة الخصوصية

### في Blade Template:
```blade
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سياسة الخصوصية - بي كير</title>

    <!-- استيراد الخط -->
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">

    <style>
        body {
            font-family: var(--font-noto-arabic);
            font-weight: 400;
            line-height: 1.8;
        }

        h1, h2, h3 {
            font-family: var(--font-noto-arabic);
            font-weight: 700;
        }

        .section-intro {
            font-weight: 300;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <h1>سياسة الخصوصية</h1>
    <p class="section-intro">نحن في بي كير نلتزم بحماية خصوصيتك...</p>
</body>
</html>
```

---

## ⚡ أداء الخطوط

### الخطوط المحلية (fonts-optimized.css)
- ✅ **أسرع** - محملة من السيرفر المحلي
- ✅ تعمل بدون اتصال إنترنت
- ✅ حجم أصغر (WOFF2 فقط)

### خطوط Google (noto-sans-arabic.css)
- ⚠️ **تتطلب اتصال إنترنت**
- ✅ CDN سريع من Google
- ✅ Cache عالمي
- ✅ جميع الأوزان متاحة (100-900)

---

## 🔧 تخصيص الخط الافتراضي

### لتغيير الخط الرئيسي للموقع بالكامل:

في [footer.blade.php](d:\insurance_project(2025)\insurance_project\resources\views\layouts\footer.blade.php) السطر 145:

**قبل:**
```css
font-family: 'GE Dinar One', 'Cairo', sans-serif;
```

**بعد:**
```css
font-family: 'Noto Sans Arabic', 'Cairo', sans-serif;
```

---

## 📊 جدول مقارنة الأوزان

| الوزن | الاسم         | الاستخدام الموصى به              |
|-------|---------------|-----------------------------------|
| 100   | Thin          | نصوص زخرفية خفيفة جداً            |
| 200   | Extra Light   | عناوين فرعية خفيفة                |
| 300   | Light         | نصوص المقدمات والوصف             |
| 400   | Regular       | **النصوص الأساسية** (الأكثر استخداماً) |
| 500   | Medium        | نصوص متوسطة السُمك               |
| 600   | Semi Bold     | عناوين فرعية                      |
| 700   | Bold          | **العناوين الرئيسية** (الأكثر استخداماً) |
| 800   | Extra Bold    | عناوين قوية جداً                  |
| 900   | Black         | تأثيرات خاصة                      |

---

## 🎨 أمثلة بصرية

```html
<h1 style="font-family: var(--font-noto-arabic); font-weight: 900;">
    عنوان ضخم بوزن 900
</h1>

<h2 style="font-family: var(--font-noto-arabic); font-weight: 700;">
    عنوان رئيسي بوزن 700
</h2>

<p style="font-family: var(--font-noto-arabic); font-weight: 400;">
    نص أساسي بوزن 400 (Regular) - هذا هو الأنسب للقراءة الطويلة
</p>

<p style="font-family: var(--font-noto-arabic); font-weight: 300;">
    نص خفيف بوزن 300 - مناسب للمقدمات والأوصاف
</p>
```

---

## 🌐 استخدام في المشروع الحالي

### Footer (ملف footer.blade.php):
```blade
{{-- في السطر 138، غيّر: --}}
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap');

{{-- إلى: --}}
<link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">
```

ثم في السطر 145:
```css
font-family: 'Noto Sans Arabic', 'Cairo', sans-serif;
```

---

## 📌 ملاحظات مهمة

1. **font-display: swap** موجود في جميع الخطوط لتحسين الأداء
2. خطوط Google تُحمّل من CDN (تتطلب إنترنت)
3. الخطوط المحلية (Cairo, Tajawal) أسرع وأخف
4. استخدم Noto Sans Arabic للصفحات الرسمية فقط

---

## 🔗 روابط مفيدة

- [Google Fonts - Noto Sans Arabic](https://fonts.google.com/noto/specimen/Noto+Sans+Arabic)
- [دليل أوزان الخطوط (MDN)](https://developer.mozilla.org/en-US/docs/Web/CSS/font-weight)
- [أداء الخطوط (Web.dev)](https://web.dev/font-best-practices/)

---

**تم الإنشاء:** 2025-11-09
**المطور:** Eng. BON71
