<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Chef;

class ChefApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $chef;

    public function __construct(Chef $chef)
    {
        $this->chef = $chef;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your chef profile was approved')
            ->greeting('Hello '.$notifiable->name)
            ->line('Good news — your chef profile has been approved and is now visible to customers.')
            ->action('View profile', url(route('chefs.show', $this->chef)))
            ->line('Thank you for joining our platform.');
    }
}
