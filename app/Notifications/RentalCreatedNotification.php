<?php

namespace App\Notifications;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Twilio\TwilioSmsMessage;

class RentalCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Rental $rental,
        protected User $bailleur
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'twilio'];
    }

    // 📧 EMAIL (Postmark)
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle attribution de locataire')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre client ' . $this->bailleur->name . ' a attribué un locataire à un bien.')
            ->line('Bien : ' . $this->rental->property->name)
            ->line('Locataire : ' . $this->rental->tenant->full_name)
            ->line('Date de début : ' . $this->rental->start_date->format('d/m/Y'))
            ->action('Voir le contrat', url('/avocat/bailleurs/' . $this->bailleur->id . '/rentals'));
    }

    // 📲 SMS (Twilio)
    public function toTwilio(object $notifiable): TwilioSmsMessage
    {
        return (new TwilioSmsMessage())
            ->content(
                "📢 Nouvelle location\n" .
                "Bailleur : {$this->bailleur->name}\n" .
                "Bien : {$this->rental->property->name}\n" .
                "Locataire : {$this->rental->tenant->full_name}"
            );
    }

    // 🗄️ DATABASE
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'rental_created',
            'rental_id' => $this->rental->id,
            'message' => $this->bailleur->name . ' a attribué un locataire.',
        ];
    }
}
