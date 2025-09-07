<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a paginated list of authors.
     * Supports searching by author name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        // Start the query, including a count of associated books for each author.
        $query = Author::withCount('books')->latest();

        // Apply search filter if a 'search' parameter is present in the URL.
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Paginate the results and return them through the API resource.
        $authors = $query->paginate(15);
        return AuthorResource::collection($authors);
    }

    /**
     * Display the specified author.
     *
     * @param  \App\Models\Author  $author
     * @return \App\Http\Resources\AuthorResource
     */
    public function show(Author $author)
    {
        // Load the count of books for this specific author.
        $author->loadCount('books');

        // Return the single author's data using the API resource for a consistent format.
        return new AuthorResource($author);
    }
}
