# Library System - Technical Documentation

## Project Overview
This Library Management System is built with Laravel 12 and implements all required features for the IPT 2 Semi-Final Project. The system manages book lending operations, member information, and provides comprehensive reporting capabilities.

## Technology Stack
- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: Blade Templates with Tailwind CSS
- **PDF Generation**: spatie/laravel-pdf with dompdf driver
- **Email**: Laravel Mail
- **Queue System**: Laravel Queue with Database Driver

## Required Laravel Features Implementation

### 1. Laravel Observer Implementation

**File**: `app/Observers/BorrowingObserver.php`

The `BorrowingObserver` automatically performs system actions when borrowing records are created or updated:

- **On Creation**: 
  - Decreases book's available copies
  - Dispatches email confirmation job to queue
  
- **On Update** (when book is returned):
  - Increases book's available copies
  - Calculates and applies fines for overdue books ($1 per day)

**Registration**: Observer is registered in `app/Providers/AppServiceProvider.php`
```php
Borrowing::observe(BorrowingObserver::class);
```

### 2. Email Functionality

**Mail Class**: `app/Mail/BorrowingConfirmation.php`
- Sends borrowing confirmation emails to members
- Uses Blade template for professional HTML email formatting

**Email Template**: `resources/views/emails/borrowing-confirmation.blade.php`
- Professional design with borrowing details
- Includes due date and return instructions
- Responsive HTML email layout

### 3. Queue and Worker Implementation

**Job Class**: `app/Jobs/SendBorrowingConfirmationEmail.php`
- Implements `ShouldQueue` interface
- Handles email sending in background
- Prevents blocking main application flow

**Queue Configuration**:
- Driver: Database (configured in `.env`)
- Queue worker can be started with: `php artisan queue:work`
- Development script includes queue worker: `npm run dev`

### 4. PDF Generation

**Controller**: `app/Http/Controllers/ReportController.php`

**Available PDF Reports**:
- **Active Borrowings Report**: Lists all current borrowings with overdue status
- **Books Inventory Report**: Complete catalog with availability status
- **Borrowing Slip**: Individual receipt for each borrowing transaction

**PDF Templates**:
- `resources/views/reports/borrowings-pdf.blade.php`
- `resources/views/reports/books-pdf.blade.php`
- `resources/views/reports/borrowing-slip-pdf.blade.php`

All PDFs use spatie/laravel-pdf with dompdf driver as required.

## System Modules

### 1. Authentication Module
- Laravel Breeze authentication
- User registration and login
- Password reset functionality
- Protected routes with middleware

### 2. Dashboard Module
- System statistics display
- Recent borrowings overview
- Real-time overdue tracking
- Quick navigation to all modules

### 3. Books Management Module
- CRUD operations for books
- Track total and available copies
- Search and filter capabilities
- ISBN and genre categorization

### 4. Members Management Module
- CRUD operations for members
- Contact information management
- Membership date tracking
- Borrowing history per member

### 5. Borrowings Module (Transaction Module)
- Create new borrowing transactions
- Return book processing
- Automatic fine calculation
- Status tracking (borrowed/returned)

### 6. Reports Module
- Multiple PDF report generation
- Export capabilities
- Real-time data filtering
- Professional report layouts

## Database Schema

### Tables:
- `users` - Authentication and system users
- `books` - Book catalog with availability tracking
- `members` - Library member information
- `borrowings` - Transaction records with fine tracking
- `jobs` - Queue job storage
- `failed_jobs` - Failed queue job tracking

### Key Relationships:
- Books → Borrowings (One-to-Many)
- Members → Borrowings (One-to-Many)
- Users → Borrowings (One-to-Many)

## Queue Worker Setup

### Development Environment:
```bash
# Start queue worker
php artisan queue:work

# Or use the included development script
npm run dev
```

### Production Environment:
```bash
# Install supervisor for persistent queue processing
sudo apt-get install supervisor

# Configure supervisor to run queue worker continuously
```

## Email Configuration

### Development (.env):
```env
MAIL_MAILER=log
QUEUE_CONNECTION=database
```

### Production (.env):
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
QUEUE_CONNECTION=database
```

## Testing the System

### 1. Observer Testing:
1. Create a new borrowing record
2. Verify book available copies decrease
3. Check queue jobs table for email job
4. Process queue: `php artisan queue:work`
5. Verify email is sent (check logs or email)

### 2. Email Testing:
1. Configure mail settings in `.env`
2. Create borrowing transaction
3. Process queue job
4. Verify email delivery

### 3. Queue Testing:
1. Create borrowing transaction
2. Check `jobs` table for pending job
3. Run queue worker
4. Verify job is processed and removed

### 4. PDF Testing:
1. Navigate to Reports section
2. Generate each PDF report
3. Verify PDF downloads correctly
4. Check PDF formatting and content

## Security Features
- Authentication required for all system functions
- CSRF protection on all forms
- Input validation and sanitization
- SQL injection prevention via Eloquent ORM
- Secure file handling for PDF generation

## Performance Optimizations
- Queue system prevents email sending delays
- Database indexes on foreign keys
- Efficient query relationships
- Lazy loading for large datasets
- PDF generation on-demand

## Deployment Notes
1. Configure production database
2. Set up mail service provider
3. Configure queue worker (Supervisor recommended)
4. Set up file permissions for storage
5. Run database migrations and seeders
6. Configure web server (Apache/Nginx)

## Future Enhancements
- Book reservation system
- Fine payment integration
- Member portal for self-service
- Advanced reporting with charts
- SMS notifications for due dates
- Barcode scanning integration
