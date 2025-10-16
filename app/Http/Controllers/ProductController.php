<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Créer un nouveau produit pour un vendeur.
     */
    public function createProduct(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'photo' => 'required|image|max:2048', // Fichier image, max 2MB
            'prix' => 'required|numeric|min:0',
            'disponibilite' => 'required|boolean',
            'prix_livraison' => 'required|numeric|min:0',
        ]);

        $user = $request->user(); // Récupère l'utilisateur authentifié via Sanctum
        if ($user->type !== 'vendeur') {
            return response()->json(['message' => 'Seuls les vendeurs peuvent créer des produits'], 403);
        }

        // Gestion de l'upload de la photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('produits', 'public'); // Stocke dans storage/app/public/produits
            $photoUrl = Storage::url($photoPath); // Génère l'URL publique
        } else {
            return response()->json(['message' => 'Aucune photo uploadée'], 400);
        }

        $lien_commande = Str::random(16); // Génère un lien unique (à rendre unique en base)

        $produit = Produit::create([
            'user_id' => $user->id,
            'nom' => $request->nom,
            'photo' => $photoUrl, // Stocke l'URL de la photo
            'prix' => $request->prix,
            'disponibilite' => $request->disponibilite,
            'prix_livraison' => $request->prix_livraison,
            'lien_commande' => $lien_commande,
        ]);

        return response()->json([
            'message' => 'Produit créé avec succès',
            'produit' => $produit,
            'lien_commande' => $lien_commande,
            'photo_url' => $photoUrl
        ], 201);
    }



    /**
     * Récupérer la liste des produits d'un utilisateur.
     */
    public function getProducts($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $authUser = auth()->user();
        if ($authUser->id !== (int)$userId && $authUser->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $perPage = 10; // Nombre de produits par page
        $produits = Produit::where('user_id', $userId)->paginate($perPage);

        return response()->json(['produits' => $produits->items(), 'pagination' => [
            'current_page' => $produits->currentPage(),
            'last_page' => $produits->lastPage(),
            'per_page' => $produits->perPage(),
            'total' => $produits->total(),
        ]], 200);
    }



        /**
         * Mettre à jour les détails d'un produit.
         */
    public function updateProduct(Request $request, $id)
    {
        // Validation basée sur le type de contenu
        $rules = [
            'nom' => 'sometimes|string|max:255',
            'prix' => 'sometimes|numeric|min:0',
            'disponibilite' => 'sometimes|boolean',
            'prix_livraison' => 'sometimes|numeric|min:0',
        ];

        if ($request->hasFile('photo')) {
            $rules['photo'] = 'sometimes|image|max:2048';
        }

        $request->validate($rules);

        $produit = Produit::find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $user = $request->user();
        if ($user->id !== $produit->user_id || $user->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $data = $request->only(['nom', 'prix', 'disponibilite', 'prix_livraison']);

        // Gestion de la mise à jour de la photo
        if ($request->hasFile('photo')) {
            if ($produit->photo && Storage::exists(str_replace('/storage/', '', $produit->photo))) {
                Storage::delete(str_replace('/storage/', '', $produit->photo));
            }
            $photoPath = $request->file('photo')->store('produits', 'public');
            $photoUrl = Storage::url($photoPath);
            $data['photo'] = $photoUrl;
        }

        $produit->update($data);

        return response()->json([
            'message' => 'Produit mis à jour avec succès',
            'produit' => $produit->fresh()
        ], 200);
    }



    /**
     * Supprimer un produit.
     */
    public function deleteProduct(Request $request, $id)
    {
        $produit = Produit::find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $user = $request->user();
        if ($user->id !== $produit->user_id || $user->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        // Suppression de la photo si elle existe ()
        if ($produit->photo) {
            $path = str_replace('/storage/', '', $produit->photo);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $produit->delete();

        return response()->json(['message' => 'Produit supprimé avec succès'], 200);
    }

}
