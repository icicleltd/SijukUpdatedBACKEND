<?php

namespace App\Notifications;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RestaurantApplicationAccepted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Restaurant $restaurant,
        public User $owner,
        public string $password
    ) {}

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
    public function toMail(object $notifiable): MailMessage
    {
        $loginUrl = url('/login');

        return (new MailMessage)
            ->subject('Restaurant Application Accepted - Welcome!')
            ->greeting('Congratulations, ' . $this->owner->name . '!')
            ->line('Your restaurant application for **' . $this->restaurant->name . '** has been accepted!')
            ->line('Your account has been created and you can now access the restaurant management system.')
            ->line('**Login Credentials:**')
            ->line('**Email:** ' . $this->owner->email)
            ->line('**Password:** ' . $this->password)
            ->line('**Restaurant Name:** ' . $this->restaurant->name)
            ->action('Login to Dashboard', $loginUrl)
            ->line('Please change your password after your first login for security purposes.')
            ->line('If you have any questions, please contact our support team.')
            ->salutation('Best regards, Restaurant Management System');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'restaurant_id' => $this->restaurant->id,
            'restaurant_name' => $this->restaurant->name,
            'owner_email' => $this->owner->email,
        ];
    }
}
