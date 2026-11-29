# 🔐 دليل إعداد GitHub Secrets للـ CI/CD

## 📋 نظرة عامة

يحتاج GitHub Actions workflow إلى secrets لنشر التطبيق على السيرفر. هذا الدليل يشرح كيفية إضافة جميع الـ secrets المطلوبة.

---

## 🔑 Secrets المطلوبة

### 1. SSH Configuration

#### `SSH_PRIVATE_KEY`
**الوصف:** المفتاح الخاص SSH للاتصال بالسيرفر

**كيفية الحصول عليه:**
```bash
# على جهازك المحلي أو السيرفر
ssh-keygen -t ed25519 -C "github-actions@your-domain.com"

# اقرأ المفتاح الخاص
cat ~/.ssh/id_ed25519

# انسخ المحتوى بالكامل (بما في ذلك -----BEGIN و -----END)
```

**أضف المفتاح العام للسيرفر:**
```bash
# على السيرفر
cat ~/.ssh/id_ed25519.pub >> ~/.ssh/authorized_keys
chmod 600 ~/.ssh/authorized_keys
```

---

#### `SSH_USER`
**الوصف:** اسم المستخدم SSH على السيرفر

**مثال:**
```
ubuntu
```
أو
```
root
```

---

#### `SSH_HOST`
**الوصف:** عنوان IP أو domain للسيرفر

**أمثلة:**
```
192.168.1.100
```
أو
```
insurance.yourdomain.com
```

---

### 2. Deployment Configuration

#### `DEPLOY_PATH`
**الوصف:** المسار الكامل للمشروع على السيرفر

**مثال:**
```
/var/www/insurance-project
```

---

#### `APP_URL`
**الوصف:** الـ URL الكامل للتطبيق في Production

**مثال:**
```
https://insurance.yourdomain.com
```

---

### 3. Mail Configuration

#### `MAIL_USERNAME`
**الوصف:** username لحساب البريد الإلكتروني

**أمثلة:**
- Gmail: `your-email@gmail.com`
- Custom SMTP: `noreply@yourdomain.com`

---

#### `MAIL_PASSWORD`
**الوصف:** كلمة المرور لحساب البريد

**ملاحظات:**
- في حالة Gmail: استخدم App Password وليس كلمة المرور العادية
- للحصول على App Password من Gmail:
  1. اذهب إلى Google Account → Security
  2. فعّل 2-Step Verification
  3. اذهب إلى App Passwords
  4. أنشئ app password جديد للتطبيق

---

#### `ADMIN_EMAIL`
**الوصف:** البريد الإلكتروني للإشعارات الإدارية

**مثال:**
```
admin@yourdomain.com
```

---

## 📝 خطوات إضافة Secrets في GitHub

### الطريقة 1: عبر واجهة GitHub

1. اذهب إلى repository على GitHub
2. اضغط على `Settings`
3. في القائمة الجانبية، اضغط `Secrets and variables` → `Actions`
4. اضغط `New repository secret`
5. أدخل الاسم والقيمة
6. اضغط `Add secret`
7. كرر للـ secrets الباقية

---

### الطريقة 2: عبر GitHub CLI

```bash
# تثبيت GitHub CLI (إذا لم يكن مثبتاً)
# Windows: winget install GitHub.cli
# Mac: brew install gh
# Linux: sudo apt install gh

# تسجيل الدخول
gh auth login

# إضافة secrets
gh secret set SSH_PRIVATE_KEY < ~/.ssh/id_ed25519
gh secret set SSH_USER -b "ubuntu"
gh secret set SSH_HOST -b "192.168.1.100"
gh secret set DEPLOY_PATH -b "/var/www/insurance-project"
gh secret set APP_URL -b "https://insurance.yourdomain.com"
gh secret set MAIL_USERNAME -b "noreply@yourdomain.com"
gh secret set MAIL_PASSWORD -b "your-mail-password"
gh secret set ADMIN_EMAIL -b "admin@yourdomain.com"
```

---

## ✅ التحقق من الـ Secrets

### عرض قائمة Secrets المضافة:
```bash
gh secret list
```

