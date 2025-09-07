<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class OverdueController extends Controller
{
    /**
     * Display a paginated list of all overdue book borrowings.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Start the query by fetching only records with a 'borrowed' status
        // and a due_date that is in the past.
        $query = Borrowing::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now());

        // Add search functionality to filter the overdue list
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('member', fn($subQ) => $subQ->where('name', 'like', "%{$searchTerm}%"))
                  ->orWhereHas('book', fn($subQ) => $subQ->where('title', 'like', "%{$searchTerm}%"));
            });
        }

        $borrowings = $query->latest('due_date')->paginate(10); // Order by the due date
        $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
        return view('librarian.overdue.index', compact('borrowings', 'routeNamePrefix'));
    }
}