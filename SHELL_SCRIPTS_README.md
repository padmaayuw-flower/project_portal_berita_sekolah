# 🐚 Shell Scripts Guide - macOS & Linux

## 📋 Overview

Four shell scripts untuk memudahkan setup dan penggunaan aplikasi di macOS/Linux:

| Script | Purpose | When to Use |
|--------|---------|-------------|
| `install.sh` | Install dependencies & setup | **First time setup** |
| `db-import.sh` | Import database | After install |
| `start.sh` | Start dev servers | Every development session |
| `reset.sh` | Clear cache & rebuild | When something breaks |

---

## 🚀 Quick Start (3 Commands)

```bash
# 1. Make scripts executable (one time only)
chmod +x *.sh

# 2. Install application
./install.sh

# 3. Import database
./db-import.sh

# 4. Start servers
./start.sh
```

**That's it!** Visit: http://localhost:8000

---

## 📖 Detailed Guide

### 1️⃣ install.sh - Complete Installation

**What it does:**
- ✅ Checks prerequisites (PHP, Composer, Node, npm)
- ✅ Runs `composer install`
- ✅ Creates `.env` file from `.env.example`
- ✅ Generates app key
- ✅ Runs `npm install`
- ✅ Creates storage directories
- ✅ Creates storage symbolic link
- ✅ Clears all caches
- ✅ Builds frontend assets (`npm run build`)
- ✅ Sets file permissions

**Usage:**
```bash
./install.sh
```

**Output:**
```
🍎 SMK TI BADUNG - Portal Berita Installation
==============================================

📋 Checking prerequisites...
✅ Composer found: Composer version 2.6.5
✅ Node.js found: v20.9.0
✅ npm found: 10.1.0
✅ PHP found: PHP 8.2.12

✨ All prerequisites met!

==============================================
📦 Installing Dependencies
==============================================

📦 Installing PHP dependencies...
✅ Composer packages installed

📝 Creating .env file...
✅ Environment file created

📦 Installing Node.js dependencies...
✅ Node packages installed

🔗 Creating storage symbolic link...
✅ Storage setup complete

🧹 Clearing application cache...
✅ Cache cleared

🎨 Building frontend assets...
✅ Assets compiled

==============================================
✅ Installation Complete!
==============================================

📋 Next Steps:
1. Configure database in .env
2. Import database: ./db-import.sh
3. Start servers: ./start.sh
4. Visit: http://localhost:8000
```

**Time:** ~5-10 minutes (depending on internet speed)

**Requirements:**
- PHP 8.1+ installed
- Composer installed
- Node.js 18+ installed
- Internet connection

---

### 2️⃣ db-import.sh - Database Import

**What it does:**
- ✅ Checks MySQL client availability
- ✅ Auto-detects MAMP (adjusts port & password)
- ✅ Prompts for database credentials
- ✅ Shows import summary
- ✅ Imports database with error handling
- ✅ Displays success message with credentials

**Usage:**
```bash
./db-import.sh
```

**Interactive Prompts:**
```
📊 SMK TI BADUNG - Database Import
====================================

✅ Found: database/berita_sekolah_mac.sql (macOS optimized)

🔍 MAMP detected!
   Using MAMP defaults (port 8889, password: root)

📝 Database Configuration:

Host [127.0.0.1]: 
Port [8889]: 
Username [root]: 
Password [root]: 

====================================
📋 Import Summary:
====================================
  Host:     127.0.0.1
  Port:     8889
  User:     root
  Password: ***
  File:     database/berita_sekolah_mac.sql
====================================

Proceed with import? (y/n) y

📊 Importing database...

====================================
✅ Database imported successfully!
====================================

📋 Database Contents:
  • Database: portal_berita_sekolah
  • Users: 8 accounts
  • Categories: 5 categories
  • News: 20 articles
  • Comments: 15 comments

🔑 Login Credentials:
  Admin: admin@smktibadung.sch.id / password
  User:  user@smktibadung.sch.id / password
```

**MAMP Detection:**
- Auto-detects `/Applications/MAMP`
- Sets port to 8889
- Sets password to 'root'
- You can override manually

**Homebrew MySQL:**
- Uses default port 3306
- Usually no password
- Prompts for custom settings

