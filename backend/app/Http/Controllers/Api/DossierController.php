<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * CONTRÔLEUR API POUR LES DOSSIERS
 * 
 * Ce contrôleur gère toutes les opérations CRUD pour les dossiers.
 * Toutes les réponses sont au format JSON pour l'API REST.
 */
class DossierController extends Controller
{
    /**
     * GET /api/dossiers
     * Liste tous les dossiers avec leurs relations
     */
    public function index()
    {
        try {
            $dossiers = Dossier::with(['client', 'collaborateur', 'taches'])->get();

            return response()->json([
                'success' => true,
                'data' => $dossiers,
                'message' => 'Liste des dossiers récupérée avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des dossiers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/dossiers
     * Créer un nouveau dossier
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'collaborateur_id' => 'nullable|exists:collaborateurs,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,en_cours,termine,annule',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $dossier = Dossier::create($request->all());
            $dossier->load(['client', 'collaborateur']);

            return response()->json([
                'success' => true,
                'data' => $dossier,
                'message' => 'Dossier créé avec succès'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du dossier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/dossiers/{id}
     * Afficher un dossier spécifique
     */
    public function show($id)
    {
        try {
            $dossier = Dossier::with(['client', 'collaborateur', 'taches'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $dossier,
                'message' => 'Dossier récupéré avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dossier non trouvé',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * PUT /api/dossiers/{id}
     * Mettre à jour un dossier
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'sometimes|required|exists:clients,id',
            'collaborateur_id' => 'nullable|exists:collaborateurs,id',
            'titre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'sometimes|required|numeric|min:0',
            'statut' => 'sometimes|required|in:en_attente,en_cours,termine,annule',
            'date_debut' => 'sometimes|required|date',
            'date_fin' => 'nullable|date|after:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $dossier = Dossier::findOrFail($id);
            $dossier->update($request->all());
            $dossier->load(['client', 'collaborateur']);

            return response()->json([
                'success' => true,
                'data' => $dossier,
                'message' => 'Dossier mis à jour avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du dossier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/dossiers/{id}
     * Supprimer un dossier (soft delete)
     */
    public function destroy($id)
    {
        try {
            $dossier = Dossier::findOrFail($id);
            $dossier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dossier supprimé avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du dossier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/dossiers/client/{clientId}
     * Récupérer tous les dossiers d'un client
     */
    public function getByClient($clientId)
    {
        try {
            $dossiers = Dossier::where('client_id', $clientId)
                ->with(['collaborateur', 'taches'])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $dossiers,
                'message' => 'Dossiers du client récupérés avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des dossiers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
