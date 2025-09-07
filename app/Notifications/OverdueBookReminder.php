<?php

namespace App\Notifications;

use App\Models\Borrowing; // Import the Borrowing model
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OverdueBookReminder extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The borrowing instance.
     *
     * @var \App\Models\Borrowing
     */
    public $borrowing; // FIX: Added a public property to hold the borrowing data

    /**
     * Create a new notification instance.
     * FIX: The constructor now accepts the Borrowing model.
     */
    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Also log to database for an audit trail
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        // This logic will now work correctly because $this->borrowing is defined.
        $daysOverdue = $this->borrowing->due_date->startOfDay()->diffInDays(now()->startOfDay());

        return (new MailMessage)
                    ->subject('Reminder: You Have an Overdue Book')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('This is a friendly reminder that the following book is now overdue:')
                    ->line('**Book Title:** ' . $this->borrowing->book->title)
                    ->line('**Due Date:** ' . $this->borrowing->due_date->format('M d, Y'))
                    ->line("**Days Overdue:** {$daysOverdue}")
                    ->line('Please return it as soon as possible to avoid further late fees.')
                    ->action('View My History', url(route('member.history.index')));
    }
    
    /**
     * Get the array representation for database logging.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable): array
    {
        return [
            'book_id' => $this->borrowing->book->id,
            'book_title' => $this->borrowing->book->title,
            'message' => "Sent overdue reminder to member for '{$this->borrowing->book->title}'.",
        ];
    }
}