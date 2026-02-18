<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketResolvedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $ticket;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }


    public function build()
    {
        return $this->subject('Votre ticket a été résolu')
            ->view('emails.ticket_resolu');
    }


    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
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
            ->subject('Votre ticket a été résolu')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line("Le ticket #{$this->ticket->id} a été marqué comme résolu.")
            ->line("Description du ticket: {$this->ticket->description}.")
            ->line('Merci de vérifier si tout est correct.')
            ->action('Voir le ticket', url("/tickets/{$this->ticket->id}"))
            ->line('Merci pour votre confiance.');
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

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'message' => 'Le ticket #' . $this->ticket->id . ' a été résolu.',
            'description' => $this->ticket->description,
            'url' => url('/tickets/' . $this->ticket->id),
        ];
    }
}
