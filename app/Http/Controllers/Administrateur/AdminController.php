<?php

namespace App\Http\Controllers\Administrateur;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        // Utilisation d'Eager Loading pour charger les départements avec les utilisateurs
        $admins = User::with('departement')->where('role', 'admin')->get();
        return view('admin.admin.index', compact('admins'));
    }

    public function create()
    {
        $departements = Departement::all();
        return view('admin.admin.create', compact('departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'departement_id' => 'required|exists:departements,id',
            'password' => 'required|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'departement_id' => $request->departement_id,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.admin')->with('success', 'Admin créé avec succès.');
    }

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        $departements = Departement::all();
        return view('admin.admin.edit', compact('admin', 'departements'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'departement_id' => 'required|exists:departements,id',
        ]);

        $admin = User::findOrFail($id);

        $admin->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'departement_id' => $request->departement_id,
        ]);

        if ($request->password) {
            $admin->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.admin')->with('success', 'Admin mis à jour.');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('admin.admin')->with('success', 'Admin supprimé.');
    }

    public function massDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            User::whereIn('id', $ids)->where('role', 'admin')->delete();
        }

        return response()->noContent();
    }
}
