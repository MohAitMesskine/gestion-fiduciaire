<?php

namespace Database\Factories;

use App\Models\Collaborateur;
use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tache>
 */
class TacheFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dateDebut = $this->faker->dateTimeBetween('-1 month', '+1 month');
        // Date de fin entre date début et date début + 30 jours
        $dateFin = (clone $dateDebut)->modify('+' . rand(1, 30) . ' days');

        return [
            'dossier_id' => Dossier::factory(),
            'collaborateur_id' => Collaborateur::factory(),
            'titre' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'statut' => $this->faker->randomElement(['a_faire', 'en_cours', 'termine']),
            'priorite' => $this->faker->randomElement(['basse', 'moyenne', 'haute']),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'heures_estimees' => $this->faker->numberBetween(1, 20),
            'heures_reelles' => $this->faker->boolean(50) ? $this->faker->numberBetween(1, 25) : 0,
        ];
    }
}
