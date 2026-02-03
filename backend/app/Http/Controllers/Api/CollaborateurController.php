<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collaborateur;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * CONTRÔLEUR API COLLABORATEURS
 * 
 * Gère les collaborateurs et leur capacity planning
 */
class CollaborateurController extends Controller
{
    /**
     * GET /api/collaborateurs
     * 
     * Liste tous les collaborateurs avec leur charge de travail
     */
    public function index(): JsonResponse
    {
        $collaborateurs = Collaborateur::with('taches')->get();

        // Ajouter les statistiques de capacity planning
        $collaborateurs->each(function ($collab) {
            $collab->nom_complet = $collab->nom_complet;
            $collab->capacite_disponible = $collab->capacite_disponible;
            $collab->taux_occupation = $collab->taux_occupation;
            $collab->nombre_taches = $collab->taches->count();
            $collab->taches_en_cours = $collab->taches->where('statut', 'en_cours')->count();
        });

        return response()->json([
            'success' => true,
            'data' => $collaborateurs,
            'message' => 'Liste des collaborateurs récupérée avec succès'
        ]);
    }

    /**
     * GET /api/collaborateurs/{id}
     * 
     * Détails d'un collaborateur avec toutes ses tâches
     */
    public function show($id): JsonResponse
    {
        $collaborateur = Collaborateur::with(['taches.dossier.client'])->find($id);

        if (!$collaborateur) {
            return response()->json([
                'success' => false,
                'message' => 'Collaborateur non trouvé'
            ], 404);
        }

        // Ajouter les statistiques
        $collaborateur->nom_complet = $collaborateur->nom_complet;
        $collaborateur->capacite_disponible = $collaborateur->capacite_disponible;
        $collaborateur->taux_occupation = $collaborateur->taux_occupation;

        return response()->json([
            'success' => true,
            'data' => $collaborateur,
            'message' => 'Détails du collaborateur récupérés avec succès'
        ]);
    }

    /**
     * POST /api/collaborateurs
     * 
     * Crée un nouveau collaborateur
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:collaborateurs,email',
            'telephone' => 'nullable|string|max:20',
            'poste' => 'required|string|max:255',
            'departement' => 'nullable|string|max:255',
            'capacite_hebdomadaire' => 'required|integer|min:1|max:168',
            'statut' => 'nullable|in:actif,conge,inactif'
        ]);

        $collaborateur = Collaborateur::create($validated);

        return response()->json([
            'success' => true,
            'data' => $collaborateur,
            'message' => 'Collaborateur créé avec succès'
        ], 201);
    }

    /**
     * PUT /api/collaborateurs/{id}
     * 
     * Met à jour un collaborateur
     */
    public function update(Request $request, $id): JsonResponse
    {
        $collaborateur = Collaborateur::find($id);

        if (!$collaborateur) {
            return response()->json([
                'success' => false,
                'message' => 'Collaborateur non trouvé'
            ], 404);
        }

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:collaborateurs,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'poste' => 'sometimes|required|string|max:255',
            'departement' => 'nullable|string|max:255',
            'capacite_hebdomadaire' => 'sometimes|required|integer|min:1|max:168',
            'heures_occupees' => 'sometimes|integer|min:0',
            'statut' => 'nullable|in:actif,conge,inactif'
        ]);

        $collaborateur->update($validated);

        return response()->json([
            'success' => true,
            'data' => $collaborateur,
            'message' => 'Collaborateur mis à jour avec succès'
        ]);
    }

    /**
     * DELETE /api/collaborateurs/{id}
     * 
     * Supprime un collaborateur
     */
    public function destroy($id): JsonResponse
    {
        $collaborateur = Collaborateur::find($id);

        if (!$collaborateur) {
            return response()->json([
                'success' => false,
                'message' => 'Collaborateur non trouvé'
            ], 404);
        }

        $collaborateur->delete();

        return response()->json([
            'success' => true,
            'message' => 'Collaborateur supprimé avec succès'
        ]);
    }

    /**
     * GET /api/collaborateurs/disponibles
     * 
     * Liste les collaborateurs disponibles avec leur capacité restante
     * Utile pour assigner de nouvelles tâches
     */
    public function disponibles(Request $request): JsonResponse
    {
        $heures_requises = $request->query('heures', 0);

        $collaborateurs = Collaborateur::where('statut', 'actif')
            ->get()
            ->filter(function ($collab) use ($heures_requises) {
                return $collab->capacite_disponible >= $heures_requises;
            })
            ->values();

        // Trier par capacité disponible (décroissant)
        $collaborateurs = $collaborateurs->sortByDesc('capacite_disponible')->values();

        $collaborateurs->each(function ($collab) {
            $collab->nom_complet = $collab->nom_complet;
            $collab->capacite_disponible = $collab->capacite_disponible;
            $collab->taux_occupation = $collab->taux_occupation;
        });

        return response()->json([
            'success' => true,
            'data' => $collaborateurs,
            'message' => 'Liste des collaborateurs disponibles'
        ]);
    }

    /**
     * GET /api/collaborateurs/{id}/planning
     * 
     * Récupère le planning d'un collaborateur
     */
    public function planning($id): JsonResponse
    {
        $collaborateur = Collaborateur::with(['taches' => function ($query) {
            $query->whereIn('statut', ['a_faire', 'en_cours'])
                  ->orderBy('date_debut');
        }, 'taches.dossier.client'])->find($id);

        if (!$collaborateur) {
            return response()->json([
                'success' => false,
                'message' => 'Collaborateur non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'collaborateur' => $collaborateur,
                'taches' => $collaborateur->taches,
                'capacite_hebdomadaire' => $collaborateur->capacite_hebdomadaire,
                'heures_occupees' => $collaborateur->heures_occupees,
                'heures_disponibles' => $collaborateur->capacite_disponible,
                'taux_occupation' => $collaborateur->taux_occupation
            ],
            'message' => 'Planning récupéré avec succès'
        ]);
    }
}