**المتوقع:**
```
SSH_PRIVATE_KEY    Updated 2025-11-11
SSH_USER          Updated 2025-11-11
SSH_HOST          Updated 2025-11-11
DEPLOY_PATH       Updated 2025-11-11
APP_URL           Updated 2025-11-11
MAIL_USERNAME     Updated 2025-11-11
MAIL_PASSWORD     Updated 2025-11-11
ADMIN_EMAIL       Updated 2025-11-11
```

---

## 🔒 أفضل الممارسات الأمنية

### 1. SSH Keys
- ✅ استخدم مفاتيح منفصلة لكل بيئة (dev, staging, production)
- ✅ استخدم `ed25519` بدلاً من `rsa` (أكثر أماناً وأسرع)
- ✅ أضف passphrase للمفتاح الخاص
- ❌ لا تشارك المفاتيح الخاصة أبداً

### 2. Mail Passwords
- ✅ استخدم App Passwords بدلاً من كلمات المرور الفعلية
- ✅ قم بتدوير (تغيير) كلمات المرور بانتظام
- ✅ استخدم حساب بريد منفصل للتطبيق

### 3. Secrets Management
- ✅ احفظ نسخة آمنة من الـ secrets (مشفرة)
- ✅ قيّد الوصول للـ repository (فقط أعضاء الفريق)
- ✅ راجع access logs بانتظام
- ❌ لا تضع secrets في الكود أبداً

---

## 🧪 اختبار Workflow بعد إضافة Secrets

### 1. تحديث ملف على branch وعمل push:
```bash
git add .
git commit -m "Test CI/CD workflow"
git push origin main
```

### 2. راقب التنفيذ:
1. اذهب إلى `Actions` tab في GitHub
2. اضغط على أحدث workflow run
3. تابع الـ logs لكل job

### 3. المتوقع:
```
✅ Tests (Run PHPUnit, MySQL tests)
✅ Build (Composer install, npm build)
✅ Deploy (rsync to server, migrations, cache)
✅ Notify (Email notification sent)
```

---

## 🔍 استكشاف الأخطاء

### ❌ SSH Connection Failed
**الخطأ:** `Permission denied (publickey)`

**الحلول:**
1. تأكد من إضافة المفتاح العام للسيرفر:
   ```bash
   ssh-copy-id -i ~/.ssh/id_ed25519.pub user@server
   ```
2. تحقق من permissions:
   ```bash
   chmod 700 ~/.ssh
   chmod 600 ~/.ssh/authorized_keys
   ```
3. تأكد من صحة `SSH_USER` و `SSH_HOST`

---

### ❌ Deployment Path Error
**الخطأ:** `No such file or directory`

**الحلول:**
1. أنشئ المجلد على السيرفر:
   ```bash
   sudo mkdir -p /var/www/insurance-project
   sudo chown $USER:$USER /var/www/insurance-project
   ```
2. تأكد من صحة `DEPLOY_PATH` في secrets

---

### ❌ Mail Sending Failed
**الخطأ:** `Authentication failed`

**الحلول:**
1. تحقق من `MAIL_USERNAME` و `MAIL_PASSWORD`
2. للـ Gmail: استخدم App Password
3. تحقق من إعدادات SMTP في `.env.production.example`

---

## 📧 إشعارات Deployment

بعد كل deployment ناجح، سيتم إرسال email إلى `ADMIN_EMAIL` يحتوي على:
- ✅ اسم المشروع
- ✅ Branch المنشور
- ✅ Commit message
- ✅ الوقت والتاريخ
- ✅ Server المستهدف

---

## 🎯 الخطوات التالية

بعد إضافة جميع الـ Secrets:

1. ✅ اختبر workflow بعمل commit جديد
2. ✅ راقب logs في GitHub Actions
3. ✅ تحقق من الـ deployment على السيرفر
4. ✅ افحص البريد الإلكتروني للإشعار

---

## 📞 المساعدة

في حالة وجود مشاكل:
- راجع logs في GitHub Actions
- تحقق من server logs: `/var/log/nginx/error.log`
- افحص Laravel logs: `storage/logs/laravel.log`
- تأكد من صحة جميع الـ secrets

---

**تم إنشاؤه:** 2025-11-11  
**الإصدار:** 1.0
