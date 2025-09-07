<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    /**
     * Handle a member's request to borrow an AVAILABLE book.
     * This creates a 'pending' record for librarian approval.
     */
    public function store(Request $request, Book $book)
    {
        $member = Auth::user();

        // --- Validation Checks ---
        if (!$member->can_borrow) {
            return back()->with('error', 'Your borrowing privileges are suspended.');
        }
        if ($book->available_copies <= 0) {
            return back()->with('error', 'This book is not available. Please reserve it instead.');
        }
        $existingRequest = Borrowing::where('user_id', $member->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();
        if ($existingRequest) {
            return back()->with('error', 'You already have an active or pending request for this book.');
        }

        // --- Create the Borrowing Request ---
        Borrowing::create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'pending', // A request for an available book is 'pending'
        ]);

        return redirect()->route('member.history.index')->with('success', "Your request to borrow '{$book->title}' has been submitted for approval.");
    }

    /**
     * Handle a member's request to reserve an UNAVAILABLE book.
     * This creates a 'reserved' record, placing them in a queue.
     */
    public function reserve(Request $request, Book $book)
    {
        $member = Auth::user();

        // --- Validation Checks ---
        if ($book->available_copies > 0) {
            return back()->with('error', 'This book is available. Please use the "Request to Borrow" option.');
        }
        $existingRecord = Borrowing::where('user_id', $member->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['reserved', 'borrowed', 'pending'])
            ->exists();
        if ($existingRecord) {
            return back()->with('error', 'You already have an active request or reservation for this book.');
        }

        // --- Create the Reservation ---
        Borrowing::create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'reserved', // A request for an unavailable book is 'reserved'
        ]);

        return redirect()->route('member.history.index')->with('success', "You have been added to the reservation list for '{$book->title}'.");
    }
}

