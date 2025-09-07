<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the member's dashboard with borrowing statistics.
     * Automatically updates the member's borrowing eligibility based on overdue books.
     */
    public function index()
    {
        $user = Auth::user();

        // Eager load borrowings with the book for efficiency
        $user->load('borrowings.book');
        $borrowings = $user->borrowings;

        // Calculate stats
        $currentBorrows = $borrowings->where('status', 'borrowed')->count();
        $overdueBorrows = $borrowings->where('status', 'borrowed')->where('due_date', '<', now())->count();
        $historyCount = $borrowings->where('status', 'returned')->count();

        // Automatically restrict borrowing privileges if there are overdue books
        $canBorrowNow = $overdueBorrows === 0;
        if ($user->can_borrow !== $canBorrowNow) {
            $user->can_borrow = $canBorrowNow;
            $user->save();
        }

        return view('member.dashboard', compact('currentBorrows', 'overdueBorrows', 'historyCount'));
    }
}