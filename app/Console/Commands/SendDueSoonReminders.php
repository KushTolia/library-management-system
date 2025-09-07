<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use App\Notifications\BookDueSoonReminder;
use Illuminate\Console\Command;

class SendDueSoonReminders extends Command
{
    protected $signature = 'app:send-due-soon-reminders';
    protected $description = 'Sends reminders to members for books that are due in 3 days.';

    public function handle()
    {
        $this->info('Finding books due in 3 days...');

        $targetDate = now()->addDays(3)->startOfDay();
        $borrowings = Borrowing::with('member', 'book')
            ->where('status', 'borrowed')
            ->whereBetween('due_date', [now()->startOfDay(), now()->addDays(3)->endOfDay()])
            ->get();

        if ($borrowings->isEmpty()) {
            $this->info('No books are due in 3 days.');
            return self::SUCCESS;
        }

        $this->info("Found {$borrowings->count()} book(s) due soon. Sending notifications...");

        foreach ($borrowings as $borrowing) {
            $borrowing->member->notify(new BookDueSoonReminder($borrowing));
            $this->line(" - Reminder sent to {$borrowing->member->name} for '{$borrowing->book->title}'.");
        }

        $this->info('Due soon reminders sent successfully!');
        return self::SUCCESS;
    }
}
