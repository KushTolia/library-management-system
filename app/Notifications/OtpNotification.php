<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OtpNotification extends Notification
{
    use Queueable;

    public $otp;

    public function __construct(string $otp)
    {
        $this->otp = $otp;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Your LibraryMS Verification Code')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('Thank you for joining LibraryMS! Please use the following code to verify your email address.')
                    ->line("**Your verification code is: {$this->otp}**")
                    ->line('This code will expire in 10 minutes.')
                    ->line('If you did not create an account, no further action is required.');
    }
}
