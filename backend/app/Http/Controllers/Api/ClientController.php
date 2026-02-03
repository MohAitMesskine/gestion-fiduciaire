<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * CONTRÔLEUR API CLIENTS
 * 
 * Ce contrôleur gère toutes les opérations sur les clients :
 * - Lister tous les clients (GET /api/clients)
 * - Voir un client spécifique (GET /api/clients/{id})
 * - Créer un nouveau client (POST /api/clients)
 * - Modifier un client (PUT /api/clients/{id})
 * - Supprimer un client (DELETE /api/clients/{id})
 * 
 * C'est une API RESTful : le frontend communique avec ces endpoints
 */
class ClientController extends Controller
{
    /**
     * GET /api/clients
     * 
     * Récupère la liste de tous les clients
     * Retourne un JSON avec tous les clients et leurs statistiques
     */
    public function index(): JsonResponse
    {
        // Récupérer tous les clients avec leurs dossiers
        $clients = Client::with('dossiers')->get();

        // Ajouter des statistiques calculées pour chaque client
        $clients->each(function ($client) {
            $client->budget_restant = $client->budget_restant;
            $client->pourcentage_budget = $client->pourcentage_budget;
            $client->nombre_dossiers = $client->dossiers->count();
        });

        return response()->json([
            'success' => true,
            'data' => $clients,
            'message' => 'Liste des clients récupérée avec succès'
        ]);
    }

    /**
     * GET /api/clients/{id}
     * 
     * Récupère les détails d'un client spécifique
     * avec tous ses dossiers associés
     */
    public function show($id): JsonResponse
    {
        $client = Client::with(['dossiers.taches'])->find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Ajouter les statistiques
        $client->budget_restant = $client->budget_restant;
        $client->pourcentage_budget = $client->pourcentage_budget;
        $client->nombre_dossiers = $client->dossiers->count();

        return response()->json([
            'success' => true,
            'data' => $client,
            'message' => 'Détails du client récupérés avec succès'
        ]);
    }

    /**
     * POST /api/clients
     * 
     * Crée un nouveau client
     * 
     * Données requises dans le body (JSON) :
     * {
     *     "nom": "Entreprise ABC",
     *     "email": "contact@abc.com",
     *     "telephone": "0123456789",
     *     "adresse": "123 Rue Example",
     *     "code_postal": "75001",
     *     "ville": "Paris",
     *     "budget_annuel": 50000
     * }
     */
    public function store(Request $request): JsonResponse
    {
        // Valider les données reçues
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'ville' => 'nullable|string|max:100',
            'budget_annuel' => 'required|numeric|min:0',
            'statut' => 'nullable|in:actif,inactif,en_attente'
        ]);

        // Créer le client dans la base de données
        $client = Client::create($validated);

        return response()->json([
            'success' => true,
            'data' => $client,
            'message' => 'Client créé avec succès'
        ], 201);
    }

    /**
     * PUT /api/clients/{id}
     * 
     * Met à jour un client existant
     */
    public function update(Request $request, $id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Valider les données (email unique sauf pour ce client)
        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:clients,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'ville' => 'nullable|string|max:100',
            'budget_annuel' => 'sometimes|required|numeric|min:0',
            'budget_utilise' => 'sometimes|numeric|min:0',
            'statut' => 'nullable|in:actif,inactif,en_attente'
        ]);

        // Mettre à jour le client
        $client->update($validated);

        return response()->json([
            'success' => true,
            'data' => $client,
            'message' => 'Client mis à jour avec succès'
        ]);
    }

    /**
     * DELETE /api/clients/{id}
     * 
     * Supprime un client (soft delete : marqué comme supprimé mais reste en base)
     */
    public function destroy($id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Soft delete (ne supprime pas vraiment, juste marque comme supprimé)
        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client supprimé avec succès'
        ]);
    }

    /**
     * GET /api/clients/{id}/statistiques
     * 
     * Récupère les statistiques détaillées d'un client
     */
    public function statistiques($id): JsonResponse
    {
        $client = Client::with(['dossiers.taches'])->find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Calculer les statistiques
        $stats = [
            'client_id' => $client->id,
            'client_nom' => $client->nom,
            'budget_annuel' => $client->budget_annuel,
            'budget_utilise' => $client->budget_utilise,
            'budget_restant' => $client->budget_restant,
            'pourcentage_utilise' => $client->pourcentage_budget,
            'nombre_dossiers' => $client->dossiers->count(),
            'dossiers_actifs' => $client->dossiers->where('statut', 'en_cours')->count(),
            'dossiers_termines' => $client->dossiers->where('statut', 'termine')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Statistiques récupérées avec succès'
        ]);
    }
}
