<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MODÈLE CLIENT
 * 
 * Ce modèle représente un client dans l'application.
 * Il permet de manipuler les données de la table 'clients' facilement.
 * 
 * Exemple d'utilisation :
 * - Créer : $client = Client::create(['nom' => 'Entreprise ABC', ...]);
 * - Lire : $client = Client::find(1);
 * - Modifier : $client->update(['nom' => 'Nouveau nom']);
 * - Supprimer : $client->delete();
 */
class Client extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nom de la table (Laravel devine automatiquement mais on peut spécifier)
     */
    protected $table = 'clients';

    /**
     * Colonnes qui peuvent être remplies en masse
     * (protection contre l'injection de données non voulues)
     */
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'code_postal',
        'ville',
        'budget_annuel',
        'budget_utilise',
        'statut',
    ];

    /**
     * Colonnes à cacher lors de la conversion en JSON
     * (pour ne pas exposer certaines données dans l'API)
     */
    protected $hidden = [];

    /**
     * Types de casting pour les colonnes
     * (Laravel convertit automatiquement les types)
     */
    protected $casts = [
        'budget_annuel' => 'decimal:2',
        'budget_utilise' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * RELATION : Un client a plusieurs dossiers
     * Permet de faire : $client->dossiers
     */
    public function dossiers()
    {
        return $this->hasMany(Dossier::class);
    }

    /**
     * ATTRIBUT CALCULÉ : Budget restant
     * Permet de faire : $client->budget_restant
     */
    public function getBudgetRestantAttribute()
    {
        return $this->budget_annuel - $this->budget_utilise;
    }

    /**
     * ATTRIBUT CALCULÉ : Pourcentage du budget utilisé
     */
    public function getPourcentageBudgetAttribute()
    {
        if ($this->budget_annuel == 0) return 0;
        return round(($this->budget_utilise / $this->budget_annuel) * 100, 2);
    }
}
