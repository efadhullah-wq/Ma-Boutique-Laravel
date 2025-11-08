<?php

use App\Models\User;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RapportController;
use App\Http\Controllers\Stock\VenteController;
use App\Http\Controllers\Stock\ProductController;
use Illuminate\Support\Facades\Route;

// VSuccess/ 1. Importer nos middlewares et contrôleurs
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\VendeurMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;

// Route d'accueil
Route::get('/', function () {
    // Si l'utilisateur est connecté, le rediriger vers le dashboard (qui gère déjà la redirection par rôle)
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    
    // Si l'utilisateur n'est PAS connecté, le rediriger vers la page de connexion
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Routes Protégées par Rôle
|--------------------------------------------------------------------------
*/

// VSuccess/ 2. Redirection automatique après connexion
// Le /dashboard de Breeze devient un routeur basé sur le rôle
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin_principal') {
        return redirect()->route('admin.dashboard');
    // APRES (Redirige vers la liste des produits)
    } elseif ($role === 'vendeur') {
        // VSuccess/ Redirection vers la page principale de gestion (la liste des produits)
        return redirect()->route('stock.produits.index');
    }
    
    // Rôle 'user' (client)
    return view('dashboard'); // La vue /dashboard standard de Breeze

})->middleware(['auth', 'verified'])->name('dashboard');


// VSuccess/ 3. Groupe ADMIN PRINCIPAL
// Protégé par 'auth' (Breeze) ET notre AdminMiddleware
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Rapports
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');

    // --- GESTION DES UTILISATEURS ---
    
    // (GET) Afficher le formulaire de création
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    
    // (POST) Enregistrer la création
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // (GET) Liste des utilisateurs (NOUVEAU)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    //la route Catégories
    Route::resource('categories', CategoryController::class);
    
    // (GET) Formulaire de modification (NOUVEAU)
    // Nous utilisons {user} (liaison de modèle)
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');

    // (PATCH) Mettre à jour l'utilisateur (NOUVEAU)
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // (DELETE) Supprimer l'utilisateur (NOUVEAU)
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});


// VSuccess/ 4. Groupe VENDEUR (et Admin)
// Protégé par 'auth' (Breeze) ET notre VendeurMiddleware
Route::middleware(['auth', VendeurMiddleware::class])->prefix('stock')->name('stock.')->group(function () {

    // ... (Dashboard et CRUD Produits) ...
    Route::resource('produits', ProductController::class)->except(['show']); 

    // VSuccess/ AJOUT DES ROUTES POUR ENREGISTRER UNE VENTE
    Route::get('/ventes/enregistrer', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes/enregistrer', [VenteController::class, 'store'])->name('ventes.store');
    // VSuccess/ NOUVELLE ROUTE : Rapports pour le Vendeur
    // Elle appelle le même contrôleur, qui gère le filtrage interne.
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
});


/*
|--------------------------------------------------------------------------
| Routes de Breeze (Profil, etc.)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Inclut les routes d'authentification (login, register public, etc.)
require __DIR__.'/auth.php';