<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    

    // ---------------- Liste des utilisateurs ----------------
    public function index()
    {
        $users = User::with('roles')->paginate(10); // paginate pour utiliser ->links()
        return view('users.index', compact('users'));
    }

    // --------------- Formulaire création utilisateur ---------------
    public function create()
    {
        $roles = Role::pluck('name', 'name'); // clé/valeur pour select
        return view('users.create', compact('roles'));
    }

    // --------------- Enregistrement utilisateur ---------------
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'telephone' => 'nullable|string|max:20',
            'role'      => 'required|string|exists:roles,name',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'telephone' => $data['telephone'] ?? null,
            'blocked'   => false,
        ]);

        $user->assignRole($data['role']);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    // ---------------- Voir un utilisateur ----------------
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // --------------- Formulaire édition utilisateur ---------------
    public function edit(User $user)
    {
        $roles = Role::pluck('name', 'name');
        return view('users.edit', compact('user', 'roles'));
    }

    // --------------- Mise à jour utilisateur ---------------
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|string|exists:roles,name',
            'telephone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'telephone' => $data['telephone'] ?? null,
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    // ---------------- Suppression utilisateur ----------------
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    // ---------------- Bloquer un utilisateur ----------------
  public function block(User $user)
{
    $user->update(['blocked' => true]);
    return redirect()->back()->with('success', 'Utilisateur bloqué.');
}

public function unblock(User $user)
{
    $user->update(['blocked' => false]);
    return redirect()->back()->with('success', 'Utilisateur débloqué.');
}
}
