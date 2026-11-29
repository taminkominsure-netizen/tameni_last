#!/bin/bash

# 🧹 Storage Cleanup Script
# يقوم بتنظيف storage/ بشكل دوري

echo "🧹 Starting storage cleanup..."

# Navigate to project directory
cd "$(dirname "$0")"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# ============================
# 1. Clean Laravel Logs (keep last 7 days)
# ============================
echo -e "${YELLOW}📋 Step 1: Cleaning old log files...${NC}"

if [ -f storage/logs/laravel.log ]; then
    LOG_SIZE=$(du -sh storage/logs/laravel.log | awk '{print $1}')
    echo "   Current log size: $LOG_SIZE"
    
    # If log is larger than 10MB, rotate it
    if [ $(stat -f%z storage/logs/laravel.log 2>/dev/null || stat -c%s storage/logs/laravel.log) -gt 10485760 ]; then
        TIMESTAMP=$(date +%Y%m%d_%H%M%S)
        mv storage/logs/laravel.log storage/logs/laravel-${TIMESTAMP}.log
        touch storage/logs/laravel.log
        chmod 775 storage/logs/laravel.log
        echo -e "${GREEN}   ✅ Rotated log file to laravel-${TIMESTAMP}.log${NC}"
    fi
fi

# Delete logs older than 30 days
find storage/logs -name "laravel-*.log" -mtime +30 -delete 2>/dev/null
echo -e "${GREEN}   ✅ Deleted logs older than 30 days${NC}"

# ============================
# 2. Clean Laravel Cache
# ============================
echo -e "${YELLOW}📦 Step 2: Cleaning Laravel caches...${NC}"

php artisan cache:clear --quiet
php artisan view:clear --quiet
php artisan route:clear --quiet
php artisan config:clear --quiet

echo -e "${GREEN}   ✅ Caches cleared${NC}"

# ============================
# 3. Clean Framework Cache Files
# ============================
echo -e "${YELLOW}🗂️  Step 3: Cleaning framework cache...${NC}"

# Clean old sessions (older than 7 days)
find storage/framework/sessions -type f -mtime +7 -delete 2>/dev/null
echo -e "${GREEN}   ✅ Old sessions cleaned${NC}"

# Clean old cache files
find storage/framework/cache/data -type f -mtime +7 -delete 2>/dev/null
echo -e "${GREEN}   ✅ Old cache data cleaned${NC}"

# ============================
# 4. Clean Temporary Files
# ============================
echo -e "${YELLOW}🗑️  Step 4: Cleaning temporary files...${NC}"

# Remove any .tmp files
find storage/ -name "*.tmp" -delete 2>/dev/null
find storage/ -name ".DS_Store" -delete 2>/dev/null

echo -e "${GREEN}   ✅ Temporary files cleaned${NC}"

# ============================
# 5. Report Storage Usage
# ============================
echo ""
echo "📊 Storage Usage After Cleanup:"
echo "================================"

du -sh storage/logs 2>/dev/null
du -sh storage/files 2>/dev/null
du -sh storage/app 2>/dev/null
du -sh storage/framework 2>/dev/null
du -sh storage/images 2>/dev/null

echo ""
echo "🎯 Total storage/ size:"
du -sh storage/ 2>/dev/null

echo ""
echo -e "${GREEN}✅ Storage cleanup completed!${NC}"

# ============================
# Optional: Compress old log backup
# ============================
if command -v gzip &> /dev/null; then
    find storage/logs -name "laravel-*.log" -type f ! -name "*.gz" -exec gzip {} \; 2>/dev/null
    echo -e "${GREEN}✅ Old logs compressed${NC}"
fi
