<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a searchable and paginated list of all active book reservations,
     * ordered by the waiting queue for each book.
     */
    public function index(Request $request)
    {
        // Start the query for records with a 'reserved' status.
        $reservationsQuery = Borrowing::with(['member', 'book'])
            ->where('status', 'reserved')
            // CRITICAL: Sort by book_id first, then by the reservation date.
            // This groups reservations for the same book together and orders them
            // correctly, creating a natural queue.
            ->orderBy('book_id')
            ->orderBy('created_at');

        // Apply search filter if a search term is present in the request.
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Use 'whereHas' to filter based on the related book's title.
            $reservationsQuery->whereHas('book', function ($query) use ($searchTerm) {
                $query->where('title', 'like', "%{$searchTerm}%");
            });
        }

        // Paginate the final results.
        $reservations = $reservationsQuery->paginate(10);

        // Append the search query to the pagination links to maintain the filter.
        $reservations->appends($request->all());

        return view('librarian.reservations.index', compact('reservations'));
    }
}

