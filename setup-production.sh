#!/bin/bash
#=========================================================
# 🚀 Insurance Project - Production Setup Script
# يقوم بتجهيز المشروع للإنتاج بشكل آلي
#=========================================================

set -e  # إيقاف عند أول خطأ

echo "=========================================="
echo "🚀 Insurance Project Setup"
echo "=========================================="

# الألوان
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 1️⃣ التحقق من متطلبات النظام
echo -e "${YELLOW}[1/8] Checking system requirements...${NC}"
command -v php >/dev/null 2>&1 || { echo -e "${RED}❌ PHP is required but not installed.${NC}" >&2; exit 1; }
command -v composer >/dev/null 2>&1 || { echo -e "${RED}❌ Composer is required but not installed.${NC}" >&2; exit 1; }
command -v npm >/dev/null 2>&1 || { echo -e "${RED}❌ NPM is required but not installed.${NC}" >&2; exit 1; }
echo -e "${GREEN}✅ All requirements met${NC}"

# 2️⃣ نسخ .env للإنتاج إن لم يكن موجوداً
echo -e "${YELLOW}[2/8] Setting up environment...${NC}"
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
    echo -e "${GREEN}✅ .env created and key generated${NC}"
else
    echo -e "${GREEN}✅ .env already exists${NC}"
fi

# 3️⃣ تثبيت Dependencies
echo -e "${YELLOW}[3/8] Installing Composer dependencies...${NC}"
composer install --no-dev --optimize-autoloader --no-interaction
echo -e "${GREEN}✅ Composer dependencies installed${NC}"

echo -e "${YELLOW}[4/8] Installing NPM dependencies...${NC}"
npm ci
echo -e "${GREEN}✅ NPM dependencies installed${NC}"

# 4️⃣ بناء Assets
echo -e "${YELLOW}[5/8] Building frontend assets...${NC}"
npm run build
echo -e "${GREEN}✅ Assets built successfully${NC}"

# 5️⃣ تنفيذ Migrations
echo -e "${YELLOW}[6/8] Running database migrations...${NC}"
read -p "⚠️  This will run migrations. Continue? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan migrate --force
    echo -e "${GREEN}✅ Migrations completed${NC}"
else
    echo -e "${YELLOW}⏭️  Migrations skipped${NC}"
fi

# 6️⃣ تحسين التطبيق
echo -e "${YELLOW}[7/8] Optimizing application...${NC}"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize
echo -e "${GREEN}✅ Application optimized${NC}"

# 7️⃣ إعداد الصلاحيات
echo -e "${YELLOW}[8/8] Setting permissions...${NC}"
chmod -R 775 storage bootstrap/cache
echo -e "${GREEN}✅ Permissions set${NC}"

# 8️⃣ إنشاء مستخدم Filament (اختياري)
echo ""
read -p "📝 Create Filament admin user? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan make:filament-user
fi

echo ""
echo "=========================================="
echo -e "${GREEN}✅ Setup completed successfully!${NC}"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Update .env with production values"
echo "2. Start Reverb: php artisan reverb:start"
echo "3. Start Queue: php artisan queue:work redis"
echo "4. Configure Nginx & Supervisor (see deploy/ folder)"
echo ""
