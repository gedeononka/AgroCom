<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    

    // Liste des produits (pour tous les utilisateurs)
    public function index(Request $request)
{
    $query = Produit::query();

    if ($request->search) {
        $query->where('titre', 'like', "%{$request->search}%");
    }

    $produits = $query->latest()->paginate(10);

    // Vérifie si l'utilisateur est acheteur
    if (auth()->user()->hasRole('acheteur')) {
        return view('acheteur.produits', compact('produits'));
    }

    // Sinon vue par défaut (admin/producteur)
    return view('produits.index', compact('produits'));
}


    // Page création produit (producteur)
    public function create()
    {
        return view('produits.create');
    }

    // Stocker un produit
    public function store(Request $request)
    {

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('produits', 'public');
        }

        $data['user_id'] = Auth::id();
        Produit::create($data);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès.');
    }

    // Afficher un produit
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    // Modifier un produit
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($produit->image_path) {
                Storage::disk('public')->delete($produit->image_path);
            }
            $data['image_path'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour avec succès.');
    }

    // Supprimer un produit
    public function destroy(Produit $produit)
    {

        if ($produit->image_path) {
            Storage::disk('public')->delete($produit->image_path);
        }

        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }
}
