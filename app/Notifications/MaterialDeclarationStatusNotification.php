<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\MaterialDeclaration;


class MaterialDeclarationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $declaration;

    /**
     * Create a new notification instance.
     */
    public function __construct(MaterialDeclaration $declaration)
    {
        $this->declaration = $declaration;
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
            ->subject('Mise à jour de votre déclaration de matériel')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line("Votre déclaration concernant le matériel **{$this->declaration->material_name}** a été mise à jour.")
            ->line("Statut actuel : **{$this->declaration->status}**.")
            ->line("Commentaire : {$this->declaration->comment}.")
            ->line('Merci de vérifier votre espace.')
            ->line('Cordialement, l’équipe IT.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */

    public function toArray($notifiable): array
    {
        return [
            'declaration_id' => $this->declaration->id,
            'status' => $this->declaration->status,
            'material_name' => $this->declaration->material_name,
        ];
    }
}














