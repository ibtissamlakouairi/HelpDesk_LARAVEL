<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\MaterialDeclaration;



class DashboardController extends Controller
{
    public function index()
    {
        $total = Ticket::where('status_id', 2)->count();
        $totalT = Ticket::whereIn('status_id', [1, 2, 3,4])->count();

        $resolus = Ticket::where('status_id', 4)->count();

        $tauxCompletion = ($totalT > 0) ? round(($resolus * 100) / $totalT, 2) : 0;

        $aujourdhui = Carbon::today();
        $ticketsAujourdhui = Ticket::whereDate('created_at', $aujourdhui)->count();

        $declarationsEnAttente = MaterialDeclaration::where('status', 'en attente')->count();

        $totalDeclarationsMateriel = MaterialDeclaration::count();

        $enAttente = Ticket::where('status_id', 1)->count();
        $enCours = Ticket::where('status_id', 2)->count();
        $resolus = Ticket::where('status_id', 4)->count();

        // Initialiser les jours de la semaine (Lundi = 0 à Dimanche = 6)
        $joursSemaine = [
            0 => 'Lun.', 1 => 'Mar.', 2 => 'Mer.', 3 => 'Jeu.',
            4 => 'Ven.', 5 => 'Sam.', 6 => 'Dim.'
        ];

        // Requête pour compter les tickets par jour de la semaine
        $ticketsParJour = Ticket::selectRaw('WEEKDAY(created_at) as jour, COUNT(*) as total')
            ->groupBy('jour')
            ->pluck('total', 'jour')
            ->toArray();

        // Créer un tableau complet avec 0 pour les jours sans tickets
        $ticketsSemaine = [];
        foreach (range(0, 6) as $jour) {
            $ticketsSemaine[] = $ticketsParJour[$jour] ?? 0;
        }


        return view('admin.dashboard', compact(
            'total', 'totalT','resolus', 'tauxCompletion','ticketsAujourdhui',
            'declarationsEnAttente','totalDeclarationsMateriel','enAttente', 'enCours', 'resolus',
            'ticketsSemaine', 'joursSemaine'));
    }


}
