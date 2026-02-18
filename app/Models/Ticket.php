<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type_panne',
        'departement_id',
        'priorite_id',
        'status_id',
        'agent_id',
        'technicien_id',
        'fichier_joint',
    ];

    // Relations

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function priorite()
    {
        return $this->belongsTo(Priorite::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function technicien()
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }

    public function chats()
    {
        return $this->hasMany(TicketChat::class);
    }






}
