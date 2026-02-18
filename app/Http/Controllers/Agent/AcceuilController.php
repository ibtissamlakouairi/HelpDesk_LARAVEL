<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Departement;
use Illuminate\Support\Facades\DB;

class AcceuilController extends Controller
{
    public function index()
    {
        $agentId = Auth::id();

        if (!$agentId) {
            return redirect()->route('login');
        }

        // Statistiques principales
        $totalT = Ticket::whereIn('status_id', [1, 2, 3,4,5])->count();
        $ticketsEnAttente = Ticket::where('agent_id', $agentId)->where('status_id', 1)->count();
        $ticketsEnCours = Ticket::where('agent_id', $agentId)->where('status_id', 2)->count();
        $ticketsEnPause = Ticket::where('agent_id', $agentId)->where('status_id', 3)->count();
        $ticketsResolus = Ticket::where('agent_id', $agentId)->where('status_id', 4)->count();
        $ticketsRejectes = Ticket::where('agent_id', $agentId)->where('status_id', 4)->count();

        // Tickets par type et département (bar chart)
        $ticketsParDepartementType = Ticket::select('departement_id', 'type_panne', DB::raw('count(*) as total'))
            ->where('agent_id', $agentId)
            ->groupBy('departement_id', 'type_panne')
            ->get();

        // Tickets par jour de la semaine
        $ticketsParJour = Ticket::select(DB::raw('DAYOFWEEK(created_at) as jour_ordre'), DB::raw('count(*) as total'))
            ->where('agent_id', $agentId)
            ->groupBy(DB::raw('DAYOFWEEK(created_at)')) // Utilise DAYOFWEEK dans le GROUP BY
            ->orderByRaw('FIELD(DAYOFWEEK(created_at), 1, 2, 3, 4, 5, 6, 7)') // Ordre des jours de la semaine
            ->get();

// Récupération du nom des jours (lundi, mardi, etc.)
        $joursDeLaSemaine = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $ticketsParJourAvecNom = $ticketsParJour->map(function($item) use ($joursDeLaSemaine) {
            $item->jour = $joursDeLaSemaine[$item->jour_ordre - 1]; // Conversion du jour en nom (lundi, mardi, etc.)
            unset($item->jour_ordre); // Supprime la colonne 'jour_ordre' utilisée pour l'ordre
            return $item;
        });


        // Tickets par département (camembert)
        $ticketsParDepartement = Ticket::select('departement_id', DB::raw('count(*) as total'))
            ->where('agent_id', $agentId)
            ->groupBy('departement_id')
            ->get();

        // Liste des noms de départements
        $departements = Departement::pluck('nom', 'id');

        return view('agent.acceuil', compact(
            'totalT','ticketsEnAttente',
            'ticketsEnCours',
            'ticketsResolus',
            'ticketsRejectes'
            ,'ticketsEnPause',
            'ticketsParDepartementType',
            'ticketsParJour',
            'ticketsParDepartement',
            'departements'
        ));

    }
}
