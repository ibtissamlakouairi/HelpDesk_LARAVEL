<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Departement;
use App\Models\Ticket;
use App\Models\Priorite;
use Illuminate\Support\Facades\Auth;


class RechercheController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');
        $role = Auth::user()->role;

        if ($role === 'admin') {
            $results = [
                'tickets' => \App\Models\Ticket::where('titre', 'like', "%{$query}%")->get(),
                'agents' => \App\Models\User::where('role', 'agent')->where('name', 'like', "%{$query}%")->get(),
                'techniciens' => \App\Models\User::where('role', 'technicien')->where('name', 'like', "%{$query}%")->get(),
            ];
        } elseif ($role === 'technicien') {
            $results = [
                'tickets' => \App\Models\Ticket::where('titre', 'like', "%{$query}%")->get(),
            ];
        } else {
            $results = [
                'mesTickets' => \App\Models\Ticket::where('user_id', Auth::id())
                    ->where('titre', 'like', "%{$query}%")->get(),
            ];
        }

        return view('recherche.resultats', compact('results', 'query'));
    }

}
