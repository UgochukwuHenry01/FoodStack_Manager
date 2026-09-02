<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Order;

class OrderPlaced extends Notification
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New order placed')
                    ->line('A new order (#' . $this->order->id . ') has been placed.')
                    ->line('User: ' . ($this->order->user->name ?? '—'))
                    ->line('Product: ' . ($this->order->product->name ?? '—'))
                    ->line('Quantity: ' . $this->order->quantity)
                    ->line('Total: ₦' . number_format($this->order->total_price, 2))
                    ->action('View Orders', url('/admin/orders'))
                    ->line('Thank you for using MarketCore Manager!');
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'user_id' => $this->order->user_id,
            'product_id' => $this->order->product_id,
            'total' => $this->order->total_price,
        ];
    }
}
