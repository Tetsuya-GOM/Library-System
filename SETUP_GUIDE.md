# Library System — Complete Setup Guide & Technical Documentation

---

## Project Structure

```
library-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── BookController.php
│   │   ├── MemberController.php
│   │   ├── BorrowingController.php
│   │   └── ReportController.php
│   ├── Jobs/
│   │   └── SendBorrowingConfirmationEmail.php   ← Queue Job
│   ├── Mail/
│   │   └── BorrowingConfirmation.php            ← Mailable
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Member.php
│   │   └── Borrowing.php
│   ├── Observers/
│   │   └── BorrowingObserver.php                ← Observer
│   └── Providers/
│       └── AppServiceProvider.php               ← Registers Observer
├── database/migrations/
│   ├── ..._create_books_table.php
│   ├── ..._create_members_table.php
│   └── ..._create_borrowings_table.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard/index.blade.php
│   ├── books/{index,create,edit,show}.blade.php
│   ├── members/{index,create,edit,show}.blade.php
│   ├── borrowings/{index,create}.blade.php
│   ├── reports/{index,borrowings-pdf,books-pdf,borrowing-slip-pdf}.blade.php
│   └── emails/borrowing-confirmation.blade.php
└── routes/web.php
```

---

## Step-by-Step Installation

### 1. Create Laravel Project
```bash
composer create-project laravel/laravel library-system
cd library-system
```

### 2. Install Laravel Breeze (Authentication)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

### 3. Install spatie/laravel-pdf
```bash
composer require spatie/laravel-pdf
```

### 4. Configure .env
```env
APP_NAME="Library System"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="library@example.com"
MAIL_FROM_NAME="Library System"

QUEUE_CONNECTION=database
```
> For email testing, use Mailtrap (https://mailtrap.io) — free and easy.

### 5. Create Database
```sql
CREATE DATABASE library_db;
```

### 6. Copy All Project Files
Copy all the provided files into their respective paths in the project.

### 7. Run Migrations
```bash
php artisan migrate
```

### 8. Set Up Queue Table
```bash
php artisan queue:table
php artisan migrate
```

### 9. Start the Application
Open **three separate terminals**:

**Terminal 1 — Laravel server:**
```bash
php artisan serve
```

**Terminal 2 — Queue worker (processes background emails):**
```bash
php artisan queue:work
```

**Terminal 3 — Vite assets (during development):**
```bash
npm run dev
```

Then open: http://localhost:8000

---

## How the 4 Required Laravel Features Work

---

### 1. Observer (`app/Observers/BorrowingObserver.php`)

The `BorrowingObserver` is registered in `AppServiceProvider` and automatically fires on Borrowing model events:

**`created()`** — triggered when a new borrowing is saved:
- Calls `$borrowing->book->decrement('available_copies')` to reduce available stock
- Dispatches `SendBorrowingConfirmationEmail` job to the queue

**`updated()`** — triggered when a borrowing is updated:
- Checks if `status` was changed to `'returned'`
- If yes, calls `$borrowing->book->increment('available_copies')` to restore stock

Registration in `AppServiceProvider::boot()`:
```php
Borrowing::observe(BorrowingObserver::class);
```

---

### 2. Email (`app/Mail/BorrowingConfirmation.php`)

A `Mailable` class that renders `resources/views/emails/borrowing-confirmation.blade.php`.

It receives the `$borrowing` model (with related book and member) and generates a styled HTML email containing:
- Member name, book title, author
- Borrowed at, due date, slip number

---

### 3. Queues and Workers (`app/Jobs/SendBorrowingConfirmationEmail.php`)

Implements `ShouldQueue` — Laravel automatically pushes this job to the `database` queue instead of executing it immediately.

The job's `handle()` method runs `Mail::to(...)->send(...)` in the background.

To process the queue:
```bash
php artisan queue:work
```

This ensures email sending does not slow down the HTTP response.

---

### 4. PDF Generation (`app/Http/Controllers/ReportController.php`)

Uses `spatie/laravel-pdf` with the `dompdf` driver to generate three PDFs:

| PDF | Route | Description |
|-----|-------|-------------|
| Active Borrowings Report | `GET /reports/borrowings` | All currently borrowed books |
| Books Inventory Report | `GET /reports/books` | Full catalog with availability |
| Borrowing Slip | `GET /reports/slip/{id}` | Individual receipt per borrowing |

Example usage:
```php
return Pdf::view('reports.borrowings-pdf', compact('borrowings'))
    ->name('active-borrowings-report.pdf')
    ->download();
```

---

## Modules Summary

| Module | Routes | Description |
|--------|--------|-------------|
| Dashboard | `/dashboard` | Stats overview + recent borrowings |
| Books | `/books` | Full CRUD for book catalog |
| Members | `/members` | Full CRUD for library members |
| Borrowings | `/borrowings` | Transaction: borrow + return books |
| Reports | `/reports` | Download PDF reports |
