<?php

namespace App\Observers;

use App\Models\Borrowing;
use App\Jobs\SendBorrowingConfirmationEmail;

class BorrowingObserver
{
    /**
     * When a borrowing record is CREATED, decrease the book's available copies
     * and dispatch the confirmation email job to the queue.
     */
    public function created(Borrowing $borrowing): void
    {
        // Decrease available copies
        $borrowing->book->decrement('available_copies');

        // Dispatch email job to queue (satisfies Queue requirement)
        SendBorrowingConfirmationEmail::dispatch($borrowing);
    }

    /**
     * When a borrowing record is UPDATED (e.g., returned),
     * increase the book's available copies back and calculate fines if overdue.
     */
    public function updated(Borrowing $borrowing): void
    {
        // Check if status was changed to 'returned'
        if ($borrowing->wasChanged('status') && $borrowing->status === 'returned') {
            $borrowing->book->increment('available_copies');

            // Calculate fine if overdue ($1 per day)
            if ($borrowing->due_date->isPast()) {
                $daysOverdue = now()->diffInDays($borrowing->due_date);
                $fine = $daysOverdue * 1.00; // $1 per day
                $borrowing->update(['fine_amount' => $fine]);
            }
        }
    }
}
