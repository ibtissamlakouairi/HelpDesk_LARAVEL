<?php

namespace App\Events;

use App\Models\TicketChat;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;

class TicketMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $chat;

    /**
     * Create a new event instance.
     */
    public function __construct(TicketChat $chat)
    {
        $this->chat = $chat->load('sender'); // Si 'sender' est une relation dans TicketChat
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new PrivateChannel('ticket.' . $this->chat->ticket_id);
    }

    /**
     * Optionnel : les données à envoyer dans l'événement
     */
    public function broadcastWith()
    {
        return [
            'id' => $this->chat->id,
            'message' => $this->chat->message,
            'sender' => $this->chat->sender, // attention, cette propriété doit exister
            'created_at' => $this->chat->created_at,
        ];
    }
}
