<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Inscription
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'in:admin,employe,public'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'public',
        ]);

        $token = $user->createToken('API_TOKEN')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token], 201);
    }

     // Connexion
    public function login(Request $request) {
        if (!Auth::attempt($request->only('email','password'))) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('API_TOKEN')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token]);
    }

    // Déconnexion
    public function logout(Request $request) {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Déconnecté avec succès']);
    }

    

}
