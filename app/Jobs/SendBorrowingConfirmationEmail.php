<?php

namespace App\Jobs;

use App\Mail\BorrowingConfirmation;
use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBorrowingConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Borrowing $borrowing)
    {
        //
    }

    /**
     * Execute the job - sends borrowing confirmation email in background queue.
     */
    public function handle(): void
    {
        Mail::to($this->borrowing->member->email)
            ->send(new BorrowingConfirmation($this->borrowing));
    }
}
