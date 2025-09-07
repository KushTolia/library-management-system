<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use App\Notifications\ReservedBookAvailable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    const LATE_FEE_PER_DAY = 1.00;

    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'book'])
            ->whereIn('status', ['borrowed', 'returned', 'overdue'])
            ->latest('updated_at');

        if ($request->filled('status')) {
            if ($request->status == 'overdue') {
                $query->where('status', 'borrowed')->where('due_date', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('member', fn($subQ) => $subQ->where('name', 'like', "%{$searchTerm}%"))
                    ->orWhereHas('book', fn($subQ) => $subQ->where('title', 'like', "%{$searchTerm}%"));
            });
        }

        $borrowings = $query->paginate(10);
        return view('librarian.borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for issuing a new book.
     * This now intelligently fetches available books AND books with pending requests.
     */
    public function create()
    {
        $members = User::members()->where('can_borrow', true)->orderBy('name')->get();

        // A book is "issuable" if it has available_copies > 0 OR if it has a pending request.
        $books = Book::where('available_copies', '>', 0)
            ->orWhereHas('borrowings', function ($query) {
                $query->where('status', 'pending');
            })
            ->with(['author', 'genre'])
            ->orderBy('title')
            ->get();

        // Get a list of all pending requests to pass to the view for our "smart" dropdown.
        $pendingRequests = Borrowing::where('status', 'pending')->with('member')->get()->keyBy('book_id');

        return view('librarian.borrowings.create', compact('members', 'books', 'pendingRequests'));
    }

    /**
     * Store a new borrowing record (manual issue) OR fulfill a pending request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $member = User::find($request->user_id);
        $book = Book::find($request->book_id);

        if (!$member->can_borrow) {
            return back()->with('error', 'This member currently has restricted borrowing privileges.');
        }

        // Check if there is a pending request for this book.
        $pendingRequest = Borrowing::where('book_id', $book->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingRequest) {
            // This is fulfilling a request from the reservation queue.
            if ($pendingRequest->user_id != $member->id) {
                return back()->with('error', "This book is on hold for another member ({$pendingRequest->member->name}). Please issue it to them.");
            }

            // Update the existing 'pending' record to 'borrowed'.
            $pendingRequest->update([
                'issued_by' => auth()->id(),
                'issue_date' => now(),
                'due_date' => $request->due_date,
                'status' => 'borrowed',
            ]);
        } else {
            // This is a new, manual issue.
            if ($book->available_copies <= 0) {
                return back()->with('error', 'This book has no available copies for a new loan.');
            }
            DB::transaction(function () use ($request, $book) {
                Borrowing::create([
                    'user_id' => $request->user_id,
                    'book_id' => $request->book_id,
                    'issued_by' => auth()->id(),
                    'issue_date' => now(),
                    'due_date' => $request->due_date,
                    'status' => 'borrowed',
                ]);
                $book->decrement('available_copies');
            });
        }

        return redirect()->route('librarian.borrowings.index')->with('success', 'Book issued successfully!');
    }

    /**
     * Mark a book as returned, calculate late fees, and handle the reservation queue.
     */
    public function returnBook(Borrowing $borrowing)
    {
        $lateFee = 0;
        $returnDate = now();
        $message = 'Book returned successfully!';
        $userToNotify = null;
        $returnedBook = $borrowing->book;

        DB::transaction(function () use ($borrowing, $returnDate, $lateFee, &$userToNotify) {
            $borrowing->update([
                'return_date' => $returnDate,
                'status' => 'returned',
                'late_fee' => $lateFee,
            ]);

            $nextInQueue = Borrowing::where('book_id', $borrowing->book_id)
                ->where('status', 'reserved')
                ->oldest()
                ->first();

            if ($nextInQueue) {
                $nextInQueue->update(['status' => 'pending']);
                $userToNotify = $nextInQueue->member;
            }

            $borrowing->book->increment('available_copies');

            $otherOverdueBooks = Borrowing::where('user_id', $borrowing->user_id)
                ->where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count();

            if ($otherOverdueBooks === 0) {
                $borrowing->member()->update(['can_borrow' => true]);
            }
        });

        if ($userToNotify) {
            $userToNotify->notify(new ReservedBookAvailable($returnedBook));
            $message .= " Member '{$userToNotify->name}' has been notified that the book is available for them.";
        }

        return redirect()
            ->route('librarian.borrowings.index')
            ->with('success', $message);
    }

}