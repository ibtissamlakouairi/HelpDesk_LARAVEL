<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Priorite extends Model
{
    protected $table = 'priorites';

    protected $fillable = ['nom', 'level', 'description'];

    // Si tu souhaites personnaliser les dates (si tu as une colonne 'created_at' ou 'updated_at')
    public $timestamps = true; // Assure-toi que tu veux que Laravel gère les timestamps

    // Si tu n'as pas besoin de timestamps automatiques, tu peux les désactiver en mettant cette ligne à false
    // public $timestamps = false;
}
