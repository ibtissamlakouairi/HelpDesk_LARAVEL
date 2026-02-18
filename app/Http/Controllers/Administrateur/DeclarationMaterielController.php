<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\MaterialDeclaration;

class DeclarationMaterielController extends Controller
{

    public function recherche(Request $request)
    {
        $query = $request->input('query');

        $declarations = DeclarationMateriel::with(['user']) // si tu as une relation avec User (facultatif)
        ->where(function ($queryBuilder) use ($query) {
            $queryBuilder->where('id', 'like', "%{$query}%")
                ->orWhere('user_id', 'like', "%{$query}%")
                ->orWhere('material_name', 'like', "%{$query}%")
                ->orWhere('serial_number', 'like', "%{$query}%")
                ->orWhere('location', 'like', "%{$query}%")
                ->orWhere('status', 'like', "%{$query}%")
                ->orWhereHas('user', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%"); // si tu veux permettre la recherche par nom d'utilisateur
                });
        })
            ->get();

        $titre = "Résultats de la recherche pour : \"$query\"";

        return view('admin.declarationmateriel.index', compact('declarations', 'titre'));
    }

    public function index()
    {
        $declarations = MaterialDeclaration::orderBy('created_at', 'desc')->get();
        return view('admin.declarationmateriel.index', compact('declarations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $declaration = MaterialDeclaration::findOrFail($id);
        $declaration->status = $request->status;
        $declaration->save();

        return redirect()->route('admin.declarationmateriel.index')->with('success', 'Statut mis à jour.');
    }

    public function destroy($id)
    {
        $declaration = MaterialDeclaration::findOrFail($id);
        $declaration->delete();

        return redirect()->route('admin.declarationmateriel.index')->with('success', 'Déclaration supprimée avec succès.');
    }

    public function show($id)
    {
        $declaration = MaterialDeclaration::where('user_id', auth()->id())->findOrFail($id);
        return view('admin.declarationmateriel.voir', compact('declaration'));
    }
}
