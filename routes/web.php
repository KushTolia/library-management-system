<?php

use Illuminate\Support\Facades\Route;

// --- Public Controllers ---
use App\Http\Controllers\Public\BookController as PublicBookController;

// --- Core Controllers ---
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\GenreAuthorController;
use App\Http\Controllers\LibrarianController;
use App\Http\Controllers\MemberController;

// --- Authentication Controllers ---
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// --- Admin Controllers ---
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// --- Librarian Controllers ---
use App\Http\Controllers\Librarian\DashboardController as LibrarianDashboardController;
use App\Http\Controllers\Librarian\BorrowingController as LibrarianBorrowingController;
use App\Http\Controllers\Librarian\RequestController as LibrarianRequestController;
use App\Http\Controllers\Librarian\ReservationController as LibrarianReservationController;
use App\Http\Controllers\Librarian\OverdueController as LibrarianOverdueController;
use App\Http\Controllers\Librarian\ReportController;
use App\Http\Controllers\Librarian\ImportController;

// --- Member Controllers ---
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\BookController as MemberBookController;
use App\Http\Controllers\Member\BorrowingController as MemberBorrowingController;
use App\Http\Controllers\Member\HistoryController as MemberHistoryController;
use App\Http\Controllers\Member\ReservationController as MemberReservationController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// The root URL now redirects to the public book catalog.
Route::get('/', function () {
    return redirect()->route('public.books.index');
})->name('home');

// NEW: Public Book Browsing Routes - Accessible to everyone.
Route::get('/books', [PublicBookController::class, 'index'])->name('public.books.index');
Route::get('/books/{bookId}', [PublicBookController::class, 'show'])->where('bookId', '[0-9]+')->name('public.books.show');


// --- GUEST ACCESSIBLE ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('sign-up', function () { return view('auth.sign-up'); })->name('sign-up');
    Route::post('sign-up', [UserController::class, 'store']);
    Route::get('sign-in', function () { return view('auth.sign-in'); })->name('sign-in');
    Route::post('sign-in', [UserController::class, 'signIn']);
    Route::get('verify-otp', [UserController::class, 'showOtpForm'])->name('otp.show');
    Route::post('verify-otp', [UserController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('resend-otp', [UserController::class, 'resendOtp'])->name('otp.resend');
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// --- AUTHENTICATED USER ROUTES ---
Route::middleware(['auth'])->group(function () {
    Route::post('sign-out', [UserController::class, 'signOut'])->name('sign-out');

    // == ADMIN ROUTES (ROLE 1) ==
    Route::middleware(['role:1'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('genre-author', [GenreAuthorController::class, 'index'])->name('genre_author.index');
        Route::get('overdue', [LibrarianOverdueController::class, 'index'])->name('overdue.index');
        Route::get('imports', [ImportController::class, 'create'])->name('imports.create');
        Route::post('imports', [ImportController::class, 'store'])->name('imports.store');
        Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::resource('genres', GenreController::class);
        Route::resource('authors', AuthorController::class);
        Route::resource('books', BookController::class);
        Route::resource('librarians', LibrarianController::class);
        Route::resource('members', MemberController::class);
    });

    // == LIBRARIAN ROUTES (ROLE 2) ==
    Route::middleware(['role:2'])->prefix('librarian')->name('librarian.')->group(function () {
        Route::get('dashboard', [LibrarianDashboardController::class, 'index'])->name('dashboard');
        Route::get('genre-author', [GenreAuthorController::class, 'index'])->name('genre_author.index');
        Route::get('overdue', [LibrarianOverdueController::class, 'index'])->name('overdue.index');
        Route::get('reservations', [LibrarianReservationController::class, 'index'])->name('reservations.index');
        Route::get('imports', [ImportController::class, 'create'])->name('imports.create');
        Route::post('imports', [ImportController::class, 'store'])->name('imports.store');
        Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::resource('books', BookController::class);
        Route::resource('members', MemberController::class);
        Route::resource('genres', GenreController::class);
        Route::resource('authors', AuthorController::class);
        Route::resource('borrowings', LibrarianBorrowingController::class)->only(['index', 'create', 'store']);
        Route::patch('borrowings/{borrowing}/return', [LibrarianBorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::get('requests', [LibrarianRequestController::class, 'index'])->name('requests.index');
        Route::patch('requests/{borrowing}/approve', [LibrarianRequestController::class, 'approve'])->name('requests.approve');
        Route::patch('requests/{borrowing}/reject', [LibrarianRequestController::class, 'reject'])->name('requests.reject');
    });

    // == MEMBER ROUTES (ROLE 3) ==
    Route::middleware(['role:3'])->prefix('member')->name('member.')->group(function () {
        Route::get('dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
        Route::get('books', [MemberBookController::class, 'index'])->name('books.index');
        Route::get('books/{book}', [MemberBookController::class, 'show'])->name('books.show');
        Route::post('books/{book}/borrow', [MemberBorrowingController::class, 'store'])->name('books.borrow');
        Route::post('books/{book}/reserve', [MemberBorrowingController::class, 'reserve'])->name('books.reserve');
        Route::get('reservations', [MemberReservationController::class, 'index'])->name('reservations.index');
        Route::get('history', [MemberHistoryController::class, 'index'])->name('history.index');
        Route::get('profile', [MemberProfileController::class, 'show'])->name('profile.show');
        Route::patch('profile', [MemberProfileController::class, 'update'])->name('profile.update');
    });
});