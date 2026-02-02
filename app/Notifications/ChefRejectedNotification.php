<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Chef;

class ChefRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $chef;
    protected $reason;

    public function __construct(Chef $chef, $reason = null)
    {
        $this->chef = $chef;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Your chef profile was not approved')
            ->greeting('Hello '.$notifiable->name)
            ->line('We reviewed your chef profile and did not approve it at this time.');

        if ($this->reason) {
            $mail->line('Reason: '.$this->reason);
        }

        $mail->line('You may update your profile and resubmit for review.')
             ->action('Edit profile', url(route('chef.profile.create')));

        return $mail;
    }
}
