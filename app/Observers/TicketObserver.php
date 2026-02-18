<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Mail\TicketResolvedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Notifications\TicketResolvedNotification;


class TicketObserver
{
    /**
     * Handle the Ticket "created" event.
     */
    public function created(Ticket $ticket): void
    {

    }

    /**
     * Handle the Ticket "updated" event.
     */

    /*public function updated(Ticket $ticket)
    {

        // Vérifie si le statut vient d'être changé en "résolu" (status_id == 4)
        if ($ticket->isDirty('status_id') && $ticket->status_id == 4) {
            // Récupère l'agent lié au ticket
            $agent = $ticket->agent;
            if ($agent && $agent->role === 'agent') {
                // Envoie un email à l'agent pour l'informer que son ticket est résolu
                Mail::to($agent->email)->send(new TicketResolvedMail($ticket));
            }
        }
    }
    */

    public function updating(Ticket $ticket)
    {
        if ($ticket->isDirty('status_id') && $ticket->status_id == 4) {
            $agent = User::find($ticket->agent_id);
            if ($agent && $agent->role === 'agent') {
                $agent->notify(new TicketResolvedNotification($ticket));
            }
        }
    }


/**
     * Handle the Ticket "deleted" event.
     */
    public function deleted(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "restored" event.
     */
    public function restored(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "force deleted" event.
     */
    public function forceDeleted(Ticket $ticket): void
    {
        //
    }






}
