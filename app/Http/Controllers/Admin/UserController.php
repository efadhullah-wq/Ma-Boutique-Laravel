<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // VSuccess/ Importer Auth
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Affiche la liste de tous les utilisateurs (sauf l'admin actuel).
     */
    public function index()
    {
        // On récupère tous les utilisateurs SAUF l'admin qui est connecté
        $users = User::where('id', '!=', Auth::id())
                        ->orderBy('name')
                        ->paginate(15);
                        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        // Nous renommons la vue pour la cohérence
        return view('admin.users.create');
    }

    /**
     * Stocke le nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', Rule::in(['admin_principal', 'vendeur', 'user'])],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Rediriger vers la liste
        return redirect(route('admin.users.index'))->with('status', 'Utilisateur créé avec succès !');
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(User $user)
    {
        // Sécurité : Interdit à l'admin de s'éditer lui-même via ce formulaire
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index');
        }
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Met à jour l'utilisateur.
     */
    public function update(Request $request, User $user)
    {
        // Sécurité
        if ($user->id === Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Ignorer l'e-mail actuel de l'utilisateur lors de la vérification d'unicité
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(['admin_principal', 'vendeur', 'user'])],
            // Le mot de passe est OPTIONNEL lors de la mise à jour
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // Mettre à jour les infos
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Mettre à jour le mot de passe SEULEMENT s'il est renseigné
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Utilisateur mis à jour !');
    }

    /**
     * Supprime l'utilisateur.
     */
    public function destroy(User $user)
    {
        // SÉCURITÉ CRUCIALE : Interdire à l'admin de se supprimer lui-même
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')->with('status', 'Utilisateur supprimé.');
    }
}