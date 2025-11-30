#!/bin/bash

# ============================================================
# SMK TI BADUNG - Development Server Starter
# ============================================================

set -e

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

clear

echo ""
echo "🚀 SMK TI BADUNG - Starting Development Servers"
echo "================================================"
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${RED}❌ .env file not found!${NC}"
    echo "   Run: ${YELLOW}./install.sh${NC} first"
    echo ""
    exit 1
fi

# Check if vendor directory exists
if [ ! -d "vendor" ]; then
    echo -e "${RED}❌ Vendor directory not found!${NC}"
    echo "   Run: ${YELLOW}./install.sh${NC} first"
    echo ""
    exit 1
fi

# Function to cleanup on exit
cleanup() {
    echo ""
    echo "🛑 Stopping servers..."
    
    if [ ! -z "$LARAVEL_PID" ] && kill -0 $LARAVEL_PID 2>/dev/null; then
        kill $LARAVEL_PID
    fi
    
    if [ ! -z "$VITE_PID" ] && kill -0 $VITE_PID 2>/dev/null; then
        kill $VITE_PID
    fi
    
    echo "✅ Servers stopped"
    echo ""
    exit 0
}

# Trap Ctrl+C and cleanup
trap cleanup INT TERM

# Clear cache for fresh start
echo "🧹 Clearing cache..."
php artisan config:clear > /dev/null 2>&1
php artisan route:clear > /dev/null 2>&1
php artisan view:clear > /dev/null 2>&1
echo -e "${GREEN}✅ Cache cleared${NC}"
echo ""

# Start Laravel server
echo "🐘 Starting Laravel development server..."
php artisan serve > /tmp/laravel.log 2>&1 &
LARAVEL_PID=$!

# Wait for Laravel to start
sleep 2

# Check if Laravel started successfully
if ! kill -0 $LARAVEL_PID 2>/dev/null; then
    echo -e "${RED}❌ Laravel server failed to start!${NC}"
    echo "   Check logs: cat /tmp/laravel.log"
    exit 1
fi

echo -e "${GREEN}✅ Laravel server started${NC} (PID: $LARAVEL_PID)"
echo ""

# Ask if user wants Vite dev server
echo -e "${BLUE}Start Vite dev server for hot reload?${NC} (y/n)"
read -r -n 1 -t 5 VITE_CHOICE || VITE_CHOICE="y"
echo ""

if [[ $VITE_CHOICE =~ ^[Yy]$ ]]; then
    echo "⚡ Starting Vite dev server..."
    npm run dev > /tmp/vite.log 2>&1 &
    VITE_PID=$!
    
    # Wait for Vite to start
    sleep 3
    
    # Check if Vite started successfully
    if ! kill -0 $VITE_PID 2>/dev/null; then
        echo -e "${YELLOW}⚠️  Vite dev server failed to start${NC}"
        echo "   Assets will use production build"
    else
        echo -e "${GREEN}✅ Vite dev server started${NC} (PID: $VITE_PID)"
    fi
else
    echo -e "${YELLOW}⚠️  Skipping Vite dev server${NC}"
    echo "   Using production assets"
fi

echo ""
echo "================================================"
echo "✅ Servers Running!"
echo "================================================"
echo ""
echo "🌐 Application:  ${GREEN}http://localhost:8000${NC}"

if [ ! -z "$VITE_PID" ] && kill -0 $VITE_PID 2>/dev/null; then
    echo "⚡ Vite HMR:      ${GREEN}http://localhost:5173${NC}"
fi

echo ""
echo "📋 Useful Commands:"
echo "   Logs: tail -f /tmp/laravel.log"
echo "   Stop: Press ${RED}Ctrl+C${NC}"
echo ""
echo "🔑 Login Credentials:"
echo "   Admin: ${GREEN}admin@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
echo "   User:  ${GREEN}user@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
echo ""
echo "================================================"
echo ""
echo -e "${YELLOW}Press Ctrl+C to stop all servers${NC}"
echo ""

# Wait for processes
wait
