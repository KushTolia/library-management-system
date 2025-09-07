<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AuthorController extends Controller
{
    /**
     * Display a paginated list of authors by fetching data from the API.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);

        // Consume your own API to get the author list
        $response = Http::get(url('/api/authors'), [
            'search' => $search,
            'page' => $page,
        ]);

        if (!$response->successful()) {
            Log::error('API call to fetch authors failed: ' . $response->body());
            $authors = new LengthAwarePaginator([], 0, 10, $page);
            return view('authors.index', ['authors' => $authors])
                   ->with('error', 'Could not load authors at this time. Please try again later.');
        }

        $apiData = $response->json();
        // Rebuild the paginator so the view's ->links() method works correctly
        $authors = new LengthAwarePaginator(
            $apiData['data'],
            $apiData['meta']['total'],
            $apiData['meta']['per_page'],
            $apiData['meta']['current_page'],
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new author.
     */
    public function create()
    {
        return view('authors.create');
    }

    /**
     * Store a newly created author in storage.
     */
    public function store(AuthorRequest $request)
    {
        Author::create($request->validated());
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.authors.index' : 'librarian.authors.index';
        return redirect()->route($redirectRoute)->with('success', 'Author created successfully.');
    }

    /**
     * Show the form for editing the specified author.
     */
    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    /**
     * Update the specified author in storage.
     */
    public function update(AuthorRequest $request, Author $author)
    {
        $author->update($request->validated());
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.authors.index' : 'librarian.authors.index';
        return redirect()->route($redirectRoute)->with('success', 'Author updated successfully.');
    }

    /**
     * Remove the specified author and all their associated books and borrowing records.
     * This is a cascade delete performed within a secure database transaction.
     */
    public function destroy(Author $author)
    {
        $redirectRoute = auth()->user()->role_id == 1 ? 'admin.authors.index' : 'librarian.authors.index';
        
        try {
            DB::transaction(function () use ($author) {
                // 1. Get IDs of all books by this author.
                $bookIds = $author->books()->pluck('id');

                // 2. Delete all borrowing records for those books.
                if ($bookIds->isNotEmpty()) {
                    DB::table('borrowings')->whereIn('book_id', $bookIds)->delete();
                }

                // 3. Delete all the books themselves.
                $author->books()->delete();

                // 4. Finally, delete the author.
                $author->delete();
            });

            return redirect()->route($redirectRoute)->with('success', 'Author and all associated books have been deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Cascade delete failed for author ' . $author->id . ': ' . $e->getMessage());
            return redirect()->route($redirectRoute)->with('error', 'An error occurred while trying to delete the author and their books.');
        }
    }
}

