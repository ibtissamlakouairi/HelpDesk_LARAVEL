<?php

namespace App\Http\Controllers\Agent;
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;

class HistoriqueController extends Controller
{
    public function index()
    {
        // Exemple : si 3 = Rejeté, 4 = Terminé
        $tickets = Ticket::where('agent_id', Auth::id())
            ->whereIn('status_id', [3, 4]) // adapte selon tes vraies valeurs
            ->orderBy('created_at', 'desc')
            ->with('technicien') // si relation définie (voir étape suivante)
            ->get();

        return view('agent.historique.index', compact('tickets'));
    }
}
