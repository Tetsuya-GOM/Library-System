# Library System - Project Setup Guide

## Requirements
- PHP 8.2 or higher
- Composer
- MySQL Database
- Node.js & NPM
- Git

## Quick Setup (5 minutes)

### 1. Clone and Install Dependencies
```bash
git clone <repository-url>
cd library-system
composer install
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE library_system;

# Configure .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=your_password

# Run migrations and seed data
php artisan migrate
php artisan db:seed
```

### 4. Start Development Server
```bash
# Start all services (server, queue, logs, vite)
npm run dev

# Or start individually:
php artisan serve
php artisan queue:work
npm run dev
```

### 5. Access the Application
- URL: http://localhost:8000
- Admin Login: admin@library.com / password

## Detailed Setup Instructions

### Step 1: System Requirements Verification
```bash
# Check PHP version
php --version

# Check Composer
composer --version

# Check Node.js
node --version
npm --version
```

### Step 2: Project Installation
```bash
# Clone the repository
git clone <your-repository-url>
cd library-system

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Database Configuration

#### MySQL Setup:
```sql
-- Create database
CREATE DATABASE library_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (optional)
CREATE USER 'library_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON library_system.* TO 'library_user'@'localhost';
FLUSH PRIVILEGES;
```

#### Environment Configuration (.env):
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

# Queue (required for email functionality)
QUEUE_CONNECTION=database

# Mail (development - logs emails)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=library@example.com
MAIL_FROM_NAME="Library System"

# Application
APP_NAME="Library System"
APP_ENV=local
APP_KEY=base64:your_generated_key
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Step 4: Database Migration and Seeding
```bash
# Run database migrations
php artisan migrate

# Seed sample data
php artisan db:seed

# Or run both at once
php artisan migrate:fresh --seed
```

### Step 5: Build Assets
```bash
# Compile frontend assets
npm run build

# Or watch for changes during development
npm run dev
```

### Step 6: Start Application Services

#### Option A: Using Development Script (Recommended)
```bash
npm run dev
```
This starts:
- Laravel development server
- Queue worker (for email processing)
- Log monitoring
- Vite asset compilation

#### Option B: Manual Start
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:work

# Terminal 3: Asset compilation
npm run dev
```

## Testing the System

### 1. Verify Installation
- Visit http://localhost:8000
- Login with: admin@library.com / password
- Verify dashboard loads with statistics

### 2. Test Observer Functionality
1. Navigate to Books → Create a new book
2. Navigate to Members → Create a new member  
3. Navigate to Borrowings → Create new borrowing
4. Verify book's available copies decreased
5. Check queue jobs table: `php artisan tinker` → `DB::table('jobs')->count();`

### 3. Test Email Queue
```bash
# Process queue jobs
php artisan queue:work

# Check logs for email (development mode)
tail -f storage/logs/laravel.log
```

### 4. Test PDF Generation
1. Navigate to Reports section
2. Click "Active Borrowings Report"
3. Verify PDF downloads correctly
4. Test other PDF reports

## Production Deployment

### 1. Server Requirements
- PHP 8.2+ with required extensions
- MySQL 5.7+ or 8.0+
- Web server (Apache/Nginx)
- Composer
- Node.js (for asset building)

### 2. Production Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Production database
DB_DATABASE=library_production
DB_USERNAME=library_user
DB_PASSWORD=secure_password

# Production mail settings
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=app-specific-password
MAIL_ENCRYPTION=tls
```

### 3. Production Setup Commands
```bash
# Install dependencies
composer install --optimize-autoloader --no-dev
npm ci --only=production

# Build assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set up queue worker (using Supervisor)
sudo apt-get install supervisor
# Configure supervisor to run queue worker persistently
```

### 4. Supervisor Configuration
```ini
# /etc/supervisor/conf.d/library-queue-worker.conf
[program:library-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/queue-worker.log
stopwaitsecs=3600
```

## Troubleshooting

### Common Issues

#### 1. Migration Errors
```bash
# Reset and re-run migrations
php artisan migrate:reset
php artisan migrate
```

#### 2. Queue Not Working
```bash
# Check queue connection
php artisan queue:failed

# Restart queue worker
php artisan queue:restart
php artisan queue:work
```

#### 3. PDF Generation Issues
```bash
# Clear cache
php artisan cache:clear
php artisan view:clear

# Reinstall PDF package
composer require spatie/laravel-pdf
```

#### 4. Asset Compilation Issues
```bash
# Clear and rebuild
rm -rf node_modules
npm install
npm run build
```

## Verification Checklist

- [ ] Application loads without errors
- [ ] Dashboard displays statistics
- [ ] Can create, read, update, delete books
- [ ] Can create, read, update, delete members
- [ ] Can create borrowing transactions
- [ ] Observer updates book availability
- [ ] Email jobs are queued and processed
- [ ] PDF reports generate correctly
- [ ] Authentication works properly
- [ ] All navigation links work

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review Laravel documentation
3. Verify all requirements are met
4. Check log files in `storage/logs/`

## Project Features Summary

✅ **User Authentication** - Laravel Breeze implementation
✅ **Dashboard** - System statistics and recent activity  
✅ **Books Module** - Complete CRUD with availability tracking
✅ **Members Module** - Member management with borrowing history
✅ **Borrowings Module** - Transaction processing with fine calculation
✅ **Reports Module** - Multiple PDF reports using spatie/laravel-pdf
✅ **Laravel Observer** - Automatic book availability updates
✅ **Email System** - Confirmation emails via Laravel Mail
✅ **Queue System** - Background email processing
✅ **PDF Generation** - Professional reports with dompdf

All requirements for the IPT 2 Semi-Final Project are fully implemented and functional.
