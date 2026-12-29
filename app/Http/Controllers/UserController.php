<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Gestion des comptes du personnel (connexion à l'application).
 * Réservé aux administrateurs : il n'y a plus d'inscription publique.
 */
class UserController extends Controller
{
    public function index()
    {
        $comptes = User::orderBy('name')->paginate(15);

        return view('comptes.index', [
            'comptes' => $comptes,
            'roles' => User::ROLES,
        ]);
    }

    public function create()
    {
        return view('comptes.form', [
            'compte' => new User(['role' => 'receptionniste']),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('comptes.index')->with('success', 'Compte créé.');
    }

    public function edit(User $compte)
    {
        return view('comptes.form', [
            'compte' => $compte,
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $compte)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($compte->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($compte->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre rôle administrateur.'])->withInput();
        }

        $compte->name = $data['name'];
        $compte->email = $data['email'];
        $compte->role = $data['role'];
        if (! empty($data['password'])) {
            $compte->password = Hash::make($data['password']);
        }
        $compte->save();

        return redirect()->route('comptes.index')->with('success', 'Compte mis à jour.');
    }

    public function destroy(Request $request, User $compte)
    {
        if ($compte->is($request->user())) {
            return back()->withErrors(['compte' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $compte->delete();

        return redirect()->route('comptes.index')->with('success', 'Compte supprimé.');
    }
}
