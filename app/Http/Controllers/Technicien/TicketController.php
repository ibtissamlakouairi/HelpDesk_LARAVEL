<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Notifications\TicketResolvedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;

class TicketController extends Controller
{

    public function recherche(Request $request)
    {
        $query = $request->input('query');

        $tickets = Ticket::with(['agent', 'technicien', 'departement', 'status']) // Charger relations si besoin
        ->where(function ($queryBuilder) use ($query) {
            $queryBuilder->where('id', 'like', "%{$query}%")
                ->orWhere('titre', 'like', "%{$query}%")
                ->orWhere('type_panne', 'like', "%{$query}%")
                ->orWhere('departement_id', 'like', "%{$query}%")  // si c'est un ID numérique, 'like' n'est pas idéal, préfére '='
                ->orWhere('agent_id', 'like', "%{$query}%")
                ->orWhere('technicien_id', 'like', "%{$query}%")
                ->orWhere('created_at', 'like', "%{$query}%");  // ici recherche par chaîne dans datetime
        })
            ->orWhereHas('agent', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ;
            })
            ->orWhereHas('technicien', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ;
            })
            ->get();

        $statuses = Status::all();

        $titre = "Résultats de la recherche pour : \"$query\"";

        return view('technicien.tickets.filtre', compact('tickets', 'statuses', 'titre'));
    }


        // Affichage des statistiques du technicien sur l'accueil
    public function index()
    {
        $technicienId = Auth::id();

        if (!$technicienId) {
            return redirect()->route('login');
        }

        $ticketsEnAttente = Ticket::where('technicien_id', $technicienId)->where('status_id', 2)->count();
        $ticketsEnCours = Ticket::where('technicien_id', $technicienId)->where('status_id', 4)->count();
        $ticketsResolus = Ticket::where('technicien_id', $technicienId)->where('status_id', 11)->count();
        $ticketsRejectes = Ticket::where('technicien_id', $technicienId)->where('status_id', 12)->count();

        $ticketsParDepartementType = Ticket::select('departement_id', 'type_panne', DB::raw('count(*) as total'))
            ->where('technicien_id', $technicienId)
            ->groupBy('departement_id', 'type_panne')
            ->get();

        $ticketsParJour = Ticket::select(DB::raw('DAYOFWEEK(created_at) as jour_ordre'), DB::raw('count(*) as total'))
            ->where('technicien_id', $technicienId)
            ->groupBy(DB::raw('DAYOFWEEK(created_at)'))
            ->orderByRaw('FIELD(DAYOFWEEK(created_at), 1,2,3,4,5,6,7)')
            ->get();

        $joursDeLaSemaine = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $ticketsParJourAvecNom = $ticketsParJour->map(function ($item) use ($joursDeLaSemaine) {
            $item->jour = $joursDeLaSemaine[$item->jour_ordre - 1];
            unset($item->jour_ordre);
            return $item;
        });

        $ticketsParDepartement = Ticket::select('departement_id', DB::raw('count(*) as total'))
            ->where('technicien_id', $technicienId)
            ->groupBy('departement_id')
            ->get();

        $departements = Departement::pluck('nom', 'id');

        return view('technicien.dashboard', compact(
            'ticketsEnAttente',
            'ticketsEnCours',
            'ticketsResolus',
            'ticketsRejectes',
            'ticketsParDepartementType',
            'ticketsParJour',
            'ticketsParDepartement',
            'departements',
            'ticketsParJourAvecNom'
        ));
    }

    // Système d'affichage filtré par statut
    public function chargerTickets($filtre, $titre)
    {
        $tickets = $filtre();
        $statuses = Status::all();

        return view('technicien.tickets.filtre', compact('tickets', 'statuses'))->with('titre', $titre);
    }

    public function tous()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())
                ->latest()
                ->get();
        }, 'Tous mes tickets');
    }

    public function urgents()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())
                ->orderBy('priorite_id', 'asc')
                ->get();
        }, 'Tickets triés par urgence');
    }

    public function enAttente()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())->where('status_id', 1)->get();
        }, 'Tickets en attente');
    }

    public function enCours()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())->where('status_id', 2)->get();
        }, 'Tickets en cours');
    }

    public function enPause()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())->where('status_id', 3)->get();
        }, 'Tickets en pause');
    }

    public function resolus()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())->where('status_id', 4)->get();
        }, 'Tickets résolus');
    }

    public function rejetes()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())->where('status_id', 5)->get();
        }, 'Tickets rejetés');
    }

    public function showTickets()
    {
        $technicienId = Auth::id();

        $tickets = Ticket::where('technicien_id', $technicienId)
            ->whereIn('status_id', ['1', '2', '3'])
            ->latest()
            ->get();

        return view('technicien.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $departements = Departement::all();
        return view('technicien.nvtickets.create', compact('departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_panne' => 'required|string|max:255',
            'departement_id' => 'required|integer|exists:departements,id',
            'fichier_joint' => 'nullable|file|mimes:jpg,png,pdf,doc,docx|max:2048',
        ]);

        $ticket = Ticket::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'type_panne' => $request->type_panne,
            'departement_id' => $request->departement_id,
            'technicien_id' => Auth::id(),
            'status_id' => 1,
        ]);

        if ($request->hasFile('fichier_joint')) {
            $path = $request->file('fichier_joint')->store('tickets', 'public');
            $ticket->fichier_joint = $path;
            $ticket->save();
        }

        return redirect()->route('technicien.tickets.index')->with('success', 'Ticket envoyé avec succès.');
    }

    public function edit($id)
    {
        $ticket = Ticket::where('technicien_id', Auth::id())->findOrFail($id);
        $departements = Departement::all();
        return view('technicien.tickets.edit', compact('ticket', 'departements'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::where('technicien_id', Auth::id())->findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_panne' => 'required|string|max:255',
            'departement_id' => 'required|integer|exists:departements,id',
            'fichier_joint' => 'nullable|file|mimes:jpg,png,pdf,doc,docx|max:2048',
        ]);

        $ticket->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'type_panne' => $request->type_panne,
            'departement_id' => $request->departement_id,
        ]);

        if ($request->hasFile('fichier_joint')) {
            $path = $request->file('fichier_joint')->store('tickets', 'public');
            $ticket->fichier_joint = $path;
            $ticket->save();
        }

        $ticket->status_id = $request->status_id;
        $ticket->save();

        // Si le ticket est mis en "résolus", on envoie l'email
        if ($ticket->status_id == 4) {  // 4 = Résolus
            Mail::to($ticket->agent->email)->send(new TicketResolvedNotification($ticket));
        }

        return redirect()->route('technicien.tickets.index')->with('success', 'Ticket modifié avec succès.');
    }

    public function show($id)
    {
        $ticket = Ticket::with(['departement', 'agent'])
            ->where('technicien_id', Auth::id())
            ->findOrFail($id);

        return view('technicien.tickets.show', compact('ticket'));
    }

    public function showHistorique($id)
    {
        $ticket = Ticket::with(['departement', 'agent'])
            ->where('technicien_id', Auth::id())
            ->findOrFail($id);

        return view('technicien.historique.voir', compact('ticket'));
    }

    public function historique()
    {
        $technicienId = Auth::id();

        $tickets = Ticket::where('technicien_id', $technicienId)
            ->whereIn('status_id', ['4', '5']) // Résolus ou Rejetés
            ->latest()
            ->get();

        return view('technicien.historique.show', compact('tickets'));
    }

    public function changerStatus(Request $request, $id)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $ticket = Ticket::where('technicien_id', Auth::id())->findOrFail($id);
        $ticket->status_id = $request->status_id;
        $ticket->updated_at = now();
        $ticket->save();

        return redirect()->back()->with('success', 'Le statut du ticket a été mis à jour avec succès.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $ticket = Ticket::where('technicien_id', Auth::id())->findOrFail($id);
        $ticket->status_id = $request->status_id;
        $ticket->save();

        return redirect()->back()->with('success', 'Statut du ticket mis à jour avec succès.');
    }

    public function aujourdhui()
    {
        return $this->chargerTickets(function () {
            return Ticket::where('technicien_id', Auth::id())
                ->whereDate('created_at', now()->toDateString()) // filtre sur la date d'aujourd'hui
                ->get();
        }, 'Tickets créés aujourd\'hui');
    }

}
