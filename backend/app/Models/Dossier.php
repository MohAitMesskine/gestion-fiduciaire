<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MODÈLE DOSSIER
 * 
 * Représente un dossier/projet client avec son budget.
 */
class Dossier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dossiers';

    protected $fillable = [
        'client_id',
        'reference',
        'nom',
        'description',
        'date_debut',
        'date_fin',
        'budget_alloue',
        'budget_consomme',
        'statut',
        'priorite',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'budget_alloue' => 'decimal:2',
        'budget_consomme' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * RELATION : Un dossier appartient à un client
     * Permet de faire : $dossier->client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * RELATION : Un dossier a plusieurs tâches
     */
    public function taches()
    {
        return $this->hasMany(Tache::class);
    }

    /**
     * ATTRIBUT CALCULÉ : Budget restant
     */
    public function getBudgetRestantAttribute()
    {
        return $this->budget_alloue - $this->budget_consomme;
    }

    /**
     * ATTRIBUT CALCULÉ : Pourcentage du budget consommé
     */
    public function getPourcentageBudgetAttribute()
    {
        if ($this->budget_alloue == 0) return 0;
        return round(($this->budget_consomme / $this->budget_alloue) * 100, 2);
    }

    /**
     * MÉTHODE : Vérifier si le dossier est en retard
     */
    public function estEnRetard()
    {
        if (!$this->date_fin || $this->statut == 'termine') {
            return false;
        }
        return now()->isAfter($this->date_fin);
    }
}
