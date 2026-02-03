<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Collaborateur;
use App\Models\Dossier;
use App\Models\Tache;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Désactiver les contraintes de clé étrangère pour nettoyer proprement
        Schema::disableForeignKeyConstraints();

        // Vider les tables
        Tache::truncate();
        Dossier::truncate();
        Collaborateur::truncate();
        Client::truncate();
        User::truncate();

        Schema::enableForeignKeyConstraints();

        $this->command->info('Tables vidées avec succès !');

        // 1. Créer un utilisateur administrateur pour le test
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->command->info('Utilisateur Admin créé : admin@example.com / password');

        // 2. Créer 10 clients
        $clients = Client::factory()->count(10)->create();
        $this->command->info('10 Clients créés.');

        // 3. Créer 5 collaborateurs
        $collaborateurs = Collaborateur::factory()->count(5)->create();
        $this->command->info('5 Collaborateurs créés.');

        // 4. Pour chaque client, créer 1 à 3 dossiers
        foreach ($clients as $client) {
            $nbDossiers = rand(1, 3);

            for ($i = 0; $i < $nbDossiers; $i++) {
                $dossier = Dossier::factory()->create([
                    'client_id' => $client->id,
                    'collaborateur_id' => $collaborateurs->random()->id,
                ]);

                // 5. Pour chaque dossier, créer 2 à 5 tâches
                $nbTaches = rand(2, 5);
                Tache::factory()->count($nbTaches)->create([
                    'dossier_id' => $dossier->id,
                    'collaborateur_id' => $collaborateurs->random()->id,
                ]);
            }
        }

        $this->command->info('Dossiers et Tâches générés avec succès !');
    }
}
