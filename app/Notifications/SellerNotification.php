<?php

namespace App\Notifications;

use App\Mail\SellerMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    private $name;
     private $email;
     private $phone;
     private $sellerMessage;
    public function __construct($name,$email,$phone,$message)
    {
        $this->name=$name;
        $this->email=$email;
        $this->phone=$phone;
        $this->sellerMessage=$message;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {
        return (new SellerMail(
            $this->name,
            $this->email,
            $this->phone,
            $this->sellerMessage
        ))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
