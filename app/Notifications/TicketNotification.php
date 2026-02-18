<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketNotification extends Notification
{
    use Queueable;

    protected $message;

    /**
     * Crée une nouvelle instance de notification.
     */
    public function __construct(string $message)
    {
        $this->message = $message;
    }

    /**
     * Détermine les canaux par lesquels la notification sera envoyée.
     */
    public function via($notifiable)
    {
        return ['mail']; // ou ['database', 'mail'] si tu veux stocker en base
    }

    /**
     * Contenu de l’e-mail.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Notification de ticket')
            ->line($this->message);
    }

    /**
     * Si tu utilises aussi les notifications en base de données.
     */
    public function toArray($notifiable)
    {
        return [
            'message' => $this->message,
        ];
    }
}
