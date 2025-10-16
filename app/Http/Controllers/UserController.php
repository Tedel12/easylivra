<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Enregistrer un nouvel utilisateur
     */
    public function register(Request $request)
    {
        $request->validate([
            'type' => 'required|in:vendeur,client,livreur',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|unique:users,telephone|max:15',
            'email' => 'nullable|email|unique:users,email',
            'mot_de_passe' => 'required|string|min:6',
        ]);

        $code = rand(100000, 999999); // code OTP à 6 chiffres (simulé)

        $user = User::create([
            'type' => $request->type,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'code_verification_sms' => $code,
            'verifie_sms' => false,
            'statut' => 'actif',
        ]);

        // Ici on ne fait qu'un "simulateur" d'envoi SMS.
        
        return response()->json([
            'message' => 'Utilisateur créé avec succès. Utilisez le code OTP pour vérifier le téléphone.',
            'user' => $user,
            'otp_code' => $code // pour tests 
        ], 201);
    }

    /**
     * Vérifier le numéro de téléphone avec un code SMS.
     */
    public function verifySMS(Request $request)
    {
        $request->validate([
            'telephone' => 'required|string|max:15',
            'code' => 'required|string|max:6',
        ]);

        $user = User::where('telephone', $request->telephone)->first();

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        if ($user->code_verification_sms !== $request->code) {
            return response()->json(['message' => 'Code invalide'], 400);
        }

        $user->update([
            'verifie_sms' => true,
            'code_verification_sms' => null,
        ]);

        return response()->json([
            'message' => 'Numéro vérifié avec succès ! Veuillez vous connecter.',
            'user' => $user
        ], 200);
    }

    /**
     * Récupérer le profil utilisateur
     */
    public function getProfile($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        return response()->json(['user' => $user], 200);
    }

    /**
     * Mettre à jour un profil utilisateur
     */
    public function updateProfile(Request $request, $id)
    {
        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'telephone' => 'sometimes|string|unique:users,telephone,' . $id . '|max:15',
            'statut' => 'sometimes|in:actif,inactif',
        ]);

        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $user->update($request->only(['nom', 'prenom', 'telephone', 'statut']));

        return response()->json(['message' => 'Profil mis à jour avec succès', 'user' => $user], 200);
    }

    /**
     * Désactiver un compte utilisateur
     */
    public function deleteProfile($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $user->update(['statut' => 'inactif']);
        return response()->json(['message' => 'Compte désactivé avec succès'], 200);
    }
}
