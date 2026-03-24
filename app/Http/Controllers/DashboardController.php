<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books'       => Book::count(),
            'total_members'     => Member::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue'           => Borrowing::where('status', 'borrowed')
                                    ->where('due_date', '<', now())
                                    ->count(),
            'total_fines'       => Borrowing::where('status', 'returned')
                                    ->sum('fine_amount'),
        ];

        $recentBorrowings = Borrowing::with(['book', 'member', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentBorrowings'));
    }
}
