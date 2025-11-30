#!/bin/bash

# ============================================================
# SMK TI BADUNG - macOS/Linux Installation Script
# ============================================================

set -e

echo ""
echo "🍎 SMK TI BADUNG - Portal Berita Installation"
echo "=============================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check prerequisites
echo "📋 Checking prerequisites..."
echo ""

# Check Composer
if ! command -v composer &> /dev/null; then
    echo -e "${RED}❌ Composer not found!${NC}"
    echo "   Install: brew install composer"
    echo ""
    exit 1
fi
echo -e "${GREEN}✅ Composer found:${NC} $(composer --version | head -n1)"

# Check Node.js
if ! command -v node &> /dev/null; then
    echo -e "${RED}❌ Node.js not found!${NC}"
    echo "   Install: brew install node@20"
    echo ""
    exit 1
fi
echo -e "${GREEN}✅ Node.js found:${NC} $(node --version)"

# Check npm
if ! command -v npm &> /dev/null; then
    echo -e "${RED}❌ npm not found!${NC}"
    echo "   Install with Node.js"
    echo ""
    exit 1
fi
echo -e "${GREEN}✅ npm found:${NC} $(npm --version)"

# Check PHP
if ! command -v php &> /dev/null; then
    echo -e "${RED}❌ PHP not found!${NC}"
    echo "   Install: brew install php@8.2"
    echo ""
    exit 1
fi
echo -e "${GREEN}✅ PHP found:${NC} $(php --version | head -n1)"

echo ""
echo "✨ All prerequisites met!"
echo ""
echo "=============================================="
echo "📦 Installing Dependencies"
echo "=============================================="
echo ""

# Install Composer dependencies
echo "📦 Installing PHP dependencies..."
composer install --optimize-autoloader

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Composer install failed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Composer packages installed${NC}"
echo ""

# Setup environment file
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
    
    # Generate app key
    php artisan key:generate
    
    echo -e "${GREEN}✅ Environment file created${NC}"
    echo ""
    echo -e "${YELLOW}⚠️  Please configure database settings in .env${NC}"
    echo ""
else
    echo -e "${YELLOW}⚠️  .env file already exists, skipping...${NC}"
    echo ""
fi

# Install Node dependencies
echo "📦 Installing Node.js dependencies..."
npm install

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ npm install failed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Node packages installed${NC}"
echo ""

# Create storage directories if not exist
echo "📁 Setting up storage directories..."
mkdir -p storage/app/public
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs

# Create storage link
echo "🔗 Creating storage symbolic link..."
php artisan storage:link 2>/dev/null || echo "Storage link already exists"
echo -e "${GREEN}✅ Storage setup complete${NC}"
echo ""

# Clear caches
echo "🧹 Clearing application cache..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo -e "${GREEN}✅ Cache cleared${NC}"
echo ""

# Build frontend assets
echo "🎨 Building frontend assets..."
npm run build

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Asset build failed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Assets compiled${NC}"
echo ""

# Set permissions
echo "🔒 Setting file permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache
echo -e "${GREEN}✅ Permissions set${NC}"
echo ""

echo "=============================================="
echo "✅ Installation Complete!"
echo "=============================================="
echo ""
echo "📋 Next Steps:"
echo ""
echo "1. Configure database in .env file:"
echo "   ${YELLOW}nano .env${NC}"
echo ""
echo "2. Import database:"
echo "   ${YELLOW}./db-import.sh${NC}"
echo "   or manually:"
echo "   ${YELLOW}mysql -u root -p < database/berita_sekolah_mac.sql${NC}"
echo ""
echo "3. Start the application:"
echo "   ${YELLOW}./start.sh${NC}"
echo "   or manually:"
echo "   ${YELLOW}php artisan serve${NC}"
echo ""
echo "4. Visit your application:"
echo "   ${GREEN}http://localhost:8000${NC}"
echo ""
echo "5. Login credentials:"
echo "   Admin: ${GREEN}admin@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
echo "   User:  ${GREEN}user@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
echo ""
echo "=============================================="
echo ""
