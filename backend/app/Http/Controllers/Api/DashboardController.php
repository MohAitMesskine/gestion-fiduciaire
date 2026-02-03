<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Collaborateur;
use App\Models\Dossier;
use App\Models\Tache;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Récupérer les statistiques globales pour le tableau de bord
     */
    public function stats()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'clients_count' => Client::count(),
                    'dossiers_count' => Dossier::count(),
                    'dossiers_en_cours' => Dossier::where('statut', 'en_cours')->count(),
                    'collaborateurs_count' => Collaborateur::count(),
                    'taches_a_faire' => Tache::where('statut', 'a_faire')->count(),
                    'prochains_livrables' => Dossier::whereNotNull('date_fin')
                        ->where('date_fin', '>=', now())
                        ->orderBy('date_fin')
                        ->take(5)
                        ->get(['id', 'titre', 'date_fin']),
                ],
                'message' => 'Statistiques récupérées avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
