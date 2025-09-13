<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
     /**
     * Affiche la liste des employés.
     */
    public function index()
    {
        // On ne récupère que les utilisateurs avec le rôle 'employe'
        $employes = User::where('role', 'employe')->latest()->get();
        return response()->json($employes);
    }

    /**
     * Crée un nouvel employé.
     */
    public function store(Request $request)
    {
       $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create([
        'name' => $request['name'],
        'email' => $request['email'],
        'password' => Hash::make($request['password']),
        'role' => 'employe', 
    ]);

    // 3. On renvoie une réponse de succès
    return response()->json($user, 201);
    }

    /**
     * Affiche les informations d'un employé spécifique.
     */
    public function show(User $user)
    {
        if ($user->role !== 'employe') {
            // Si on essaie d'accéder à un admin ou un client via cette route, on refuse.
            return response()->json(['message' => 'Ressource non trouvée.'], 404);
        }

        return response()->json($user);
    }

    /**
     * Met à jour les informations d'un employé.
     */
    public function update(Request $request, User $user)
    {
         if ($user->role !== 'employe') {
            return response()->json(['message' => 'Cet utilisateur n\'est pas un employé.'], 404);
        }
        $user->update($request->only(['name','email','role']));
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return $user;
    }

    /**
     * Supprime un employé.
     */
    public function destroy(User $user)
    {
        if ($user->role !== 'employe') {
            return response()->json(['message' => 'Cet utilisateur n\'est pas un employé.'], 404);
        }

        $user->delete();
         return response()->json(['message' => 'Utilisateur supprimé']);
        
    }
}
