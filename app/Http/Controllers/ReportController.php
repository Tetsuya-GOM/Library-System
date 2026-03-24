<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Spatie\LaravelPdf\Facades\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Generate PDF report of all active borrowings.
     */
    public function borrowingsReport()
    {
        $borrowings = Borrowing::with(['book', 'member', 'user'])
            ->where('status', 'borrowed')
            ->orderBy('due_date')
            ->get();

        return Pdf::view('reports.borrowings-pdf', compact('borrowings'))
            ->name('active-borrowings-report.pdf')
            ->download();
    }

    /**
     * Generate a borrowing slip/receipt for a single borrowing.
     */
    public function borrowingSlip(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member']);

        return Pdf::view('reports.borrowing-slip-pdf', compact('borrowing'))
            ->name('borrowing-slip-' . $borrowing->id . '.pdf')
            ->download();
    }

    /**
     * Generate PDF report of all books and their availability.
     */
    public function booksReport()
    {
        $books = Book::orderBy('title')->get();

        return Pdf::view('reports.books-pdf', compact('books'))
            ->name('books-inventory-report.pdf')
            ->download();
    }
}
