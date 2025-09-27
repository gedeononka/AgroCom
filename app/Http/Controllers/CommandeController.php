<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    // ----------------- Voir le panier ou les commandes -----------------
    public function index()
    {
        // Récupère la commande en cours (panier) ou toutes les commandes terminées
        $commande = Commande::where('user_id', Auth::id())
            ->where('statut', 'en_cours')
            ->with('produits')
            ->first();

        $commandesTerminees = Commande::where('user_id', Auth::id())
            ->where('statut', 'terminee')
            ->with('produits')
            ->get();

        return view('acheteur.panier', [
            'panier' => $commande?->produits ?? collect(),
            'commande' => $commande, // Ajouter la commande pour la vue
            'commandesTerminees' => $commandesTerminees
        ]);
    }

    // ----------------- Ajouter un produit au panier -----------------
    public function addToCart(Request $request, Produit $produit)
    {
        $quantite = max(1, (int) $request->input('quantite', 1));

        // Récupère ou crée la commande en cours pour l'utilisateur
        $commande = Commande::firstOrCreate(
            ['user_id' => Auth::id(), 'statut' => 'en_cours'],
            ['total_prix' => 0]
        );

        // Ajouter ou mettre à jour le produit dans la commande
        $commande->produits()->syncWithoutDetaching([
            $produit->id => [
                'quantite' => $quantite,
                'prix_unitaire' => $produit->prix,
                'total' => $produit->prix * $quantite,
            ]
        ]);

        // Recalculer le total de la commande
        $commande->total_prix = $commande->produits->sum(fn($p) => $p->pivot->total);
        $commande->save();

        return redirect()->back()->with('success', 'Produit ajouté au panier.');
    }

    // ----------------- Valider / terminer la commande -----------------
    public function checkout(Commande $commande)
    {
        // Vérifier que la commande appartient à l'utilisateur connecté
        if ($commande->user_id !== Auth::id() || $commande->statut !== 'en_cours') {
            return redirect()->back()->with('error', 'Commande invalide.');
        }

        if ($commande->produits->isEmpty()) {
            return redirect()->back()->with('error', 'Le panier est vide.');
        }

        $commande->statut = 'terminee';
        $commande->save();

        return redirect()->route('commandes.index')->with('success', 'Commande validée avec succès.');
    }
}