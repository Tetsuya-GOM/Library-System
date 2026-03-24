<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('book', fn($q) => $q->where('title', 'like', "%{$search}%"))
                  ->orWhereHas('member', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books   = Book::where('available_copies', '>', 0)->orderBy('title')->get();
        $members = Member::orderBy('name')->get();

        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'due_date'  => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if (!$book->isAvailable()) {
            return back()->withErrors(['book_id' => 'This book has no available copies.']);
        }

        // Observer will handle decrementing available_copies and sending email
        Borrowing::create([
            'book_id'     => $validated['book_id'],
            'member_id'   => $validated['member_id'],
            'user_id'     => auth()->id(),
            'borrowed_at' => now(),
            'due_date'    => $validated['due_date'],
            'status'      => 'borrowed',
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully. Confirmation email queued.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member', 'user']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->withErrors(['error' => 'This book has already been returned.']);
        }

        // Observer will handle incrementing available_copies
        $borrowing->update([
            'status'      => 'returned',
            'returned_at' => now(),
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully.');
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted.');
    }
}
