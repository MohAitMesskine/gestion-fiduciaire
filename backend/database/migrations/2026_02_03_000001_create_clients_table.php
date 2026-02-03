<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION : CRÉATION DE LA TABLE CLIENTS
 * 
 * Cette migration crée la table pour stocker les informations des clients.
 * Une migration est comme un "historique" de votre base de données.
 * 
 * Pour exécuter : php artisan migrate
 * Pour annuler : php artisan migrate:rollback
 */
return new class extends Migration {
    /**
     * Créer la table clients
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            // Colonnes principales
            $table->id(); // Clé primaire auto-incrémentée

            // Informations du client
            $table->string('nom'); // Nom du client
            $table->string('email')->unique(); // Email (doit être unique)
            $table->string('telephone')->nullable(); // Téléphone (optionnel)
            $table->string('adresse')->nullable(); // Adresse (optionnel)
            $table->string('code_postal')->nullable(); // Code postal
            $table->string('ville')->nullable(); // Ville

            // Informations financières
            $table->decimal('budget_annuel', 10, 2)->default(0); // Budget annuel
            $table->decimal('budget_utilise', 10, 2)->default(0); // Budget déjà utilisé

            // Statut
            $table->enum('statut', ['actif', 'inactif', 'en_attente', 'prospect'])->default('prospect');

            // Timestamps (created_at, updated_at)
            $table->timestamps();

            // Soft delete (permet de "supprimer" sans vraiment supprimer)
            $table->softDeletes();
        });
    }

    /**
     * Supprimer la table clients (rollback)
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
