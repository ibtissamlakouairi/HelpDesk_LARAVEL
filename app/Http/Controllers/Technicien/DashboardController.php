<?php

namespace App\Http\Controllers\Technicien;

class DashboardController
{
    public function index()
    {
        $user = Auth::user();

        $totalTicketsAssignes = Ticket::where('assigned_to', $user->id)->count();

        // Détail par statut
        $ticketsEnAttente = Ticket::where('assigned_to', $technicienId)
            ->where('status_id', 1)->count();

        $ticketsEnCours = Ticket::where('assigned_to', $technicienId)
            ->where('status_id', 2)->count();

        $ticketsResolus = Ticket::where('assigned_to', $technicienId)
            ->where('status_id', 4)->count();

        // Taux de résolution
        $tauxResolution = ($totalTickets > 0)
            ? round(($ticketsResolus * 100) / $totalTickets, 2)
            : 0;

        // Déclarations de matériel envoyées par le technicien
        $totalDeclarations = MaterialDeclaration::where('user_id', $technicienId)->count();

        $declarationsAttente = MaterialDeclaration::where('user_id', $technicienId)
            ->where('status', 'en attente')->count();

        $declarationsAcceptees = MaterialDeclaration::where('user_id', $technicienId)
            ->where('status', 'acceptee')->count();

        $declarationsRefusees = MaterialDeclaration::where('user_id', $technicienId)
            ->where('status', 'refusee')->count();

        return view('technicien.dashboard', compact(
            'totalTickets',
            'ticketsEnAttente',
            'ticketsEnCours',
            'ticketsResolus',
            'tauxResolution',
            'totalDeclarations',
            'declarationsAttente',
            'declarationsAcceptees',
            'declarationsRefusees'
        ));
    }

}
