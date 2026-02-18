<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\Priorite;
use Illuminate\Http\Request;

class PrioriteController extends Controller
{
    public function index()
    {
        $priorites = Priorite::all();
        return view('admin.priorite.index', compact('priorites'));
    }

    public function create()
    {
        return view('admin.priorite.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'level' => 'required|integer',
            'description' => 'required',
        ]);

        Priorite::create($validated);

        return redirect()->route('admin.priorite.index');
    }

    public function edit(Priorite $priorite)
    {
        return view('admin.priorite.edit', compact('priorite'));
    }

    public function update(Request $request, Priorite $priorite)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'level' => 'required|integer',
            'description' => 'required',
        ]);

        $priorite->update($validated);

        return redirect()->route('admin.priorite.index');
    }

    public function destroy(Priorite $priorite)
    {
        $priorite->delete();

        return redirect()->route('admin.priorite.index');
    }
}
