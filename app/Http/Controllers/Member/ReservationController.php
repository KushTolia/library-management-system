<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Import the Request class
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a list of the authenticated member's active reservations, with search.
     */
    public function index(Request $request)
    {
        // Start building the query
        $reservationsQuery = Auth::user()->borrowings()
            ->with('book')
            ->where('status', 'reserved')
            ->latest();

        // Apply search filter if a search term is present
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Use 'whereHas' to filter based on the related book's title
            $reservationsQuery->whereHas('book', function ($query) use ($searchTerm) {
                $query->where('title', 'like', "%{$searchTerm}%");
            });
        }

        // Paginate the final results
        $reservations = $reservationsQuery->paginate(10);

        // Append the search query to pagination links
        $reservations->appends($request->all());

        return view('member.reservations.index', compact('reservations'));
    }
}