**Time:** ~30 seconds

---

### 3️⃣ start.sh - Development Servers

**What it does:**
- ✅ Checks `.env` file exists
- ✅ Checks `vendor` directory exists
- ✅ Clears cache for fresh start
- ✅ Starts Laravel development server (background)
- ✅ Asks if you want Vite dev server
- ✅ Starts Vite HMR server (optional)
- ✅ Shows access URLs
- ✅ Handles Ctrl+C gracefully (stops all servers)

**Usage:**
```bash
./start.sh
```

**Output:**
```
🚀 SMK TI BADUNG - Starting Development Servers
================================================

🧹 Clearing cache...
✅ Cache cleared

🐘 Starting Laravel development server...
✅ Laravel server started (PID: 12345)

Start Vite dev server for hot reload? (y/n) y
⚡ Starting Vite dev server...
✅ Vite dev server started (PID: 12346)

================================================
✅ Servers Running!
================================================

🌐 Application:  http://localhost:8000
⚡ Vite HMR:      http://localhost:5173

📋 Useful Commands:
   Logs: tail -f /tmp/laravel.log
   Stop: Press Ctrl+C

🔑 Login Credentials:
   Admin: admin@smktibadung.sch.id / password
   User:  user@smktibadung.sch.id / password

================================================

Press Ctrl+C to stop all servers
```

**Vite Server:**
- **Yes (y):** Hot module replacement, instant updates
- **No (n):** Uses production build (slower updates)

**Stopping Servers:**
- Press `Ctrl+C` once
- Both Laravel and Vite will stop automatically
- Clean shutdown

**Logs:**
- Laravel: `/tmp/laravel.log`
- Vite: `/tmp/vite.log`

**Time:** ~5 seconds to start

---

### 4️⃣ reset.sh - Application Reset

**What it does:**
- ✅ Confirms action (destructive operation)
- ✅ Clears config cache
- ✅ Clears application cache
- ✅ Clears view cache
- ✅ Clears route cache
- ✅ Clears compiled classes
- ✅ Optimizes autoloader
- ✅ Rebuilds frontend assets

**Usage:**
```bash
./reset.sh
```

**Output:**
```
🔄 SMK TI BADUNG - Application Reset
=====================================

⚠️  WARNING: This will clear all caches and compiled files

Continue? (y/n) y

🧹 Clearing Laravel caches...
  • Config cache...
    ✅ Done
  • Application cache...
    ✅ Done
  • View cache...
    ✅ Done
  • Route cache...
    ✅ Done
  • Compiled classes...
    ✅ Done

📦 Optimizing autoloader...
✅ Done

🎨 Rebuilding frontend assets...
✅ Done

=====================================
✅ Application reset complete!
=====================================

📋 What was done:
  • All caches cleared
  • Compiled files removed
  • Autoloader optimized
  • Frontend assets rebuilt

🚀 You can now start the application:
   ./start.sh
```

**When to use:**
- Config changes not applying
- Views not updating
- Routes giving 404
- Something feels "stuck"
- After pulling updates from git
- Before deploying

**Time:** ~30-60 seconds

---

## 🔧 Troubleshooting

### Error: "Permission denied"

```bash
# Solution 1: Make executable
chmod +x *.sh

# Solution 2: Run with bash
bash install.sh
```

### Error: "command not found: php"

```bash
# Check if PHP installed
php --version

# If not found, install:
brew install php@8.2
```

### Error: "command not found: composer"

```bash
# Install Composer
brew install composer
```

### Error: "command not found: node"

```bash
# Install Node.js
brew install node@20
```

### Error: "MySQL connection refused"

```bash
# For Homebrew MySQL
brew services start mysql

# For MAMP
# Open MAMP app and click "Start Servers"
```

### Script hangs or freezes

```bash
# Press Ctrl+C to cancel
# Check error in output
# Fix issue and run again
```

---

## 💡 Pro Tips

### Tip 1: Create Aliases

Add to `~/.zshrc` or `~/.bashrc`:

