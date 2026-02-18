<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller; // <- Important
use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController extends Controller
{

    public function index()
    {
        $departements = Departement::all();
        return view('admin.departement.index', compact('departements'));
    }

    public function create()
    {
        return view('admin.departement.create');
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        // Création du département
        Departement::create([
            'nom' => $request->nom,
        ]);

        return redirect()->route('admin.departement.index')->with('success', 'Département ajouté avec succès.');
    }

    public function edit($id)
    {
        $departement = Departement::findOrFail($id);
        return view('admin.departement.edit', compact('departement'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $departement = Departement::findOrFail($id);
        $departement->update([
            'nom' => $request->nom,
        ]);

        return redirect()->route('admin.departement.index')->with('success', 'Département mis à jour.');
    }

    public function destroy($id)
    {
        $departement = Departement::findOrFail($id);
        $departement->delete();

        return redirect()->route('admin.departement.index')->with('success', 'Département supprimé.');
    }

}
