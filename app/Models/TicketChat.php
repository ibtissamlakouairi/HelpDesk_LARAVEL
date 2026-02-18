<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketChat extends Model
{
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }



    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

}
