<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION : CRÉATION DE LA TABLE COLLABORATEURS
 * 
 * Cette table stocke les informations des collaborateurs/employés
 * qui travaillent sur les dossiers clients.
 */
return new class extends Migration {
    /**
     * Créer la table collaborateurs
     */
    public function up(): void
    {
        Schema::create('collaborateurs', function (Blueprint $table) {
            $table->id();

            // Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();

            // Informations professionnelles
            $table->string('poste'); // Ex: Comptable, Manager, Auditeur
            $table->string('departement')->nullable(); // Ex: Comptabilité, Audit

            // Capacity Planning
            $table->integer('capacite_heures')->default(35); // Heures par semaine

            // Disponibilité
            $table->boolean('disponibilite')->default(true); // true = disponible, false = indisponible
            $table->enum('statut', ['actif', 'conge', 'inactif'])->default('actif');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Supprimer la table collaborateurs
     */
    public function down(): void
    {
        Schema::dropIfExists('collaborateurs');
    }
};
