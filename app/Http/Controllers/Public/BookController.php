<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ConsumesBookApi;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // This controller uses the trait to get its data from the API
    use ConsumesBookApi;

    /**
     * Display the public book catalog.
     */
    public function index(Request $request)
    {
        $books = $this->fetchBooksFromApi($request);
        return view('public.books.index', compact('books'));
    }

    /**
     * Display the details of a single book to the public.
     */
    public function show(int $bookId)
    {
        $book = $this->fetchSingleBookFromApi($bookId);
        return view('public.books.show', compact('book'));
    }
}
