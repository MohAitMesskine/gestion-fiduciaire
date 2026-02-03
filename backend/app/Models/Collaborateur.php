<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MODÈLE COLLABORATEUR
 * 
 * Représente un employé/collaborateur de la fiduciaire.
 */
class Collaborateur extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'collaborateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'poste',
        'departement',
        'capacite_hebdomadaire',
        'heures_occupees',
        'statut',
    ];

    protected $casts = [
        'capacite_hebdomadaire' => 'integer',
        'heures_occupees' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * RELATION : Un collaborateur a plusieurs tâches
     */
    public function taches()
    {
        return $this->hasMany(Tache::class);
    }

    /**
     * ATTRIBUT CALCULÉ : Nom complet
     * Retourne : "Dupont Jean"
     */
    public function getNomCompletAttribute()
    {
        return $this->nom . ' ' . $this->prenom;
    }

    /**
     * ATTRIBUT CALCULÉ : Capacité disponible en heures
     */
    public function getCapaciteDisponibleAttribute()
    {
        return $this->capacite_hebdomadaire - $this->heures_occupees;
    }

    /**
     * ATTRIBUT CALCULÉ : Pourcentage de charge de travail
     */
    public function getTauxOccupationAttribute()
    {
        if ($this->capacite_hebdomadaire == 0) return 0;
        return round(($this->heures_occupees / $this->capacite_hebdomadaire) * 100, 2);
    }

    /**
     * MÉTHODE : Vérifier si le collaborateur est disponible
     */
    public function estDisponible($heures_requises)
    {
        return $this->capacite_disponible >= $heures_requises;
    }
}
