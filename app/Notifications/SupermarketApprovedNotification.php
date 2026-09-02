<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Supermarket;

class SupermarketApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $supermarket;

    public function __construct(Supermarket $supermarket)
    {
        $this->supermarket = $supermarket;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your supermarket has been approved!')
            ->greeting('Hello ' . $notifiable->name)
            ->line('Great news! Your supermarket "' . $this->supermarket->name . '" has been approved.')
            ->line('You can now start adding products to your store.')
            ->action('Go to Dashboard', url(route('dashboard')))
            ->line('Thank you for using MarketCore Manager!');
    }
}
