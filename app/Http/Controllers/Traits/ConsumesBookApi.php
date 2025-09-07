<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait ConsumesBookApi
{
    /**
     * Fetch a paginated list of books from the API.
     */
    protected function fetchBooksFromApi(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);

        $response = Http::get(url('/api/books'), [
            'search' => $search,
            'page' => $page,
        ]);

        if (!$response->successful()) {
            Log::error('API call to fetch books failed: ' . $response->body());
            return new LengthAwarePaginator([], 0, 8, $page);
        }

        $apiData = $response->json();
        return new LengthAwarePaginator(
            $apiData['data'],
            $apiData['meta']['total'],
            $apiData['meta']['per_page'],
            $apiData['meta']['current_page'],
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    /**
     * Fetch a single book's details from the API.
     */
    protected function fetchSingleBookFromApi(int $bookId)
    {
        $response = Http::get(url("/api/books/{$bookId}"));

        if (!$response->successful()) {
            abort(404, 'Book not found.');
        }

        return $response->json()['data'];
    }
}
