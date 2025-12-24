<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class HostApprovedNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Host Approval Notification')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('Congratulations! Your host application has been approved.')
                    ->line('You can now start listing your properties and manage your bookings.')
                    ->action('Go to Dashboard', url('/host/dashboard'))
                    ->line('Thank you for joining our platform!');
    }
}
