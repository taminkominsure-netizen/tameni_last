#!/bin/bash

# Live Visitor Tracking System - Quick Installation Script
# Run this after files are integrated

echo "🚀 Live Visitor Tracking - Quick Setup"
echo "======================================"
echo ""

# Step 1: Install Composer packages
echo "📦 Step 1: Installing PHP packages..."
composer require pusher/pusher-php-server
if [ $? -eq 0 ]; then
    echo "✅ Pusher PHP Server installed"
else
    echo "❌ Failed to install Pusher PHP Server"
    exit 1
fi
echo ""

# Step 2: Install NPM packages
echo "📦 Step 2: Installing JavaScript packages..."
npm install --save laravel-echo pusher-js
if [ $? -eq 0 ]; then
    echo "✅ Laravel Echo and Pusher JS installed"
else
    echo "❌ Failed to install NPM packages"
    exit 1
fi
echo ""

# Step 3: Clear caches
echo "🧹 Step 3: Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo "✅ Caches cleared"
echo ""

# Step 4: Compile assets
echo "🔨 Step 4: Compiling assets..."
npm run build
if [ $? -eq 0 ]; then
    echo "✅ Assets compiled"
else
    echo "⚠️  Asset compilation failed (may need manual intervention)"
fi
echo ""

# Step 5: Reminder for manual configuration
echo "⚠️  MANUAL CONFIGURATION REQUIRED:"
echo "======================================"
echo ""
echo "1. Update your .env file with Pusher credentials:"
echo "   BROADCAST_DRIVER=pusher"
echo "   PUSHER_APP_ID=your-app-id"
echo "   PUSHER_APP_KEY=your-app-key"
echo "   PUSHER_APP_SECRET=your-app-secret"
echo "   PUSHER_APP_CLUSTER=mt1"
echo ""
echo "   Get free credentials from: https://pusher.com"
echo ""
echo "2. Update resources/js/bootstrap.js with Echo initialization"
echo "   (See LIVE_TRACKING_SETUP.md for code)"
echo ""
echo "3. Add tracking script to your layout file:"
echo "   <script src=\"{{ asset('js/visitor-tracking.js') }}\"></script>"
echo ""
echo "4. Run: php artisan config:clear"
echo ""
echo "5. Test at: http://127.0.0.1:8000/super_admin/live"
echo ""
echo "✅ Installation Complete!"
echo "📖 Full documentation: LIVE_TRACKING_SETUP.md"