```bash
alias portal-install="cd ~/Sites/portal_berita_sekolah && ./install.sh"
alias portal-start="cd ~/Sites/portal_berita_sekolah && ./start.sh"
alias portal-reset="cd ~/Sites/portal_berita_sekolah && ./reset.sh"
alias portal-db="cd ~/Sites/portal_berita_sekolah && ./db-import.sh"
```

Then use:
```bash
portal-start   # Instead of cd + ./start.sh
```

### Tip 2: Run in Background (tmux)

```bash
# Install tmux
brew install tmux

# Start tmux session
tmux new -s portal

# Run start script
./start.sh

# Detach: Ctrl+B then D
# Servers keep running!

# Reattach later
tmux attach -t portal
```

### Tip 3: Quick Development Loop

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev

# Terminal 3: Watch logs
tail -f storage/logs/laravel.log
```

### Tip 4: Update Database

```bash
# Backup first
./db-backup.sh  # Create this if needed

# Import fresh data
./db-import.sh

# Reset application
./reset.sh
```

---

## 📊 Script Comparison

| Feature | install.sh | db-import.sh | start.sh | reset.sh |
|---------|-----------|--------------|----------|----------|
| First time setup | ✅ | ❌ | ❌ | ❌ |
| Prerequisites check | ✅ | ✅ | ✅ | ❌ |
| Install dependencies | ✅ | ❌ | ❌ | ❌ |
| Setup .env | ✅ | ❌ | ❌ | ❌ |
| Import database | ❌ | ✅ | ❌ | ❌ |
| Start servers | ❌ | ❌ | ✅ | ❌ |
| Clear cache | ✅ | ❌ | ✅ | ✅ |
| Build assets | ✅ | ❌ | ❌ | ✅ |
| Interactive | ❌ | ✅ | ✅ | ✅ |
| Can run multiple times | ⚠️ | ✅ | ✅ | ✅ |

---

## 🎯 Recommended Workflow

### Initial Setup (One Time)
```bash
1. chmod +x *.sh
2. ./install.sh
3. Configure .env
4. ./db-import.sh
```

### Daily Development
```bash
1. ./start.sh
2. Code your changes
3. Press Ctrl+C when done
```

### When Something Breaks
```bash
1. Press Ctrl+C (stop servers)
2. ./reset.sh
3. ./start.sh
```

### After Git Pull
```bash
1. composer install  # If composer.lock changed
2. npm install       # If package-lock.json changed
3. ./reset.sh        # Clear caches
4. ./start.sh
```

---

## ✅ Checklist

Before using scripts:

- [ ] macOS or Linux system
- [ ] PHP 8.1+ installed
- [ ] Composer installed
- [ ] Node.js 18+ installed
- [ ] MySQL installed (Homebrew or MAMP)
- [ ] Terminal access
- [ ] Internet connection (for first install)

After running `install.sh`:

- [ ] No errors in output
- [ ] `.env` file exists
- [ ] `vendor/` directory exists
- [ ] `node_modules/` directory exists
- [ ] `public/build/` directory exists

After running `db-import.sh`:

- [ ] Database `portal_berita_sekolah` exists
- [ ] Tables created (users, categories, news, comments)
- [ ] Data imported (8 users, 5 categories, 20 news, 15 comments)

After running `start.sh`:

- [ ] No errors in output
- [ ] Laravel server running (PID shown)
- [ ] Can access http://localhost:8000
- [ ] Homepage loads with articles

---

## 🆘 Get Help

### Check Logs
```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Server output
cat /tmp/laravel.log
cat /tmp/vite.log
```

### Verify Setup
```bash
# Check PHP
php --version
php -m  # Check extensions

# Check Composer
composer --version

# Check Node
node --version
npm --version

# Check MySQL
mysql --version
```

### Test Database Connection
```bash
# Try to connect
mysql -h 127.0.0.1 -u root -p

# If success, type:
SHOW DATABASES;
USE portal_berita_sekolah;
SHOW TABLES;
```

---

## 📚 Additional Resources

- **Laravel Docs:** https://laravel.com/docs
- **Composer:** https://getcomposer.org
- **Node.js:** https://nodejs.org
- **MAMP:** https://www.mamp.info
- **Homebrew:** https://brew.sh

---

**🍎 Happy Coding on macOS!** 🚀✨
