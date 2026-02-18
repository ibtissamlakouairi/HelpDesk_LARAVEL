<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('ticket.{ticketId}', function ($user, $ticketId) {
    $ticket = \App\Models\Ticket::find($ticketId);
    return $ticket && ($user->id === $ticket->agent_id || $user->id === $ticket->technicien_id);
});
