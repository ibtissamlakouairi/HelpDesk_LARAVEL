<?php
namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $statuses = Status::all();
        return view('admin.status.index', compact('statuses'));
    }

    public function create()
    {
        return view('admin.status.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Status::create($request->all());
        return redirect()->route('admin.status.index')->with('success', 'Statut créé avec succès.');
    }

    public function edit($id)
    {
        $status = Status::findOrFail($id);
        return view('admin.status.edit', compact('status'));
    }

    public function update(Request $request, $id)
    {
        $status = Status::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $status->update($request->all());
        return redirect()->route('admin.status.index')->with('success', 'Statut mis à jour.');
    }

    public function destroy($id)
    {
        Status::findOrFail($id)->delete();
        return redirect()->route('admin.status.index')->with('success', 'Statut supprimé.');
    }
}
