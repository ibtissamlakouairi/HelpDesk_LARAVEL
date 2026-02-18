<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    public function index()
    {
        // Affiche tous les agents avec leurs départements
        $agents = User::with('departement')->where('role', 'agent')->get();
        return view('admin.agent.index', compact('agents'));
    }

    public function create()
    {
        // Affiche le formulaire de création d'un agent
        $departements = Departement::all();
        return view('admin.agent.create', compact('departements'));
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'departement_id' => 'required|exists:departements,id',
            'password' => 'required|confirmed',
        ]);

        // Création de l'agent
        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'departement_id' => $request->departement_id,
            'password' => Hash::make($request->password),
            'role' => 'agent',
        ]);

        return redirect()->route('admin.agent')->with('success', 'Agent créé avec succès.');
    }

    public function edit($id)
    {
        // Récupère un agent pour édition
        $agent = User::findOrFail($id);
        $departements = Departement::all();
        return view('admin.agent.edit', compact('agent', 'departements'));
    }

    public function update(Request $request, $id)
    {
        // Validation des données
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'departement_id' => 'required|exists:departements,id',
        ]);

        $agent = User::findOrFail($id);

        // Mise à jour des données de base
        $agent->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'departement_id' => $request->departement_id,
        ]);

        // Mise à jour du mot de passe s'il est renseigné
        if ($request->password) {
            $agent->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.agent')->with('success', 'Agent mis à jour.');
    }

    public function destroy($id)
    {
        // Suppression d'un agent
        User::destroy($id);
        return redirect()->route('admin.agent')->with('success', 'Agent supprimé.');
    }

    public function massDestroy(Request $request)
    {
        // Suppression multiple
        $ids = $request->input('ids');
        if (!empty($ids)) {
            User::whereIn('id', $ids)->where('role', 'agent')->delete();
        }

        return response()->noContent();
    }
}
