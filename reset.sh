#!/bin/bash

# ============================================================
# SMK TI BADUNG - Application Reset Utility
# ============================================================

set -e

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo ""
echo "🔄 SMK TI BADUNG - Application Reset"
echo "====================================="
echo ""

# Warning
echo -e "${YELLOW}⚠️  WARNING: This will clear all caches and compiled files${NC}"
echo ""
read -p "Continue? (y/n) " -n 1 -r
echo ""

if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo "❌ Reset cancelled"
    exit 0
fi

echo ""
echo "🧹 Clearing Laravel caches..."

# Clear config cache
echo "  • Config cache..."
php artisan config:clear
echo -e "    ${GREEN}✅ Done${NC}"

# Clear application cache
echo "  • Application cache..."
php artisan cache:clear
echo -e "    ${GREEN}✅ Done${NC}"

# Clear view cache
echo "  • View cache..."
php artisan view:clear
echo -e "    ${GREEN}✅ Done${NC}"

# Clear route cache
echo "  • Route cache..."
php artisan route:clear
echo -e "    ${GREEN}✅ Done${NC}"

# Clear compiled classes
echo "  • Compiled classes..."
php artisan clear-compiled
echo -e "    ${GREEN}✅ Done${NC}"

echo ""
echo "📦 Optimizing autoloader..."
composer dump-autoload
echo -e "${GREEN}✅ Done${NC}"

echo ""
echo "🎨 Rebuilding frontend assets..."
npm run build
echo -e "${GREEN}✅ Done${NC}"

echo ""
echo "====================================="
echo -e "${GREEN}✅ Application reset complete!${NC}"
echo "====================================="
echo ""
echo "📋 What was done:"
echo "  • All caches cleared"
echo "  • Compiled files removed"
echo "  • Autoloader optimized"
echo "  • Frontend assets rebuilt"
echo ""
echo "🚀 You can now start the application:"
echo "   ${YELLOW}./start.sh${NC}"
echo ""
