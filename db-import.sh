#!/bin/bash

# ============================================================
# SMK TI BADUNG - Database Import Utility
# ============================================================

set -e

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

echo ""
echo "📊 SMK TI BADUNG - Database Import"
echo "===================================="
echo ""

# Check if MySQL is available
if ! command -v mysql &> /dev/null; then
    echo -e "${RED}❌ MySQL client not found!${NC}"
    echo ""
    echo "Install options:"
    echo "  • Homebrew: ${YELLOW}brew install mysql${NC}"
    echo "  • MAMP: Use ${YELLOW}/Applications/MAMP/Library/bin/mysql${NC}"
    echo ""
    exit 1
fi

# Database file selection
DB_FILE_MAC="database/berita_sekolah_mac.sql"
DB_FILE_WIN="database/berita_sekolah.sql"

if [ -f "$DB_FILE_MAC" ]; then
    DB_FILE="$DB_FILE_MAC"
    echo -e "${GREEN}✅ Found:${NC} $DB_FILE_MAC (macOS optimized)"
elif [ -f "$DB_FILE_WIN" ]; then
    DB_FILE="$DB_FILE_WIN"
    echo -e "${YELLOW}⚠️  Using:${NC} $DB_FILE_WIN (Windows version)"
else
    echo -e "${RED}❌ Database SQL file not found!${NC}"
    echo "   Expected: database/berita_sekolah_mac.sql"
    exit 1
fi

echo ""

# Default values
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_USER="root"
DB_PASS=""

# Detect MAMP
if [ -d "/Applications/MAMP" ]; then
    echo -e "${BLUE}🔍 MAMP detected!${NC}"
    echo "   Using MAMP defaults (port 8889, password: root)"
    DB_PORT="8889"
    DB_PASS="root"
    echo ""
fi

# Prompt for database configuration
echo "📝 Database Configuration:"
echo ""

read -p "Host [$DB_HOST]: " input_host
DB_HOST="${input_host:-$DB_HOST}"

read -p "Port [$DB_PORT]: " input_port
DB_PORT="${input_port:-$DB_PORT}"

read -p "Username [$DB_USER]: " input_user
DB_USER="${input_user:-$DB_USER}"

read -sp "Password [${DB_PASS:-empty}]: " input_pass
echo ""
DB_PASS="${input_pass:-$DB_PASS}"

echo ""
echo "===================================="
echo "📋 Import Summary:"
echo "===================================="
echo "  Host:     $DB_HOST"
echo "  Port:     $DB_PORT"
echo "  User:     $DB_USER"
echo "  Password: $([ -z "$DB_PASS" ] && echo "(empty)" || echo "***")"
echo "  File:     $DB_FILE"
echo "===================================="
echo ""

read -p "Proceed with import? (y/n) " -n 1 -r
echo ""

if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo "❌ Import cancelled"
    exit 0
fi

echo ""
echo "📊 Importing database..."
echo ""

# Build MySQL command
MYSQL_CMD="mysql -h $DB_HOST -P $DB_PORT -u $DB_USER"

if [ ! -z "$DB_PASS" ]; then
    MYSQL_CMD="$MYSQL_CMD -p$DB_PASS"
fi

# Execute import
if $MYSQL_CMD < "$DB_FILE"; then
    echo ""
    echo "===================================="
    echo -e "${GREEN}✅ Database imported successfully!${NC}"
    echo "===================================="
    echo ""
    echo "📋 Database Contents:"
    echo "  • Database: portal_berita_sekolah"
    echo "  • Users: 8 accounts (2 admin, 6 users)"
    echo "  • Categories: 5 categories"
    echo "  • News: 20 articles"
    echo "  • Comments: 15 comments"
    echo ""
    echo "🔑 Login Credentials:"
    echo "  Admin: ${GREEN}admin@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
    echo "  User:  ${GREEN}user@smktibadung.sch.id${NC} / ${GREEN}password${NC}"
    echo ""
    echo "📝 Next Steps:"
    echo "  1. Update .env with these database settings"
    echo "  2. Run: ${YELLOW}./start.sh${NC}"
    echo "  3. Visit: ${GREEN}http://localhost:8000${NC}"
    echo ""
else
    echo ""
    echo -e "${RED}❌ Database import failed!${NC}"
    echo ""
    echo "Common issues:"
    echo "  • Check MySQL is running"
    echo "  • Verify credentials"
    echo "  • Ensure database doesn't exist (or has permission to overwrite)"
    echo ""
    echo "For MAMP users:"
    echo "  • Make sure MAMP servers are started"
    echo "  • Default port is 8889"
    echo "  • Default password is 'root'"
    echo ""
    exit 1
fi

echo "===================================="
echo ""
