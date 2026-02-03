<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MODÈLE TACHE
 * 
 * Représente une tâche assignée à un collaborateur dans un dossier.
 * Utilisé pour le capacity planning.
 */
class Tache extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'taches';

    protected $fillable = [
        'dossier_id',
        'collaborateur_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'heures_estimees',
        'heures_realisees',
        'statut',
        'priorite',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'heures_estimees' => 'integer',
        'heures_realisees' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * RELATION : Une tâche appartient à un dossier
     */
    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    /**
     * RELATION : Une tâche est assignée à un collaborateur
     */
    public function collaborateur()
    {
        return $this->belongsTo(Collaborateur::class);
    }

    /**
     * ATTRIBUT CALCULÉ : Heures restantes
     */
    public function getHeuresRestantesAttribute()
    {
        return max(0, $this->heures_estimees - $this->heures_realisees);
    }

    /**
     * ATTRIBUT CALCULÉ : Pourcentage de complétion
     */
    public function getPourcentageCompletionAttribute()
    {
        if ($this->heures_estimees == 0) return 0;
        return min(100, round(($this->heures_realisees / $this->heures_estimees) * 100, 2));
    }

    /**
     * MÉTHODE : Vérifier si la tâche est en retard
     */
    public function estEnRetard()
    {
        if (!$this->date_fin || $this->statut == 'termine') {
            return false;
        }
        return now()->isAfter($this->date_fin);
    }
}
