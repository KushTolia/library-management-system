<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ConsumesBookApi; // Use the new trait
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    use ConsumesBookApi; // All API logic is now handled by the trait

    public function index(Request $request)
    {
        $books = $this->fetchBooksFromApi($request);
        $canBorrow = Auth::user()->can_borrow;
        return view('member.books.index', compact('books', 'canBorrow'));
    }

    public function show($bookId)
    {
        $book = $this->fetchSingleBookFromApi($bookId);
        
        $canBorrow = Auth::user()->can_borrow;
        $activeRecord = Auth::user()->borrowings()
            ->where('book_id', $bookId)
            ->whereIn('status', ['pending', 'reserved', 'borrowed'])
            ->first();

        $reservationCount = 0;
        if ($book['available_copies'] <= 0) {
            $reservationCount = \App\Models\Borrowing::where('book_id', $bookId)->where('status', 'reserved')->count();
        }

        return view('member.books.show', compact('book', 'canBorrow', 'activeRecord', 'reservationCount'));
    }
}

