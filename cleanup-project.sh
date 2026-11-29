#!/bin/bash
# =====================================================
# 🧹 Insurance Project - Cleanup & Restructure Script
# =====================================================
# يقوم بتنظيف المشروع من الملفات المكررة والزائدة
# =====================================================

set -e

echo "🧹 Starting Insurance Project Cleanup..."
echo ""

# ========== Backup Important Files ==========
echo "📦 Creating backup..."
BACKUP_DIR="backups/cleanup-$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

# Backup critical configs
cp -r public/css "$BACKUP_DIR/" 2>/dev/null || true
cp -r public/js "$BACKUP_DIR/" 2>/dev/null || true
echo "✅ Backup created at: $BACKUP_DIR"
echo ""

# ========== 1. Remove Duplicate Asset Folders ==========
echo "🗑️  Step 1: Removing duplicate asset folders..."

# public/style_files هو نسخة مكررة من style_files الأصلي
if [ -d "public/style_files" ]; then
    echo "   Removing public/style_files (146 MB duplicate)..."
    rm -rf public/style_files
    echo "   ✅ Removed public/style_files"
fi

# public/front_end_style مجلد قديم مكرر
if [ -d "public/front_end_style" ]; then
    echo "   Removing public/front_end_style (1.3 MB duplicate)..."
    rm -rf public/front_end_style
    echo "   ✅ Removed public/front_end_style"
fi

echo ""

# ========== 2. Clean Duplicate CSS Files ==========
echo "🎨 Step 2: Cleaning duplicate CSS files..."

# Remove old/conflicting CSS
DUPLICATE_CSS=(
    "public/css/fonts-optimized.css"
    "public/css/insurance-cards-enhanced.css"
)

for file in "${DUPLICATE_CSS[@]}"; do
    if [ -f "$file" ]; then
        echo "   Removing $file"
        rm -f "$file"
    fi
done

echo "   ✅ Duplicate CSS cleaned"
echo ""

# ========== 3. Clean Duplicate JS Files ==========
echo "📜 Step 3: Cleaning duplicate JavaScript files..."

# Remove performance-optimizer-v2.js (keep v1)
if [ -f "public/js/performance-optimizer-v2.js" ]; then
    echo "   Removing performance-optimizer-v2.js (keeping v1)"
    rm -f public/js/performance-optimizer-v2.js
fi

# Remove old jQuery duplicates
if [ -f "public/js/jquery.min.js" ] && [ -f "public/js/jquery-3.7.1.min.js" ]; then
    echo "   Removing duplicate jQuery files"
    rm -f public/js/jquery.min.js  # keep the versioned one
fi

# Remove unused minifiers
if [ -f "public/js/minify-css.js" ]; then
    rm -f public/js/minify-css.js
fi

echo "   ✅ Duplicate JS cleaned"
echo ""

# ========== 4. Clean Old Extracted Assets ==========
echo "📁 Step 4: Cleaning extracted_assets folder..."

if [ -d "extracted_assets" ]; then
    echo "   Removing extracted_assets/ (temporary folder)..."
    rm -rf extracted_assets
    echo "   ✅ Removed extracted_assets"
fi

echo ""

# ========== 5. Clean Node Modules Duplicates ==========
echo "📦 Step 5: Cleaning node_modules..."

if [ -d "node_modules" ]; then
    echo "   Removing node_modules for fresh install..."
    rm -rf node_modules
    echo "   Running npm install..."
    npm install --legacy-peer-deps
    echo "   ✅ Node modules reinstalled"
fi

echo ""

# ========== 6. Clean Build Artifacts ==========
echo "🔨 Step 6: Cleaning old build artifacts..."

# Remove old build files
if [ -d "public/build/.vite" ]; then
    rm -rf public/build/.vite
fi

# Keep only manifest.json in build root
if [ -f "public/build/.vite/manifest.json" ]; then
    mv public/build/.vite/manifest.json public/build/ 2>/dev/null || true
fi

echo "   ✅ Build artifacts cleaned"
echo ""

# ========== 7. Clean Laravel Caches ==========
echo "🧽 Step 7: Clearing Laravel caches..."

php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo "   ✅ Laravel caches cleared"
echo ""

# ========== 8. Rebuild Assets ==========
echo "⚡ Step 8: Rebuilding assets..."

npm run build

echo "   ✅ Assets rebuilt successfully"
echo ""

# ========== 9. Fix Permissions ==========
echo "🔒 Step 9: Fixing permissions..."

chmod -R 775 storage bootstrap/cache

echo "   ✅ Permissions fixed"
echo ""

# ========== Summary ==========
echo "════════════════════════════════════════════════════"
echo "✅ Cleanup completed successfully!"
echo ""
echo "📊 Space saved:"
du -sh public/ style_files/ 2>/dev/null
echo ""
echo "📁 Cleaned items:"
echo "   - Removed public/style_files (146 MB)"
echo "   - Removed public/front_end_style (1.3 MB)"
echo "   - Removed extracted_assets"
echo "   - Cleaned duplicate CSS/JS files"
echo "   - Rebuilt node_modules"
echo "   - Rebuilt Vite assets"
echo ""
echo "💾 Backup location: $BACKUP_DIR"
echo ""
echo "🎯 Next steps:"
echo "   1. Test the application: php artisan serve"
echo "   2. Check all pages load correctly"
echo "   3. Verify assets are loading"
echo "════════════════════════════════════════════════════"
