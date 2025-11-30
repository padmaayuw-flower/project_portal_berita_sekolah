#!/bin/bash

# SMK TI Bali Global - Portal Berita Deployment Script
# This script automates the deployment process for production

set -e  # Exit on any error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Logging function
log() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if required commands exist
check_requirements() {
    log "Checking requirements..."
    
    commands=("php" "composer" "npm" "git")
    for cmd in "${commands[@]}"; do
        if ! command -v $cmd &> /dev/null; then
            error "$cmd is not installed or not in PATH"
            exit 1
        fi
    done
    
    success "All requirements met"
}

# Backup current deployment
backup_current() {
    log "Creating backup of current deployment..."
    
    if [ -d "public" ]; then
        BACKUP_DIR="backups/$(date +%Y%m%d_%H%M%S)"
        mkdir -p "$BACKUP_DIR"
        
        # Backup important files
        cp -r public "$BACKUP_DIR/"
        cp -r storage "$BACKUP_DIR/"
        cp .env "$BACKUP_DIR/"
        
        success "Backup created: $BACKUP_DIR"
    else
        warning "No existing deployment found, skipping backup"
    fi
}

# Update code from repository
update_code() {
    log "Updating code from repository..."
    
    # Stash any local changes
    git stash
    
    # Pull latest changes
    git pull origin main
    
    success "Code updated successfully"
}

# Install dependencies
install_dependencies() {
    log "Installing dependencies..."
    
    # Install PHP dependencies
    composer install --no-dev --optimize-autoloader
    
    # Install Node dependencies
    npm ci
    
    success "Dependencies installed"
}

# Build assets
build_assets() {
    log "Building assets..."
    
    # Build for production
    npm run build
    
    # Generate sitemap
    php artisan sitemap:generate
    
    success "Assets built successfully"
}

# Run database migrations
run_migrations() {
    log "Running database migrations..."
    
    php artisan migrate --force
    
    success "Migrations completed"
}

# Clear and cache configurations
optimize_application() {
    log "Optimizing application..."
    
    # Clear caches
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    
    # Cache configurations
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    # Optimize autoloader
    composer dump-autoload --optimize
    
    success "Application optimized"
}

# Set correct permissions
set_permissions() {
    log "Setting correct permissions..."
    
    # Storage permissions
    chmod -R 775 storage bootstrap/cache
    
    # Set ownership (adjust as needed)
    # chown -R www-data:www-data storage bootstrap/cache
    
    success "Permissions set"
}

# Health check
health_check() {
    log "Performing health check..."
    
    # Check if application is responding
    if curl -f -s http://localhost > /dev/null; then
        success "Application is responding"
    else
        error "Application is not responding"
        return 1
    fi
    
    # Check critical files
    critical_files=("public/index.php" ".env" "public/css/app.css" "public/js/app.js")
    for file in "${critical_files[@]}"; do
        if [ ! -f "$file" ]; then
            error "Critical file missing: $file"
            return 1
        fi
    done
    
    success "Health check passed"
}

# Cleanup old backups
cleanup_backups() {
    log "Cleaning up old backups..."
    
    # Keep only last 5 backups
    find backups/ -maxdepth 1 -type d -name "20*" | sort -r | tail -n +6 | xargs rm -rf
    
    success "Old backups cleaned up"
}

# Send notification (placeholder)
send_notification() {
    log "Sending deployment notification..."
    
    # Add your notification logic here (Slack, email, etc.)
    # curl -X POST -H 'Content-type: application/json' \
    #   --data '{"text":"Deployment completed successfully"}' \
    #   YOUR_SLACK_WEBHOOK_URL
    
    success "Notification sent"
}

# Main deployment process
main() {
    log "Starting deployment process..."
    
    # Create backups directory if it doesn't exist
    mkdir -p backups
    
    # Run deployment steps
    check_requirements
    backup_current
    update_code
    install_dependencies
    build_assets
    run_migrations
    optimize_application
    set_permissions
    health_check
    cleanup_backups
    send_notification
    
    success "Deployment completed successfully!"
    log "Application is now live and optimized"
}

# Rollback function
rollback() {
    log "Starting rollback process..."
    
    if [ -z "$1" ]; then
        error "Please provide backup directory: ./deploy.sh rollback backup_directory"
        exit 1
    fi
    
    BACKUP_DIR="$1"
    
    if [ ! -d "$BACKUP_DIR" ]; then
        error "Backup directory not found: $BACKUP_DIR"
        exit 1
    fi
    
    # Restore files
    cp -r "$BACKUP_DIR/public" ./
    cp -r "$BACKUP_DIR/storage" ./
    cp "$BACKUP_DIR/.env" ./
    
    # Clear caches
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    
    success "Rollback completed from $BACKUP_DIR"
}

# Handle command line arguments
case "$1" in
    "rollback")
        rollback "$2"
        ;;
    "health")
        health_check
        ;;
    *)
        main
        ;;
esac
