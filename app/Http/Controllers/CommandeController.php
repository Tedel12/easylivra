<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Commande;
use App\Models\Produit;
use App\Notifications\CommandeStatusUpdated;

class CommandeController extends Controller
{
    /**
     * Créer une commande à partir d'un lien_commande.
     */
    public function createCommande(Request $request, $lien_commande)
    {
        $produit = Produit::where('lien_commande', $lien_commande)->first();

        if (!$produit || !$produit->disponibilite) {
            return response()->json(['message' => 'Produit non disponible ou lien invalide'], 404);
        }

        $request->validate([
            'quantite' => 'required|integer|min:1',
            'adresse_livraison' => 'required|string|max:500',
        ]);

        $montant_total = $produit->prix * $request->quantite + $produit->prix_livraison;

        $commande = Commande::create([
            'user_id' => auth()->user()->id, // Client qui passe la commande
            'produit_id' => $produit->id,
            'quantite' => $request->quantite,
            'adresse_livraison' => $request->adresse_livraison,
            'statut' => 'acceptee', // Statut initial (on accpete d'abord)
            'montant_total' => $montant_total,
            'date_commande' => now(),
        ]);

        return response()->json([
            'message' => 'Commande créée avec succès',
            'commande' => $commande
        ], 201);
    }



    /**
     * Récupérer la liste des commandes pour un vendeur (ses produits / ses commandes pp).
     */
     public function getCommandes(Request $request)
    {
        $vendeur = auth()->user();
        if ($vendeur->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $perPage = $request->input('per_page', 10); // Nombre par page, ajustable via ?per_page=10

        $commandes = Commande::whereIn('produit_id', function ($query) use ($vendeur) {
            $query->select('id')->from('produits')->where('user_id', $vendeur->id);
        })->paginate($perPage);

        return response()->json(['commandes' => $commandes->items(), 'pagination' => [
            'current_page' => $commandes->currentPage(),
            'last_page' => $commandes->lastPage(),
            'per_page' => $commandes->perPage(),
            'total' => $commandes->total(),
        ]], 200);
    }


    /**
     * Mettre à jour le statut d'une commande (par le vendeur).
     */
    public function updateCommande(Request $request, $id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $vendeur = auth()->user();
        if ($vendeur->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $produit = $commande->produit;
        if ($produit->user_id !== $vendeur->id) {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à modifier cette commande'], 403);
        }

        $request->validate([
            'statut' => 'required|in:acceptee,en_route,livree',
        ]);

        $ancienStatut = $commande->statut;
        $commande->update(['statut' => $request->statut]);

        // Mettre à jour date_livraison si statut est "livree"
        if ($request->statut === 'livree') {
            $commande->update(['date_livraison' => now()]);
        }

        // Envoyer la notification au client
        $commande->user->notify(new CommandeStatusUpdated($commande, $request->statut));

        return response()->json([
            'message' => 'Commande mise à jour avec succès',
            'commande' => $commande
        ], 200);
    }


    /**
     * Supprimer une commande (par le vendeur).
     */
    public function deleteCommande($id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $vendeur = auth()->user();
        if ($vendeur->type !== 'vendeur') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $produit = $commande->produit;
        if ($produit->user_id !== $vendeur->id) {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à supprimer cette commande'], 403);
        }

        $commande->delete();

        return response()->json(['message' => 'Commande supprimée avec succès'], 200);
    }



    /**
     * Afficher les détails d'un produit via son lien_commande (endpoint public).
     */
    public function showProductDetails($lien_commande)
    {
        $produit = Produit::where('lien_commande', $lien_commande)->first();

        if (!$produit || !$produit->disponibilite) {
            return response()->json(['message' => 'Produit non disponible ou lien invalide'], 404);
        }

        return response()->json([
            'produit' => [
                'id' => $produit->id,
                'nom' => $produit->nom,
                'photo' => $produit->photo,
                'prix' => $produit->prix,
                'prix_livraison' => $produit->prix_livraison,
                'lien_commande' => $produit->lien_commande,
            ],
            'message' => 'Détails du produit disponibles. Connectez-vous pour passer commande.'
        ], 200);
    }



    /**
    * Afficher les détails d'une commande spécifique.
     */
    public function showCommande($id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $user = auth()->user();
        if (!$user || $user->id !== $commande->user_id) {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        return response()->json([
            'commande' => $commande->load('produit'),
            'message' => 'Détails de votre commande'
        ], 200);
    }
}
