<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    /**
     * Display a list of pending borrowing requests.
     */
    public function index()
    {
        $requests = Borrowing::with(['member', 'book'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('librarian.requests.index', compact('requests'));
    }

    /**
     * Approve a borrowing request.
     */
    public function approve(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        // Final check to ensure the book is still available
        if ($borrowing->book->available_copies <= 0) {
            return redirect()->route('librarian.requests.index')->with('error', 'This book is no longer available. Request cannot be approved.');
        }

        DB::transaction(function () use ($request, $borrowing) {
            // Update the borrowing record
            $borrowing->update([
                'status' => 'borrowed',
                'issued_by' => Auth::id(),
                'issue_date' => now(),
                'due_date' => $request->due_date,
            ]);

            // Decrement the book's available copies
            $borrowing->book->decrement('available_copies');
        });

        return redirect()->route('librarian.requests.index')->with('success', 'Request approved and book issued successfully.');
    }

    /**
     * Reject a borrowing request.
     */
    public function reject(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500|not_regex:/^[0-9]+$/'
        ], [
            'rejection_reason.not_regex' => 'The rejection reason must contain letters and cannot be only numbers.'
        ]);

        $borrowing->update([
            'status' => 'rejected',
            'issued_by' => Auth::id(),
            'librarian_notes' => $request->rejection_reason,
        ]);

        return redirect()->route('librarian.requests.index')->with('success', 'Request has been rejected.');
    }
}