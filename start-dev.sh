#!/bin/bash
# =====================================================
# 🚀 Insurance Project - Development Startup Script
# =====================================================
# يبدأ جميع الخدمات المطلوبة للتطوير المحلي:
# - Laravel Development Server (Port 8000)
# - Laravel Reverb WebSocket Server (Port 8080)
# - NPM Dev Server / Vite (Port 5173)
# =====================================================

set -e

echo "🚀 Starting Insurance Project Development Environment..."
echo ""

# ========== Check Requirements ==========
command -v php >/dev/null 2>&1 || { echo "❌ PHP not found. Install PHP 8.2+"; exit 1; }
command -v npm >/dev/null 2>&1 || { echo "❌ npm not found. Install Node.js 18+"; exit 1; }

echo "✅ Requirements check passed"
echo ""

# ========== Start MySQL (if not running) ==========
echo "📊 Checking MySQL status..."
if command -v mysqladmin >/dev/null 2>&1; then
    if mysqladmin ping -h 127.0.0.1 --silent 2>/dev/null; then
        echo "✅ MySQL is running"
    else
        echo "⚠️  MySQL is not running. Please start MySQL manually."
        exit 1
    fi
else
    echo "⚠️  mysqladmin not found, skipping MySQL check"
fi
echo ""

# ========== Stop previous instances (if any) ==========
echo "🧹 Cleaning previous instances..."
pkill -f "php artisan serve" 2>/dev/null || true
pkill -f "php artisan reverb:start" 2>/dev/null || true
pkill -f "npm run dev" 2>/dev/null || true
sleep 2
echo ""

# ========== Start Reverb WebSocket Server ==========
echo "🔌 Starting Laravel Reverb (WebSocket)..."
php artisan reverb:start --debug > storage/logs/reverb.log 2>&1 &
REVERB_PID=$!
echo "   ✅ Reverb started (PID: $REVERB_PID) on port 8080"
echo "   📄 Logs: storage/logs/reverb.log"
echo ""

# ========== Start Laravel Development Server ==========
echo "🌐 Starting Laravel Server..."
php artisan serve > storage/logs/laravel-server.log 2>&1 &
LARAVEL_PID=$!
echo "   ✅ Laravel started (PID: $LARAVEL_PID) on http://127.0.0.1:8000"
echo "   📄 Logs: storage/logs/laravel-server.log"
echo ""

# ========== Start NPM Dev Server (Vite) ==========
echo "⚡ Starting Vite (NPM)..."
npm run dev > storage/logs/vite.log 2>&1 &
VITE_PID=$!
echo "   ✅ Vite started (PID: $VITE_PID) on http://127.0.0.1:5173"
echo "   📄 Logs: storage/logs/vite.log"
echo ""

# ========== Summary ==========
echo "════════════════════════════════════════════════════"
echo "✅ All services started successfully!"
echo ""
echo "📍 URLs:"
echo "   🌐 Laravel App:        http://127.0.0.1:8000"
echo "   🔐 Filament Admin:     http://127.0.0.1:8000/admin"
echo "   🧪 WebSocket Test:     http://127.0.0.1:8000/test-realtime"
echo "   🔌 Reverb WebSocket:   ws://127.0.0.1:8080"
echo "   ⚡ Vite Dev Server:    http://127.0.0.1:5173"
echo ""
echo "🔑 Filament Login:"
echo "   Email: admin@bcare.local"
echo "   Pass:  Admin@123456"
echo ""
echo "📝 Logs:"
echo "   tail -f storage/logs/reverb.log"
echo "   tail -f storage/logs/laravel-server.log"
echo "   tail -f storage/logs/vite.log"
echo "   tail -f storage/logs/laravel.log"
echo ""
echo "🛑 To stop all services, run:"
echo "   ./stop-dev.sh"
echo "   OR manually kill PIDs: $LARAVEL_PID $REVERB_PID $VITE_PID"
echo "════════════════════════════════════════════════════"
echo ""

# ========== Save PIDs for stop script ==========
echo "$LARAVEL_PID" > storage/framework/.laravel-pid
echo "$REVERB_PID" > storage/framework/.reverb-pid
echo "$VITE_PID" > storage/framework/.vite-pid

# ========== Keep script running ==========
echo "💡 Press Ctrl+C to stop all services..."
trap 'echo ""; echo "🛑 Stopping all services..."; kill $LARAVEL_PID $REVERB_PID $VITE_PID 2>/dev/null; echo "✅ All services stopped"; exit 0' INT

wait
