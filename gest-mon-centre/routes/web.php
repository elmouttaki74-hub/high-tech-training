<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes authentifiées
Route::middleware(['auth', 'verified'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour les membres (à implémenter avec Livewire)
    Route::prefix('members')->name('members.')->group(function () {
        // Sera géré par les composants Livewire
    });
    
    // Routes pour les abonnements
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        // Sera géré par les composants Livewire
    });
    
    // Routes pour les séances
    Route::prefix('sessions')->name('sessions.')->group(function () {
        // Sera géré par les composants Livewire
    });
    
    // Routes pour les salles
    Route::prefix('rooms')->name('rooms.')->group(function () {
        // Sera géré par les composants Livewire
    });
    
    // Routes pour les factures
    Route::prefix('invoices')->name('invoices.')->group(function () {
        // Sera géré par les composants Livewire
    });
    
    // Routes pour les rapports
    Route::prefix('reports')->name('reports.')->group(function () {
        // Sera géré par les composants Livewire
    });
});

// Profil utilisateur (Jetstream)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
});

require __DIR__.'/api.php';
