<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION : CRÉATION DE LA TABLE DOSSIERS
 * 
 * Cette table représente les dossiers/projets clients.
 * Chaque dossier est lié à un client et a un budget.
 */
return new class extends Migration {
    /**
     * Créer la table dossiers
     */
    public function up(): void
    {
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('collaborateur_id')->nullable()->constrained('collaborateurs')->onDelete('set null');

            // Informations
            $table->string('titre');
            $table->text('description')->nullable();

            // Budget
            $table->decimal('budget', 10, 2)->default(0);

            // Statut & Dates
            $table->enum('statut', ['en_attente', 'en_cours', 'termine', 'annule'])->default('en_attente');
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Supprimer la table dossiers
     */
    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};
