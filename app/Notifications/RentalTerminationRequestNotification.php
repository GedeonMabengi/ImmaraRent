<?php
// app/Notifications/RentalTerminationRequestNotification.php

namespace App\Notifications;

use App\Models\RentalTerminationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalTerminationRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $terminationRequest;

    public function __construct(RentalTerminationRequest $terminationRequest)
    {
        $this->terminationRequest = $terminationRequest;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $rental = $this->terminationRequest->rental;
        $tenant = $rental->tenant;
        $property = $rental->property;

        return (new MailMessage)
            ->subject('Demande de résiliation de bail')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Un locataire a fait une demande de résiliation de bail.')
            ->line('**Bien concerné:** ' . $property->name)
            ->line('**Locataire:** ' . $tenant->full_name)
            ->line('**Date de fin souhaitée:** ' . $this->terminationRequest->requested_end_date->format('d/m/Y'))
            ->line('**Raison:** ' . $this->terminationRequest->reason)
            ->action('Voir la demande', route('bailleur.termination-requests.show', $this->terminationRequest))
            ->line('Merci d\'utiliser notre application!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'rental_termination_request',
            'termination_request_id' => $this->terminationRequest->id,
            'rental_id' => $this->terminationRequest->rental_id,
            'property_name' => $this->terminationRequest->rental->property->name,
            'tenant_name' => $this->terminationRequest->rental->tenant->full_name,
            'requested_end_date' => $this->terminationRequest->requested_end_date->format('d/m/Y'),
            'message' => 'Demande de résiliation de bail reçue',
        ];
    }
}