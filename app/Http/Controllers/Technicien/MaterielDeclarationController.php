<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\MaterialDeclaration;
use App\Notifications\TicketResolvedNotification;
use Illuminate\Support\Facades\Auth;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;


class MaterielDeclarationController extends Controller
{
    public function recherche(Request $request)
    {
        $query = $request->input('query');
        $declarations = MaterialDeclaration::where('user_id', auth()->id())->get();

        $materielDeclarations = MaterialDeclaration::where('user_id', auth()->id())
            ->where(function ($queryBuilder) use ($query) {
                $queryBuilder->where('id', 'like', "%{$query}%")
                    ->orWhere('material_name', 'like', "%{$query}%")
                    ->orWhere('serial_number', 'like', "%{$query}%")
                    ->orWhere('reference', 'like', "%{$query}%")
                    ->orWhere('status', 'like', "%{$query}%");
            })
            ->get();
        $titre = "Résultats de la recherche pour : \"$query\"";

        return view('technicien.materiel_declarations.index', compact('materielDeclarations', 'titre', 'declarations'));
    }

    public function index()
    {
        $declarations = MaterialDeclaration::where('user_id', auth()->id())->get();
        return view('technicien.materiel_declarations.index', compact('declarations'));
    }

    public function create()
    {
        return view('technicien.materiel_declarations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'reference'=> 'nullable|string|max:255',
            'quantite' => 'nullable|integer|min:1', // facultatif
            'location'=> 'nullable|string|max:255',
            'action_date' => 'required|date',
            'comment' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
        }

        MaterialDeclaration::create([
            'user_id' => auth()->id(),
            'material_name' => $request->material_name,
            'serial_number' => $request->serial_number,
            'reference'=> $request->reference,
            'quantite' => $request->quantite ?? 1, // ici la valeur par défaut
            'status' => 'en attente', // valeur forcée par défaut ici
            'location'=> $request->location,
            'action_date' => $request->action_date,
            'comment' => $request->comment,
            'attachment_path' => $path,
        ]);

        return redirect()->route('technicien.materiel_declarations.index')->with('success', 'Déclaration ajoutée.');
    }

    public function edit($id)
    {
        $declaration = MaterialDeclaration::where('user_id', auth()->id())->findOrFail($id);
        return view('technicien.materiel_declarations.edit', compact('declaration'));
    }
    public function update(Request $request, $id)
    {
        $declaration = MaterialDeclaration::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'material_name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'reference'=> 'nullable|string|max:255',
            'quantite' => 'required|string|max:255',
            'location'=> 'nullable|string|max:255',
            'action_date' => 'required|date',
            'comment' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
        ]);

        // Gérer la pièce jointe si elle est fournie
        if ($request->hasFile('attachment')) {
            // Supprimer l’ancienne pièce jointe s’il y en avait une
            if ($declaration->attachment_path) {
                Storage::disk('public')->delete($declaration->attachment_path);
            }

            $declaration->attachment_path = $request->file('attachment')->store('attachments', 'public');
        }

        $declaration->update([
            'material_name' => $request->material_name,
            'serial_number' => $request->serial_number,
            'reference'=> $request->reference,
            'quantite' => $request->quantite,
            'status' => $request->status ?? $declaration->status,
            'location'=> $request->location,
            'action_date' => $request->action_date,
            'comment' => $request->comment,
            'attachment_path' => $declaration->attachment_path,
        ]);

        return redirect()->route('technicien.materiel_declarations.index')->with('success', 'Déclaration mise à jour.');
    }

    public function destroy($id)
    {
        $declaration = MaterialDeclaration::where('user_id', auth()->id())->findOrFail($id);

        // Supprimer le fichier joint s’il existe
        if ($declaration->attachment_path) {
            Storage::disk('public')->delete($declaration->attachment_path);
        }

        $declaration->delete();

        return redirect()->route('technicien.materiel_declarations.index')->with('success', 'Déclaration supprimée.');
    }

    public function show($id)
    {
        $declaration = MaterialDeclaration::where('user_id', auth()->id())->findOrFail($id);
        return view('technicien.materiel_declarations.show', compact('declaration'));
    }

}
