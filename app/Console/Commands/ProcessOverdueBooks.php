<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use App\Models\User;
use App\Notifications\OverdueBookReminder;
use Illuminate\Console\Command;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueBooksReportMail;

class ProcessOverdueBooks extends Command
{
    protected $signature = 'app:process-overdue-books';
    protected $description = 'Finds overdue books, sends reminders to members, and emails a report to librarians.';

    public function handle()
    {
        $this->info('Processing overdue books...');

        $overdueBorrowings = Borrowing::with(['book', 'member'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        if ($overdueBorrowings->isEmpty()) {
            $this->info('No overdue books found. All good!');
            return self::SUCCESS;
        }

        $this->info("Found {$overdueBorrowings->count()} overdue books. Sending reminders...");

        // --- 1. Send Reminders to Members ---
        foreach ($overdueBorrowings as $borrowing) {
            // This line is now correct because the Notification class can accept the $borrowing object.
            $borrowing->member->notify(new OverdueBookReminder($borrowing));
            $this->line(" - Reminder sent to {$borrowing->member->name} for '{$borrowing->book->title}'.");
        }

        $this->info('Reminders sent. Generating PDF report...');

        // --- 2. Generate and Email Report to Librarians ---
        $pdf = Pdf::loadView('librarian.reports.overdue-pdf', ['records' => $overdueBorrowings]);
        $librarians = User::where('role_id', 2)->get(); // Get all librarians

        foreach ($librarians as $librarian) {
            Mail::to($librarian)->send(new OverdueBooksReportMail($pdf));
            $this->line(" - Report sent to librarian: {$librarian->email}.");
        }

        $this->info('Daily overdue process completed successfully!');
        return self::SUCCESS;
    }
}