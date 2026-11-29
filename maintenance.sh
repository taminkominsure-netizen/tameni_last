#!/bin/bash
#=========================================================
# 🧹 Insurance Project - Maintenance & Cleanup Script
# تنظيف الكاش، الـ logs، وتحسين الأداء
#=========================================================

set -e

echo "=========================================="
echo "🧹 Running Maintenance Tasks"
echo "=========================================="

# الألوان
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

# 1️⃣ مسح جميع الـ Cache
echo -e "${YELLOW}[1/10] Clearing application cache...${NC}"
php artisan cache:clear
echo -e "${GREEN}✅ Application cache cleared${NC}"

echo -e "${YELLOW}[2/10] Clearing config cache...${NC}"
php artisan config:clear
echo -e "${GREEN}✅ Config cache cleared${NC}"

echo -e "${YELLOW}[3/10] Clearing route cache...${NC}"
php artisan route:clear
echo -e "${GREEN}✅ Route cache cleared${NC}"

echo -e "${YELLOW}[4/10] Clearing view cache...${NC}"
php artisan view:clear
echo -e "${GREEN}✅ View cache cleared${NC}"

echo -e "${YELLOW}[5/10] Clearing event cache...${NC}"
php artisan event:clear
echo -e "${GREEN}✅ Event cache cleared${NC}"

# 2️⃣ إعادة بناء الـ Cache للإنتاج
echo -e "${YELLOW}[6/10] Rebuilding config cache...${NC}"
php artisan config:cache
echo -e "${GREEN}✅ Config cached${NC}"

echo -e "${YELLOW}[7/10] Rebuilding route cache...${NC}"
php artisan route:cache
echo -e "${GREEN}✅ Routes cached${NC}"

echo -e "${YELLOW}[8/10] Rebuilding view cache...${NC}"
php artisan view:cache
echo -e "${GREEN}✅ Views cached${NC}"

# 3️⃣ تحسين Composer autoloader
echo -e "${YELLOW}[9/10] Optimizing Composer autoloader...${NC}"
composer dump-autoload --optimize --no-dev
echo -e "${GREEN}✅ Autoloader optimized${NC}"

# 4️⃣ تنظيف الـ Logs القديمة (أكثر من 30 يوم)
echo -e "${YELLOW}[10/10] Cleaning old logs...${NC}"
find storage/logs -name "*.log" -type f -mtime +30 -delete 2>/dev/null || true
echo -e "${GREEN}✅ Old logs cleaned${NC}"

echo ""
echo "=========================================="
echo -e "${GREEN}✅ Maintenance completed!${NC}"
echo "=========================================="
echo ""
echo "📊 Storage Status:"
du -sh storage/logs/ 2>/dev/null || echo "N/A"
echo ""
