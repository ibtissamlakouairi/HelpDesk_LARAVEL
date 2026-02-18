<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Departement;
use App\Models\Priorite;
use App\Models\User;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TicketNotification;
use Carbon\Carbon;


class TicketController extends Controller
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

        return view('admin.tickets.index', compact('tickets', 'statuses', 'titre'));
    }


    /**
     * Afficher tous les tickets.
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter');

        $query = Ticket::with(['departement', 'priorite', 'status', 'technicien']);

        switch ($filter) {
            case 'today':
                $query->whereDate('created_at', \Carbon\Carbon::today());
                break;
            case 'status_1':
                $query->where('status_id', 1);
                break;
            case 'status_2':
                $query->where('status_id', 2);
                break;
            case 'status_3':
                $query->where('status_id', 3);
                break;
            case 'status_4':
                $query->where('status_id', 4);
                break;
            case 'status_5':
                $query->where('status_id', 5);
                break;
            case 'urgent':
                $query->orderBy('priorite_id', 'asc');
                break;
            case 'agent_today':
                $query->where('agent_id', auth()->id())
                    ->whereDate('created_at', \Carbon\Carbon::today());
                break;
            default:
                // aucun filtre
                break;
        }

        if ($filter !== 'urgent') {
            $query->orderBy('created_at', 'desc');
        }

        // Ici on exécute la requête filtrée
        $tickets = $query->get();

        $priorites = Priorite::all(); // récupère toutes les priorités
        $techniciens = User::where('role', 'technicien')->get(); // adapte selon ton modèle

        return view('admin.tickets.index', compact('tickets', 'priorites', 'techniciens'));
    }




    public function voir($id)
    {
        $ticket = Ticket::with(['departement', 'priorite', 'status', 'agent', 'technicien'])->findOrFail($id);
        return view('admin.tickets.voir', compact('ticket'));
    }

    /**
     * Afficher le formulaire de création d’un ticket.
     */
    public function create()
    {
        $departements = Departement::all();
        $priorites = Priorite::all();
        $statuses = Status::all();
        $agents = User::where('role', 'agent')->get();
        $techniciens = User::where('role', 'technicien')->get();

        return view('admin.tickets.create', compact(
            'departements', 'priorites', 'statuses', 'agents', 'techniciens'
        ));
    }

    /**
     * Enregistrer un nouveau ticket.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_panne' => 'required|string',
            'departement_id' => 'required|exists:departements,id',
            'priorite_id' => 'required|exists:priorites,id',
            'status_id' => 'required|exists:statuses,id',
            'agent_id' => 'required|exists:users,id',
            'technicien_id' => 'required|exists:users,id',
            'fichier_joint' => 'nullable|file|mimes:jpg,png,pdf,docx|max:2048',
        ]);

        // Gestion du fichier joint
        $filename = null;
        if ($request->hasFile('fichier_joint')) {
            $filename = $request->file('fichier_joint')->store('tickets', 'public');
        }

        // Création du ticket
        $ticket = Ticket::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'type_panne' => $request->type_panne,
            'departement_id' => $request->departement_id,
            'priorite_id' => $request->priorite_id,
            'status_id' => $request->status_id,
            'agent_id' => $request->agent_id,
            'technicien_id' => $request->technicien_id,
            'fichier_joint' => $filename,
        ]);

        // Notification à l’agent
        $agent = User::find($request->agent_id);
        Notification::send($agent, new TicketNotification("Votre demande #{$ticket->id} a été créée avec succès."));

        return redirect()->route('admin.tickets')->with('success', 'Ticket créé avec succès');
    }

    /**
     * Afficher le formulaire d’édition d’un ticket.
     */
    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        $departements = Departement::all();
        $priorites = Priorite::all();
        $statuses = Status::all();
        $agents = User::where('role', 'agent')->get();
        $techniciens = User::where('role', 'technicien')->get();

        return view('admin.tickets.edit', compact(
            'ticket', 'departements', 'priorites', 'statuses', 'agents', 'techniciens'
        ));
    }

    /**
     * Mettre à jour un ticket.
     */
    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_panne' => 'required|string',
            'departement_id' => 'required|exists:departements,id',
            'priorite_id' => 'required|exists:priorites,id',
            'status_id' => 'required|exists:statuses,id',
            'agent_id' => 'required|exists:users,id',
            'technicien_id' => 'required|exists:users,id',
            'fichier_joint' => 'nullable|file|mimes:jpg,png,pdf,docx|max:2048',
        ]);

        // Mise à jour du fichier joint
        $filename = $ticket->fichier_joint;
        if ($request->hasFile('fichier_joint')) {
            $filename = $request->file('fichier_joint')->store('tickets', 'public');
        }

        $ticket->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'type_panne' => $request->type_panne,
            'departement_id' => $request->departement_id,
            'priorite_id' => $request->priorite_id,
            'status_id' => $request->status_id,
            'agent_id' => $request->agent_id,
            'technicien_id' => $request->technicien_id,
            'fichier_joint' => $filename,
        ]);

        // Notification selon le nouveau statut
        $agent = User::find($ticket->agent_id);
        $status = Status::find($ticket->status_id)->nom;

        $message = match (strtolower($status)) {
            'accepté' => "Votre demande #{$ticket->id} a été acceptée par un technicien.",
            'rejeté' => "Votre demande #{$ticket->id} a été rejetée.",
            default => "Le statut de votre demande #{$ticket->id} a été mis à jour : {$status}.",
        };

        Notification::send($agent, new TicketNotification($message));

        return redirect()->route('admin.tickets')->with('success', 'Ticket mis à jour avec succès');
    }

    /**
     * Supprimer un ticket.
     */
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);

        // Suppression du fichier joint s’il existe
        if ($ticket->fichier_joint && file_exists(public_path('storage/' . $ticket->fichier_joint))) {
            unlink(public_path('storage/' . $ticket->fichier_joint));
        }

        $ticket->delete();

        return redirect()->route('admin.tickets')->with('success', 'Ticket supprimé avec succès');
    }
}
