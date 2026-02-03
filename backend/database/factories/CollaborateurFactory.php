<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collaborateur>
 */
class CollaborateurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'poste' => $this->faker->jobTitle(),
            'capacite_heures' => $this->faker->randomElement([35, 39, 40]),
            'disponibilite' => $this->faker->boolean(90), // 90% de chance d'être disponible
        ];
    }
}
