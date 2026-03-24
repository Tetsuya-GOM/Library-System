<?php

namespace App\Providers;

use App\Models\Borrowing;
use App\Observers\BorrowingObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register the BorrowingObserver
        Borrowing::observe(BorrowingObserver::class);
    }
}
