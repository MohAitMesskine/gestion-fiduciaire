<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Collaborateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dossier>
 */
class DossierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dateDebut = $this->faker->dateTimeBetween('-1 year', 'now');
        // Date fin entre 1 et 6 mois après début
        $dateFin = (clone $dateDebut)->modify('+' . rand(1, 6) . ' months');

        return [
            'client_id' => Client::factory(),
            'collaborateur_id' => Collaborateur::factory(),
            'titre' => $this->faker->catchPhrase(),
            'description' => $this->faker->paragraph(),
            'budget' => $this->faker->numberBetween(1000, 20000),
            'statut' => $this->faker->randomElement(['en_attente', 'en_cours', 'termine', 'annule']),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ];
    }
}
