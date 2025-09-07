<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author', 'genre']);

        // Search functionality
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

        $books = $query->latest()->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();
        return view('books.create', compact('authors', 'genres'));
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();
        $data['available_copies'] = $data['total_copies'];// <<< ADD THIS LINE HERE

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($data);
        $routeName = auth()->user()->role_id == 2 ? 'librarian.books.index' : 'admin.books.index';
        return redirect()->route($routeName)->with('success', 'Book added successfully!');
    }

    public function show(Request $request, Book $book)
    {
        // NEW: Start building the query for borrowings.
        $borrowingsQuery = $book->borrowings()
            ->with('member')
            ->latest('created_at');

        // NEW: Apply search filter if a search term is present.
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Use 'whereHas' to filter based on the 'name' column in the related 'member' table.
            $borrowingsQuery->whereHas('member', function ($query) use ($searchTerm) {
                $query->where('name', 'like', "%{$searchTerm}%");
            });
        }

        // Paginate the final results.
        $borrowings = $borrowingsQuery->paginate(10);

        // NEW: Append the search query to the pagination links.
        $borrowings->appends($request->all());

        return view('books.show', compact('book', 'borrowings'));
    }
    public function edit(Book $book)
    {
        $authors = Author::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();
        return view('books.edit', compact('book', 'authors', 'genres'));
    }
    public function update(BookRequest $request, Book $book)
    {
        $data = $request->validated();

        // Calculate the difference in total copies
        $originalTotalCopies = $book->total_copies;
        $newTotalCopies = $data['total_copies'];
        $difference = $newTotalCopies - $originalTotalCopies;

        // Apply this difference to the available copies
        // We use DB::raw to prevent race conditions and ensure atomicity.
        $data['available_copies'] = DB::raw("available_copies + {$difference}");

        // Handle image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if it exists
            if ($book->cover_image_path) {
                Storage::disk('public')->delete($book->cover_image_path);
            }
            $data['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);
        $routeName = auth()->user()->role_id == 2 ? 'librarian.books.index' : 'admin.books.index';
        return redirect()->route($routeName)->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $book->delete(); // Soft delete
        $routeName = auth()->user()->role_id == 2 ? 'librarian.books.index' : 'admin.books.index';
        return redirect()->route($routeName)->with('success', 'Book moved to trash successfully!');
    }
}