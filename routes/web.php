<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {

    // ----------------------
    // Produits
    // ----------------------
    // Tous les utilisateurs peuvent voir les produits

    // Producteur/Éleveur uniquement : CRUD produit
    Route::get('produits/create', [ProduitController::class, 'create'])->name('produits.create');
Route::post('produits', [ProduitController::class, 'store'])->name('produits.store');
Route::get('produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
Route::get('produits/{produit}/edit', [ProduitController::class, 'edit'])->name('produits.edit');
Route::put('produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
Route::delete('produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');
Route::get('produits', [ProduitController::class, 'index'])->name('produits.index');


    

    // ----------------------
    // Commandes
    // ----------------------
    // Acheteur uniquement peut passer des commandes
        Route::get('commandes', [CommandeController::class, 'index'])->name('commandes.index');
        Route::post('commandes/{produit}/add', [CommandeController::class, 'addToCart'])->name('commandes.add');
        Route::post('commandes/{commande}/checkout', [CommandeController::class, 'checkout'])->name('commandes.checkout');
      Route::get('produits', [ProduitController::class, 'index'])->name('produits.index');
    Route::get('produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');

    // Ajouter un produit au panier (acheteur)
    Route::post('produits/{produit}/add-to-cart', [CommandeController::class, 'addToCart'])->name('produits.addToCart');

    // ---------------------- Commandes / Panier ----------------------
    Route::get('commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::post('commandes/{commande}/checkout', [CommandeController::class, 'checkout'])->name('commandes.checkout');

    // ----------------------
    // Admin : gestion des utilisateurs
    // ----------------------
// Liste des utilisateurs
Route::get('users', [UserController::class, 'index'])->name('users.index');

// Créer un utilisateur (create + store)
Route::get('users/create', [UserController::class, 'create'])->name('users.create');
Route::post('users', [UserController::class, 'store'])->name('users.store');

// Modifier un utilisateur (edit + update)
Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');

// Bloquer / Débloquer
Route::post('users/{user}/block', [UserController::class, 'block'])->name('users.block');
Route::post('users/{user}/unblock', [UserController::class, 'unblock'])->name('users.unblock');

// Supprimer un utilisateur
Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

// Voir un utilisateur (toujours en dernier pour éviter le conflit avec {user}/edit)
Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');


   
});

require __DIR__.'/auth.php';
