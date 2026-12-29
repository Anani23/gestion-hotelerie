<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\PlatController;
use App\Http\Controllers\ProduitStockController;
use App\Http\Controllers\RegistreVisiteurController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TableRestaurantController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
// Pas d'inscription publique : seuls les administrateurs créent les comptes
// du personnel (voir la section « Comptes » plus bas).
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Réception : chambres, clients, réservations, facturation, sécurité
    Route::middleware('role:admin,gerant,receptionniste')->group(function () {
        Route::resource('chambres', ChambreController::class)->except(['show']);
        Route::resource('clients', ClientController::class)->except(['show']);

        Route::resource('reservations', ReservationController::class)->except(['edit', 'update']);
        Route::post('reservations/{reservation}/statut', [ReservationController::class, 'updateStatut'])->name('reservations.statut');

        Route::get('factures', [FactureController::class, 'index'])->name('factures.index');
        Route::post('factures/{facture}/paiement', [FactureController::class, 'paiement'])->name('factures.paiement');

        Route::get('securite', [RegistreVisiteurController::class, 'index'])->name('securite.index');
        Route::get('securite/create', [RegistreVisiteurController::class, 'create'])->name('securite.create');
        Route::post('securite', [RegistreVisiteurController::class, 'store'])->name('securite.store');
        Route::post('securite/{securite}/sortie', [RegistreVisiteurController::class, 'marquerSortie'])->name('securite.sortie');
    });

    // Restaurant : serveurs, gérant, admin
    Route::middleware('role:admin,gerant,serveur')->group(function () {
        Route::resource('tables-restaurant', TableRestaurantController::class)->except(['show']);
        Route::resource('plats', PlatController::class)->except(['show']);

        Route::resource('commandes', CommandeController::class)->except(['edit', 'update']);
        Route::post('commandes/{commande}/lignes', [CommandeController::class, 'ajouterLigne'])->name('commandes.lignes.store');
        Route::post('commandes/{commande}/statut', [CommandeController::class, 'updateStatut'])->name('commandes.statut');

        Route::get('livraisons', [LivraisonController::class, 'index'])->name('livraisons.index');
        Route::get('livraisons/create', [LivraisonController::class, 'create'])->name('livraisons.create');
        Route::post('livraisons', [LivraisonController::class, 'store'])->name('livraisons.store');
    });

    // Gestion (personnel, stocks) : gérant et admin uniquement
    Route::middleware('role:admin,gerant')->group(function () {
        Route::resource('employes', EmployeController::class)->except(['show']);

        Route::get('stocks', [ProduitStockController::class, 'index'])->name('stocks.index');
        Route::get('stocks/create', [ProduitStockController::class, 'create'])->name('stocks.create');
        Route::post('stocks', [ProduitStockController::class, 'store'])->name('stocks.store');
        Route::get('stocks/{stock}', [ProduitStockController::class, 'show'])->name('stocks.show');
        Route::get('stocks/{stock}/edit', [ProduitStockController::class, 'edit'])->name('stocks.edit');
        Route::put('stocks/{stock}', [ProduitStockController::class, 'update'])->name('stocks.update');
        Route::delete('stocks/{stock}', [ProduitStockController::class, 'destroy'])->name('stocks.destroy');
        Route::post('stocks/{stock}/mouvements', [ProduitStockController::class, 'ajouterMouvement'])->name('stocks.mouvements.store');
    });

    // Comptes du personnel : administrateur uniquement
    Route::middleware('role:admin')->group(function () {
        Route::resource('comptes', UserController::class)
            ->except(['show'])
            ->parameters(['comptes' => 'compte']);
    });
});
