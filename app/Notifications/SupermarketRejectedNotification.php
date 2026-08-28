<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SupermarketRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $reason;

    public function __construct($reason = null)
    {
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Your supermarket registration was not approved')
            ->greeting('Hello ' . $notifiable->name)
            ->line('We reviewed your supermarket registration and did not approve it at this time.');

        if ($this->reason) {
            $mail->line('Reason: ' . $this->reason);
        }

        $mail->line('You may register again with updated information if you believe there was a mistake.')
             ->action('Register Again', url(route('supermarket.create')));

        return $mail;
    }
}
