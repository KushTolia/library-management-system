<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookDueSoonReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public $borrowing;

    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Friendly Reminder: A Book is Due Soon')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('This is a friendly reminder that the following book is due for return soon:')
                    ->line('**Book Title:** ' . $this->borrowing->book->title)
                    ->line('**Due Date:** ' . $this->borrowing->due_date->format('M d, Y'))
                    ->line('Please remember to return it on time to avoid late fees.')
                    ->action('View My History', url(route('member.history.index')));
    }

    public function toDatabase($notifiable): array
    {
        return [
            'book_id' => $this->borrowing->book->id,
            'book_title' => $this->borrowing->book->title,
            'message' => "Sent due soon reminder to member for '{$this->borrowing->book->title}'.",
        ];
    }
}
