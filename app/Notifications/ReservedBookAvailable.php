<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservedBookAvailable extends Notification implements ShouldQueue
{
    use Queueable;

    protected $book;

    public function __construct(Book $book)
    {
        $this->book = $book;
    }

    public function via($notifiable): array
    {
        // We want to send an email AND log it to the database.
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('A Book You Reserved is Now Available!')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('Good news! A copy of the book you reserved is now available for pickup.')
                    ->line('**Book Title:** ' . $this->book->title)
                    ->line('Please visit the library within the next 48 hours to collect your book. After this period, the reservation will be passed to the next person in the queue.')
                    ->action('View My Reservations', url(route('member.reservations.index')))
                    ->line('Thank you for using our library!');
    }

    public function toDatabase($notifiable): array
    {
        // This is the data that will be stored in the 'notifications' table for your audit trail.
        return [
            'book_id' => $this->book->id,
            'book_title' => $this->book->title,
            'message' => "Notified member that '{$this->book->title}' is available for pickup.",
        ];
    }
}
