<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;



class TechnicienController extends Controller
{
    public function index()
    {
        // Affiche les techniciens avec leurs départements
        $techniciens = User::with('departement')->where('role', 'technicien')->get();
        return view('admin.technicien.index', compact('techniciens'));
    }

    public function create()
    {
        // Affiche le formulaire avec la liste des départements
        $departements = Departement::all();
        return view('admin.technicien.create', compact('departements'));
    }

    public function voir($id)
    {
        $technicien = User::where('id', $id)
            ->where('role', 'technicien')
            ->firstOrFail();
        return view('admin.technicien.voir', compact('technicien'));
    }


    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
            'departement_id' => 'required|exists:departements,id',
        ]);

        // Création du technicien
        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'departement_id' => $request->departement_id,
            'role' => 'technicien',
        ]);

        return redirect()->route('admin.technicien')->with('success', 'Technicien créé avec succès.');
    }

    public function edit($id)
    {
        // Récupère le technicien et tous les départements pour le formulaire
        $technicien = User::findOrFail($id);
        $departements = Departement::all();
        return view('admin.technicien.edit', compact('technicien', 'departements'));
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

        $technicien = User::findOrFail($id);

        // Mise à jour
        $technicien->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'departement_id' => $request->departement_id,
        ]);

        if ($request->password) {
            $technicien->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.technicien')->with('success', 'Technicien mis à jour.');
    }

    public function destroy($id)
    {
        // Suppression du technicien
        User::destroy($id);
        return redirect()->route('admin.technicien')->with('success', 'Technicien supprimé.');
    }

    public function massDestroy(Request $request)
    {
        // Suppression multiple (optionnel à ajouter)
        $ids = $request->input('ids');
        if (!empty($ids)) {
            User::whereIn('id', $ids)->where('role', 'technicien')->delete();
        }

        return response()->noContent();
    }
}
