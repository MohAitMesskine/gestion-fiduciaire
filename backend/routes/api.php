<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CollaborateurController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DossierController;
use App\Http\Controllers\Api\TacheController;

/**
 * ROUTES API
 * 
 * Ce fichier définit tous les endpoints (URLs) de votre API REST.
 * Toutes ces routes sont préfixées par /api
 * 
 * Exemple : Route::get('/clients') devient accessible via http://localhost:8000/api/clients
 * 
 * Les méthodes HTTP :
 * - GET : Récupérer des données
 * - POST : Créer des données
 * - PUT/PATCH : Modifier des données
 * - DELETE : Supprimer des données
 */

/*
|--------------------------------------------------------------------------
| Routes pour les CLIENTS
|--------------------------------------------------------------------------
*/

// Liste tous les clients : GET /api/clients
Route::get('/clients', [ClientController::class, 'index']);

// Détails d'un client : GET /api/clients/1
Route::get('/clients/{id}', [ClientController::class, 'show']);

// Créer un nouveau client : POST /api/clients
Route::post('/clients', [ClientController::class, 'store']);

// Modifier un client : PUT /api/clients/1
Route::put('/clients/{id}', [ClientController::class, 'update']);

// Supprimer un client : DELETE /api/clients/1
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

// Statistiques d'un client : GET /api/clients/1/statistiques
Route::get('/clients/{id}/statistiques', [ClientController::class, 'statistiques']);

/*
|--------------------------------------------------------------------------
| Routes pour les COLLABORATEURS (Capacity Planning)
|--------------------------------------------------------------------------
*/

// Liste tous les collaborateurs : GET /api/collaborateurs
Route::get('/collaborateurs', [CollaborateurController::class, 'index']);

// Collaborateurs disponibles : GET /api/collaborateurs/disponibles?heures=10
Route::get('/collaborateurs/disponibles', [CollaborateurController::class, 'disponibles']);

// Détails d'un collaborateur : GET /api/collaborateurs/1
Route::get('/collaborateurs/{id}', [CollaborateurController::class, 'show']);

// Planning d'un collaborateur : GET /api/collaborateurs/1/planning
Route::get('/collaborateurs/{id}/planning', [CollaborateurController::class, 'planning']);

// Créer un collaborateur : POST /api/collaborateurs
Route::post('/collaborateurs', [CollaborateurController::class, 'store']);

// Modifier un collaborateur : PUT /api/collaborateurs/1
Route::put('/collaborateurs/{id}', [CollaborateurController::class, 'update']);

// Supprimer un collaborateur : DELETE /api/collaborateurs/1
Route::delete('/collaborateurs/{id}', [CollaborateurController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Routes pour les DOSSIERS
|--------------------------------------------------------------------------
*/

// Liste tous les dossiers : GET /api/dossiers
Route::get('/dossiers', [DossierController::class, 'index']);

// Détails d'un dossier : GET /api/dossiers/1
Route::get('/dossiers/{id}', [DossierController::class, 'show']);

// Créer un nouveau dossier : POST /api/dossiers
Route::post('/dossiers', [DossierController::class, 'store']);

// Modifier un dossier : PUT /api/dossiers/1
Route::put('/dossiers/{id}', [DossierController::class, 'update']);

// Supprimer un dossier : DELETE /api/dossiers/1
Route::delete('/dossiers/{id}', [DossierController::class, 'destroy']);

// Dossiers d'un client : GET /api/dossiers/client/1
Route::get('/dossiers/client/{clientId}', [DossierController::class, 'getByClient']);

/*
|--------------------------------------------------------------------------
| Routes pour les TÂCHES
|--------------------------------------------------------------------------
*/

// Liste toutes les tâches : GET /api/taches
Route::get('/taches', [TacheController::class, 'index']);

// Détails d'une tâche : GET /api/taches/1
Route::get('/taches/{id}', [TacheController::class, 'show']);

// Créer une nouvelle tâche : POST /api/taches
Route::post('/taches', [TacheController::class, 'store']);

// Modifier une tâche : PUT /api/taches/1
Route::put('/taches/{id}', [TacheController::class, 'update']);

// Supprimer une tâche : DELETE /api/taches/1
Route::delete('/taches/{id}', [TacheController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Routes d'AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

// Inscription : POST /api/register
Route::post('/register', [AuthController::class, 'register']);

// Connexion : POST /api/login
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées (nécessitent un token d'authentification)
Route::middleware('auth:sanctum')->group(function () {
    // Déconnexion : POST /api/logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Utilisateur connecté : GET /api/user
    Route::get('/user', [AuthController::class, 'user']);
});

/*
|--------------------------------------------------------------------------
| Routes DASHBOARD
|--------------------------------------------------------------------------
*/

// Statistiques globales : GET /api/dashboard/stats
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

/*
|--------------------------------------------------------------------------
| Route de test
|--------------------------------------------------------------------------
*/

// Route simple pour tester que l'API fonctionne
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Laravel fonctionne correctement !',
        'version' => '1.0',
        'date' => now()->format('Y-m-d H:i:s')
    ]);
});
