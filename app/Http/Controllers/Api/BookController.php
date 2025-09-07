<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * List all books or search for books.
     */
    public function index(Request $request)
    {
        $query = Book::with(['author', 'genre']);

        // External search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('title', 'like', "%{$searchTerm}%")
                ->orWhereHas('author', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('genre', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                });
        }

        return BookResource::collection($query->paginate(8));      
    }


    /**
     * Fetch details of a specific book.
     */
    public function show(Book $book)
    {
        return new BookResource($book->load(['author', 'genre']));
    }
}