<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            
            // Informations de profil
            $table->string('name'); // Nom complet du client
            $table->string('phone')->unique(); // Téléphone (unique pour éviter les doublons)
            $table->string('email')->nullable(); // Email (optionnel)
            $table->text('address')->nullable(); // Quartier ou ville
            
            // Système de fidélité
            $table->integer('loyalty_points')->default(0); // Points cumulés
            
            // Préférences & Notes
            $table->string('preference')->nullable(); // Ex: "Aime le riz local", "Préfère la livraison"
            $table->text('notes')->nullable(); // Commentaires internes du vendeur
            
            $table->timestamps(); // create_at (date d'inscription) et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};