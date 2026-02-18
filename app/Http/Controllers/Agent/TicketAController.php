<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketAController extends Controller
{
    // Méthode index pour afficher les tickets avec filtres
    public function index(Request $request)
    {
        $agentId = Auth::id();

        if (!$agentId) {
            return redirect()->route('login');
        }

        $filter = $request->query('filter');

        $query = Ticket::where('agent_id', $agentId);

        // Appliquer le filtre si défini
        if ($filter === 'urgent') {
            $query->orderBy('priorite_id', 'asc');
        } elseif (in_array($filter, ['status_1', 'status_2', 'status_3', 'status_4', 'status_5'])) {
            $statusId = intval(str_replace('status_', '', $filter));
            $query->where('status_id', $statusId);
        }

        $tickets = $query->latest()->get();

        // Statuts pour les boutons
        $statuses = \App\Models\Status::all();


        // Compter les tickets rejetés
        $rejectedTicketsCount = Ticket::where('agent_id', $agentId)
            ->where('status_id', 5) // Remplace 3 par le bon ID du statut "rejeté"
            ->count();

        return view('agent.mestickets.index', compact('tickets', 'statuses', 'filter','rejectedTicketsCount'));

    }

    // Méthode pour afficher le formulaire de création de ticket
    public function create()
    {
        $departements = Departement::all();
        return view('agent.nvtickets.create', compact('departements'));
    }

    // Méthode pour enregistrer un nouveau ticket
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
            'agent_id' => Auth::id(),
            'status_id' => 1,
        ]);

        if ($request->hasFile('fichier_joint')) {
            $path = $request->file('fichier_joint')->store('tickets', 'public');
            $ticket->fichier_joint = $path;
            $ticket->save();
        }

        return redirect()->route('agent.mestickets.index')->with('success', 'Ticket envoyé avec succès.');
    }

    public function edit($id)
    {
        $ticket = Ticket::where('agent_id', Auth::id())->findOrFail($id);
        $departements = Departement::all();
        return view('agent.mestickets.edit', compact('ticket', 'departements'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::where('agent_id', Auth::id())->findOrFail($id);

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

        return redirect()->route('agent.mestickets.index')->with('success', 'Ticket modifié avec succès.');
    }

    public function show($id)
    {
        $ticket = Ticket::with(['departement', 'technicien'])
            ->where('agent_id', Auth::id())
            ->findOrFail($id);

        return view('agent.mestickets.show', compact('ticket'));
    }

    public function showHistorique($id)
    {
        $ticket = Ticket::with(['departement', 'technicien'])
            ->where('agent_id', Auth::id())
            ->findOrFail($id);

        return view('agent.historique.showHistorique', compact('ticket'));
    }

    public function historique()
    {
        $agentId = Auth::id();

        $tickets = Ticket::where('agent_id', $agentId)
            ->whereIn('status_id', ['4', '5'])
            ->latest()
            ->get();

        return view('agent.historique.index', compact('tickets'));
    }

    public function filteredTickets(Request $request)
    {
        $agentId = Auth::id();
        $status = $request->input('status');

        $query = Ticket::where('agent_id', $agentId);

        if ($status !== null && $status !== 'all') {
            $query->where('status_id', $status);
        }

        $tickets = $query->latest()->get();

        return view('agent.mestickets.index', compact('tickets', 'status'));
    }
}
