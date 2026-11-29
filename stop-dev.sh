#!/bin/bash
# =====================================================
# 🛑 Insurance Project - Development Stop Script
# =====================================================
# يوقف جميع خدمات التطوير المحلي
# =====================================================

set -e

echo "🛑 Stopping Insurance Project Development Services..."
echo ""

# ========== Read PIDs from files ==========
if [ -f storage/framework/.laravel-pid ]; then
    LARAVEL_PID=$(cat storage/framework/.laravel-pid)
    echo "🔴 Stopping Laravel Server (PID: $LARAVEL_PID)..."
    kill $LARAVEL_PID 2>/dev/null || echo "   ⚠️  Process not found"
    rm -f storage/framework/.laravel-pid
fi

if [ -f storage/framework/.reverb-pid ]; then
    REVERB_PID=$(cat storage/framework/.reverb-pid)
    echo "🔴 Stopping Reverb WebSocket (PID: $REVERB_PID)..."
    kill $REVERB_PID 2>/dev/null || echo "   ⚠️  Process not found"
    rm -f storage/framework/.reverb-pid
fi

if [ -f storage/framework/.vite-pid ]; then
    VITE_PID=$(cat storage/framework/.vite-pid)
    echo "🔴 Stopping Vite Dev Server (PID: $VITE_PID)..."
    kill $VITE_PID 2>/dev/null || echo "   ⚠️  Process not found"
    rm -f storage/framework/.vite-pid
fi

# ========== Force kill any remaining processes ==========
echo ""
echo "🧹 Cleaning any remaining processes..."
pkill -f "php artisan serve" 2>/dev/null || true
pkill -f "php artisan reverb:start" 2>/dev/null || true
pkill -f "npm run dev" 2>/dev/null || true

echo ""
echo "✅ All development services stopped successfully"
