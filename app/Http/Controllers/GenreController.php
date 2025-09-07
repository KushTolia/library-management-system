<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenreRequest;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GenreController extends Controller
{
    /**
     * Display a paginated list of genres by fetching data from the API.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);

        // Consume your own API to get the genre list
        $response = Http::get(url('/api/genres'), [
            'search' => $search,
            'page' => $page,
        ]);

        if (!$response->successful()) {
            Log::error('API call to fetch genres failed: ' . $response->body());
            $genres = new LengthAwarePaginator([], 0, 10, $page);
            return view('genres.index', ['genres' => $genres])
                   ->with('error', 'Could not load genres at this time. Please try again later.');
        }

        $apiData = $response->json();
        // Rebuild the paginator so the view's ->links() method works correctly
        $genres = new LengthAwarePaginator(
            $apiData['data'],
            $apiData['meta']['total'],
            $apiData['meta']['per_page'],
            $apiData['meta']['current_page'],
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('genres.index', compact('genres'));
    }

    /**
     * Show the form for creating a new genre.
     */
    public function create()
    {
        return view('genres.create');
    }

    /**
     * Store a newly created genre in storage.
     */
    public function store(GenreRequest $request)
    {
        Genre::create($request->validated());
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.genres.index' : 'librarian.genres.index';
        return redirect()->route($redirectRoute)->with('success', 'Genre created successfully.');
    }

    /**
     * Show the form for editing the specified genre.
     */
    public function edit(Genre $genre)
    {
        return view('genres.edit', compact('genre'));
    }

    /**
     * Update the specified genre in storage.
     */
    public function update(GenreRequest $request, Genre $genre)
    {
        $genre->update($request->validated());
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.genres.index' : 'librarian.genres.index';
        return redirect()->route($redirectRoute)->with('success', 'Genre updated successfully.');
    }

    /**
     * Remove the specified genre and all of its associated books and borrowing records.
     * This is a cascade delete performed within a secure database transaction.
     */
    public function destroy(Genre $genre)
    {
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.genres.index' : 'librarian.genres.index';

        try {
            DB::transaction(function () use ($genre) {
                // 1. Get IDs of all books in this genre.
                $bookIds = $genre->books()->pluck('id');

                // 2. Delete all borrowing records for those books.
                if ($bookIds->isNotEmpty()) {
                    DB::table('borrowings')->whereIn('book_id', $bookIds)->delete();
                }

                // 3. Delete all the books themselves.
                $genre->books()->delete();

                // 4. Finally, delete the genre.
                $genre->delete();
            });

            return redirect()->route($redirectRoute)->with('success', 'Genre and all associated books have been deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Cascade delete failed for genre ' . $genre->id . ': ' . $e->getMessage());
            return redirect()->route($redirectRoute)->with('error', 'An error occurred while trying to delete the genre and its books.');
        }
    }
}

