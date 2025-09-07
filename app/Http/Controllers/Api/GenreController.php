<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GenreResource;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Display a paginated list of genres.
     * Supports searching by genre name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        // Start the query, including a count of associated books for each genre.
        $query = Genre::withCount('books')->latest();
        
        // Apply search filter if a 'search' parameter is present.
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Paginate the results and return them through the API resource.
        $genres = $query->paginate(10);
        return GenreResource::collection($genres);
    }

    /**
     * Display the specified genre.
     *
     * @param  \App\Models\Genre  $genre
     * @return \App\Http\Resources\GenreResource
     */
    public function show(Genre $genre)
    {
        // Load the count of books for this specific genre.
        $genre->loadCount('books');

        // Return the single genre's data using the API resource.
        return new GenreResource($genre);
    }
}
