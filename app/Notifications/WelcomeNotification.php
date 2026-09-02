<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Welcome to MarketCore Manager!')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Thank you for registering with MarketCore Manager. Your account has been created successfully.')
                    ->line('You can now browse our store, place orders, and connect with chefs.')
                    ->action('Visit Store', url('/store'))
                    ->line('If you have any questions, feel free to contact us.')
                    ->salutation('Best regards, MarketCore Manager Team');
    }
}
