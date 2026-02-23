<?php
// app/Notifications/NewRentalRequestNotification.php

namespace App\Notifications;

use App\Models\RentalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRentalRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $rentalRequest;

    public function __construct(RentalRequest $rentalRequest)
    {
        $this->rentalRequest = $rentalRequest;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $property = $this->rentalRequest->property;
        $tenant = $this->rentalRequest->tenant;

        return (new MailMessage)
            ->subject('Nouvelle demande de location')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous avez reçu une nouvelle demande de location.')
            ->line('**Bien concerné:** ' . $property->name)
            ->line('**Demandeur:** ' . $tenant->full_name)
            ->line('**Téléphone:** ' . $tenant->phone)
            ->when($this->rentalRequest->proposed_rent, function ($mail) {
                return $mail->line('**Loyer proposé:** ' . number_format($this->rentalRequest->proposed_rent, 2) . ' €');
            })
            ->when($this->rentalRequest->desired_start_date, function ($mail) {
                return $mail->line('**Date de début souhaitée:** ' . $this->rentalRequest->desired_start_date->format('d/m/Y'));
            })
            ->when($this->rentalRequest->message, function ($mail) {
                return $mail->line('**Message:** ' . $this->rentalRequest->message);
            })
            ->action('Voir la demande', route('bailleur.rental-requests.show', $this->rentalRequest))
            ->line('Merci d\'utiliser notre application!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_rental_request',
            'rental_request_id' => $this->rentalRequest->id,
            'property_id' => $this->rentalRequest->property_id,
            'property_name' => $this->rentalRequest->property->name,
            'tenant_name' => $this->rentalRequest->tenant->full_name,
            'message' => 'Nouvelle demande de location reçue',
        ];
    }
}