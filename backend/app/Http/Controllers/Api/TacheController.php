<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * CONTRÔLEUR API POUR LES TÂCHES
 */
class TacheController extends Controller
{
    /**
     * GET /api/taches
     * Liste toutes les tâches
     */
    public function index()
    {
        try {
            $taches = Tache::with(['dossier', 'collaborateur'])->get();

            return response()->json([
                'success' => true,
                'data' => $taches,
                'message' => 'Liste des tâches récupérée avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des tâches',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/taches
     * Créer une nouvelle tâche
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dossier_id' => 'required|exists:dossiers,id',
            'collaborateur_id' => 'nullable|exists:collaborateurs,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'required|in:a_faire,en_cours,termine',
            'priorite' => 'required|in:basse,moyenne,haute',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'heures_estimees' => 'nullable|numeric|min:0',
            'heures_reelles' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tache = Tache::create($request->all());
            $tache->load(['dossier', 'collaborateur']);

            return response()->json([
                'success' => true,
                'data' => $tache,
                'message' => 'Tâche créée avec succès'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la tâche',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/taches/{id}
     * Afficher une tâche spécifique
     */
    public function show($id)
    {
        try {
            $tache = Tache::with(['dossier', 'collaborateur'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $tache,
                'message' => 'Tâche récupérée avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tâche non trouvée',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * PUT /api/taches/{id}
     * Mettre à jour une tâche
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'dossier_id' => 'sometimes|required|exists:dossiers,id',
            'collaborateur_id' => 'nullable|exists:collaborateurs,id',
            'titre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'sometimes|required|in:a_faire,en_cours,termine',
            'priorite' => 'sometimes|required|in:basse,moyenne,haute',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'heures_estimees' => 'nullable|numeric|min:0',
            'heures_reelles' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tache = Tache::findOrFail($id);
            $tache->update($request->all());
            $tache->load(['dossier', 'collaborateur']);

            return response()->json([
                'success' => true,
                'data' => $tache,
                'message' => 'Tâche mise à jour avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la tâche',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/taches/{id}
     * Supprimer une tâche
     */
    public function destroy($id)
    {
        try {
            $tache = Tache::findOrFail($id);
            $tache->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tâche supprimée avec succès'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la tâche',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
