<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION : CRÉATION DE LA TABLE TACHES
 * 
 * Cette table gère les tâches assignées aux collaborateurs
 * pour le capacity planning.
 */
return new class extends Migration {
    /**
     * Créer la table taches
     */
    public function up(): void
    {
        Schema::create('taches', function (Blueprint $table) {
            $table->id();

            // Relations (clés étrangères)
            $table->foreignId('dossier_id')
                ->constrained('dossiers')
                ->onDelete('cascade');

            $table->foreignId('collaborateur_id')
                ->constrained('collaborateurs')
                ->onDelete('cascade');

            // Informations de la tâche
            $table->string('titre');
            $table->text('description')->nullable();

            // Planning
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->decimal('heures_estimees', 8, 2)->nullable();
            $table->decimal('heures_reelles', 8, 2)->default(0);

            // Statut
            $table->enum('statut', ['a_faire', 'en_cours', 'termine'])->default('a_faire');

            // Priorité
            $table->enum('priorite', ['basse', 'moyenne', 'haute'])->default('moyenne');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Supprimer la table taches
     */
    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
