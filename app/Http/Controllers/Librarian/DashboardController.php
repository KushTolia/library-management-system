<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => User::members()->count(),
            'borrowed_books' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_books' => Borrowing::where('status', 'borrowed')
                                      ->where('due_date', '<', now())
                                      ->count(),
        ];

        return view('librarian.dashboard', compact('stats'));
    }
}