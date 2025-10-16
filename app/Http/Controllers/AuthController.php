<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Authentifier un utilisateur et générer un token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'telephone' => 'required|string|exists:users,telephone',
            'mot_de_passe' => 'required|string',
        ]);

        $user = User::where('telephone', $request->telephone)->first();

        // Vérification du mot de passe
        if (!Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            return response()->json(['message' => 'Mot de passe incorrect'], 401);
        }

        // Vérification que le compte est vérifié
        if (!$user->verifie_sms) {
            return response()->json(['message' => 'Compte non vérifié. Veuillez vérifier votre SMS.'], 401);
        }

        // Générer un token
        $token = $user->generateToken();

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'token' => $token
        ], 200);
    }
}
