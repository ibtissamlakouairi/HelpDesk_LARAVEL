<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriqueAController extends Controller
{

    public function recherche(Request $request)
    {
        $query = $request->input('query');

        $tickets = Ticket::with(['admin', 'departement', 'status', 'technicien', 'agent'])
            ->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('id', 'like', "%{$query}%")
                    ->orWhere('titre', 'like', "%{$query}%")
                    ->orWhere('type_panne', 'like', "%{$query}%")
                    ->orWhere('departement_id', 'like', "%{$query}%")
                    ->orWhere('agent_id', 'like', "%{$query}%")
                    ->orWhere('technicien_id', 'like', "%{$query}%")
                    ->orWhere('created_at', 'like', "%{$query}%")
                    ->orWhereHas('agent', function ($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                    })
                    ->orWhereHas('technicien', function ($q) use ($query) {$q->where('name', 'like', "%{$query}%");
                    });
            })
            ->get();

        $statuses = Status::all();

        $titre = "Résultats de la recherche pour : \"$query\"";

        return view('admin.historique.index', compact('tickets', 'statuses', 'titre'));
    }

    public function historique()
    {
        $tickets = Ticket::with(['departement', 'priorite', 'status', 'agent', 'technicien'])
            ->whereIn('status_id', [4, 5])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.historique.index', compact('tickets'));
    }
    public function voir($id)
    {
        $ticket = Ticket::with(['departement', 'priorite', 'status', 'agent', 'technicien'])
            ->whereIn('status_id', [4, 5]) // uniquement les tickets fermés ou résolus
            ->findOrFail($id);

          return view('admin.historique.voir', compact('ticket'));
          }
}
